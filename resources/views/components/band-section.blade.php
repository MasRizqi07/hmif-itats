@props([
    'id' => null,
    'title' => null,
    'eyebrow' => null,
    'subtitle' => null,
    'actionLabel' => null,
    'actionHref' => null,
    'external' => false,
    'bordered' => true,
])

<section
    @if($id) aria-labelledby="{{ $id }}" @endif
    {{ $attributes->merge(['class' => 'bg-band text-band-text '.($bordered ? 'border-y border-border-on-band' : '')]) }}
>
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-6">
        @if($eyebrow || $title || $subtitle || ($actionLabel && $actionHref))
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-3 max-w-[68ch]">
                    @if($eyebrow)
                        <p class="font-editorial text-lg sm:text-xl text-on-band leading-snug">
                            {{ $eyebrow }}
                        </p>
                    @endif

                    @if($title)
                        <h2
                            @if($id) id="{{ $id }}" @endif
                            class="font-display font-bold text-band-text leading-[1.15] tracking-[-0.02em]"
                            style="font-size: clamp(1.75rem, 1.1rem + 2.6vw, 2.75rem);"
                        >
                            {{ $title }}
                        </h2>
                    @endif

                    @if($subtitle)
                        <p class="text-sm sm:text-base text-band-muted leading-relaxed">
                            {{ $subtitle }}
                        </p>
                    @endif
                </div>

                @if($actionLabel && $actionHref)
                    <div class="shrink-0">
                        <x-button
                            variant="primary"
                            :href="$actionHref"
                            :target="$external ? '_blank' : null"
                            :rel="$external ? 'noopener noreferrer' : null"
                        >
                            <span>{{ $actionLabel }}</span>
                            <x-icon :name="$external ? 'arrow-up-right' : 'arrow-right'" size="16" />
                        </x-button>
                    </div>
                @endif
            </div>
        @endif

        @if(! $slot->isEmpty())
            <div>
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
