@extends('layouts.app')

@section('title', 'Divisi Kerja | HMIF ITATS')
@section('meta_description', 'Daftar lengkap divisi aktif HMIF ITATS beserta fokus bidang, anggota, dan program kerja masing-masing.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            @if($period)
                <p class="font-editorial text-xl sm:text-2xl text-on-band leading-snug">
                    {{ $period->cabinet_name }} &middot; {{ $period->name }}
                </p>
            @endif

            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Divisi HMIF ITATS
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Bidang kerja yang menjalankan kaderisasi, penelitian dan pengembangan teknologi, publikasi media, hubungan masyarakat, kewirausahaan, serta minat dan bakat mahasiswa Teknik Informatika ITATS.
            </p>

            @if($hasArchivePeriods ?? false)
                @php
                    $periodTabItems = $allPeriods->map(fn ($periodItem): array => [
                        'label' => $periodItem->name.' · '.$periodItem->cabinet_name,
                        'badge' => $periodItem->is_active ? null : '(Arsip)',
                        'href' => $periodItem->is_active
                            ? route('divisi.index')
                            : route('divisi.index', ['periode' => $periodItem->name]),
                        'active' => $period && $period->id === $periodItem->id,
                    ])->values()->all();
                @endphp
                <nav aria-label="Pilih periode divisi" class="pt-4 border-t border-border-on-band">
                    <x-tabs tone="band" label="Periode divisi" :items="$periodTabItems" />
                </nav>
            @endif
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            @if($divisions->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($divisions as $division)
                        @php
                            $tagline = $divisionTaglines[$division->slug] ?? null;
                            $divShowHref = ($period && ! $period->is_active)
                                ? route('divisi.show', ['slug' => $division->slug, 'periode' => $period->name])
                                : route('divisi.show', $division->slug);
                        @endphp
                        <article class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-7 shadow-card flex flex-col justify-between gap-6 min-w-0">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text tabular-nums">
                                        {{ $division->members_count }} Pengurus &middot; {{ $division->work_programs_count }} Proker
                                    </span>
                                    @if($period && ! $period->is_active)
                                        <x-status-badge status="archive" label="Arsip" />
                                    @endif
                                </div>

                                <h2 class="font-display text-xl sm:text-2xl font-bold text-text leading-snug">
                                    {{ $division->name }}
                                </h2>

                                @if(! empty($tagline))
                                    <p class="font-editorial text-base text-link">
                                        {{ $tagline }}
                                    </p>
                                @endif

                                <p class="text-sm sm:text-base text-text-muted leading-relaxed">
                                    {{ $division->description ?? $division->short_description }}
                                </p>
                            </div>

                            <div class="pt-4 border-t border-border">
                                <x-button variant="secondary" :href="$divShowHref">
                                    <span>Buka profil divisi</span>
                                    <x-icon name="arrow-right" size="16" />
                                </x-button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state message="Belum ada divisi aktif yang tercatat untuk periode ini." />
            @endif
        </div>
    </section>
@endsection
