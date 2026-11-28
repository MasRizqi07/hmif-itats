@extends('layouts.app')

@section('title', 'HMIF ITATS — Portal Resmi Himpunan Mahasiswa Teknik Informatika ITATS')
@section('meta_description', 'Portal resmi Himpunan Mahasiswa Teknik Informatika Institut Teknologi Adhi Tama Surabaya: informasi program kerja, divisi, kegiatan, dan pengumuman resmi.')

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
    $rawHeadline = $rawHeadline !== '' ? $rawHeadline : 'Bertumbuh. Berjejaring. Berkarya.';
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
@endphp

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
                        @foreach($headlineLines as $index => $line)
                            <span
                                class="block hero-line"
                                style="--reveal-delay: {{ $index * 80 }}ms;"
                            >{{ $line }}</span>
                        @endforeach
                    </h1>

                    <p class="text-base sm:text-lg text-text-muted leading-relaxed max-w-[52ch]">
                        {{ $orgSettings['hero_subtitle'] ?? 'Portal resmi program kerja, informasi kegiatan, arsip kepengurusan, dan layanan digital HMIF Institut Teknologi Adhi Tama Surabaya.' }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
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

    <x-ticker :slogan="$tickerSlogan" :items="$tickerAnnouncements" />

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
                    />
                </div>

                <div class="lg:col-span-8">
                    <x-bento-nav />
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="home-activities-title" class="py-16 lg:py-24 border-t border-border bg-surface">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <x-section-header
                id="home-activities-title"
                title="Kegiatan terbaru"
                action-label="Lihat semua"
                :action-href="route('kegiatan.index')"
                class="mb-8"
            />

            @if($latestActivities->isNotEmpty())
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
            @else
                <x-empty-state
                    message="Belum ada kegiatan yang dipublikasikan. Lihat rencana program kerja kabinet."
                    action-label="Lihat program kerja"
                    :action-href="route('proker.index')"
                />
            @endif
        </div>
    </section>

    <section aria-labelledby="home-divisions-title" class="py-16 lg:py-24 border-t border-border bg-bg">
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
                    <x-division-item
                        :name="$division->name"
                        :description="$division->short_description"
                        :href="route('divisi.show', $division->slug)"
                        :count="$division->work_programs_count > 0 ? $division->work_programs_count.' program kerja' : null"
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
