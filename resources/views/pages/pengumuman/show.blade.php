@extends('layouts.app')

@section('title', \Illuminate\Support\Str::limit($announcement->title, 43).' — HMIF ITATS')
@section('meta_description', \Illuminate\Support\Str::limit((string) $announcement->excerpt, 158))
@section('og_type', 'article')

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
                <span class="rounded-full border border-border bg-surface px-3 py-1 font-medium text-text">
                    {{ $announcement->category }}
                </span>
                @if($announcement->is_pinned)
                    <x-status-badge status="in_progress" label="Disematkan" />
                @endif
                <time datetime="{{ optional($announcement->published_at)->toIso8601String() }}" class="font-mono">
                    Diterbitkan {{ optional($announcement->published_at)->translatedFormat('d F Y, H:i') }} WIB
                </time>
            </div>

            <h1
                class="font-display font-extrabold text-text leading-[1.1] tracking-[-0.025em]"
                style="font-size: clamp(2rem, 1rem + 2.8vw, 3rem);"
            >
                {{ $announcement->title }}
            </h1>

            <div class="pt-6 border-t border-border space-y-4 text-base text-text leading-relaxed">
                @foreach(preg_split("/\r\n|\n|\r/", (string) $announcement->content) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>
        </div>
    </article>
@endsection
