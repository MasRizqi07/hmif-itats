@extends('layouts.app')

@section('title', 'Kontak & Aspirasi | HMIF ITATS')
@section('meta_description', 'Hubungi sekretariat HMIF ITATS atau sampaikan aspirasi, kolaborasi kegiatan, dan pertanyaan seputar himpunan.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Kontak &amp; Aspirasi
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Saluran komunikasi resmi bagi mahasiswa Teknik Informatika, alumni, dosen, dan mitra kolaborasi kegiatan HMIF ITATS.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-5">
                <section aria-labelledby="kontak-info-title" class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-7 shadow-card space-y-5">
                    <div class="flex items-center gap-2.5">
                        <x-icon name="mail" size="20" class="text-link" />
                        <h2 id="kontak-info-title" class="font-display text-xl font-bold text-text">
                            Informasi resmi
                        </h2>
                    </div>

                    <dl class="space-y-4 text-sm">
                        @if(! empty($orgSettings['email']))
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-text-muted">Email resmi</dt>
                                <dd>
                                    <a
                                        href="mailto:{{ $orgSettings['email'] }}"
                                        class="min-h-11 inline-flex items-center font-medium text-link hover:underline break-all"
                                    >
                                        {{ $orgSettings['email'] }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if(! empty($orgSettings['phone']))
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-text-muted">Telepon kampus</dt>
                                <dd class="font-medium text-text">{{ $orgSettings['phone'] }}</dd>
                            </div>
                        @endif

                        @if(! empty($orgSettings['address']))
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-text-muted">Alamat sekretariat</dt>
                                <dd class="text-text-muted leading-relaxed">{{ $orgSettings['address'] }}</dd>
                            </div>
                        @endif

                        @if(! empty($orgSettings['instagram_url']))
                            <div class="space-y-1">
                                <dt class="text-xs font-medium text-text-muted">Instagram resmi</dt>
                                <dd>
                                    <a
                                        href="{{ $orgSettings['instagram_url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="min-h-11 inline-flex items-center gap-1.5 font-medium text-link hover:underline"
                                    >
                                        <span>@hmif_itats</span>
                                        <x-icon name="arrow-up-right" size="14" />
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @foreach(['GitHub resmi' => $orgSettings['github_url'] ?? '', 'LinkedIn resmi' => $orgSettings['linkedin_url'] ?? '', 'YouTube resmi' => $orgSettings['youtube_url'] ?? ''] as $channelLabel => $channelUrl)
                            @php
                                $cleanChannelUrl = trim((string) $channelUrl);
                            @endphp
                            @if($cleanChannelUrl !== '' && $cleanChannelUrl !== '#' && str_starts_with($cleanChannelUrl, 'http'))
                                <div class="space-y-1">
                                    <dt class="text-xs font-medium text-text-muted">{{ $channelLabel }}</dt>
                                    <dd>
                                        <a
                                            href="{{ $cleanChannelUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="min-h-11 inline-flex items-center gap-1.5 font-medium text-link hover:underline break-all"
                                        >
                                            <span>{{ $cleanChannelUrl }}</span>
                                            <x-icon name="arrow-up-right" size="14" />
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </section>
            </div>

            <div class="lg:col-span-7">
                <form
                    method="POST"
                    action="{{ route('kontak.store') }}"
                    data-focus-first-error
                    class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-5"
                >
                    @csrf

                    {{-- Honeypot field for spam protection --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="space-y-1">
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-text">
                            Kirim pesan atau aspirasi
                        </h2>
                        <p class="text-sm text-text-muted">
                            Sampaikan pertanyaan, usulan kegiatan, atau permohonan kerja sama melalui formulir di bawah ini.
                        </p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        <x-form-field
                            id="kontak-name"
                            name="name"
                            label="Nama lengkap"
                            autocomplete="name"
                            placeholder="Nama lengkap Anda"
                            required
                        />

                        <x-form-field
                            id="kontak-email"
                            name="email"
                            type="email"
                            label="Alamat email"
                            autocomplete="email"
                            placeholder="nama@contoh.ac.id"
                            required
                        />
                    </div>

                    <x-form-field
                        id="kontak-subject"
                        name="subject"
                        label="Subjek pesan"
                        placeholder="Contoh: Kerja sama seminar atau aspirasi mahasiswa"
                        hint="Ringkas pokok pesan Anda minimal 4 karakter."
                        required
                    />

                    <x-form-field
                        id="kontak-message"
                        name="message"
                        type="textarea"
                        label="Isi pesan"
                        rows="5"
                        placeholder="Tuliskan pesan atau aspirasi Anda secara jelas..."
                        hint="Isi pesan minimal 10 karakter."
                        required
                    />

                    <div class="pt-1">
                        <x-button type="submit" variant="primary">
                            <span>Kirim pesan</span>
                            <x-icon name="arrow-right" size="16" />
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
