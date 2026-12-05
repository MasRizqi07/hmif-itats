@props([
    'name',
    'position',
    'photoUrl' => null,
    'alt' => null,
    'href' => null,
    'sizes' => '(max-width: 639px) calc(50vw - 24px), 260px',
])

@php
    $hasPhoto = is_string($photoUrl)
        && $photoUrl !== ''
        && ! str_ends_with($photoUrl, 'default-avatar.svg');

    $cleanName = trim(preg_replace('/\b(?:Dr|Prof|Ir|H|Hj)\.|,.*$/u', '', (string) $name) ?? (string) $name);
    $words = array_values(array_filter(preg_split('/\s+/u', preg_replace('/[^\p{L}\p{N}\s]/u', '', $cleanName) ?? '') ?: []));

    if ($words === []) {
        $initials = 'HM';
    } elseif (count($words) === 1) {
        $initials = mb_strtoupper(mb_substr($words[0], 0, 2));
    } else {
        $first = mb_substr($words[0], 0, 1);
        $last = mb_substr($words[count($words) - 1], 0, 1);
        $initials = mb_strtoupper($first.$last);
    }

    $monogramTone = match (abs(crc32((string) $name)) % 2) {
        0 => 'bg-bg-soft text-text',
        default => 'bg-surface-raised text-link',
    };
@endphp

<article {{ $attributes->merge(['class' => 'group relative aspect-[4/5] w-full overflow-hidden rounded-[20px] border border-border bg-surface-raised shadow-card transition-[border-color,transform] duration-200 hover:border-accent focus-within:border-accent hover:-translate-y-0.5 motion-reduce:transform-none']) }}>
    @if($hasPhoto)
        @include('partials.responsive-image', [
            'src' => $photoUrl,
            'alt' => $alt ?? "Potret {$name} — {$position}",
            'width' => 480,
            'height' => 600,
            'sizes' => $sizes,
            'imgClass' => 'h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.02] motion-reduce:transform-none',
        ])

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-band via-band/80 to-transparent"
        ></div>

        <div class="absolute inset-x-0 bottom-0 p-3.5 sm:p-4 space-y-0.5 min-w-0">
            <h3 class="font-display text-sm sm:text-base font-bold leading-snug text-band-text break-words">
                @if($href)
                    <a href="{{ $href }}" class="focus:outline-none after:absolute after:inset-0 hover:underline">
                        {{ $name }}
                    </a>
                @else
                    {{ $name }}
                @endif
            </h3>
            <p class="text-xs sm:text-sm text-band-muted leading-snug break-words">
                {{ $position }}
            </p>
        </div>
    @else
        <div class="h-full w-full flex flex-col">
            <div
                role="img"
                aria-label="Monogram {{ $name }}"
                class="flex-1 flex items-center justify-center p-4 {{ $monogramTone }}"
            >
                <span aria-hidden="true" class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight select-none">
                    {{ $initials }}
                </span>
            </div>

            <div class="shrink-0 bg-band border-t border-border-on-band px-3.5 py-3 sm:px-4 space-y-0.5 min-w-0">
                <h3 class="font-display text-sm sm:text-base font-bold leading-snug text-band-text break-words">
                    @if($href)
                        <a href="{{ $href }}" class="focus:outline-none after:absolute after:inset-0 hover:underline">
                            {{ $name }}
                        </a>
                    @else
                        {{ $name }}
                    @endif
                </h3>
                <p class="text-xs sm:text-sm text-band-muted leading-snug break-words">
                    {{ $position }}
                </p>
            </div>
        </div>
    @endif
</article>
