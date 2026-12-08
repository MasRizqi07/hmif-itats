<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HMIF ITATS | Himpunan Mahasiswa Teknik Informatika ITATS')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Himpunan Mahasiswa Teknik Informatika (HMIF) Institut Teknologi Adhi Tama Surabaya: program kerja, kegiatan, pengumuman, dan layanan digital mahasiswa.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="HMIF ITATS">
    <meta property="og:title" content="@yield('title', 'HMIF ITATS | Himpunan Mahasiswa Teknik Informatika')">
    <meta property="og:description" content="@yield('meta_description', 'Portal resmi Himpunan Mahasiswa Teknik Informatika Institut Teknologi Adhi Tama Surabaya.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('image/og-hmif-itats.jpg'))">
    <meta property="og:image:width" content="@yield('og_image_width', '1200')">
    <meta property="og:image:height" content="@yield('og_image_height', '630')">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('image/favicon.png') }}">

    {{-- Synchronous theme attribute initialization before stylesheets to prevent light/dark flash --}}
    <script>
        (function () {
            try {
                var stored = window.localStorage.getItem('theme');
                var theme = stored === 'light' || stored === 'dark'
                    ? stored
                    : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    @php
        $manifestPath = public_path('build/manifest.json');
        $displayFontUrl = null;
        if (is_file($manifestPath)) {
            $manifest = json_decode((string) file_get_contents($manifestPath), true) ?: [];
            foreach ($manifest as $key => $entry) {
                if (str_contains((string) $key, 'bricolage-grotesque-latin-wght-normal') && ! empty($entry['file'])) {
                    $displayFontUrl = asset('build/'.$entry['file']);
                    break;
                }
            }
        }
    @endphp
    @stack('head_preload')
    @if($displayFontUrl)
        <link rel="preload" href="{{ $displayFontUrl }}" as="font" type="font/woff2" crossorigin>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('structured_data')
</head>
<body class="min-h-screen flex flex-col bg-bg text-text selection:bg-primary selection:text-on-primary">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-band focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-band-text"
    >
        Loncat ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.logout-modal')
</body>
</html>
