@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($division->name, 43).' | HMIF ITATS')
@section('meta_description', \Illuminate\Support\Str::limit((string) ($division->short_description ?: $division->description), 158))

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <a
                href="{{ ($period && ! $period->is_active) ? route('divisi.index', ['periode' => $period->name]) : route('divisi.index') }}"
                class="min-h-11 inline-flex items-center gap-1.5 text-sm font-medium text-on-band hover:underline"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Semua divisi</span>
            </a>

            @if($period)
                <div class="flex flex-wrap items-center gap-2.5">
                    <p class="font-editorial text-lg sm:text-xl text-on-band leading-snug">
                        {{ $period->cabinet_name }} &middot; {{ $period->name }}
                    </p>
                    @if(! $period->is_active)
                        <x-status-badge status="archive" label="Arsip" />
                    @endif
                </div>
            @endif

            <h1
                class="font-display font-extrabold text-band-text leading-[1.08] tracking-[-0.025em]"
                style="font-size: clamp(2rem, 1rem + 3.5vw, 3.25rem);"
            >
                {{ $division->name }}
            </h1>

            @if(! empty($divisionTagline))
                <p class="font-editorial text-lg sm:text-xl text-on-band">
                    {{ $divisionTagline }}
                </p>
            @endif

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                {{ $division->description ?? $division->short_description }}
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-6">
                <h2 class="font-display text-2xl font-bold text-text">
                    Pengurus bidang
                </h2>

                @if($division->members->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3.5 sm:gap-5">
                        @foreach($division->members as $member)
                            <x-portrait-card
                                :name="$member->name"
                                :position="$member->position"
                                :photo-url="$member->photo_path ? $member->photo_url : null"
                            />
                        @endforeach
                    </div>
                @else
                    <x-empty-state message="Anggota divisi ini belum ditambahkan." />
                @endif
            </div>

            <div class="lg:col-span-7 space-y-6">
                <h2 class="font-display text-2xl font-bold text-text">
                    Program kerja divisi
                </h2>

                @if($division->workPrograms->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($division->workPrograms as $program)
                            @php
                                $meta = $program->officialMetadata();
                                $linkedActivity = $program->relationLoaded('activities') ? $program->activities->first() : null;
                            @endphp
                            <article class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <h3 class="font-display text-lg font-semibold text-text leading-snug">
                                        {{ $program->title }}
                                    </h3>
                                    <x-status-badge
                                        :status="$program->status"
                                        :label="$program->statusLabel()"
                                    />
                                </div>

                                @if($program->description)
                                    <p class="text-sm text-text-muted leading-relaxed">
                                        {{ $program->description }}
                                    </p>
                                @endif

                                @if($program->target_date || $program->realized_at || $program->target_participants || ! empty($meta['schedule']) || ! empty($meta['scope']) || ! empty($meta['collaborators']) || $linkedActivity)
                                    <div class="pt-3 border-t border-border space-y-2 text-xs text-text-muted">
                                        <div class="font-mono flex flex-wrap items-center gap-x-4 gap-y-1 tabular-nums">
                                            @if($program->realized_at)
                                                <span>Terlaksana: {{ $program->realized_at->translatedFormat('d F Y') }}</span>
                                            @elseif($program->target_date)
                                                <span>Target: {{ $program->target_date->translatedFormat('d F Y') }}</span>
                                            @elseif(! empty($meta['schedule']))
                                                <span>Jadwal: {{ $meta['schedule'] }}</span>
                                            @endif
                                            @if($program->target_participants)
                                                <span>{{ $program->target_participants }} peserta</span>
                                            @endif
                                            @if(! empty($meta['scope']))
                                                <span>Lingkup: {{ $meta['scope'] }}</span>
                                            @endif
                                        </div>

                                        @if(! empty($meta['collaborators']) || $linkedActivity)
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                @if(! empty($meta['collaborators']))
                                                    <span>Pelaksana: <strong class="font-semibold text-text">{{ $meta['collaborators'] }}</strong></span>
                                                @endif
                                                @if($linkedActivity)
                                                    <a href="{{ route('kegiatan.show', $linkedActivity->slug) }}" class="min-h-11 inline-flex items-center gap-1 font-semibold text-link hover:underline ml-auto">
                                                        <span>Baca dokumentasi</span>
                                                        <x-icon name="arrow-right" size="14" />
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <x-empty-state message="Belum ada program kerja untuk divisi ini." />
                @endif
            </div>
        </div>
    </section>
@endsection
