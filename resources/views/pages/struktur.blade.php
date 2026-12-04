@extends('layouts.app')

@section('title', 'Struktur Organisasi — HMIF ITATS')
@section('meta_description', 'Susunan Pelindung, Pembina, Badan Pengurus Harian, dan anggota divisi resmi HMIF ITATS per periode kepengurusan.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band relative overflow-x-clip">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-8">
                <div class="space-y-4 max-w-[68ch] min-w-0">
                    @if($selectedPeriod)
                        <div class="flex flex-wrap items-center gap-3">
                            <p class="font-editorial text-xl sm:text-2xl text-on-band leading-snug">
                                {{ $selectedPeriod->cabinet_name }} &middot; {{ $selectedPeriod->name }}
                            </p>
                            @if($selectedPeriod->is_active)
                                <x-status-badge status="active" label="Aktif" />
                            @else
                                <x-status-badge status="archive" label="Arsip" />
                            @endif
                        </div>
                    @endif

                    <h1
                        class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                        style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
                    >
                        Struktur Organisasi
                    </h1>

                    <p class="text-base text-band-muted leading-relaxed">
                        @if($selectedPeriod)
                            Susunan resmi pelindung, pembina, pengurus harian, dan anggota tiap divisi {{ $selectedPeriod->cabinet_name }} periode {{ $selectedPeriod->name }}.
                        @else
                            Susunan resmi kepengurusan Himpunan Mahasiswa Teknik Informatika ITATS.
                        @endif
                    </p>
                </div>

                @if(is_file(public_path('image/logo-asakusa.webp')) || is_file(public_path('image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg')))
                    <div class="self-start md:self-center shrink-0">
                        <div class="rounded-[20px] bg-plate border border-border-on-band p-4 sm:p-5 shadow-card inline-flex items-center gap-4">
                            <picture class="shrink-0">
                                @if(is_file(public_path('image/logo-asakusa.webp')))
                                    <source type="image/webp" srcset="{{ asset('image/logo-asakusa.webp') }}">
                                @endif
                                <img
                                    src="{{ asset('image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg') }}"
                                    alt="Logo {{ $selectedPeriod?->cabinet_name ?? 'Kabinet Asakusa' }}"
                                    width="88"
                                    height="73"
                                    class="h-16 sm:h-20 w-auto object-contain"
                                >
                            </picture>
                            @if($selectedPeriod)
                                <div class="min-w-0 pr-1">
                                    <div class="font-editorial text-lg font-medium text-on-primary leading-tight">
                                        {{ $selectedPeriod->cabinet_name }}
                                    </div>
                                    <div class="font-mono text-xs text-on-primary/80 mt-0.5">
                                        {{ $selectedPeriod->name }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            @if($hasArchivePeriods)
                <nav
                    aria-label="Pilih periode kepengurusan"
                    class="mt-8 pt-6 border-t border-border-on-band"
                >
                    <div role="tablist" aria-label="Periode kepengurusan" class="flex flex-wrap gap-2.5">
                        @foreach($allPeriods as $periodItem)
                            @php
                                $isSelected = $selectedPeriod && $selectedPeriod->id === $periodItem->id;
                                $tabHref = $periodItem->is_active
                                    ? route('struktur')
                                    : route('struktur', ['periode' => $periodItem->name]);
                            @endphp
                            <a
                                role="tab"
                                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                                href="{{ $tabHref }}"
                                class="min-h-11 inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium border transition-colors {{ $isSelected ? 'bg-primary text-on-primary border-primary font-semibold' : 'bg-transparent text-band-text border-border-on-band hover:border-on-band hover:text-on-band' }}"
                            >
                                <span>{{ $periodItem->name }} &middot; {{ $periodItem->cabinet_name }}</span>
                                @if(! $periodItem->is_active)
                                    <span class="font-mono text-xs">(Arsip)</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </nav>
            @endif

            <span
                aria-hidden="true"
                class="hidden xl:block pointer-events-none select-none absolute right-6 top-1/2 -translate-y-1/2 font-mono text-xs tracking-[0.22em] text-band-muted uppercase"
                style="writing-mode: vertical-rl;"
            >
                Teknik Informatika
            </span>
        </div>
    </section>

    @if($advisors->isNotEmpty())
        <section aria-labelledby="struktur-advisors-title" class="py-14 lg:py-20 bg-bg border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
                <x-section-header
                    id="struktur-advisors-title"
                    title="Pelindung, Penasihat & Pembina"
                    class="mb-8"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($advisors as $advisor)
                        <article class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-1.5 min-w-0">
                            <h3 class="font-display text-lg font-semibold leading-snug text-text break-words">
                                {{ $advisor->name }}
                            </h3>
                            <p class="text-sm text-text-muted leading-relaxed break-words">
                                {{ $advisor->position }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section aria-labelledby="struktur-bph-title" class="py-14 lg:py-20 bg-surface border-b border-border">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <x-section-header
                id="struktur-bph-title"
                title="Badan Pengurus Harian"
                class="mb-8"
            />

            @if($coreMembers->isNotEmpty())
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($coreMembers as $member)
                        <x-member-card
                            :name="$member->name"
                            :position="$member->position"
                            :photo-url="$member->photo_path ? $member->photo_url : null"
                        />
                    @endforeach
                </div>
            @else
                <x-empty-state message="Data pengurus inti untuk periode ini belum ditambahkan." />
            @endif
        </div>
    </section>

    <section aria-labelledby="struktur-divisions-title" class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <x-section-header
                id="struktur-divisions-title"
                title="Divisi kepengurusan"
                action-label="Lihat semua divisi"
                :action-href="route('divisi.index')"
                class="mb-8"
            />

            @if($divisions->isNotEmpty())
                <div class="space-y-8">
                    @foreach($divisions as $division)
                        <article class="rounded-[20px] border border-border bg-surface p-5 sm:p-7 shadow-card space-y-6 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-border min-w-0">
                                <div class="space-y-2 max-w-[68ch] min-w-0">
                                    <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text">
                                        {{ $division->members->count() }} Pengurus
                                    </span>
                                    <h3 class="font-display text-xl sm:text-2xl font-bold text-text break-words">
                                        {{ $division->name }}
                                    </h3>
                                    <p class="text-sm text-text-muted leading-relaxed">
                                        {{ $division->short_description }}
                                    </p>
                                </div>

                                <div class="shrink-0">
                                    <x-button variant="secondary" :href="route('divisi.show', $division->slug)">
                                        <span>Lihat proker divisi</span>
                                        <x-icon name="arrow-right" size="16" />
                                    </x-button>
                                </div>
                            </div>

                            @if($division->members->isNotEmpty())
                                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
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
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state message="Belum ada divisi terdaftar untuk periode ini." />
            @endif
        </div>
    </section>
@endsection
