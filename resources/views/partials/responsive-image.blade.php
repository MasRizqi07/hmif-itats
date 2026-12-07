@php
    $srcValue = (string) ($src ?? '');
    $loadingAttr = ($fetchpriority ?? null) === 'high' ? 'eager' : ($loading ?? 'lazy');

    $webpSrcset = null;
    $jpgSrcset = null;
    $fallbackSrc = $srcValue;

    if ($srcValue !== '') {
        $parsedPath = parse_url($srcValue, PHP_URL_PATH) ?: $srcValue;
        $normalizedPath = str_replace('\\', '/', ltrim($parsedPath, '/'));
        $stem = pathinfo(basename($normalizedPath), PATHINFO_FILENAME);

        if ($stem !== '' && (str_contains($normalizedPath, '/image/') || str_starts_with($normalizedPath, 'image/'))) {
            $afterImage = \Illuminate\Support\Str::after($normalizedPath, 'image/');
            $dir = trim(str_replace('\\', '/', dirname($afterImage)), './');
            $prefix = $dir !== '' ? "image/{$dir}/{$stem}" : "image/{$stem}";

            $webpCandidates = [];
            foreach ([480, 720, 960, 1400] as $candidateWidth) {
                $relWebp = "{$prefix}-{$candidateWidth}w.webp";
                if (is_file(public_path($relWebp))) {
                    $webpCandidates[] = asset($relWebp)." {$candidateWidth}w";
                }
            }
            if ($webpCandidates !== []) {
                $webpSrcset = implode(', ', $webpCandidates);
            }

            $jpgCandidates = [];
            foreach ([480, 960] as $candidateWidth) {
                $relJpg = "{$prefix}-{$candidateWidth}w.jpg";
                if (is_file(public_path($relJpg))) {
                    $jpgCandidates[] = asset($relJpg)." {$candidateWidth}w";
                }
            }
            if (is_file(public_path("{$prefix}.jpg"))) {
                $jpgCandidates[] = asset("{$prefix}.jpg").($jpgCandidates !== [] ? ' 1400w' : ' 960w');
            }
            if ($jpgCandidates !== []) {
                $jpgSrcset = implode(', ', $jpgCandidates);
            }

            if (is_file(public_path("{$prefix}-960w.jpg"))) {
                $fallbackSrc = asset("{$prefix}-960w.jpg");
            } elseif (is_file(public_path("{$prefix}.jpg"))) {
                $fallbackSrc = asset("{$prefix}.jpg");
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
            decoding="{{ $decoding ?? ($loadingAttr === 'eager' ? 'sync' : 'async') }}"
            class="{{ $imgClass ?? 'h-full w-full object-cover' }}"
        >
    </picture>
@endif
