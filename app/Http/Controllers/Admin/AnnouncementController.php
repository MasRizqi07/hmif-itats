<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Period;
use App\Services\AuditLogger;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /** @var list<string> */
    private const DEFAULT_CATEGORIES = [
        'Rekrutmen',
        'Tata Kelola',
        'Akademik',
        'Kompetisi',
        'Pelatihan',
        'Organisasi',
        'Sosial',
        'Pemilu',
        'Merchandise',
        'Kegiatan',
    ];

    public function __construct(private readonly MediaService $media) {}

    public function index(): View
    {
        $periods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();
        $announcements = Announcement::query()->with('period')->orderByDesc('is_pinned')->latest('published_at')->get();
        $categorySuggestions = $this->categorySuggestions();

        return view('admin.pengumuman.index', compact('periods', 'announcements', 'categorySuggestions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period_id' => ['nullable', 'exists:periods,id'],
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:64'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['required', 'string', 'max:320'],
            'content' => ['required', 'string', 'max:15000'],
            'flyer' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'flyer.image' => 'Berkas flyer harus berupa gambar (JPG, PNG, atau WebP).',
            'flyer.mimes' => 'Format flyer yang didukung hanya JPG, PNG, atau WebP.',
            'flyer.max' => 'Ukuran berkas flyer maksimal 4 MB.',
        ]);

        $attachmentPath = $request->hasFile('flyer')
            ? $this->media->storeImage($request->file('flyer'), 'announcements', 1200)
            : null;

        $announcement = Announcement::create([
            'period_id' => $validated['period_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'category' => trim($validated['category']),
            'published_at' => $validated['published_at'] ?? now(),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'attachment_path' => $attachmentPath,
            'is_pinned' => $request->boolean('is_pinned'),
            'is_published' => $request->boolean('is_published', true),
        ]);

        AuditLogger::record(
            'announcement.created',
            "Menerbitkan pengumuman {$announcement->title}",
            $announcement,
            ['flyer' => $attachmentPath !== null ? 'uploaded' : 'none']
        );

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman): View
    {
        $periods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();
        $categorySuggestions = $this->categorySuggestions();

        return view('admin.pengumuman.edit', compact('pengumuman', 'periods', 'categorySuggestions'));
    }

    public function update(Request $request, Announcement $pengumuman): RedirectResponse
    {
        $validated = $request->validate([
            'period_id' => ['nullable', 'exists:periods,id'],
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:64'],
            'published_at' => ['nullable', 'date'],
            'excerpt' => ['required', 'string', 'max:320'],
            'content' => ['required', 'string', 'max:15000'],
            'flyer' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'flyer.image' => 'Berkas flyer harus berupa gambar (JPG, PNG, atau WebP).',
            'flyer.mimes' => 'Format flyer yang didukung hanya JPG, PNG, atau WebP.',
            'flyer.max' => 'Ukuran berkas flyer maksimal 4 MB.',
        ]);

        $attachmentPath = $pengumuman->attachment_path;
        $flyerAction = 'unchanged';

        if ($request->hasFile('flyer')) {
            $this->media->deleteIfManaged($pengumuman->attachment_path);
            $attachmentPath = $this->media->storeImage($request->file('flyer'), 'announcements', 1200);
            $flyerAction = $pengumuman->attachment_path ? 'replaced' : 'uploaded';
        } elseif ($request->boolean('remove_flyer') && $pengumuman->attachment_path) {
            $this->media->deleteIfManaged($pengumuman->attachment_path);
            $attachmentPath = null;
            $flyerAction = 'removed';
        }

        $pengumuman->update([
            'period_id' => $validated['period_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $pengumuman->title !== $validated['title'] ? $this->uniqueSlug($validated['title'], $pengumuman->id) : $pengumuman->slug,
            'category' => trim($validated['category']),
            'published_at' => $validated['published_at'] ?? $pengumuman->published_at ?? now(),
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'attachment_path' => $attachmentPath,
            'is_pinned' => $request->boolean('is_pinned'),
            'is_published' => $request->boolean('is_published'),
        ]);

        AuditLogger::record(
            'announcement.updated',
            "Memperbarui pengumuman {$pengumuman->title}",
            $pengumuman,
            ['flyer' => $flyerAction]
        );

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        $title = $pengumuman->title;
        $hadFlyer = $pengumuman->attachment_path !== null;
        $this->media->deleteIfManaged($pengumuman->attachment_path);
        $pengumuman->delete();

        AuditLogger::record('announcement.deleted', "Menghapus pengumuman {$title}", null, ['had_flyer' => $hadFlyer]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Announcement::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /** @return list<string> */
    private function categorySuggestions(): array
    {
        $existing = Announcement::query()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->map(fn ($value): string => trim((string) $value))
            ->filter()
            ->all();

        return array_values(array_unique(array_merge(self::DEFAULT_CATEGORIES, $existing)));
    }
}
