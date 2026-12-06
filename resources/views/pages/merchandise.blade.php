@extends('layouts.app')

@section('title', 'Merchandise Resmi — HMIF ITATS')
@section('meta_description', 'Katalog atribut dan merchandise resmi HMIF ITATS Kabinet Asakusa yang dikelola melalui kanal resmi organisasi.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Merchandise Resmi
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Katalog atribut dan merchandise resmi HMIF ITATS. Pemesanan dilakukan melalui formulir Pre-Order dan kanal komunikasi resmi himpunan.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    @php
                        $photoPath = (string) ($item['photo'] ?? '');
                        $photoUrl = str_starts_with($photoPath, 'http') ? $photoPath : asset(ltrim($photoPath, '/'));
                        $rawOrderUrl = (string) ($item['order_url'] ?? '');
                        $isExternalOrder = str_starts_with($rawOrderUrl, 'http');
                        $resolvedOrderUrl = $rawOrderUrl !== ''
                            ? ($isExternalOrder ? $rawOrderUrl : url($rawOrderUrl))
                            : null;
                        $hasPeriod = ! empty($item['period']);
                    @endphp
                    <x-product-card
                        :name="$item['name']"
                        :price-formatted="$item['price'] ?? null"
                        :status="$hasPeriod ? 'open' : 'planned'"
                        :status-label="$item['badge'] ?? ($hasPeriod ? 'Open Pre-Order' : 'Katalog Resmi')"
                        :sizes="$item['sizes'] ?? []"
                        :description="($item['description'] ?? '').($hasPeriod ? ' Periode Pre-Order: '.$item['period'].'.' : '')"
                        :image="$photoPath !== '' ? $photoUrl : null"
                        :alt="$item['name']"
                        :cta-label="$item['cta_label'] ?? 'Pesan lewat kanal resmi'"
                        :cta-href="$resolvedOrderUrl"
                        :external="$isExternalOrder"
                    />
                @endforeach
            </div>

            @php
                $allNotes = collect($items)
                    ->filter(fn ($i) => ! empty($i['notes']) && is_array($i['notes']))
                    ->values();
            @endphp

            @if($allNotes->isNotEmpty())
                <div class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-4">
                    <h2 class="font-display text-xl font-bold text-text">
                        Ketentuan Pemesanan Merchandise
                    </h2>
                    <div class="grid md:grid-cols-2 gap-6 text-sm text-text-muted">
                        @foreach($allNotes as $itemWithNotes)
                            <div class="space-y-2">
                                <h3 class="font-display text-base font-semibold text-text">
                                    {{ $itemWithNotes['name'] }}
                                </h3>
                                <ul class="list-disc pl-5 space-y-1.5 leading-relaxed">
                                    @foreach($itemWithNotes['notes'] as $note)
                                        <li>{{ $note }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(config('merchandise.custom_whatsapp_url'))
                <div class="rounded-[20px] border border-border bg-surface-raised p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <h2 class="font-display text-lg font-bold text-text">Pemesanan Khusus</h2>
                        <p class="text-sm text-text-muted">Hubungi kanal resmi organisasi untuk kebutuhan pemesanan kolektif.</p>
                    </div>
                    <x-button
                        variant="secondary"
                        :href="config('merchandise.custom_whatsapp_url')"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span>Hubungi Danus</span>
                        <x-icon name="arrow-up-right" size="16" />
                    </x-button>
                </div>
            @endif
        </div>
    </section>
@endsection
