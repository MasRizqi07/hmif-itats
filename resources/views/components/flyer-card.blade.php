@props([
    'title',
    'date' => null,
    'category' => null,
    'image' => null,
    'alt' => '',
    'href' => null,
    'pinned' => false,
    'sizes' => '(max-width: 639px) calc(100vw - 32px), (max-width: 1023px) 45vw, 280px',
])

@php
    $hasImage = is_string($image) && $image !== '';
@endphp

<article {{ $attributes->merge(['class' => 'group relative rounded-[20px] border border-border bg-surface-raised shadow-card overflow-hidden flex flex-col transition-[border-color,transform] duration-200 hover:border-border-input focus-within:border-accent hover:-translate-y-0.5 motion-reduce:transform-none']) }}>
    <div class="aspect-[4/5] w-full overflow-hidden bg-bg-soft border-b border-border">
        @if($hasImage)
            @include('partials.responsive-image', [
                'src' => $image,
                'alt' => $alt !== '' ? $alt : "Flyer {$title}",
                'width' => 480,
                'height' => 600,
                'sizes' => $sizes,
                'imgClass' => 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02] motion-reduce:transform-none',
            ])
        @else
            <div class="h-full w-full bg-band text-band-text p-5 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-on-band">
                        {{ $category ?: 'Pengumuman' }}
                    </span>
                    <x-icon name="mail" size="16" class="text-band-muted" />
                </div>
                <div class="space-y-1.5">
                    <div class="h-1 w-10 rounded-full bg-accent"></div>
                    <p class="font-display text-base font-bold text-band-text line-clamp-3 leading-snug">
                        {{ $title }}
                    </p>
                </div>
            </div>
        @endif
    </div>

    <div class="p-4 sm:p-5 space-y-2 flex-1 flex flex-col justify-between">
        <div class="space-y-1.5">
            @if($category || $pinned)
                <div class="flex flex-wrap items-center gap-1.5">
                    @if($pinned)
                        <x-status-badge status="completed" label="Tersemat" />
                    @endif
                    @if($category)
                        <span class="inline-flex items-center rounded-full border border-accent bg-surface px-2.5 py-0.5 text-xs font-medium text-text">
                            {{ $category }}
                        </span>
                    @endif
                </div>
            @endif

            <h3 class="font-display text-base font-bold text-text leading-snug line-clamp-2">
                @if($href)
                    <a href="{{ $href }}" class="after:absolute after:inset-0 hover:text-link focus:outline-none">
                        {{ $title }}
                    </a>
                @else
                    {{ $title }}
                @endif
            </h3>
        </div>

        @if($date)
            <p class="font-mono text-xs text-text-muted pt-1">
                {{ $date }}
            </p>
        @endif
    </div>
</article>
