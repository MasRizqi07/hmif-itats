@extends('layouts.app')

@section('title', 'Tentang HMIF ITATS — Profil, Visi & Misi')
@section('meta_description', 'Profil resmi, visi, misi, dan Badan Pengurus Harian Himpunan Mahasiswa Teknik Informatika Institut Teknologi Adhi Tama Surabaya.')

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
                    filename="hmif-webinar.jpg"
                    :image="asset('image/hmif-webinar.jpg')"
                    alt="Kegiatan seminar teknologi Himpunan Mahasiswa Teknik Informatika ITATS"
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
                    Wadah aspirasi dan kolaborasi mahasiswa informatika
                </h2>

                <p class="text-base text-text-muted leading-relaxed">
                    HMIF ITATS merupakan organisasi kemahasiswaan tingkat program studi S-1 Teknik Informatika di Institut Teknologi Adhi Tama Surabaya yang menjembatani aspirasi akademik, membangun budaya eksplorasi teknologi, serta membina kepemimpinan mahasiswa.
                </p>

                <p class="text-base text-text-muted leading-relaxed">
                    Seluruh informasi kepengurusan, program kerja empat divisi, jadwal kegiatan, pengumuman resmi, hingga arsip pemilu raya dikelola terpusat oleh pengurus aktif melalui portal ini.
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

    @if($period)
        <section aria-labelledby="about-vision-title" class="py-14 lg:py-20 bg-surface border-b border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="about-vision-title"
                    :title="'Visi & Misi '.$period->cabinet_name"
                />

                <div class="grid md:grid-cols-12 gap-6">
                    <div class="md:col-span-5 rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-3">
                        <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text">
                            Visi kabinet
                        </span>
                        <p class="text-base text-text leading-relaxed">
                            {{ $period->vision }}
                        </p>
                    </div>

                    <div class="md:col-span-7 rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-4">
                        <span class="inline-flex items-center rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-xs font-medium text-text">
                            Misi kabinet
                        </span>

                        <ol class="space-y-4 text-base text-text-muted">
                            @foreach((array) $period->mission as $index => $missionItem)
                                <li class="flex gap-3.5 items-start">
                                    <span class="font-mono text-xs font-semibold text-on-primary bg-primary h-7 w-7 rounded-full inline-flex items-center justify-center shrink-0 mt-0.5">
                                        0{{ $index + 1 }}
                                    </span>
                                    <span class="leading-relaxed">{{ $missionItem }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section aria-labelledby="about-bph-title" class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
            <x-section-header
                id="about-bph-title"
                title="Badan Pengurus Harian"
                action-label="Lihat struktur lengkap"
                :action-href="route('struktur')"
            />

            @if($coreMembers->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($coreMembers as $member)
                        <x-member-card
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
@endsection
