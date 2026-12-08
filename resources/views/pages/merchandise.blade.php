@extends('layouts.app')

@section('title', 'Merchandise Resmi | HMIF ITATS')
@section('meta_description', 'Katalog atribut dan merchandise resmi HMIF ITATS Kabinet Asakusa beserta status pre-order, ketentuan pemesanan, dan panduan ukuran.')

@php
    $instagramUrl = trim((string) ($orgSettings['instagram_url'] ?? '')) ?: 'https://www.instagram.com/hmif_itats/';
@endphp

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
                Katalog atribut dan merchandise resmi HMIF ITATS. Pemesanan dilakukan melalui tautan resmi yang dibuka sesuai jadwal pre-order.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="{{ count($items) === 2 ? 'grid grid-cols-1 md:grid-cols-2 gap-6' : 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6' }}">
                @foreach($items as $item)
                    @php
                        $photoPath = (string) ($item['photo'] ?? '');
                        $photoUrl = str_starts_with($photoPath, 'http') ? $photoPath : asset(ltrim($photoPath, '/'));
                        $displayPrice = trim(($item['price'] ?? '').(! empty($item['price_unit']) ? ' '.$item['price_unit'] : ''));
                        $hasPeriod = ! empty($item['period']);
                        $descriptionParts = array_filter([
                            $item['description'] ?? null,
                            $hasPeriod ? 'Periode Pre-Order: '.$item['period'].'.' : null,
                            $item['mandatory_note'] ?? null,
                        ]);
                    @endphp
                    <x-product-card
                        :name="$item['name']"
                        :category="$item['category'] ?? null"
                        :audience="$item['audience'] ?? null"
                        :price-formatted="$displayPrice !== '' ? $displayPrice : null"
                        :status="$item['status_key']"
                        :status-label="$item['status_label']"
                        :sizes="$item['sizes'] ?? []"
                        :description="implode(' ', $descriptionParts)"
                        :image="$photoPath !== '' ? $photoUrl : null"
                        :alt="$item['name']"
                        :cta-label="! empty($item['cta_label']) ? $item['cta_label'] : 'Pesan lewat kanal resmi'"
                        :cta-href="$item['resolved_order_url']"
                        :external="$item['is_external_order']"
                        :notice="$item['resolved_notice']"
                        image-fit="contain"
                    />
                @endforeach
            </div>

            @foreach($items as $item)
                @if(! empty($item['size_chart']['rows']))
                    <section aria-labelledby="size-chart-{{ $item['slug'] ?? $loop->index }}" class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-4">
                        <div class="space-y-1">
                            <h2 id="size-chart-{{ $item['slug'] ?? $loop->index }}" class="font-display text-xl font-bold text-text">
                                Panduan Ukuran: {{ $item['name'] }}
                            </h2>
                            <p class="text-sm font-medium text-link">
                                {{ $item['size_chart']['note'] ?? 'Periksa tabel ukuran sebelum memesan.' }}
                            </p>
                        </div>

                        <div class="overflow-x-auto rounded-[12px] border border-border bg-surface">
                            <table class="w-full text-left text-sm border-collapse">
                                <caption class="sr-only">
                                    {{ $item['size_chart']['caption'] ?? ('Panduan ukuran '.$item['name']) }}
                                </caption>
                                <thead>
                                    <tr class="border-b border-border bg-bg-soft text-text">
                                        <th scope="col" class="px-4 py-3 font-semibold">Ukuran</th>
                                        @foreach($item['size_chart']['sizes'] as $sizeCol)
                                            <th scope="col" class="px-4 py-3 font-mono font-semibold text-center">{{ $sizeCol }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border text-text-muted tabular-nums">
                                    @foreach($item['size_chart']['rows'] as $row)
                                        <tr>
                                            <th scope="row" class="px-4 py-3 font-medium text-text whitespace-nowrap">{{ $row['label'] }}</th>
                                            @foreach($row['values'] as $val)
                                                <td class="px-4 py-3 font-mono text-center">{{ $val }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif
            @endforeach

            @php
                $allNotes = collect($items)
                    ->filter(fn ($i) => ! empty($i['notes']) && is_array($i['notes']))
                    ->values();
            @endphp

            @if($allNotes->isNotEmpty())
                <section aria-labelledby="merch-notes-title" class="rounded-[20px] border border-border bg-surface-raised p-6 sm:p-8 shadow-card space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h2 id="merch-notes-title" class="font-display text-xl font-bold text-text">
                            Ketentuan Pemesanan &amp; Kanal Pertanyaan
                        </h2>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('kontak') }}" class="min-h-11 inline-flex items-center gap-1.5 rounded-full border border-border-input bg-surface px-4 py-2 text-xs font-semibold text-text hover:bg-bg-soft transition-colors">
                                <span>Kontak resmi</span>
                                <x-icon name="arrow-right" size="14" />
                            </a>
                            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="min-h-11 inline-flex items-center gap-1.5 rounded-full border border-border-input bg-surface px-4 py-2 text-xs font-semibold text-link hover:bg-bg-soft transition-colors">
                                <span>@hmif_itats</span>
                                <x-icon name="arrow-up-right" size="14" />
                            </a>
                        </div>
                    </div>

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
                </section>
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
