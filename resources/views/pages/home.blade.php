@extends('layouts.app')

@section('title', 'HMIF ITATS | Himpunan Mahasiswa Teknik Informatika')
@section('meta_description', 'Portal resmi HMIF Institut Teknologi Adhi Tama Surabaya: informasi program kerja, divisi, kegiatan, dan pengumuman resmi.')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'HMIF ITATS',
    'alternateName' => 'Himpunan Mahasiswa Teknik Informatika ITATS',
    'url' => url('/'),
    'logo' => asset('image/icon-hmif.jpg'),
    'email' => ! empty($orgSettings['email']) ? $orgSettings['email'] : null,
    'address' => ! empty($orgSettings['address']) ? [
        '@type' => 'PostalAddress',
        'streetAddress' => $orgSettings['address'],
        'addressLocality' => 'Surabaya',
        'addressCountry' => 'ID',
    ] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@php
    $rawHeadline = trim((string) ($orgSettings['hero_headline'] ?? ''));
    $rawHeadline = $rawHeadline !== '' ? $rawHeadline : 'Connect. Innovate. Empower.';
    $headlineParts = preg_split('/\.\s+/', rtrim($rawHeadline, '.')) ?: [$rawHeadline];
    $headlineLines = array_values(array_filter(array_map(
        fn (string $part) => trim($part) !== '' ? trim($part).'.' : '',
        array_slice($headlineParts, 0, 3)
    )));

    $heroCardPrimary = $heroCards[0] ?? null;
    $heroCardSecondary = $heroCards[1] ?? null;
    $instagramUrl = ! empty($orgSettings['instagram_url'])
        ? $orgSettings['instagram_url']
        : 'https://www.instagram.com/hmif_itats/';

    $lcpPreloadSrcset = null;
    $lcpPreloadHref = null;
    if (! empty($heroCardPrimary['image'])) {
        $lcpPath = parse_url((string) $heroCardPrimary['image'], PHP_URL_PATH) ?: (string) $heroCardPrimary['image'];
        $lcpNormalized = str_replace('\\', '/', ltrim($lcpPath, '/'));
        $lcpStem = pathinfo(basename($lcpNormalized), PATHINFO_FILENAME);
        $lcpDir = trim(str_replace('\\', '/', dirname(\Illuminate\Support\Str::after($lcpNormalized, 'image/'))), './');
        $lcpPrefix = $lcpDir !== '' ? "image/{$lcpDir}/{$lcpStem}" : "image/{$lcpStem}";
        $webpSet = [];
        foreach ([480, 720, 960, 1400] as $width) {
            if (is_file(public_path("{$lcpPrefix}-{$width}w.webp"))) {
                $webpSet[] = asset("{$lcpPrefix}-{$width}w.webp")." {$width}w";
            }
        }
        if ($webpSet !== []) {
            $lcpPreloadSrcset = implode(', ', $webpSet);
            $lcpPreloadHref = is_file(public_path("{$lcpPrefix}-720w.webp"))
                ? asset("{$lcpPrefix}-720w.webp")
                : asset("{$lcpPrefix}-960w.webp");
        } else {
            $lcpPreloadHref = (string) $heroCardPrimary['image'];
        }
    }
@endphp

@if($lcpPreloadHref)
    @push('head_preload')
        <link
            rel="preload"
            as="image"
            href="{{ $lcpPreloadHref }}"
            @if($lcpPreloadSrcset) type="image/webp" imagesrcset="{{ $lcpPreloadSrcset }}" imagesizes="(max-width: 767px) calc(100vw - 32px), 340px" @endif
            fetchpriority="high"
        >
    @endpush
@endif

