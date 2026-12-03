@extends('layouts.app')

@section('title', 'Bukti Suara Tercatat — HMIF ITATS')
@section('meta_description', 'Tanda terima anonim pencatatan surat suara E-Voting HMIF ITATS.')

@section('content')
    <section class="py-16 bg-bg">
        <div class="mx-auto max-w-xl px-4 sm:px-6">
            <div class="rounded-[20px] border border-success bg-surface-raised p-8 text-center shadow-card space-y-5">
                <div class="mx-auto h-12 w-12 rounded-full bg-success-surface text-success inline-flex items-center justify-center border border-success">
                    <x-icon name="check-circle" size="24" />
                </div>

                <div class="space-y-2">
                    <h1 class="font-display text-2xl font-extrabold text-text">
                        Suara Anda telah tercatat
                    </h1>
                    <p class="text-sm text-text-muted leading-relaxed">
                        Terima kasih telah berpartisipasi dalam <strong class="text-text">{{ $electionTitle }}</strong>. Identitas pemilih dipisahkan dari surat suara Anda untuk menjaga kerahasiaan pilihan.
                    </p>
                </div>

                <div class="rounded-[12px] border border-border bg-surface p-4 text-left space-y-1">
                    <div class="font-mono text-xs text-text-muted">Kode tanda terima anonim (SHA-256)</div>
                    <div class="font-mono text-xs break-all text-text font-semibold">{{ $receipt }}</div>
                </div>

                <div class="pt-1">
                    <x-button variant="primary" :href="route('home')">
                        <span>Kembali ke beranda</span>
                        <x-icon name="arrow-right" size="16" />
                    </x-button>
                </div>
            </div>
        </div>
    </section>
@endsection
