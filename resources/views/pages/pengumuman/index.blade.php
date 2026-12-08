@extends('layouts.app')

@section('title', 'Pengumuman Resmi | HMIF ITATS')
@section('meta_description', 'Papan informasi resmi, jadwal organisasi, keputusan kabinet, dan pengumuman terbaru dari HMIF ITATS.')

@section('content')
    <section class="bg-band text-band-text border-b border-border-on-band">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-4">
            <h1
                class="font-display font-extrabold text-band-text leading-[1.05] tracking-[-0.025em]"
                style="font-size: clamp(2.25rem, 1rem + 4vw, 3.75rem);"
            >
                Pengumuman Resmi
            </h1>

            <p class="text-base text-band-muted leading-relaxed max-w-[68ch]">
                Informasi resmi terkait kepengurusan, agenda himpunan, rekrutmen panitia, dan arsip pemberitahuan HMIF ITATS.
            </p>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-bg">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-8">
            @if($categories->isNotEmpty())
                <nav aria-label="Filter kategori pengumuman" class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('pengumuman.index') }}"
                        @if(! $category) aria-current="page" @endif
                        class="min-h-11 inline-flex items-center rounded-full px-4 py-2 text-sm font-medium border transition-colors {{ ! $category ? 'bg-band text-band-text border-band font-semibold' : 'bg-surface text-text border-border-input hover:bg-bg-soft' }}"
                    >
                        Semua
                    </a>
                    @foreach($categories as $cat)
                        <a
                            href="{{ route('pengumuman.index', ['kategori' => $cat]) }}"
                            @if($category === $cat) aria-current="page" @endif
                            class="min-h-11 inline-flex items-center rounded-full px-4 py-2 text-sm font-medium border transition-colors {{ $category === $cat ? 'bg-band text-band-text border-band font-semibold' : 'bg-surface text-text border-border-input hover:bg-bg-soft' }}"
                        >
                            {{ $cat }}
                        </a>
                    @endforeach
                </nav>
            @endif

            @if($announcements->isNotEmpty())
                <div class="space-y-4">
                    @foreach($announcements as $item)
                        <x-announcement-row
                            :title="$item->title"
                            :date="optional($item->published_at)->translatedFormat('d F Y')"
                            :category="$item->category"
                            :excerpt="$item->excerpt"
                            :image="$item->attachment_url"
                            :alt="$item->title"
                            :pinned="$item->is_pinned"
                            :href="route('pengumuman.show', $item->slug)"
                            heading-tag="h2"
                        />
                    @endforeach
                </div>

                @if($announcements->hasPages())
                    <div class="pt-4">
                        {{ $announcements->links() }}
                    </div>
                @endif
            @elseif($category)
                <x-empty-state
                    message="Belum ada pengumuman dalam kategori ini."
                    action-label="Tampilkan semua pengumuman"
                    :action-href="route('pengumuman.index')"
                />
            @else
                <x-empty-state
                    message="Belum ada pengumuman resmi yang dipublikasikan. Lihat rencana program kerja Kabinet Asakusa atau hubungi sekretariat HMIF ITATS."
                    action-label="Lihat program kerja"
                    :action-href="route('proker.index')"
                />
            @endif
        </div>
    </section>
@endsection
