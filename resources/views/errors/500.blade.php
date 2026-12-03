@extends('layouts.app')

@section('title', 'Gangguan Server (500) — HMIF ITATS')
@section('meta_description', 'Terjadi kendala sementara pada server portal resmi HMIF ITATS. Silakan coba muat ulang beberapa saat lagi.')

@section('content')
    <section class="py-16 lg:py-24 bg-bg">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <article class="rounded-[20px] border border-border bg-surface-raised shadow-card overflow-hidden">
                <div class="h-10 px-4 border-b border-border bg-surface flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center gap-1.5" aria-hidden="true">
                            <span class="h-2.5 w-2.5 rounded-full bg-primary"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-accent"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-focus-ring"></span>
                        </span>
                        <span class="font-mono text-xs font-medium text-text">500-server-error.blade.php</span>
                    </div>
                    <span class="font-mono text-xs text-danger">HTTP 500</span>
                </div>

                <div class="p-8 sm:p-10 space-y-5">
                    <div class="font-mono text-sm font-semibold text-danger">
                        Status 500
                    </div>

                    <h1
                        class="font-display font-extrabold text-text leading-[1.08] tracking-[-0.025em]"
                        style="font-size: clamp(2rem, 1rem + 3.5vw, 3.25rem);"
                    >
                        Terjadi gangguan sementara pada sistem.
                    </h1>

                    <p class="text-base text-text-muted leading-relaxed max-w-[60ch]">
                        Permintaan Anda belum dapat diproses saat ini. Muat ulang halaman beberapa saat lagi atau kembali ke beranda utama portal HMIF ITATS.
                    </p>

                    <div class="pt-2 flex flex-wrap gap-3">
                        <x-button variant="primary" :href="route('home')">
                            <span>Kembali ke beranda</span>
                            <x-icon name="arrow-right" size="16" />
                        </x-button>

                        <x-button variant="secondary" :href="route('kontak')">
                            <span>Hubungi sekretariat</span>
                        </x-button>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
