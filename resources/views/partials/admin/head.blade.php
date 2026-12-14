<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

@php
    $name = app('settings')['site_title_' . app()->getLocale()] ?? '';

    $faviconPath = data_get(app('settings'), 'site_admin_favicon');
    if ($faviconPath && Storage::disk('public')->exists($faviconPath)) {
        $faviconUrl = Storage::url($faviconPath);
    } else {
        $faviconUrl = asset(config('project.app.favicon'));
    }

    $Extension = $faviconUrl ? pathinfo($faviconUrl, PATHINFO_EXTENSION) : null;
    $MimeType = match ($Extension) {
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        default => 'image/png',
    };

@endphp

<title>
    {{ filled($title ?? null) ? $title . ' - ' . $name : config('app.name', 'Laravel') }}
</title>


@if ($faviconUrl)
    <link rel="icon" href="{{ $faviconUrl }}" type="{{ $MimeType }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@endif

@fonts

{{-- Vite tags get the CSP nonce automatically via Vite::useCspNonce() in SecurityHeaders middleware --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance(['nonce' => Vite::cspNonce()])
