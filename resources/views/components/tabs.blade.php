@props([
    'items' => [],
    'label' => 'Pilih tab',
    'tone' => 'surface',
    'interactive' => false,
])

@php
    $isBandTone = $tone === 'band';
    $activeTabClasses = 'bg-primary text-on-primary border-primary font-semibold';
    $inactiveTabClasses = $isBandTone
        ? 'bg-transparent text-band-text border-border-on-band hover:border-on-band hover:text-on-band font-medium'
        : 'bg-surface text-text border-border-input hover:bg-bg-soft font-medium';
@endphp

<div
    role="tablist"
    aria-label="{{ $label }}"
    @if($interactive)
        data-tabs
        data-active-class="{{ $activeTabClasses }}"
        data-inactive-class="{{ $inactiveTabClasses }}"
    @endif
    {{ $attributes->merge(['class' => 'flex flex-wrap gap-2.5']) }}
>
    @foreach($items as $index => $item)
        @php
            $isActive = (bool) ($item['active'] ?? false);
            $href = $item['href'] ?? null;
            $panelId = $item['panelId'] ?? null;
            $tabId = $item['id'] ?? ($panelId ? 'tab-'.$panelId : null);
            $badge = $item['badge'] ?? null;
            $tabClasses = $isActive ? $activeTabClasses : $inactiveTabClasses;
        @endphp

        @if($href && ! $interactive)
            <a
                role="tab"
                aria-selected="{{ $isActive ? 'true' : 'false' }}"
                @if($isActive) aria-current="page" @endif
                href="{{ $href }}"
                class="min-h-11 inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm border transition-colors whitespace-nowrap {{ $tabClasses }}"
            >
                <span>{{ $item['label'] }}</span>
                @if($badge)
                    <span class="font-mono text-xs">{{ $badge }}</span>
                @endif
            </a>
        @else
            <button
                type="button"
                role="tab"
                @if($tabId) id="{{ $tabId }}" @endif
                data-tab-trigger
                aria-selected="{{ $isActive ? 'true' : 'false' }}"
                tabindex="{{ $isActive ? '0' : '-1' }}"
                @if($panelId) aria-controls="{{ $panelId }}" data-tab-target="{{ $panelId }}" @endif
                class="min-h-11 inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm border transition-colors whitespace-nowrap {{ $tabClasses }}"
            >
                <span>{{ $item['label'] }}</span>
                @if($badge)
                    <span class="font-mono text-xs">{{ $badge }}</span>
                @endif
            </button>
        @endif
    @endforeach
</div>
