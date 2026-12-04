@props([
    'name',
    'position',
    'photoUrl' => null,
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

    $toneClass = match (abs(crc32((string) $name)) % 3) {
        0 => 'bg-bg-soft text-text',
        1 => 'bg-warning-surface text-text',
        default => 'bg-surface-raised text-link',
    };
@endphp

<article {{ $attributes->merge(['class' => 'space-y-3']) }}>
    <div class="aspect-[4/5] w-full overflow-hidden rounded-[20px] border border-border bg-surface-raised">
        @if($hasPhoto)
            <img
                src="{{ $photoUrl }}"
                alt="{{ $name }}"
                width="400"
                height="500"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover"
            >
        @else
            <div
                role="img"
                aria-label="{{ $name }}"
                class="h-full w-full flex flex-col items-center justify-center p-4 {{ $toneClass }}"
            >
                <span aria-hidden="true" class="font-display text-3xl sm:text-4xl font-bold tracking-tight select-none">
                    {{ $initials }}
                </span>
            </div>
        @endif
    </div>

    <div class="space-y-0.5 min-w-0">
        <h3 class="font-display text-sm sm:text-base font-semibold leading-snug text-text break-words">
            {{ $name }}
        </h3>
        <p class="text-xs sm:text-sm text-text-muted break-words">
            {{ $position }}
        </p>
    </div>
</article>
