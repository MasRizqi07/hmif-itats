@props([
    'title',
    'date' => null,
    'category' => null,
    'excerpt' => null,
    'image' => null,
    'alt' => '',
    'href' => null,
    'pinned' => false,
    'ctaLabel' => 'Baca selengkapnya',
    'sizes' => '(max-width: 639px) 120px, 160px',
    'headingTag' => 'h3',
])

@php
    $hasImage = is_string($image) && $image !== '';
    $resolvedHeadingTag = in_array($headingTag, ['h2', 'h3', 'h4'], true) ? $headingTag : 'h3';
@endphp

<article {{ $attributes->merge(['class' => 'group relative rounded-[20px] border border-border bg-surface-raised p-4 sm:p-5 shadow-card grid grid-cols-1 sm:grid-cols-12 gap-4 sm:gap-6 items-start hover:border-border-input focus-within:border-accent transition-colors']) }}>
    <div class="sm:col-span-3 md:col-span-2 aspect-[4/5] w-28 sm:w-full overflow-hidden rounded-[12px] border border-border bg-bg-soft shrink-0">
        @if($hasImage)
            @include('partials.responsive-image', [
                'src' => $image,
                'alt' => $alt !== '' ? $alt : "Thumbnail {$title}",
                'width' => 480,
                'height' => 600,
                'sizes' => $sizes,
                'imgClass' => 'h-full w-full object-cover',
            ])
        @else
            <div class="h-full w-full bg-band text-band-text p-3 flex flex-col justify-between">
                <span class="font-mono text-[10px] uppercase tracking-wider text-on-band truncate">
                    {{ $category ?: 'Info' }}
                </span>
                <div class="h-1 w-7 rounded-full bg-accent"></div>
            </div>
        @endif
    </div>

    <div class="sm:col-span-9 md:col-span-10 space-y-2.5 min-w-0">
        <div class="flex flex-wrap items-center gap-2">
            @if($pinned)
                <x-status-badge status="completed" label="Tersemat" />
            @endif
            @if($category)
                <span class="inline-flex items-center rounded-full border border-accent bg-surface px-2.5 py-0.5 text-xs font-medium text-text">
                    {{ $category }}
                </span>
            @endif
            @if($date)
                <span class="font-mono text-xs text-text-muted">
                    {{ $date }}
                </span>
            @endif
        </div>

        <{{ $resolvedHeadingTag }} class="font-display text-lg sm:text-xl font-bold text-text leading-snug">
            @if($href)
                <a href="{{ $href }}" class="hover:text-link hover:underline focus:outline-none">
                    {{ $title }}
                </a>
            @else
                {{ $title }}
            @endif
        </{{ $resolvedHeadingTag }}>

        @if($excerpt)
            <p class="text-sm text-text-muted leading-relaxed line-clamp-2 max-w-[68ch]">
                {{ $excerpt }}
            </p>
        @endif

        @if($href)
            <div class="pt-0.5">
                <a
                    href="{{ $href }}"
                    class="min-h-11 inline-flex items-center gap-1.5 text-sm font-semibold text-link hover:underline"
                >
                    <span>{{ $ctaLabel }}</span>
                    <x-icon name="arrow-right" size="16" />
                </a>
            </div>
        @endif
    </div>
</article>
