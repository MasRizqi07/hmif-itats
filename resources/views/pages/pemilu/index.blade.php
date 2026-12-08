@extends('layouts.app')

@section('title', 'Pemilu Raya & E-Voting | HMIF ITATS')
@section('meta_description', 'Sistem E-Voting terverifikasi token sekali pakai dan arsip resmi hasil Pemilu Raya HMIF ITATS.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Pemilu Raya HMIF ITATS
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Sistem E-Voting dengan verifikasi Daftar Pemilih Tetap (DPT), tautan token sekali pakai melalui email terdaftar, serta pemisahan identitas pemilih dan surat suara untuk menjaga asas Luber Jurdil.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
            @if(! $election)
                <x-empty-state
                    message="Belum ada jadwal atau arsip Pemilu Raya yang dipublikasikan untuk saat ini."
                    action-label="Kembali ke beranda"
                    :action-href="route('home')"
                />
            @elseif($election->isCurrentlyOpen())
                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-7 space-y-6">
                        <div class="rounded-[20px] border-2 border-primary bg-surface-raised p-6 shadow-card space-y-2">
                            <x-status-badge status="open" label="Pemungutan suara dibuka" />

                            <h2 class="font-display text-2xl font-bold text-text pt-1">
                                {{ $election->title }}
                            </h2>

                            @if($election->description)
                                <p class="text-sm sm:text-base text-text-muted leading-relaxed">
                                    {{ $election->description }}
                                </p>
                            @endif

                            <p class="font-mono text-xs text-link pt-1">
                                Jadwal: {{ $election->starts_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} s.d.
                                {{ $election->ends_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-5">
                            @foreach($election->candidates as $candidate)
                                <article class="rounded-[20px] border border-border bg-surface-raised p-6 shadow-card space-y-3">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono text-base font-extrabold text-band-text bg-band h-10 w-10 rounded-[12px] inline-flex items-center justify-center shrink-0">
                                            0{{ $candidate->candidate_number }}
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="font-display font-bold text-text leading-snug">
                                                {{ $candidate->ketua_name }}
                                            </h3>
                                            @if($candidate->wakil_name)
                                                <div class="text-xs text-text-muted">&amp; {{ $candidate->wakil_name }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    @if($candidate->tagline)
                                        <p class="font-editorial text-sm text-link">
                                            &ldquo;{{ $candidate->tagline }}&rdquo;
                                        </p>
                                    @endif

                                    <div class="text-xs text-text-muted whitespace-pre-line leading-relaxed">
                                        {{ $candidate->vision_mission }}
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <form
                            method="POST"
                            action="{{ route('pemilu.request-token') }}"
                            data-focus-first-error
                            class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-7 shadow-card space-y-5"
                        >
                            @csrf
                            <input type="hidden" name="election_id" value="{{ $election->id }}">

                            <div class="space-y-1.5">
                                <div class="font-mono text-xs font-medium text-link">
                                    Verifikasi pemilih DPT
                                </div>
                                <h2 class="font-display text-xl font-bold text-text">
                                    Minta tautan surat suara
                                </h2>
                                <p class="text-xs sm:text-sm text-text-muted leading-relaxed">
                                    Masukkan NPM (mahasiswa) atau NIDN (dosen) beserta alamat email yang terdaftar pada DPT. Tautan rahasia sekali pakai dikirim ke email tersebut.
                                </p>
                            </div>

                            <x-form-field
                                id="pemilu-identifier"
                                name="identifier"
                                label="NPM / NIDN terdaftar"
                                placeholder="Contoh: NPM mahasiswa atau NIDN dosen terdaftar"
                                required
                            />

                            <x-form-field
                                id="pemilu-email"
                                name="email"
                                type="email"
                                label="Email terdaftar"
                                placeholder="email@itats.ac.id / email terdaftar di DPT"
                                required
                            />

                            <x-button type="submit" variant="primary" class="w-full justify-center">
                                <span>Kirim tautan surat suara</span>
                                <x-icon name="arrow-right" size="16" />
                            </x-button>
                        </form>
                    </div>
                </div>
            @else
                <article class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-border pb-6">
                        <div class="space-y-2 max-w-[68ch]">
                            <x-status-badge
                                :status="$election->status === \App\Models\Election::STATUS_CLOSED ? 'closed' : 'upcoming'"
                                :label="'Sesi pemilu '.strtolower($election->statusLabel())"
                            />
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-text">
                                {{ $election->title }}
                            </h2>
                            @if($election->description)
                                <p class="text-sm sm:text-base text-text-muted leading-relaxed">
                                    {{ $election->description }}
                                </p>
                            @endif
                        </div>

                        <div class="font-mono text-xs text-text-muted space-y-1 sm:text-right shrink-0 tabular-nums">
                            <div>Total suara masuk: <strong class="text-text">{{ $totalVotes }}</strong></div>
                            <div>Total DPT: <strong class="text-text">{{ $totalEligible }}</strong></div>
                        </div>
                    </div>

                    @if($election->status === \App\Models\Election::STATUS_CLOSED && $results->isNotEmpty())
                        <div class="grid sm:grid-cols-2 gap-5">
                            @foreach($results as $row)
                                @php
                                    $pct = $totalVotes > 0 ? round(($row['votes'] / $totalVotes) * 100, 1) : 0;
                                @endphp
                                <div class="rounded-[16px] border border-border bg-surface p-5 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-semibold text-link">
                                            PASLON 0{{ $row['candidate']->candidate_number }}
                                        </span>
                                        <span class="font-mono text-sm font-bold text-text tabular-nums">
                                            {{ $row['votes'] }} suara ({{ $pct }}%)
                                        </span>
                                    </div>
                                    <div class="font-display text-lg font-bold text-text leading-snug">
                                        {{ $row['candidate']->ketua_name }}
                                        @if($row['candidate']->wakil_name)
                                            &amp; {{ $row['candidate']->wakil_name }}
                                        @endif
                                    </div>
                                    <div class="h-2.5 w-full rounded-full bg-bg-soft overflow-hidden border border-border">
                                        <div class="h-full bg-primary rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($election->status === \App\Models\Election::STATUS_CLOSED)
                        <p class="text-sm text-text-muted">
                            Sesi pemilu telah ditutup. Arsip perolehan suara tersedia setelah proses rekapitulasi selesai.
                        </p>
                    @endif
                </article>
            @endif
        </div>
    </section>
@endsection
