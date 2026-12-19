@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('page_title', 'Edit Kegiatan')

@section('content')
    <form method="POST" action="{{ route('admin.kegiatan.update', $kegiatan) }}" enctype="multipart/form-data" class="max-w-2xl rounded-2xl border border-line bg-surface p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1">Periode</label>
                <select name="period_id" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                    @foreach($periods as $period)
                        <option value="{{ $period->id }}" @selected($kegiatan->period_id === $period->id)>{{ $period->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Terkait Proker</label>
                <select name="work_program_id" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
                    <option value="">-- Tidak terikat --</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" @selected($kegiatan->work_program_id === $program->id)>{{ $program->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Judul Kegiatan</label>
            <input type="text" name="title" value="{{ old('title', $kegiatan->title) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label for="edit-activity-category" class="block text-xs font-semibold mb-1">Kategori</label>
                <input id="edit-activity-category" type="text" name="category" list="activity-categories" value="{{ old('category', $kegiatan->category) }}" required class="w-full rounded-lg border border-line bg-surface px-3 py-2 text-sm text-text">
                <datalist id="activity-categories">
                    @foreach($categorySuggestions as $suggestion)
                        <option value="{{ $suggestion }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Tanggal Kegiatan</label>
                <input type="date" name="event_date" value="{{ old('event_date', $kegiatan->event_date?->format('Y-m-d')) }}" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $kegiatan->location) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Ringkasan</label>
            <textarea name="summary" rows="2" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('summary', $kegiatan->summary) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Konten Lengkap</label>
            <textarea name="content" rows="5" required class="w-full rounded-lg border border-line px-3 py-2 text-sm">{{ old('content', $kegiatan->content) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Link Pendaftaran</label>
            <input type="url" name="registration_url" value="{{ old('registration_url', $kegiatan->registration_url) }}" class="w-full rounded-lg border border-line px-3 py-2 text-sm">
        </div>
        <div class="rounded-xl border border-line bg-bg-soft p-4 space-y-3">
            <div class="text-xs font-semibold text-text">Foto Sampul Kegiatan</div>
            @if($kegiatan->cover_image)
                <div class="flex flex-wrap items-start gap-4">
                    <img
                        src="{{ $kegiatan->cover_url }}"
                        alt="Foto sampul saat ini: {{ $kegiatan->title }}"
                        class="h-24 w-36 rounded-lg object-cover border border-line bg-surface"
                    >
                    <div class="space-y-2 text-xs text-text-muted">
                        <p class="font-medium text-text">Foto sampul saat ini terpasang.</p>
                        <label class="inline-flex items-center gap-2 text-sm text-text">
                            <input type="checkbox" name="remove_cover" value="1" class="rounded border-line">
                            <span>Hapus foto saat ini</span>
                        </label>
                    </div>
                </div>
            @else
                <p class="text-xs text-text-muted">Belum ada foto sampul khusus (halaman publik memakai gambar bawaan).</p>
            @endif
            <div>
                <label for="edit-activity-cover" class="block text-xs font-semibold mb-1">
                    {{ $kegiatan->cover_image ? 'Ganti Foto Sampul (opsional, maks 3 MB)' : 'Unggah Foto Sampul (opsional, maks 3 MB)' }}
                </label>
                <input id="edit-activity-cover" type="file" name="cover" accept="image/*" class="w-full text-xs">
                @error('cover')
                    <p class="mt-1 text-xs font-semibold text-link">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $kegiatan->is_published)) class="rounded border-line">
            <span>Publikasikan</span>
        </label>
        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary">Simpan</button>
            <a href="{{ route('admin.kegiatan.index') }}" class="rounded-xl border border-line px-5 py-2.5 text-sm font-semibold">Batal</a>
        </div>
    </form>
@endsection
