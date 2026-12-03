@extends('layouts.app')

@section('title', 'Surat Suara — '.\Illuminate\Support\Str::limit($election->title, 44))
@section('meta_description', 'Bilik suara digital rahasia berverifikasi token sekali pakai HMIF ITATS.')

@section('content')
    <section class="py-12 lg:py-16 bg-bg">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-border">
                    <div class="space-y-1.5">
                        <x-status-badge status="completed" label="Token terverifikasi · satu kali pakai" />
                        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-text">
                            {{ $election->title }}
                        </h1>
                    </div>

                    <div class="font-mono text-xs text-text-muted">
                        Pemilih: {{ $voter->voter_name }} ({{ $voter->identifier_masked }})
                    </div>
                </div>

                <form method="POST" action="{{ route('pemilu.cast', ['token' => $rawToken]) }}" class="space-y-6">
                    @csrf

                    <p class="text-sm sm:text-base text-text-muted leading-relaxed">
                        Pilih satu kandidat di bawah ini. Setelah dikirim, pilihan Anda disimpan secara anonim terpisah dari identitas pemilih dan tidak dapat diubah.
                    </p>

                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach($election->candidates as $candidate)
                            <label class="cursor-pointer rounded-[20px] border-2 border-border-input bg-surface p-5 hover:border-link has-[:checked]:border-link has-[:checked]:bg-bg-soft transition-colors block space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <span class="font-mono text-base font-extrabold text-band-text bg-band h-10 w-10 rounded-[12px] inline-flex items-center justify-center shrink-0">
                                            0{{ $candidate->candidate_number }}
                                        </span>
                                        <div>
                                            <div class="font-display font-bold text-text">
                                                {{ $candidate->ketua_name }}
                                            </div>
                                            @if($candidate->wakil_name)
                                                <div class="text-xs text-text-muted">&amp; {{ $candidate->wakil_name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <input
                                        type="radio"
                                        name="candidate_id"
                                        value="{{ $candidate->id }}"
                                        required
                                        class="mt-1 h-5 w-5 accent-primary"
                                    >
                                </div>

                                @if($candidate->tagline)
                                    <p class="font-editorial text-sm text-link">
                                        &ldquo;{{ $candidate->tagline }}&rdquo;
                                    </p>
                                @endif

                                <div class="text-xs text-text-muted whitespace-pre-line leading-relaxed">
                                    {{ $candidate->vision_mission }}
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <x-button type="submit" variant="primary" class="w-full justify-center">
                        <span>Kirim suara sah saya</span>
                        <x-icon name="arrow-right" size="16" />
                    </x-button>
                </form>
            </div>
        </div>
    </section>
@endsection
