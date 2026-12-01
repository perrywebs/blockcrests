<x-guest.layout
    title="About us"
    description="Learn how {{ config('app.name') }} brings supported digital assets, account activity, investment products and reviewed requests together in one account."
    image="assets/guest/img/people-finance.webp">
    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'AboutPage',
                'name' => 'About ' . config('app.name'),
                'url' => route('about'),
                'isPartOf' => ['@type' => 'WebSite', 'name' => config('app.name'), 'url' => url('/')],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <section class="sv-page-hero sv-page-hero--green">
        <div class="container sv-page-hero__grid">
            <div class="sv-page-hero__copy">
                <nav class="sv-breadcrumb sv-breadcrumb--light" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">About us</span></nav>
                <p class="sv-kicker sv-kicker--light"><span></span>About {{ config('app.name') }}</p>
                <h1>A financial workspace built around <em>clearer decisions.</em></h1>
                <p>Bring supported assets, balances, product terms and account activity together in one place. Review what is available, what is committed and what is still in review.</p>
                <a href="{{ route('how_it_works') }}" class="btn btn--lime">See how it works <x-guest.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="sv-page-hero__visual">
                <img src="{{ asset('assets/guest/img/people-finance.webp') }}" alt="Two professionals discussing financial details over a laptop" width="1200" height="800" fetchpriority="high">
                <div class="sv-photo-stamp"><span>Account overview</span><strong>See the whole picture.</strong></div>
            </div>
        </div>
    </section>

    <section class="sv-section">
        <div class="container sv-section__split">
            <div class="sv-section__heading">
                <p class="sv-kicker"><span></span>What the platform brings together</p>
                <h2>One place to review your account and its activity.</h2>
            </div>
            <div class="sv-section__copy">
                <p>{{ config('app.name') }} brings deposits, withdrawals, supported crypto wallets and structured investment plans into one account. The dashboard separates Total Balance, Total Earnings and subscription balance, while transaction histories help you follow account activity.</p>
                <p>Product participation is optional. Plan amounts, durations, fees and target ROI are shown in your account before you confirm. A target is not a guaranteed result.</p>
            </div>
        </div>
        <div class="container sv-principles">
            <article class="sv-principle">
                <span class="sv-principle__number">01</span>
                <x-guest.icon name="eye" :size="24" />
                <h3>Details before decisions</h3>
                <p>Review plan terms and the available payment instructions before you proceed.</p>
            </article>
            <article class="sv-principle">
                <span class="sv-principle__number">02</span>
                <x-guest.icon name="file-text" :size="24" />
                <h3>Activity you can follow</h3>
                <p>Deposits, withdrawals, bonus credits and investment movements are recorded in account history.</p>
            </article>
            <article class="sv-principle">
                <span class="sv-principle__number">03</span>
                <x-guest.icon name="shield-check" :size="24" />
                <h3>Requests reviewed</h3>
                <p>Deposits and withdrawals are reviewed by an administrator. A request is not a completed transaction until its status changes.</p>
            </article>
        </div>
    </section>

    <section class="sv-about-band">
        <div class="container sv-about-band__grid">
            <div>
                <p class="sv-kicker sv-kicker--light"><span></span>How we describe our services</p>
                <h2>Plain terms.<br><em>No promised outcomes.</em></h2>
            </div>
            <div class="sv-about-band__copy">
                <p>Digital assets and investment products carry market, liquidity and platform risks. Target ROI and projections are not guarantees, and you may lose some or all of your capital.</p>
                <p>We encourage users to read the relevant terms and risk disclosure, compare product details and contact support when something is unclear.</p>
                <a href="{{ route('terms') }}#company-information" class="sv-text-link sv-text-link--light">Company information and terms <x-guest.icon name="arrow-up-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="sv-section sv-section--tight">
        <div class="container sv-about-operator">
            <div><p class="sv-kicker"><span></span>Company information</p><h2>Know who the terms identify.</h2></div>
            <div><p>The current terms identify MCF Group FZCO and RSRD Limited in connection with the platform and Trading Evaluation programme. Review the company information, applicable terms and risk statements before participating.</p><a href="{{ route('terms') }}#company-information" class="sv-card-link">Read the company details <x-guest.icon name="arrow-up-right" :size="15" /></a></div>
        </div>
    </section>

    <section class="sv-final-cta">
        <div class="container sv-final-cta__inner">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Explore at your pace</p><h2>Start by understanding<br><em>how the account works.</em></h2></div>
            <div class="sv-final-cta__action"><a href="{{ route('how_it_works') }}" class="btn btn--lime">How it works <x-guest.icon name="arrow-right" :size="16" /></a><a href="{{ route('faq') }}" class="sv-text-link sv-text-link--light">Read the FAQ <x-guest.icon name="arrow-up-right" :size="15" /></a></div>
        </div>
    </section>
</x-guest.layout>
