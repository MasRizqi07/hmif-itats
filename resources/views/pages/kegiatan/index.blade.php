@extends('layouts.app')

@section('title', 'Kegiatan & Agenda | HMIF ITATS')
@section('meta_description', 'Dokumentasi kegiatan, seminar, workshop, pengabdian masyarakat, dan agenda resmi mahasiswa Teknik Informatika ITATS.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Kegiatan HMIF ITATS
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Rekam jejak kegiatan akademik, kaderisasi, kompetisi, dan pengabdian masyarakat mahasiswa Teknik Informatika ITATS.
            </p>
        </div>
    </section>

    @if(! empty($recapStats))
        <section aria-labelledby="kegiatan-recap-title" class="py-12 lg:py-16 bg-surface border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-6">
                <x-section-header
                    id="kegiatan-recap-title"
                    title="Rekap Kegiatan"
                    :subtitle="'Ringkasan dokumentasi resmi '.$recapStats['period_label']"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach($recapStats['items'] as $statCard)
                        <x-stat-card
                            :value="$statCard['value']"
                            :label="$statCard['label']"
                            :sublabel="$statCard['sublabel'] ?? null"
                            :period-label="$recapStats['period_label']"
                            :tone="$loop->first ? 'pink' : 'neutral'"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
            <form
                method="GET"
                action="{{ route('kegiatan.index') }}"
                class="rounded-[20px] border border-border bg-surface-raised p-4 sm:p-5 shadow-card flex flex-col sm:flex-row flex-wrap sm:items-end gap-4"
            >
                <div class="flex-1 min-w-[200px] space-y-1.5">
                    <label for="search-kegiatan" class="block text-sm font-semibold text-text">
                        Cari kegiatan
                    </label>
                    <input
                        id="search-kegiatan"
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Judul kegiatan atau lokasi..."
                        class="w-full min-h-11 rounded-[12px] border border-border-input bg-surface px-3.5 py-2.5 text-sm text-text placeholder:text-text-muted"
                    >
                </div>

                @if($categories->isNotEmpty())
                    <div class="sm:w-52 space-y-1.5">
                        <label for="kategori-kegiatan" class="block text-sm font-semibold text-text">
                            Kategori
                        </label>
                        <select
                            id="kategori-kegiatan"
                            name="kategori"
                            class="w-full min-h-11 rounded-[12px] border border-border-input bg-surface px-3.5 py-2.5 text-sm text-text"
                        >
                            <option value="">Semua kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($allPeriods->count() > 1)
                    <div class="sm:w-52 space-y-1.5">
                        <label for="periode-kegiatan" class="block text-sm font-semibold text-text">
                            Periode
                        </label>
                        <select
                            id="periode-kegiatan"
                            name="periode"
                            class="w-full min-h-11 rounded-[12px] border border-border-input bg-surface px-3.5 py-2.5 text-sm text-text"
                        >
                            <option value="">Semua periode</option>
                            @foreach($allPeriods as $periodOpt)
                                <option value="{{ $periodOpt->name }}" @selected($selectedPeriod === $periodOpt->name)>
                                    {{ $periodOpt->name }} &middot; {{ $periodOpt->cabinet_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-2.5">
                    <x-button type="submit" variant="primary">
                        Cari
                    </x-button>

                    @if($category || $selectedPeriod || $search !== '')
                        <x-button variant="secondary" :href="route('kegiatan.index')">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>

            @if($activities->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($activities as $activity)
                        @php
                            $activityStatus = $activity->event_date->isFuture()
                                ? 'upcoming'
                                : ($activity->event_date->isToday() ? 'in_progress' : 'completed');
                        @endphp
                        <x-window-card
                            :filename="$activity->slug.'.jpg'"
                            :date="$activity->event_date->translatedFormat('d F Y')"
                            :image="$activity->cover_url"
                            :alt="$activity->title"
                            aspect="aspect-[4/3]"
                            :imgWidth="720"
                            :imgHeight="540"
                            sizes="(max-width: 639px) calc(100vw - 32px), (max-width: 1023px) calc(50vw - 48px), 380px"
                            :href="route('kegiatan.show', $activity->slug)"
                            :title="$activity->title"
                            :summary="$activity->summary"
                        >
                            <x-slot:badge>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$activityStatus" />
                                    <span class="rounded-full border border-border bg-bg-soft px-2.5 py-0.5 text-xs font-medium text-text-muted">
                                        {{ $activity->category }}
                                    </span>
                                </div>
                            </x-slot:badge>

                            <div class="pt-3 border-t border-border flex items-center justify-between gap-2 text-xs text-text-muted">
                                <span class="truncate">
                                    {{ $activity->location ?? 'Kampus ITATS' }}@if($activity->workProgram?->target_participants) &middot; {{ $activity->workProgram->target_participants }} peserta @endif
                                </span>
                                <a
                                    href="{{ route('kegiatan.show', $activity->slug) }}"
                                    class="min-h-11 inline-flex items-center gap-1 font-semibold text-link hover:underline shrink-0"
                                >
                                    <span>Detail</span>
                                    <x-icon name="arrow-right" size="14" />
                                </a>
                            </div>
                        </x-window-card>
                    @endforeach
                </div>

                @if($activities->hasPages())
                    <div class="pt-4">
                        {{ $activities->links() }}
                    </div>
                @endif
            @elseif($category || $search !== '')
                <x-empty-state
                    message="Tidak ada kegiatan yang cocok dengan pencarian Anda."
                    action-label="Lihat semua kegiatan"
                    :action-href="route('kegiatan.index')"
                />
            @else
                <x-empty-state
                    message="Belum ada kegiatan terjadwal. Lihat rencana program kerja Kabinet Asakusa atau ikuti kabar terbaru melalui Instagram resmi HMIF ITATS."
                    action-label="Lihat program kerja"
                    :action-href="route('proker.index')"
                />
            @endif
        </div>
    </section>
@endsection
