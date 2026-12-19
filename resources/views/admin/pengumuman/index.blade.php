@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('page_title', 'Manajemen Pengumuman')
@section('page_subtitle', 'Unggah flyer rasio 4:5 (JPG, PNG, atau WebP, maks 4 MB) dan kelola pengumuman resmi HMIF ITATS.')

@section('content')
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('admin.pengumuman.store') }}" enctype="multipart/form-data" class="rounded-2xl border border-line bg-surface p-6 space-y-4">
                @csrf
                <h2 class="font-display text-lg font-bold">Terbitkan Pengumuman</h2>
                <div>
                    <label for="announcement-title" class="block text-xs font-semibold mb-1">Judul</label>
                    <input id="announcement-title" type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label for="announcement-category" class="block text-xs font-semibold mb-1">Kategori</label>
                        <input id="announcement-category" type="text" name="category" list="announcement-categories" value="{{ old('category') }}" placeholder="Rekrutmen / Tata Kelola" required class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-text">
                        <datalist id="announcement-categories">
                            @foreach($categorySuggestions as $suggestion)
                                <option value="{{ $suggestion }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label for="announcement-period" class="block text-xs font-semibold mb-1">Periode</label>
                        <select id="announcement-period" name="period_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                            <option value="">-- Umum --</option>
                            @foreach($periods as $period)
                                <option value="{{ $period->id }}" @selected((string) old('period_id') === (string) $period->id)>{{ $period->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="announcement-published-at" class="block text-xs font-semibold mb-1">Tanggal Terbit (opsional)</label>
                    <input id="announcement-published-at" type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="announcement-excerpt" class="block text-xs font-semibold mb-1">Ringkasan</label>
                    <textarea id="announcement-excerpt" name="excerpt" rows="2" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('excerpt') }}</textarea>
                </div>
                <div>
                    <label for="announcement-content" class="block text-xs font-semibold mb-1">Isi Pengumuman</label>
                    <textarea id="announcement-content" name="content" rows="5" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('content') }}</textarea>
                </div>
                <div>
                    <label for="announcement-flyer" class="block text-xs font-semibold mb-1">Flyer Pengumuman (opsional, JPG/PNG/WebP, maks 4 MB)</label>
                    <input id="announcement-flyer" type="file" name="flyer" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                    <p class="mt-1.5 text-xs text-text-muted leading-relaxed">
                        Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar.
                    </p>
                    @error('flyer')
                        <p class="mt-1 text-xs font-semibold text-link">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex flex-wrap gap-4 text-sm">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned')) class="rounded border-line">
                        <span>Sematkan di atas</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="rounded border-line">
                        <span>Publikasikan</span>
                    </label>
                </div>
                <button type="submit" class="w-full rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary">Simpan Pengumuman</button>
            </form>
        </div>

        <div class="lg:col-span-7 space-y-3">
            @foreach($announcements as $item)
                <div class="rounded-2xl border border-line bg-surface p-5 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        @if($item->attachment_url)
                            <img src="{{ $item->attachment_url }}" alt="Flyer {{ $item->title }}" class="h-16 w-12 rounded-lg object-cover border border-line bg-bg-soft shrink-0">
                        @endif
                        <div class="min-w-0">
                            <div class="font-mono text-xs text-link font-semibold">
                                {{ $item->category }} &middot; {{ optional($item->published_at)->translatedFormat('d M Y H:i') }}
                                @if($item->is_pinned) &middot; PINNED @endif
                                @if(! $item->is_published) &middot; DRAFT @endif
                            </div>
                            <div class="font-display font-bold text-ink-950 mt-0.5 truncate">{{ $item->title }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.pengumuman.edit', $item) }}" class="rounded-lg border border-line px-3 py-1.5 text-xs font-semibold">Edit</a>
                        <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border-2 border-primary bg-surface px-3 py-1.5 text-xs font-semibold text-link hover:bg-bg-soft">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
