@props([
    'title' => null,
    'description' => null,
    'robots' => 'index,follow',
    'image' => 'assets/guest/img/business-review.jpg',
    'bodyClass' => '',
])

@php
    $site = config('app.name');
    $pageTitle = $title ? $title . ' | ' . $site : $site . ' | Digital asset management and investment tools';
    $metaDescription = $description ?: 'Manage digital assets, track portfolio activity and explore investment plans from one clearly organised ' . $site . ' account.';
    $publicBase = rtrim(config('app.url'), '/');
    $currentPath = trim(request()->path(), '/');
    $canonical = $publicBase . ($currentPath === '' ? '/' : '/' . $currentPath);
    $shareImage = $publicBase . '/assets/guest/img/social-share.png';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#124137">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:secure_url" content="{{ $shareImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $site }} — digital assets, account activity and investment plans">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $shareImage }}">
    <meta name="twitter:image:alt" content="{{ $site }} — digital assets, account activity and investment plans">

    <link rel="icon" href="{{ asset('home-assets/assets/img/blockcrests-favicon.png') }}" type="image/png" sizes="256x256">
    <link rel="icon" href="{{ asset('assets/guest/brand/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('home-assets/assets/img/blockcrests-favicon.png') }}" sizes="256x256">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/guest/css/guest.css') }}?v=12">

    <script>document.documentElement.classList.add('js');</script>

    <script id="chatway" async="true" src="https://cdn.chatway.app/widget.js?id=W7wKQHFHvNXB"></script>

    @stack('head')
</head>

<body class="site-body {{ $bodyClass }}">
    <a class="skip-link" href="#main">Skip to main content</a>

    <x-guest.utility-bar />
    <x-guest.nav />

    <main id="main">
        {{ $slot }}
    </main>

    <x-guest.footer />

    <script src="{{ asset('assets/guest/js/guest.js') }}?v=4" defer></script>
    @stack('scripts')
</body>
</html>
