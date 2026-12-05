@props([
    'value',
    'label',
    'periodLabel' => null,
    'tone' => 'pink',
])

@php
    $valueClass = match ($tone) {
        'neutral' => 'text-text',
        default => 'text-link',
    };
@endphp

<article {{ $attributes->merge(['class' => 'rounded-[20px] border border-border bg-surface-raised p-5 sm:p-6 shadow-card space-y-1.5']) }}>
    <div
        class="font-display font-extrabold leading-none tracking-[-0.03em] {{ $valueClass }}"
        style="font-size: clamp(2rem, 1.35rem + 2.4vw, 2.85rem);"
    >
        {{ $value }}
    </div>

    <div class="text-sm sm:text-base font-medium text-text leading-snug pt-0.5">
        {{ $label }}
    </div>

    @if($periodLabel)
        <div class="font-mono text-xs text-text-muted pt-0.5">
            {{ $periodLabel }}
        </div>
    @endif
</article>
