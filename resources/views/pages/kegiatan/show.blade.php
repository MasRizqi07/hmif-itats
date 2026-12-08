@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($activity->title, 43).' | HMIF ITATS')
@section('meta_description', \Illuminate\Support\Str::limit((string) $activity->summary, 158))
@section('og_type', 'article')
@section('og_image', $activity->cover_url)

@php
    $activityStatus = $activity->event_date->isFuture()
        ? 'upcoming'
        : ($activity->event_date->isToday() ? 'in_progress' : 'completed');
@endphp

@section('content')
    <article class="bg-bg border-b border-border">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-6">
            <div>
                <a
                    href="{{ route('kegiatan.index') }}"
                    class="min-h-11 inline-flex items-center gap-1.5 text-sm font-medium text-link hover:underline"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Semua kegiatan</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs text-text-muted">
                <x-status-badge :status="$activityStatus" />
                <span class="rounded-full border border-border bg-surface px-3 py-1 font-medium text-text">
                    {{ $activity->category }}
                </span>
                @if($activity->period)
                    <span class="rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-text-muted">
                        {{ $activity->period->cabinet_name }} &middot; {{ $activity->period->name }}
                    </span>
                @endif
                <time datetime="{{ $activity->event_date->format('Y-m-d') }}" class="font-mono">
                    {{ $activity->event_date->translatedFormat('d F Y') }}
                </time>
                @if($activity->location)
                    <span class="font-mono">&middot; {{ $activity->location }}</span>
                @endif
            </div>

            <h1
                class="font-display font-extrabold text-text leading-[1.08] tracking-[-0.025em]"
                style="font-size: clamp(2rem, 1rem + 3vw, 3.25rem);"
            >
                {{ $activity->title }}
            </h1>

            @if($activity->workProgram)
                <p class="text-sm text-text-muted">
                    Bagian dari program kerja:
                    <strong class="text-text font-semibold">{{ $activity->workProgram->title }}</strong>
                    @if($activity->workProgram->division)
                        (<a href="{{ route('divisi.show', $activity->workProgram->division->slug) }}" class="text-link hover:underline font-medium">{{ $activity->workProgram->division->name }}</a>)
                    @endif
                    @if($activity->workProgram->target_participants)
                        <span class="font-mono tabular-nums">&middot; {{ $activity->workProgram->target_participants }} peserta</span>
                    @endif
                </p>
            @endif

            <x-window-card
                :filename="$activity->slug.'.jpg'"
                :date="$activity->event_date->translatedFormat('d M Y')"
                :image="$activity->cover_url"
                :alt="$activity->title"
                aspect="aspect-[16/10]"
                :imgWidth="960"
                :imgHeight="600"
                sizes="(max-width: 896px) calc(100vw - 32px), 832px"
                fetchpriority="high"
            />

            <div class="max-w-[68ch] space-y-4 text-base text-text leading-relaxed pt-2">
                @foreach(preg_split("/\r\n|\n|\r/", (string) $activity->content) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>

            @if($activity->registration_url)
                <div class="max-w-[68ch] rounded-[20px] border border-border bg-surface-raised p-6 shadow-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <h2 class="font-display text-lg font-bold text-text">
                            Pendaftaran kegiatan
                        </h2>
                        <p class="text-sm text-text-muted">
                            Daftar melalui tautan formulir resmi yang disediakan panitia.
                        </p>
                    </div>
                    <x-button
                        variant="primary"
                        :href="$activity->registration_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="shrink-0"
                    >
                        <span>Daftar sekarang</span>
                        <x-icon name="arrow-up-right" size="16" />
                    </x-button>
                </div>
            @endif
        </div>
    </article>

    @if($related->isNotEmpty())
        <section aria-labelledby="related-activities-title" class="py-14 lg:py-20 bg-surface">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="related-activities-title"
                    title="Kegiatan lainnya"
                    action-label="Lihat semua"
                    :action-href="route('kegiatan.index')"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($related as $item)
                        @php
                            $itemStatus = $item->event_date->isFuture()
                                ? 'upcoming'
                                : ($item->event_date->isToday() ? 'in_progress' : 'completed');
                        @endphp
                        <x-window-card
                            :filename="$item->slug.'.jpg'"
                            :date="$item->event_date->translatedFormat('d M Y')"
                            :image="$item->cover_url"
                            :alt="$item->title"
                            aspect="aspect-[4/3]"
                            :imgWidth="720"
                            :imgHeight="540"
                            :href="route('kegiatan.show', $item->slug)"
                            :title="$item->title"
                            :summary="$item->summary"
                        >
                            <x-slot:badge>
                                <x-status-badge :status="$itemStatus" />
                            </x-slot:badge>
                        </x-window-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
