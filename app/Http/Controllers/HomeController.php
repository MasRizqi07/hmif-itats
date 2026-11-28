<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Election;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $period = Period::current();

        $activeMembersCount = $period
            ? $period->boardMembers()
                ->where(function ($query): void {
                    $query->where('is_core', true)
                        ->orWhereNotNull('division_id');
                })
                ->count()
            : 0;

        $stats = [
            'divisions' => $period ? $period->divisions()->count() : 0,
            'members' => $activeMembersCount,
            'programs' => $period ? $period->workPrograms()->count() : 0,
            'completed_programs' => $period ? $period->workPrograms()->where('status', 'completed')->count() : 0,
            'activities' => Activity::query()->published()->count(),
        ];

        $statItems = [
            ['value' => $stats['divisions'], 'label' => 'Divisi'],
            ['value' => $stats['members'], 'label' => 'Pengurus'],
            ['value' => $stats['programs'], 'label' => 'Program kerja'],
            ['value' => $stats['completed_programs'], 'label' => 'Proker terlaksana'],
        ];

        $divisions = $period
            ? $period->divisions()->withCount('workPrograms')->get()
            : collect();

        $latestActivities = Activity::query()
            ->published()
            ->latest('event_date')
            ->latest('id')
            ->limit(3)
            ->get();

        $heroCards = $this->buildHeroCards($latestActivities);

        $latestAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $tickerAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $tickerSlogan = ($period && $period->tagline)
            ? $period->tagline
            : 'Informatika • Kolaboratif • Progresif';

        $openElection = Election::query()
            ->where('status', Election::STATUS_OPEN)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->latest('id')
            ->first();

        $nowCard = self::resolveNowCard($openElection);

        $oprecActivity = Activity::query()
            ->published()
            ->whereDate('event_date', '>=', today())
            ->where(function ($query): void {
                $query->where('category', 'Rekrutmen')
                    ->orWhere('title', 'like', '%Open Recruitment%')
                    ->orWhere('title', 'like', '%Rekrutmen%');
            })
            ->orderBy('event_date')
            ->orderBy('id')
            ->first();

        return view('pages.home', compact(
            'period',
            'stats',
            'statItems',
            'divisions',
            'heroCards',
            'latestActivities',
            'latestAnnouncements',
            'tickerAnnouncements',
            'tickerSlogan',
            'openElection',
            'nowCard',
            'oprecActivity'
        ));
    }

    /**
     * Resolve the single priority "Sedang berlangsung" card per PRD AC-1.1 through AC-1.4.
     *
     * @return array{branch: string, status: string, label: string, title: string, meta: string, url: string, cta: string}
     */
    public static function resolveNowCard(?Election $openElection = null): array
    {
        $today = today()->toDateString();

        $election = $openElection ?? Election::query()
            ->where('status', Election::STATUS_OPEN)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->latest('id')
            ->first();

        if ($election) {
            return [
                'branch' => 'election',
                'status' => 'in_progress',
                'label' => 'Pemilu dibuka',
                'title' => $election->title,
                'meta' => 'Ditutup '.$election->ends_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
                'url' => route('pemilu.index'),
                'cta' => 'Buka halaman pemilu',
            ];
        }

        $upcomingActivity = Activity::query()
            ->published()
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->orderBy('id')
            ->first();

        if ($upcomingActivity) {
            $isToday = $upcomingActivity->event_date->isSameDay(today());

            return [
                'branch' => 'upcoming_activity',
                'status' => $isToday ? 'in_progress' : 'upcoming',
                'label' => $isToday ? 'Berlangsung hari ini' : 'Akan datang',
                'title' => $upcomingActivity->title,
                'meta' => $upcomingActivity->event_date->translatedFormat('d F Y').($upcomingActivity->location ? ' · '.$upcomingActivity->location : ''),
                'url' => route('kegiatan.show', $upcomingActivity->slug),
                'cta' => 'Lihat detail kegiatan',
            ];
        }

        $pinnedAnnouncement = Announcement::query()
            ->published()
            ->where('is_pinned', true)
            ->latest('published_at')
            ->latest('id')
            ->first();

        if ($pinnedAnnouncement) {
            return [
                'branch' => 'pinned_announcement',
                'status' => 'in_progress',
                'label' => 'Pengumuman penting',
                'title' => $pinnedAnnouncement->title,
                'meta' => optional($pinnedAnnouncement->published_at)->translatedFormat('d F Y') ?? $pinnedAnnouncement->category,
                'url' => route('pengumuman.show', $pinnedAnnouncement->slug),
                'cta' => 'Baca pengumuman',
            ];
        }

        $lastActivity = Activity::query()
            ->published()
            ->latest('event_date')
            ->latest('id')
            ->first();

        if ($lastActivity) {
            return [
                'branch' => 'last_activity',
                'status' => 'completed',
                'label' => 'Terakhir',
                'title' => $lastActivity->title,
                'meta' => $lastActivity->event_date->translatedFormat('d F Y').($lastActivity->location ? ' · '.$lastActivity->location : ''),
                'url' => route('kegiatan.index'),
                'cta' => 'Lihat semua kegiatan',
            ];
        }

        return [
            'branch' => 'fallback',
            'status' => 'archived',
            'label' => 'Terakhir',
            'title' => 'Arsip kegiatan dan agenda himpunan',
            'meta' => 'Telusuri program kerja dan dokumentasi kegiatan HMIF ITATS.',
            'url' => route('kegiatan.index'),
            'cta' => 'Lihat semua kegiatan',
        ];
    }

    /**
     * Build up to two hero documentation window cards using real public/image photography.
     *
     * @param  Collection<int, Activity>  $latestActivities
     * @return array<int, array<string, mixed>>
     */
    private function buildHeroCards($latestActivities): array
    {
        $realPhotoActivities = Activity::query()
            ->published()
            ->whereIn('cover_image', ['image/hmif-wisuda72.jpg', 'image/hmif-pmo.jpg', 'image/hmif-webinar.jpg', 'image/hmif-baksos.jpg'])
            ->latest('event_date')
            ->limit(2)
            ->get();

        if ($realPhotoActivities->isNotEmpty()) {
            $cards = $realPhotoActivities->values()->map(function (Activity $activity, int $index): array {
                $isWidescreen = $activity->cover_image === 'image/hmif-wisuda72.jpg';

                return [
                    'filename' => $activity->slug.'.jpg',
                    'date' => $activity->event_date->translatedFormat('d M Y'),
                    'image' => $activity->cover_url,
                    'alt' => $activity->title,
                    'aspect' => $isWidescreen ? 'aspect-video' : 'aspect-[4/3]',
                    'imgWidth' => 960,
                    'imgHeight' => $isWidescreen ? 540 : 720,
                    'tilt' => $index === 0 ? 'left' : 'right',
                    'fetchpriority' => $index === 0 ? 'high' : null,
                ];
            })->all();

            if (count($cards) === 1) {
                $secondary = $cards[0]['image'] === asset('image/hmif-pmo.jpg')
                    ? ['image' => asset('image/hmif-wisuda72.jpg'), 'filename' => 'wisuda-informatika.jpg', 'alt' => 'Pelepasan Wisudawan Teknik Informatika ITATS', 'aspect' => 'aspect-video', 'imgHeight' => 540]
                    : ['image' => asset('image/hmif-pmo.jpg'), 'filename' => 'pmo-informatika.jpg', 'alt' => 'Pelatihan Manajemen Organisasi HMIF ITATS', 'aspect' => 'aspect-[4/3]', 'imgHeight' => 720];

                $cards[] = [
                    'filename' => $secondary['filename'],
                    'date' => null,
                    'image' => $secondary['image'],
                    'alt' => $secondary['alt'],
                    'aspect' => $secondary['aspect'],
                    'imgWidth' => 960,
                    'imgHeight' => $secondary['imgHeight'],
                    'tilt' => 'right',
                    'fetchpriority' => null,
                ];
            }

            return $cards;
        }

        return [
            [
                'filename' => 'wisuda-informatika.jpg',
                'date' => null,
                'image' => asset('image/hmif-wisuda72.jpg'),
                'alt' => 'Dokumentasi Wisudawan Teknik Informatika HMIF ITATS',
                'aspect' => 'aspect-video',
                'imgWidth' => 960,
                'imgHeight' => 540,
                'tilt' => 'left',
                'fetchpriority' => 'high',
            ],
            [
                'filename' => 'kaderisasi-hmif.jpg',
                'date' => null,
                'image' => asset('image/hmif-pmo.jpg'),
                'alt' => 'Dokumentasi Pelatihan Manajemen Organisasi HMIF ITATS',
                'aspect' => 'aspect-[4/3]',
                'imgWidth' => 960,
                'imgHeight' => 720,
                'tilt' => 'right',
                'fetchpriority' => null,
            ],
        ];
    }

    public function about(): View
    {
        $period = Period::current();
        $coreMembers = $period
            ? $period->boardMembers()->where('is_core', true)->get()
            : collect();
        $allPeriods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();

        return view('pages.about', compact('period', 'coreMembers', 'allPeriods'));
    }

    public function struktur(Request $request): View
    {
        $allPeriods = Period::query()->orderByDesc('is_active')->orderByDesc('name')->get();
        $requestedPeriod = $request->query('periode');

        $selectedPeriod = $requestedPeriod
            ? $allPeriods->firstWhere('name', $requestedPeriod)
            : null;
        $selectedPeriod ??= Period::current();

        $coreMembers = collect();
        $divisions = collect();

        if ($selectedPeriod) {
            $coreMembers = BoardMember::query()
                ->where('period_id', $selectedPeriod->id)
                ->where('is_core', true)
                ->orderBy('sort_order')
                ->get();

            $divisions = $selectedPeriod->divisions()
                ->with(['members' => fn ($q) => $q->orderBy('sort_order')])
                ->get();
        }

        return view('pages.struktur', compact(
            'allPeriods',
            'selectedPeriod',
            'coreMembers',
            'divisions'
        ));
    }
}
