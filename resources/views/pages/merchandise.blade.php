@extends('layouts.app')

@section('title', 'Merchandise Resmi — HMIF ITATS')
@section('meta_description', 'Katalog atribut dan merchandise resmi HMIF ITATS Kabinet Asakusa yang dikelola oleh Divisi Danus.')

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
                Katalog atribut dan merchandise resmi HMIF ITATS. Pemesanan diteruskan langsung melalui kanal resmi Divisi Dana Usaha dan Minat Bakat.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    @php
                        $photoPath = (string) ($item['photo'] ?? '');
                        $photoUrl = str_starts_with($photoPath, 'http') ? $photoPath : asset(ltrim($photoPath, '/'));
                        $orderUrl = (string) ($item['order_url'] ?? '');
                        $isExternalOrder = str_starts_with($orderUrl, 'http');
                    @endphp
                    <article class="rounded-[20px] border border-border bg-surface-raised shadow-card overflow-hidden flex flex-col justify-between">
                        <div>
                            @if($photoPath !== '')
                                <div class="aspect-[4/3] w-full overflow-hidden bg-bg-soft border-b border-border">
                                    <img
                                        src="{{ $photoUrl }}"
                                        alt="{{ $item['name'] }}"
                                        width="720"
                                        height="540"
                                        loading="lazy"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                            @endif

                            <div class="p-6 space-y-2.5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <h2 class="font-display text-lg font-bold text-text">
                                        {{ $item['name'] }}
                                    </h2>
                                    @if(! empty($item['price']))
                                        <span class="font-mono text-sm font-semibold text-link">
                                            {{ $item['price'] }}
                                        </span>
                                    @endif
                                </div>

                                @if(! empty($item['description']))
                                    <p class="text-sm text-text-muted leading-relaxed">
                                        {{ $item['description'] }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if($orderUrl !== '')
                            <div class="px-6 pb-6 pt-2">
                                <x-button
                                    variant="primary"
                                    :href="$orderUrl"
                                    :target="$isExternalOrder ? '_blank' : null"
                                    :rel="$isExternalOrder ? 'noopener noreferrer' : null"
                                    class="w-full justify-center"
                                >
                                    <span>Pesan lewat kanal resmi</span>
                                    <x-icon :name="$isExternalOrder ? 'arrow-up-right' : 'arrow-right'" size="16" />
                                </x-button>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
