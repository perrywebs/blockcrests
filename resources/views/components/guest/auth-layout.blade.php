@props([
    'title' => 'Account access',
    'description' => 'Access your ' . config('app.name') . ' account.',
    'wide' => false,
    'asideTitle' => 'One account for the whole picture.',
    'asideText' => 'Track balances, supported wallets, active plans and withdrawal requests from a single clearly organised dashboard.',
])

@php
    $site = config('app.name');
    $pageTitle = $title . ' | ' . $site;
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
    <meta name="robots" content="noindex,nofollow">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:secure_url" content="{{ $shareImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <link rel="icon" href="{{ asset('home-assets/assets/img/blockcrests-favicon.png') }}" type="image/png" sizes="256x256">
    <link rel="icon" href="{{ asset('assets/guest/brand/favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('home-assets/assets/img/blockcrests-favicon.png') }}" sizes="256x256">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/guest/css/guest.css') }}?v=12">

    <script>document.documentElement.classList.add('js');</script>

    {{-- chatway live chat --}}
    <script id="chatway" async="true" src="https://cdn.chatway.app/widget.js?id=W7wKQHFHvNXB"></script>

    @stack('head')
</head>
<body class="site-body auth-body">
    <a class="skip-link" href="#auth-main">Skip to form</a>

    <div class="auth-page">
        <main class="auth-main" id="auth-main">
            <div class="auth-main__bar">
                <x-guest.brand :href="url('/')" />

                <a href="{{ url('/') }}" class="auth-back" aria-label="Back to website">
                    <x-guest.icon name="arrow-right" :size="15" style="transform: rotate(180deg)" />
                    <span>Back to website</span>
                </a>
            </div>

            <div class="auth-main__body">
                <div class="auth-card {{ $wide ? 'auth-card--wide' : '' }}">
                    {{ $slot }}

                    <div class="auth-foot">
                        <span>&copy; {{ date('Y') }} {{ $site }}</span>
                        <span class="auth-foot__dot" aria-hidden="true"></span>
                        <a href="{{ route('terms') }}">Terms</a>
                        <span class="auth-foot__dot" aria-hidden="true"></span>
                        <a href="{{ route('terms') }}#risk-disclosure">Risk disclosure</a>
                        <span class="auth-foot__dot" aria-hidden="true"></span>
                        <a href="{{ route('contact') }}">Support</a>
                    </div>
                </div>
            </div>
        </main>

        <aside class="auth-aside" aria-label="About {{ $site }}">
                <x-guest.brand :href="url('/')" variant="light" />

            <div class="auth-aside__body">
                <p class="sv-kicker sv-kicker--light">{{ $site }} account</p>
                <h2>{{ $asideTitle }}</h2>
                <p>{{ $asideText }}</p>

                <ul class="auth-aside__list">
                    <li>
                        <x-guest.icon name="shield-check" :size="18" />
                        <span>
                            <strong>Verification built in</strong>
                            <span>Identity checks before key features are enabled</span>
                        </span>
                    </li>
                    <li>
                        <x-guest.icon name="file-text" :size="18" />
                        <span>
                            <strong>Activity you can review</strong>
                            <span>Deposits, plans, stakes and withdrawals recorded</span>
                        </span>
                    </li>
                    <li>
                        <x-guest.icon name="clock" :size="18" />
                        <span>
                            <strong>Withdrawals reviewed</strong>
                            <span>Requests checked before funds are released</span>
                        </span>
                    </li>
                </ul>

                <figure class="auth-aside__image">
                    <img src="https://images.unsplash.com/photo-1432821596592-e2c18b78144f?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                        alt="Financial planning discussion around a shared desk"
                        width="1200" height="800" loading="eager" decoding="async">
                    <figcaption>
                        <span class="auth-aside__image-mark" aria-hidden="true">
                            <svg viewBox="0 0 32 32" fill="none">
                                <path d="M5 24.5h22M7.5 21V15m6 6V9m6 12v-9m6 9V5.5"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <path d="m6 12 7-5 6 3 8-6" stroke="#C9A96E"
                                    stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span><strong>Clarity at every step</strong><small>Review your terms before you decide.</small></span>
                    </figcaption>
                </figure>
            </div>

            <p class="auth-aside__foot">
                Capital at risk. Target returns and staking estimates are not guarantees.
                <a href="{{ route('terms') }}#risk-disclosure">Read the risk disclosure</a>.
            </p>
        </aside>
    </div>

    <script src="{{ asset('assets/guest/js/guest.js') }}?v=4" defer></script>
    @stack('scripts')
</body>
</html>
