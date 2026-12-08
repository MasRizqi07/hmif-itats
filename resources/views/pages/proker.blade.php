@extends('layouts.app')

@section('title', 'Program Kerja | HMIF ITATS')
@section('meta_description', 'Daftar resmi program kerja kabinet HMIF ITATS lengkap dengan divisi pengampu, kolaborator, dan status pelaksanaan.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-6">
            <div class="space-y-4">
                @if($period)
                    <p class="font-editorial text-xl sm:text-2xl text-on-band leading-snug">
                        {{ $period->cabinet_name }} &middot; {{ $period->name }}
                    </p>
                @endif

                <h1
                    class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                    style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
                >
                    Program Kerja
                </h1>

                <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                    @if($period)
                        Daftar program kerja resmi {{ $period->cabinet_name }} periode {{ $period->name }} beserta divisi pengampu dan catatan pelaksanaan.
                    @else
                        Daftar program kerja resmi HMIF ITATS.
                    @endif
                </p>
            </div>

            @if($hasArchivePeriods)
                @php
                    $periodTabItems = $allPeriods->map(fn ($periodItem): array => [
                        'label' => $periodItem->name.' · '.$periodItem->cabinet_name,
                        'badge' => $periodItem->is_active ? null : '(Arsip)',
                        'href' => $periodItem->is_active
                            ? route('proker.index')
                            : route('proker.index', ['periode' => $periodItem->name]),
                        'active' => $period && $period->id === $periodItem->id,
                    ])->values()->all();
                @endphp
                <nav aria-label="Pilih periode program kerja" class="pt-2">
                    <x-tabs tone="band" label="Periode program kerja" :items="$periodTabItems" />
                </nav>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-3xl tabular-nums">
                <div class="rounded-[16px] border border-border-on-band px-4 py-3.5">
                    <div class="text-xs text-band-muted">Total program kerja</div>
                    <div class="font-display text-2xl font-bold text-band-text mt-1">{{ $summary['total'] }}</div>
                </div>
                <div class="rounded-[16px] border border-border-on-band px-4 py-3.5">
                    <div class="text-xs text-band-muted">Direncanakan</div>
                    <div class="font-display text-2xl font-bold text-on-band mt-1">{{ $summary['planned'] }}</div>
                </div>
                <div class="rounded-[16px] border border-border-on-band px-4 py-3.5">
                    <div class="text-xs text-band-muted">Berjalan</div>
                    <div class="font-display text-2xl font-bold text-band-text mt-1">{{ $summary['in_progress'] }}</div>
                </div>
                <div class="rounded-[16px] border border-border-on-band px-4 py-3.5">
                    <div class="text-xs text-band-muted">Terlaksana</div>
                    <div class="font-display text-2xl font-bold text-band-text mt-1">{{ $summary['completed'] }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
            <form
                method="GET"
                action="{{ route('proker.index') }}"
                class="rounded-[20px] border border-border bg-surface-raised p-4 sm:p-5 shadow-card flex flex-col sm:flex-row flex-wrap sm:items-end gap-4"
            >
                @if($period && ! $period->is_active)
                    <input type="hidden" name="periode" value="{{ $period->name }}">
                @endif
                <div class="flex-1 min-w-[200px] space-y-1.5">
                    <label for="filter-divisi" class="block text-sm font-semibold text-text">
                        Divisi pengampu
                    </label>
                    <select
                        id="filter-divisi"
                        name="divisi"
                        class="w-full min-h-11 rounded-[12px] border border-border-input bg-surface px-3.5 py-2.5 text-sm text-text"
                    >
                        <option value="">Semua divisi</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->slug }}" @selected($selectedDivision === $division->slug)>
                                {{ $division->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:w-56 space-y-1.5">
                    <label for="filter-status" class="block text-sm font-semibold text-text">
                        Status
                    </label>
                    <select
                        id="filter-status"
                        name="status"
                        class="w-full min-h-11 rounded-[12px] border border-border-input bg-surface px-3.5 py-2.5 text-sm text-text"
                    >
                        <option value="">Semua status</option>
                        @foreach(\App\Models\WorkProgram::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($selectedStatus === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <x-button type="submit" variant="primary">
                        Terapkan filter
                    </x-button>

                    @if($selectedDivision || $selectedStatus)
                        <x-button variant="secondary" :href="($period && ! $period->is_active) ? route('proker.index', ['periode' => $period->name]) : route('proker.index')">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>

            @if($programs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($programs as $program)
                        @php
                            $rawDesc = (string) ($program->description ?? '');
                            $meta = $program->officialMetadata();
                            $linkedActivity = $program->relationLoaded('activities') ? $program->activities->first() : null;
                            $divHref = ($period && ! $period->is_active && $program->division)
                                ? route('divisi.show', ['slug' => $program->division->slug, 'periode' => $period->name])
                                : ($program->division ? route('divisi.show', $program->division->slug) : null);
                        @endphp
                        <article class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card flex flex-col justify-between gap-5 min-w-0">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    @if($program->division && $divHref)
                                        <a
                                            href="{{ $divHref }}"
                                            class="min-h-11 inline-flex items-center text-xs font-semibold text-link hover:underline"
                                        >
                                            {{ $program->division->name }}
                                        </a>
                                    @endif

                                    <x-status-badge
                                        :status="$program->status"
                                        :label="$program->statusLabel()"
                                    />
                                </div>

                                <h2 class="font-display text-lg sm:text-xl font-bold text-text leading-snug">
                                    {{ $program->title }}
                                </h2>

                                @if($rawDesc !== '')
                                    <p class="text-sm text-text-muted leading-relaxed">
                                        {{ $rawDesc }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-4 border-t border-border space-y-2.5 text-xs text-text-muted">
                                <div class="font-mono flex flex-wrap items-center justify-between gap-2 tabular-nums">
                                    <span>
                                        @if($program->status === 'completed' && $program->realized_at)
                                            Terlaksana: {{ $program->realized_at->translatedFormat('d F Y') }}
                                        @elseif($program->target_date)
                                            Target: {{ $program->target_date->translatedFormat('d F Y') }}
                                        @elseif(! empty($meta['schedule']))
                                            Jadwal: {{ $meta['schedule'] }}
                                        @else
                                            Target: Menunggu penjadwalan
                                        @endif
                                    </span>
                                    @if($program->target_participants)
                                        <span>{{ $program->status === 'completed' ? 'Partisipan' : 'Sasaran' }}: {{ $program->target_participants }} peserta</span>
                                    @elseif(! empty($meta['scope']))
                                        <span>Lingkup: {{ $meta['scope'] }}</span>
                                    @endif
                                </div>

                                @if(! empty($meta['collaborators']) || $linkedActivity)
                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-0.5">
                                        @if(! empty($meta['collaborators']))
                                            <span class="text-xs text-text-muted">
                                                Pelaksana: <strong class="font-semibold text-text">{{ $meta['collaborators'] }}</strong>
                                            </span>
                                        @endif

                                        @if($linkedActivity)
                                            <a
                                                href="{{ route('kegiatan.show', $linkedActivity->slug) }}"
                                                class="min-h-11 inline-flex items-center gap-1 text-xs font-semibold text-link hover:underline ml-auto"
                                            >
                                                <span>Baca dokumentasi</span>
                                                <x-icon name="arrow-right" size="14" />
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state
                    message="Tidak ada program kerja yang cocok dengan filter yang dipilih."
                    action-label="Tampilkan semua program kerja"
                    :action-href="route('proker.index')"
                />
            @endif
        </div>
    </section>
@endsection
