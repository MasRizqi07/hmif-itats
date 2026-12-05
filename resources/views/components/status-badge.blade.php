@props([
    'status' => 'upcoming',
    'label' => null,
])

@php
    $normalized = strtolower((string) $status);

    $config = match ($normalized) {
        'completed', 'selesai', 'published' => [
            'dot' => false,
            'icon' => 'check-circle',
            'iconClass' => 'text-band-text',
            'wrapClass' => 'border bg-band border-band text-band-text',
            'text' => $label ?? 'Selesai',
        ],
        'in_progress', 'berjalan', 'active', 'open', 'dibuka', 'sedang berlangsung' => [
            'dot' => true,
            'icon' => null,
            'iconClass' => 'text-link',
            'wrapClass' => 'border-2 bg-surface border-primary text-link',
            'text' => $label ?? 'Berjalan',
        ],
        'planned', 'direncanakan' => [
            'dot' => false,
            'icon' => 'calendar',
            'iconClass' => 'text-link',
            'wrapClass' => 'border bg-surface border-accent text-text',
            'text' => $label ?? 'Direncanakan',
        ],
        'error', 'danger', 'failed', 'gagal' => [
            'dot' => false,
            'icon' => 'alert-circle',
            'iconClass' => 'text-link',
            'wrapClass' => 'border-2 bg-surface border-primary text-link',
            'text' => $label ?? 'Perlu perhatian',
        ],
        default => [
            'dot' => false,
            'icon' => $normalized === 'terakhir' ? 'clock' : 'calendar',
            'iconClass' => 'text-text-muted',
            'wrapClass' => 'border bg-surface border-border-input text-text-muted',
            'text' => $label ?? match ($normalized) {
                'archive', 'arsip' => 'Arsip',
                'closed', 'ditutup' => 'Ditutup',
                'terakhir' => 'Terakhir',
                default => 'Akan datang',
            },
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {$config['wrapClass']}"]) }}>
    @if($config['dot'])
        <span aria-hidden="true" class="h-2 w-2 rounded-full bg-current shrink-0"></span>
    @else
        <x-icon :name="$config['icon']" size="14" class="{{ $config['iconClass'] }}" />
    @endif
    <span>{{ $config['text'] }}</span>
</span>
