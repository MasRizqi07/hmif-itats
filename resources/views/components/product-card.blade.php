@props([
    'name',
    'price' => null,
    'priceFormatted' => null,
    'status' => 'open',
    'statusLabel' => null,
    'sizes' => [],
    'description' => null,
    'image' => null,
    'alt' => '',
    'ctaLabel' => 'Detail produk',
    'ctaHref' => null,
    'external' => false,
    'notice' => null,
    'imageFit' => 'cover',
    'imageSizes' => '(max-width: 639px) calc(100vw - 32px), 380px',
])

@php
    $hasImage = is_string($image) && $image !== '';
    $displayPrice = $priceFormatted ?? ($price !== null && $price !== '' ? 'Rp '.number_format((int) $price, 0, ',', '.') : null);
    $sizeList = is_array($sizes) ? array_values(array_filter($sizes)) : [];
    $imgFitClass = $imageFit === 'contain' ? 'h-full w-full object-contain' : 'h-full w-full object-cover';
@endphp

<article {{ $attributes->merge(['class' => 'rounded-[20px] border border-border bg-surface-raised shadow-card overflow-hidden flex flex-col justify-between']) }}>
    <div>
        <div class="aspect-[4/3] w-full overflow-hidden bg-bg-soft border-b border-border">
            @if($hasImage)
                @include('partials.responsive-image', [
                    'src' => $image,
                    'alt' => $alt !== '' ? $alt : $name,
                    'width' => 720,
                    'height' => 540,
                    'sizes' => $imageSizes,
                    'imgClass' => $imgFitClass,
                ])
            @else
                <div class="h-full w-full bg-band text-band-text p-6 flex flex-col justify-between">
                    <span class="font-mono text-xs uppercase tracking-wider text-on-band">Koleksi HMIF</span>
                    <div class="space-y-2">
                        <div class="h-1 w-12 rounded-full bg-accent"></div>
                        <div class="font-display text-xl font-bold text-band-text">{{ $name }}</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="p-5 sm:p-6 space-y-3">
            <div class="flex items-start justify-between gap-2 flex-wrap">
                <x-status-badge :status="$status" :label="$statusLabel" />
            </div>

            <div class="space-y-1">
                <h3 class="font-display text-lg sm:text-xl font-bold text-text leading-snug">
                    {{ $name }}
                </h3>

                @if($displayPrice)
                    <div class="font-display text-xl font-extrabold text-link tracking-[-0.02em]">
                        {{ $displayPrice }}
                    </div>
                @endif
            </div>

            @if($description)
                <p class="text-sm text-text-muted leading-relaxed">
                    {{ $description }}
                </p>
            @endif

            @if($sizeList !== [])
                <div class="flex flex-wrap items-center gap-1.5 pt-0.5" aria-label="Ukuran tersedia">
                    @foreach($sizeList as $sizeOption)
                        <span class="rounded-md border border-border bg-bg-soft px-2 py-0.5 font-mono text-xs font-medium text-text">
                            {{ $sizeOption }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if($ctaHref)
        <div class="px-5 pb-5 sm:px-6 sm:pb-6 pt-1">
            <x-button
                variant="primary"
                :href="$ctaHref"
                class="w-full justify-center"
                :target="$external ? '_blank' : null"
                :rel="$external ? 'noopener noreferrer' : null"
            >
                <span>{{ $ctaLabel }}</span>
                <x-icon :name="$external ? 'arrow-up-right' : 'arrow-right'" size="16" />
            </x-button>
        </div>
    @elseif($notice)
        <div class="px-5 pb-5 sm:px-6 sm:pb-6 pt-1">
            <div class="rounded-[12px] border border-border bg-bg-soft px-4 py-3 text-sm font-medium text-text-muted text-center">
                {{ $notice }}
            </div>
        </div>
    @endif
</article>
