@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('page_title', 'Edit Pengumuman')

@section('content')
    <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" enctype="multipart/form-data" class="max-w-2xl rounded-2xl border border-line bg-surface p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="edit-announcement-title" class="block text-xs font-semibold mb-1">Judul</label>
            <input id="edit-announcement-title" type="text" name="title" value="{{ old('title', $pengumuman->title) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label for="edit-announcement-category" class="block text-xs font-semibold mb-1">Kategori</label>
                <input id="edit-announcement-category" type="text" name="category" list="announcement-categories" value="{{ old('category', $pengumuman->category) }}" required class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-text">
                <datalist id="announcement-categories">
                    @foreach($categorySuggestions as $suggestion)
                        <option value="{{ $suggestion }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="edit-announcement-period" class="block text-xs font-semibold mb-1">Periode</label>
                <select id="edit-announcement-period" name="period_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                    <option value="">-- Umum --</option>
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" @selected($pengumuman->period_id === $period->id)>{{ $period->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="edit-announcement-published-at" class="block text-xs font-semibold mb-1">Tanggal Terbit</label>
            <input id="edit-announcement-published-at" type="datetime-local" name="published_at" value="{{ old('published_at', $pengumuman->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div>
            <label for="edit-announcement-excerpt" class="block text-xs font-semibold mb-1">Ringkasan</label>
            <textarea id="edit-announcement-excerpt" name="excerpt" rows="2" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('excerpt', $pengumuman->excerpt) }}</textarea>
        </div>
        <div>
            <label for="edit-announcement-content" class="block text-xs font-semibold mb-1">Isi Pengumuman</label>
            <textarea id="edit-announcement-content" name="content" rows="6" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('content', $pengumuman->content) }}</textarea>
        </div>
        <div class="rounded-xl border border-line bg-bg-soft p-4 space-y-3">
            <div class="text-xs font-semibold text-text">Flyer Pengumuman</div>
            @if($pengumuman->attachment_url)
                <div class="flex flex-wrap items-start gap-4">
                    <img
                        src="{{ $pengumuman->attachment_url }}"
                        alt="Flyer saat ini: {{ $pengumuman->title }}"
                        class="w-28 aspect-[4/5] rounded-lg object-contain border border-line bg-surface"
                    >
                    <div class="space-y-2 text-xs text-text-muted">
                        <p class="font-medium text-text">Flyer saat ini terpasang.</p>
                        <label class="inline-flex items-center gap-2 text-sm text-text">
                            <input type="checkbox" name="remove_flyer" value="1" class="rounded border-line">
                            <span>Hapus flyer saat ini</span>
                        </label>
                    </div>
                </div>
            @else
                <p class="text-xs text-text-muted">Belum ada flyer terpasang pada pengumuman ini.</p>
            @endif
            <div>
                <label for="edit-announcement-flyer" class="block text-xs font-semibold mb-1">
                    {{ $pengumuman->attachment_url ? 'Ganti Flyer (opsional, JPG/PNG/WebP, maks 4 MB)' : 'Unggah Flyer (opsional, JPG/PNG/WebP, maks 4 MB)' }}
                </label>
                <input id="edit-announcement-flyer" type="file" name="flyer" accept="image/jpeg,image/png,image/webp" class="w-full text-xs">
                <p class="mt-1.5 text-xs text-text-muted leading-relaxed">
                    Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar.
                </p>
                @error('flyer')
                    <p class="mt-1 text-xs font-semibold text-link">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div class="flex gap-4 text-sm">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $pengumuman->is_pinned)) class="rounded border-line">
                <span>Sematkan</span>
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $pengumuman->is_published)) class="rounded border-line">
                <span>Publikasikan</span>
            </label>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary">Simpan</button>
            <a href="{{ route('admin.pengumuman.index') }}" class="rounded-xl border border-line px-5 py-2.5 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
