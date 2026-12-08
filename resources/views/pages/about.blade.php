@extends('layouts.app')

@section('title', 'Tentang HMIF ITATS | Profil, Visi & Misi')
@section('meta_description', 'Profil resmi, visi dan misi Program Studi Teknik Informatika ITATS, arah gerak kabinet, dan Badan Pengurus Harian HMIF ITATS.')

@php
    $instagramUrl = trim((string) ($orgSettings['instagram_url'] ?? '')) ?: 'https://www.instagram.com/hmif_itats/';
    $aboutPhotoName = basename((string) ($aboutGroupImage ?? 'hmif-webinar.jpg'));
@endphp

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
                Tentang HMIF ITATS
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Himpunan Mahasiswa Teknik Informatika Institut Teknologi Adhi Tama Surabaya: ruang bertumbuh bagi mahasiswa informatika dalam akademik, kepemimpinan, kreativitas, dan pengabdian kampus.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg border-b border-border">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <x-window-card
                    :filename="$aboutPhotoName"
                    :image="asset($aboutGroupImage)"
                    alt="Kebersamaan pengurus Himpunan Mahasiswa Teknik Informatika ITATS"
                    aspect="aspect-[4/3]"
                    :imgWidth="960"
                    :imgHeight="720"
                    sizes="(max-width: 1023px) calc(100vw - 32px), 560px"
                    fetchpriority="high"
                />
            </div>

            <div class="lg:col-span-6 space-y-4 max-w-[68ch]">
                @if($period)
                    <p class="font-mono text-xs text-link font-medium">
                        Periode aktif {{ $period->name }} &middot; {{ $period->cabinet_name }}
                    </p>
                @endif

                <h2
                    class="font-display font-bold text-text leading-[1.15] tracking-[-0.02em]"
                    style="font-size: clamp(1.75rem, 1.1rem + 2.2vw, 2.5rem);"
                >
                    Mengenal lebih dekat HMIF ITATS
                </h2>

                <p class="text-base text-text-muted leading-relaxed">
                    HMIF ITATS merupakan organisasi kemahasiswaan tingkat program studi S-1 Teknik Informatika di Institut Teknologi Adhi Tama Surabaya yang menjembatani aspirasi akademik, membangun budaya eksplorasi teknologi, serta membina kepemimpinan mahasiswa.
                </p>

                <p class="text-base text-text-muted leading-relaxed">
                    Seluruh informasi kepengurusan, program kerja empat divisi, dokumentasi kegiatan, pengumuman resmi, hingga arsip pemilu raya dikelola terpusat oleh pengurus aktif melalui portal ini.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <x-button variant="primary" :href="route('struktur')">
                        <span>Lihat struktur pengurus</span>
                        <x-icon name="arrow-right" size="16" />
                    </x-button>
                    <x-button variant="secondary" :href="route('divisi.index')">
                        <span>Jelajahi divisi</span>
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    @if($prodiVision !== '' || $prodiMission !== [])
        <section aria-labelledby="about-prodi-title" class="py-14 lg:py-20 bg-surface border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="about-prodi-title"
                    title="Visi & Misi Program Studi Teknik Informatika ITATS"
                    subtitle="Landasan akademik Program Studi S-1 Teknik Informatika Institut Teknologi Adhi Tama Surabaya."
                />

                <div class="grid md:grid-cols-12 gap-6">
                    @if($prodiVision !== '')
                        <div class="md:col-span-5 rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-3">
                            <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text">
                                Visi Program Studi
                            </span>
                            <p class="text-base text-text leading-relaxed">
                                {{ $prodiVision }}
                            </p>
                        </div>
                    @endif

                    @if($prodiMission !== [])
                        <div class="{{ $prodiVision !== '' ? 'md:col-span-7' : 'md:col-span-12' }} rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-4">
                            <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text">
                                Misi Program Studi
                            </span>

                            <ol class="space-y-4 text-base text-text-muted">
                                @foreach($prodiMission as $index => $missionText)
                                    <li class="flex gap-3.5 items-start">
                                        <span class="font-mono text-xs font-semibold text-on-primary bg-primary h-7 w-7 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5">
                                            0{{ $index + 1 }}
                                        </span>
                                        <span class="leading-relaxed">{{ $missionText }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if($period)
        <x-band-section
            id="about-vision-title"
            :eyebrow="$period->cabinet_name.' · '.$period->name"
            :title="'Visi & Misi '.$period->cabinet_name"
            :subtitle="$period->tagline ?: 'Connect. Innovate. Empower.'"
        >
            <div class="space-y-6">
                <div class="grid md:grid-cols-12 gap-6">
                    <div class="md:col-span-5 rounded-[20px] border border-border-on-band bg-band/40 p-6 sm:p-8 space-y-3">
                        <span class="inline-flex items-center rounded-full border border-border-on-band px-3 py-1 font-mono text-xs font-medium text-on-band">
                            Visi kabinet
                        </span>
                        <p class="text-base text-band-text leading-relaxed">
                            {{ $period->vision }}
                        </p>
                    </div>

                    <div class="md:col-span-7 rounded-[20px] border border-border-on-band bg-band/40 p-6 sm:p-8 space-y-4">
                        <span class="inline-flex items-center rounded-full border border-border-on-band px-3 py-1 font-mono text-xs font-medium text-on-band">
                            Misi kabinet
                        </span>

                        <ol class="space-y-4 text-base text-band-muted">
                            @foreach((array) $period->mission as $index => $missionItem)
                                <li class="flex gap-3.5 items-start">
                                    <span class="font-mono text-xs font-semibold text-on-primary bg-primary h-7 w-7 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5">
                                        0{{ $index + 1 }}
                                    </span>
                                    <span class="leading-relaxed text-band-text">{{ $missionItem }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <div class="rounded-[16px] border border-border-on-band p-5 space-y-1.5">
                        <div class="font-mono text-xs uppercase tracking-wider text-on-band font-semibold">CONNECT</div>
                        <p class="text-sm text-band-muted leading-relaxed">
                            Membangun konektivitas, komunikasi, dan kolaborasi antaranggota serta keluarga besar Teknik Informatika.
                        </p>
                    </div>
                    <div class="rounded-[16px] border border-border-on-band p-5 space-y-1.5">
                        <div class="font-mono text-xs uppercase tracking-wider text-on-band font-semibold">INNOVATE</div>
                        <p class="text-sm text-band-muted leading-relaxed">
                            Mendorong kreativitas, eksplorasi teknologi, dan inovasi untuk menghadirkan karya yang bermanfaat.
                        </p>
                    </div>
                    <div class="rounded-[16px] border border-border-on-band p-5 space-y-1.5">
                        <div class="font-mono text-xs uppercase tracking-wider text-on-band font-semibold">EMPOWER</div>
                        <p class="text-sm text-band-muted leading-relaxed">
                            Mengembangkan potensi serta kompetensi mahasiswa agar mandiri dan berdampak nyata di kampus maupun masyarakat.
                        </p>
                    </div>
                </div>
            </div>
        </x-band-section>
    @endif

    <section aria-labelledby="about-bph-title" class="py-14 lg:py-20 bg-bg border-b border-border">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
            <x-section-header
                id="about-bph-title"
                title="Badan Pengurus Harian"
                action-label="Lihat struktur lengkap"
                :action-href="route('struktur')"
            />

            @if($coreMembers->isNotEmpty())
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    @foreach($coreMembers as $member)
                        <x-portrait-card
                            :name="$member->name"
                            :position="$member->position"
                            :photo-url="$member->photo_path ? $member->photo_url : null"
                        />
                    @endforeach
                </div>
            @else
                <x-empty-state message="Data Badan Pengurus Harian untuk periode ini belum ditambahkan." />
            @endif
        </div>
    </section>

    @if(! empty($asakusaGallery))
        <section aria-labelledby="about-mushim-title" class="py-14 lg:py-20 bg-surface border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="about-mushim-title"
                    title="Dokumentasi MUSHIM & Serah Terima Jabatan"
                    subtitle="Rekam dokumentasi Musyawarah Himpunan dan peralihan mandat kepengurusan Kabinet Asakusa periode 2026/2027."
                    action-label="Lihat program kerja"
                    :action-href="route('proker.index')"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($asakusaGallery as $docItem)
                        <x-window-card
                            :filename="$docItem['filename']"
                            :date="$docItem['date']"
                            :image="asset($docItem['path'])"
                            :alt="$docItem['title'].' HMIF ITATS'"
                            aspect="aspect-[4/3]"
                            :img-width="960"
                            :img-height="720"
                            sizes="(max-width: 639px) calc(100vw - 32px), 560px"
                            :title="$docItem['title']"
                            :summary="$docItem['summary']"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if(isset($archivePeriods) && $archivePeriods->isNotEmpty())
        <section aria-labelledby="about-archive-title" class="py-14 lg:py-20 bg-bg border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="about-archive-title"
                    title="Arsip Kepengurusan Sebelumnya"
                    subtitle="Catatan visi, misi, dan capaian kepengurusan HMIF ITATS pada periode terdahulu."
                />

                <div class="space-y-6">
                    @foreach($archivePeriods as $archivePeriod)
                        <article class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-5 border-b border-border">
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <x-status-badge status="archive" label="Arsip periode" />
                                        @if($archivePeriod->starts_at && $archivePeriod->ends_at)
                                            <span class="font-mono text-xs text-text-muted">
                                                {{ $archivePeriod->starts_at->translatedFormat('M Y') }} &ndash; {{ $archivePeriod->ends_at->translatedFormat('M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="font-display text-2xl font-bold text-text">
                                        {{ $archivePeriod->cabinet_name }} &middot; {{ $archivePeriod->name }}
                                    </h3>
                                    @if($archivePeriod->tagline)
                                        <p class="font-editorial text-base text-link">
                                            &ldquo;{{ $archivePeriod->tagline }}&rdquo;
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <x-button variant="secondary" size="sm" :href="route('struktur', ['periode' => $archivePeriod->name])">
                                        <span>Struktur {{ $archivePeriod->name }}</span>
                                    </x-button>
                                    <x-button variant="secondary" size="sm" :href="route('proker.index', ['periode' => $archivePeriod->name])">
                                        <span>Proker ({{ $archivePeriod->work_programs_count }})</span>
                                    </x-button>
                                    @if(($archivePeriod->activities_count ?? 0) > 0)
                                        <x-button variant="secondary" size="sm" :href="route('kegiatan.index', ['periode' => $archivePeriod->name])">
                                            <span>Rekap kegiatan ({{ $archivePeriod->activities_count }})</span>
                                        </x-button>
                                    @endif
                                </div>
                            </div>

                            <div class="grid md:grid-cols-12 gap-6">
                                @if($archivePeriod->vision)
                                    <div class="md:col-span-5 space-y-2">
                                        <div class="font-mono text-xs font-semibold text-text">Visi {{ $archivePeriod->cabinet_name }}</div>
                                        <p class="text-sm text-text-muted leading-relaxed">
                                            {{ $archivePeriod->vision }}
                                        </p>
                                    </div>
                                @endif

                                @if(! empty($archivePeriod->mission))
                                    <div class="{{ $archivePeriod->vision ? 'md:col-span-7' : 'md:col-span-12' }} space-y-2">
                                        <div class="font-mono text-xs font-semibold text-text">Misi {{ $archivePeriod->cabinet_name }}</div>
                                        <ol class="list-decimal pl-5 space-y-1.5 text-sm text-text-muted leading-relaxed">
                                            @foreach((array) $archivePeriod->mission as $archiveMission)
                                                <li>{{ $archiveMission }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-band-section
        id="about-instagram-title"
        eyebrow="Kanal komunitas"
        title="Terhubung bersama @hmif_itats"
        subtitle="Pantau informasi kegiatan, rekrutmen kepanitiaan, dan dokumentasi mahasiswa Teknik Informatika ITATS melalui Instagram resmi."
        action-label="Ikuti @hmif_itats"
        :action-href="$instagramUrl"
        :external="true"
        :bordered="false"
    />
@endsection
