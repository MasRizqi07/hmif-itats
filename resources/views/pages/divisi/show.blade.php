@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($division->name, 43).' — HMIF ITATS')
@section('meta_description', \Illuminate\Support\Str::limit((string) ($division->short_description ?: $division->description), 158))

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <a
                href="{{ route('divisi.index') }}"
                class="min-h-11 inline-flex items-center gap-1.5 text-sm font-medium text-on-band hover:underline"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Semua divisi</span>
            </a>

            <div class="font-mono text-xs text-band-muted">{{ $division->code }}</div>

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
                            <x-member-card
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

                                @if($program->target_date || $program->realized_at)
                                    <div class="pt-3 border-t border-border font-mono text-xs text-text-muted flex flex-wrap gap-4">
                                        @if($program->target_date)
                                            <span>Target: {{ $program->target_date->translatedFormat('d F Y') }}</span>
                                        @endif
                                        @if($program->realized_at)
                                            <span>Terlaksana: {{ $program->realized_at->translatedFormat('d F Y') }}</span>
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
