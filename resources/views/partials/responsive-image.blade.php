@php
    $srcValue = (string) ($src ?? '');
    $loadingAttr = ($fetchpriority ?? null) === 'high' ? 'eager' : ($loading ?? 'lazy');

    $webpSrcset = null;
    $jpgSrcset = null;
    $fallbackSrc = $srcValue;

    if ($srcValue !== '') {
        $parsedPath = parse_url($srcValue, PHP_URL_PATH) ?: $srcValue;
        $stem = pathinfo(basename($parsedPath), PATHINFO_FILENAME);

        if ($stem !== '' && (str_contains($parsedPath, '/image/') || str_starts_with($srcValue, 'image/'))) {
            $webpCandidates = [];
            foreach ([480, 720, 960, 1400] as $candidateWidth) {
                $relWebp = "image/{$stem}-{$candidateWidth}w.webp";
                if (is_file(public_path($relWebp))) {
                    $webpCandidates[] = asset($relWebp)." {$candidateWidth}w";
                }
            }
            if ($webpCandidates !== []) {
                $webpSrcset = implode(', ', $webpCandidates);
            }

            $jpgCandidates = [];
            foreach ([480, 960] as $candidateWidth) {
                $relJpg = "image/{$stem}-{$candidateWidth}w.jpg";
                if (is_file(public_path($relJpg))) {
                    $jpgCandidates[] = asset($relJpg)." {$candidateWidth}w";
                }
            }
            if (is_file(public_path("image/{$stem}.jpg"))) {
                $jpgCandidates[] = asset("image/{$stem}.jpg").' 1400w';
            }
            if ($jpgCandidates !== []) {
                $jpgSrcset = implode(', ', $jpgCandidates);
            }

            if (is_file(public_path("image/{$stem}-960w.jpg"))) {
                $fallbackSrc = asset("image/{$stem}-960w.jpg");
            }
        }
    }
@endphp

@if($fallbackSrc !== '')
    <picture class="{{ $pictureClass ?? 'block h-full w-full' }}">
        @if($webpSrcset)
            <source type="image/webp" srcset="{{ $webpSrcset }}" sizes="{{ $sizes ?? '(max-width: 767px) calc(100vw - 32px), 480px' }}">
        @endif
        <img
            src="{{ $fallbackSrc }}"
            @if($jpgSrcset) srcset="{{ $jpgSrcset }}" sizes="{{ $sizes ?? '(max-width: 767px) calc(100vw - 32px), 480px' }}" @endif
            alt="{{ $alt ?? '' }}"
            width="{{ $width ?? 960 }}"
            height="{{ $height ?? 720 }}"
            loading="{{ $loadingAttr }}"
            @if(($fetchpriority ?? null) === 'high') fetchpriority="high" @endif
            decoding="async"
            class="{{ $imgClass ?? 'h-full w-full object-cover' }}"
        >
    </picture>
@endif
