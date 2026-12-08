@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($announcement->title, 43).' | HMIF ITATS')
@section('meta_description', \Illuminate\Support\Str::limit((string) $announcement->excerpt, 158))
@section('og_type', 'article')
@if($announcement->attachment_url)
    @section('og_image', $announcement->attachment_url)
@endif

@section('content')
    <article class="bg-bg py-12 sm:py-16">
        <div class="mx-auto max-w-[68ch] px-4 sm:px-6 space-y-6">
            <div>
                <a
                    href="{{ route('pengumuman.index') }}"
                    class="min-h-11 inline-flex items-center gap-1.5 text-sm font-medium text-link hover:underline"
                >
                    <span aria-hidden="true">&larr;</span>
                    <span>Semua pengumuman</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 text-xs text-text-muted">
                <span class="rounded-full border border-accent bg-surface px-3 py-1 font-medium text-text">
                    {{ $announcement->category }}
                </span>
                @if($announcement->period)
                    <span class="rounded-full border border-border bg-bg-soft px-3 py-1 font-mono text-text-muted">
                        {{ $announcement->period->cabinet_name }} &middot; {{ $announcement->period->name }}
                    </span>
                @endif
                @if($announcement->is_pinned)
                    <x-status-badge status="completed" label="Disematkan" />
                @endif
                @if($announcement->published_at)
                    <time datetime="{{ $announcement->published_at->toIso8601String() }}" class="font-mono">
                        Diterbitkan {{ $announcement->published_at->translatedFormat('d F Y, H:i') }} WIB
                    </time>
                @endif
            </div>

            <h1
                class="font-display font-extrabold text-text leading-[1.1] tracking-[-0.025em]"
                style="font-size: clamp(2rem, 1rem + 2.8vw, 3rem);"
            >
                {{ $announcement->title }}
            </h1>

            @if($announcement->attachment_url)
                <figure class="rounded-[20px] border border-border bg-surface-raised p-3 sm:p-4 shadow-card max-w-md">
                    <div class="aspect-[4/5] w-full overflow-hidden rounded-[12px] bg-bg-soft border border-border">
                        @include('partials.responsive-image', [
                            'src' => $announcement->attachment_url,
                            'alt' => "Poster {$announcement->title}",
                            'width' => 720,
                            'height' => 900,
                            'sizes' => '(max-width: 639px) calc(100vw - 48px), 420px',
                            'fetchpriority' => 'high',
                            'imgClass' => 'h-full w-full object-contain',
                        ])
                    </div>
                </figure>
            @endif

            <div class="pt-6 border-t border-border space-y-4 text-base text-text leading-relaxed">
                @foreach(preg_split("/\r\n|\n|\r/", (string) $announcement->content) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>
        </div>
    </article>

    @if(isset($relatedAnnouncements) && $relatedAnnouncements->isNotEmpty())
        <section aria-labelledby="related-announcements-title" class="py-12 lg:py-16 bg-surface border-t border-border">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 space-y-8">
                <x-section-header
                    id="related-announcements-title"
                    title="Pengumuman lainnya"
                    action-label="Semua pengumuman"
                    :action-href="route('pengumuman.index')"
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($relatedAnnouncements as $relatedItem)
                        <x-flyer-card
                            :title="$relatedItem->title"
                            :date="optional($relatedItem->published_at)->translatedFormat('d M Y')"
                            :category="$relatedItem->category"
                            :pinned="$relatedItem->is_pinned"
                            :image="$relatedItem->attachment_url"
                            :alt="$relatedItem->title"
                            :href="route('pengumuman.show', $relatedItem->slug)"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