@section('content')
    <section class="bg-gradient-to-b from-bg to-bg-soft relative overflow-x-clip">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 lg:pt-14 pb-10 sm:pb-14 relative">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <div class="lg:col-span-6 space-y-5 sm:space-y-6">
                    @if($period)
                        <p class="font-editorial text-xl sm:text-2xl text-text-muted leading-snug">
                            {{ $period->cabinet_name }} &middot; {{ $period->name }}
                        </p>
                    @endif

                    <h1
                        class="font-display font-extrabold text-text leading-[1.04] tracking-[-0.03em]"
                        style="font-size: clamp(2.5rem, 1.5rem + 4.2vw, 4.75rem);"
                    >
                        <span class="sr-only">HMIF ITATS: </span>
                        @foreach($headlineLines as $index => $line)
                            <span
                                class="block hero-line"
                                style="--reveal-delay: {{ $index * 80 }}ms;"
                            >{{ $line }}</span>
                        @endforeach
                    </h1>

                    <p class="text-base sm:text-lg text-text-muted leading-relaxed max-w-[52ch]">
                        {{ ! empty($orgSettings['hero_subtitle']) ? $orgSettings['hero_subtitle'] : 'Himpunan Mahasiswa Informatika ITATS: tempat bertumbuh, berjejaring, dan berkarya.' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        @if($latestActivities->isNotEmpty())
                            <x-button variant="primary" :href="route('kegiatan.index')">
                                <span>Lihat kegiatan</span>
                                <x-icon name="arrow-right" size="18" />
                            </x-button>

                            @if($oprecActivity)
                                <x-button
                                    variant="secondary"
                                    :href="$oprecActivity->registration_url ?: route('kegiatan.show', $oprecActivity->slug)"
                                >
                                    <span>Gabung HMIF</span>
                                </x-button>
                            @else
                                <x-button variant="secondary" :href="route('proker.index')">
                                    <span>Lihat program kerja</span>
                                </x-button>
                            @endif
                        @else
                            <x-button variant="primary" :href="route('struktur')">
                                <span>Kenali kabinet</span>
                                <x-icon name="arrow-right" size="18" />
                            </x-button>

                            <x-button variant="secondary" :href="route('proker.index')">
                                <span>Lihat program kerja</span>
                            </x-button>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-6 xl:pr-8">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        @if($heroCardPrimary)
                            <div class="{{ $heroCardSecondary ? 'md:col-span-7 md:z-10' : 'md:col-span-10' }}">
                                <x-window-card
                                    :filename="$heroCardPrimary['filename']"
                                    :date="$heroCardPrimary['date']"
                                    :image="$heroCardPrimary['image']"
                                    :alt="$heroCardPrimary['alt']"
                                    :aspect="$heroCardPrimary['aspect']"
                                    :img-width="$heroCardPrimary['imgWidth']"
                                    :img-height="$heroCardPrimary['imgHeight']"
                                    :tilt="$heroCardPrimary['tilt']"
                                    :fetchpriority="$heroCardPrimary['fetchpriority']"
                                    sizes="(max-width: 767px) calc(100vw - 32px), 340px"
                                />
                            </div>
                        @endif

                        @if($heroCardSecondary)
                            <div class="hidden md:block md:col-span-5 md:mt-10">
                                <x-window-card
                                    :filename="$heroCardSecondary['filename']"
                                    :date="$heroCardSecondary['date']"
                                    :image="$heroCardSecondary['image']"
                                    :alt="$heroCardSecondary['alt']"
                                    :aspect="$heroCardSecondary['aspect']"
                                    :img-width="$heroCardSecondary['imgWidth']"
                                    :img-height="$heroCardSecondary['imgHeight']"
                                    :tilt="$heroCardSecondary['tilt']"
                                    sizes="240px"
                                />
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div
                aria-hidden="true"
                class="hidden xl:block pointer-events-none select-none absolute right-2 top-1/2 -translate-y-1/2 font-mono text-xs tracking-[0.22em] uppercase text-text-muted"
                style="writing-mode: vertical-rl;"
            >
                Teknik Informatika
            </div>
        </div>

        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <x-stat-strip :stats="$statItems" />
        </div>
    </section>

    <x-ticker :slogan="$tickerSlogan" :items="$tickerItems" />

    <section class="py-16 lg:py-24 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-4">
                    <x-now-card
                        :status="$nowCard['status']"
                        :label="$nowCard['label']"
                        :title="$nowCard['title']"
                        :meta="$nowCard['meta']"
                        :url="$nowCard['url']"
                        :cta="$nowCard['cta']"
                        :secondary-url="$nowCard['secondary_url'] ?? null"
                        :secondary-cta="$nowCard['secondary_cta'] ?? null"
                    />
                </div>

                <div class="lg:col-span-8">
                    <x-bento-nav :has-activities="$latestActivities->isNotEmpty()" />
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="{{ $latestActivities->isNotEmpty() ? 'home-activities-title' : 'home-programs-title' }}" class="py-16 lg:py-24 border-t border-border bg-surface">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            @if($latestActivities->isNotEmpty())
                <x-section-header
                    id="home-activities-title"
                    title="Kegiatan terbaru"
                    action-label="Lihat semua"
                    :action-href="route('kegiatan.index')"
                    class="mb-8"
                />

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($latestActivities as $activity)
                        @php
                            $activityStatus = $activity->event_date->isFuture()
                                ? 'upcoming'
                                : ($activity->event_date->isToday() ? 'in_progress' : 'completed');
                            $isWidescreen = $activity->cover_image === 'image/hmif-wisuda72.jpg';
                        @endphp
                        <div class="{{ $loop->index === 2 ? 'hidden lg:block' : '' }}">
                            <x-window-card
                                :filename="$activity->slug.'.jpg'"
                                :date="$activity->event_date->translatedFormat('d M Y')"
                                :image="$activity->cover_url"
                                :alt="$activity->title"
                                :aspect="$isWidescreen ? 'aspect-video' : 'aspect-[4/3]'"
                                :img-width="960"
                                :img-height="$isWidescreen ? 540 : 720"
                                :href="route('kegiatan.show', $activity->slug)"
                                :title="$activity->title"
                                :summary="$activity->summary"
                                sizes="(max-width: 767px) calc(100vw - 32px), (max-width: 1023px) 46vw, 380px"
                                class="h-full"
                            >
                                <x-slot:badge>
                                    <x-status-badge :status="$activityStatus" />
                                </x-slot:badge>
                            </x-window-card>
                        </div>
                    @endforeach
                </div>
            @elseif($featuredPrograms->isNotEmpty())
                <x-section-header
                    id="home-programs-title"
                    title="Program kerja"
                    action-label="Lihat semua"
                    :action-href="route('proker.index')"
                    class="mb-8"
                />

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredPrograms as $program)
                        @php
                            $programMeta = $program->officialMetadata();
                        @endphp
                        <article class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card flex flex-col justify-between gap-4">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    @if($program->division)
                                        <span class="text-xs font-semibold text-text-muted">
                                            {{ $program->division->name }}
                                        </span>
                                    @endif
                                    <x-status-badge :status="$program->status" :label="$program->statusLabel()" />
                                </div>

                                <h3 class="font-display text-lg font-semibold leading-snug text-text">
                                    {{ $program->title }}
                                </h3>

                                @if($program->description)
                                    <p class="text-sm text-text-muted leading-relaxed line-clamp-3">
                                        {{ $program->description }}
                                    </p>
                                @endif

                                @if(! empty($programMeta['schedule']) || ! empty($programMeta['scope']))
                                    <p class="font-mono text-xs text-text-muted pt-1">
                                        {{ collect([$programMeta['schedule'] ?? null, ! empty($programMeta['scope']) ? 'Lingkup '.$programMeta['scope'] : null])->filter()->implode(' · ') }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-1">
                                <a
                                    href="{{ $program->division ? route('divisi.show', $program->division->slug) : route('proker.index') }}"
                                    aria-label="{{ $program->division ? 'Lihat profil '.$program->division->name.' untuk '.$program->title : 'Lihat program kerja '.$program->title }}"
                                    class="min-h-11 min-w-11 inline-flex items-center gap-1.5 text-sm font-semibold text-link hover:underline"
                                >
                                    <span>{{ $program->division ? 'Profil divisi' : 'Lihat program kerja' }}</span>
                                    <x-icon name="arrow-right" size="16" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-section-header
                    id="home-programs-title"
                    title="Program kerja"
                    action-label="Lihat semua"
                    :action-href="route('proker.index')"
                    class="mb-8"
                />

                <x-empty-state
                    message="Belum ada kegiatan yang dipublikasikan. Lihat rencana program kerja kabinet."
                    action-label="Lihat program kerja"
                    :action-href="route('proker.index')"
                />
            @endif
        </div>
    </section>

    @if($latestAnnouncements->isNotEmpty())
        <section aria-labelledby="home-announcements-title" class="py-16 lg:py-24 border-t border-border bg-bg">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
                <x-section-header
                    id="home-announcements-title"
                    title="Pengumuman & Berita"
                    action-label="Semua pengumuman"
                    :action-href="route('pengumuman.index')"
                    class="mb-8"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($latestAnnouncements as $announcementItem)
                        <x-flyer-card
                            :title="$announcementItem->title"
                            :date="optional($announcementItem->published_at)->translatedFormat('d M Y')"
                            :category="$announcementItem->category"
                            :pinned="$announcementItem->is_pinned"
                            :image="$announcementItem->attachment_url"
                            :alt="$announcementItem->title"
                            :href="route('pengumuman.show', $announcementItem->slug)"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section aria-labelledby="home-divisions-title" class="py-16 lg:py-24 border-t border-border {{ $latestAnnouncements->isNotEmpty() ? 'bg-surface' : 'bg-bg' }}">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <x-section-header
                id="home-divisions-title"
                title="Divisi"
                action-label="Semua divisi"
                :action-href="route('divisi.index')"
                class="mb-6"
            />

            <div class="border-t border-border">
                @forelse($divisions as $division)
                    @php
                        $divisionCounts = collect([
                            ($division->members_count ?? 0) > 0 ? $division->members_count.' pengurus' : null,
                            ($division->work_programs_count ?? 0) > 0 ? $division->work_programs_count.' program kerja' : null,
                        ])->filter()->implode(' · ');
                    @endphp
                    <x-division-item
                        :name="$division->name"
                        :tagline="$divisionTaglines[$division->slug] ?? null"
                        :description="$division->short_description"
                        :href="route('divisi.show', $division->slug)"
                        :count="$divisionCounts !== '' ? $divisionCounts : null"
                    />
                @empty
                    <x-empty-state
                        message="Data divisi untuk periode ini belum ditambahkan."
                        action-label="Tentang HMIF"
                        :action-href="route('about')"
                    />
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-band text-band-text border-t border-border-on-band py-14 sm:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            @if($oprecActivity)
                <div class="space-y-2 max-w-[60ch]">
                    <h2
                        class="font-display font-bold text-band-text leading-[1.15] tracking-[-0.02em]"
                        style="font-size: clamp(1.75rem, 1.1rem + 2.4vw, 2.5rem);"
                    >
                        Gabung HMIF
                    </h2>
                    <p class="text-base text-band-muted leading-relaxed">
                        Pendaftaran terbuka untuk mahasiswa Teknik Informatika ITATS: {{ $oprecActivity->title }}.
                    </p>
                </div>

                <div class="shrink-0">
                    <x-button
                        variant="primary"
                        :href="$oprecActivity->registration_url ?: route('kegiatan.show', $oprecActivity->slug)"
                    >
                        <span>Gabung HMIF</span>
                        <x-icon name="arrow-right" size="18" />
                    </x-button>
                </div>
            @else
                <div class="space-y-2 max-w-[60ch]">
                    <h2
                        class="font-display font-bold text-band-text leading-[1.15] tracking-[-0.02em]"
                        style="font-size: clamp(1.75rem, 1.1rem + 2.4vw, 2.5rem);"
                    >
                        Ikuti kabar terbaru
                    </h2>
                    <p class="text-base text-band-muted leading-relaxed">
                        Pantau agenda terbaru, dokumentasi kegiatan, dan informasi resmi HMIF ITATS melalui Instagram @hmif_itats.
                    </p>
                </div>

                <div class="shrink-0">
                    <x-button
                        variant="primary"
                        :href="$instagramUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span>Ikuti @hmif_itats</span>
                        <x-icon name="arrow-up-right" size="18" />
                    </x-button>
                </div>
            @endif
        </div>
    </section>
@endsection
