<x-guest.layout
    title="How it works"
    description="Follow the account workflow from free registration and verification to deposits, product selection, account history and admin-reviewed withdrawals."
    image="assets/guest/img/people-phone.jpg">
    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => 'How it works | ' . config('app.name'),
                'url' => route('how_it_works'),
                'isPartOf' => ['@type' => 'WebSite', 'name' => config('app.name'), 'url' => url('/')],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <section class="sv-page-hero sv-page-hero--paper">
        <div class="container sv-page-hero__grid">
            <div class="sv-page-hero__copy">
                <nav class="sv-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">How it works</span></nav>
                <p class="sv-kicker"><span></span>Getting started</p>
                <h1>From account opening to <em>account activity.</em></h1>
                <p>Registration is free. Review verification, funding, product terms and withdrawal processing before deciding whether to participate.</p>
                <a href="{{ route('register') }}" class="btn btn--primary">Create an account <x-guest.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="sv-page-hero__visual sv-page-hero__visual--phone">
                <img src="{{ asset('assets/guest/img/people-phone.jpg') }}" alt="A younger woman helping an older woman review information on a phone" width="800" height="900" fetchpriority="high">
                <span class="sv-photo-stamp"><span>Account access</span><strong>Review on your terms.</strong></span>
            </div>
        </div>
    </section>

    <section class="sv-section">
        <div class="container">
            <div class="sv-section__heading sv-section__heading--center">
                <p class="sv-kicker"><span></span>The process</p>
                <h2>Four steps. You choose when to continue.</h2>
                <p>You can register and review the dashboard without depositing funds or purchasing a product.</p>
            </div>
            <ol class="sv-process-list">
                <li class="sv-process-item">
                    <span class="sv-process-item__step">01</span>
                    <div><h3>Create your account</h3><p>Register with your name, email, phone number, country and password. Account creation is free and does not require a deposit.</p></div>
                    <span class="sv-process-item__tag">No deposit required</span>
                </li>
                <li class="sv-process-item">
                    <span class="sv-process-item__step">02</span>
                    <div><h3>Complete verification</h3><p>Open Security settings and submit the requested identity details and documents. The account displays whether verification is required, pending or approved.</p></div>
                    <span class="sv-process-item__tag">Reviewed by the team</span>
                </li>
                <li class="sv-process-item">
                    <span class="sv-process-item__step">03</span>
                    <div><h3>Fund and review available options</h3><p>Choose an enabled payment method, read its wallet address and network instructions, then submit the amount and optional reference or proof. The request remains pending until approved or declined.</p></div>
                    <span class="sv-process-item__tag">Deposit is not instant credit</span>
                </li>
                <li class="sv-process-item">
                    <span class="sv-process-item__step">04</span>
                    <div><h3>Track activity and request a withdrawal</h3><p>Review balances and transaction history in the dashboard. Withdrawal requests use Total Earnings, start at $500, and may be sent by an enabled cryptocurrency method or bank transfer. Requests are reviewed.</p></div>
                    <span class="sv-process-item__tag">Administrator review</span>
                </li>
            </ol>
        </div>
    </section>

    <section class="sv-process-investment">
        <div class="container sv-process-investment__grid">
            <div class="sv-process-investment__visual">
                <img src="{{ asset('assets/guest/img/capital-path.svg') }}" alt="An illustrative account activity diagram, not a financial forecast" width="960" height="680" loading="lazy">
            </div>
            <div>
                <p class="sv-kicker"><span></span>Investment plans</p>
                <h2>Understand the estimate and the payout process.</h2>
                <p>Available investment plans show a minimum, maximum, stated ROI percentage and duration. Your purchase is deducted from Total Balance. The ROI shown is an estimate, not a guarantee.</p>
                <p>An administrator completes or closes investments. The exact profit entered is credited to Total Earnings. Any return of principal is an optional, separate amount that the administrator must explicitly approve to Total Balance.</p>
                <a href="{{ route('funding') }}#ai-plans" class="sv-text-link">Explore plan and service details <x-guest.icon name="arrow-up-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="sv-section sv-section--compact">
        <div class="container sv-note-grid">
            <article><x-guest.icon name="file-text" :size="21" /><h3>Keep your records</h3><p>Deposit, withdrawal, bonus and investment movements appear in the Transactions page and relevant history views.</p></article>
            <article><x-guest.icon name="alert" :size="21" /><h3>Review the risk</h3><p>Target returns are not promises. Digital assets, investments and property can lose value; capital is at risk.</p></article>
            <article><x-guest.icon name="message" :size="21" /><h3>Ask before sending funds</h3><p>If an address, network, fee or product term is unclear, contact support before proceeding.</p></article>
        </div>
    </section>

    <section class="sv-final-cta">
        <div class="container sv-final-cta__inner">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Questions first</p><h2>Read the details.<br><em>Then decide.</em></h2></div>
            <div class="sv-final-cta__action"><a href="{{ route('faq') }}" class="btn btn--lime">Browse FAQs <x-guest.icon name="arrow-right" :size="16" /></a><a href="{{ route('contact') }}" class="sv-text-link sv-text-link--light">Contact support <x-guest.icon name="arrow-up-right" :size="15" /></a></div>
        </div>
    </section>
</x-guest.layout>
