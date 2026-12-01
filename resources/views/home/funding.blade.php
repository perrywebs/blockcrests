<x-guest.layout
    title="Plans and financial services"
    description="Compare account plans, crypto staking, real estate opportunities, wallets and virtual cards. Review available fees, duration, target ROI and risks before confirming."
    image="assets/guest/img/people-professional.jpg">
    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => 'Plans and financial services | ' . config('app.name'),
                'description' => 'Product families, plan parameters and fee transparency for ' . config('app.name') . ' accounts.',
                'url' => route('funding'),
                'isPartOf' => ['@type' => 'WebSite', 'name' => config('app.name'), 'url' => url('/')],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <section class="sv-page-hero sv-page-hero--green">
        <div class="container sv-page-hero__grid">
            <div class="sv-page-hero__copy">
                <nav class="sv-breadcrumb sv-breadcrumb--light" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">Services</span></nav>
                <p class="sv-kicker sv-kicker--light"><span></span>Services &amp; plans</p>
                <h1>Know what you are <em>committing to.</em></h1>
                <p>Each product family has a different duration, liquidity profile, fee and risk. This page explains the workflows and where the current terms appear. Available amounts and rates are shown in your account before confirmation.</p>
                <div class="sv-anchor-links" aria-label="Jump to a service">
                    <a href="#ai-plans">AI strategy</a><a href="#signal-plans">Signals</a><a href="#status-plans">Status</a>
                    <a href="#staking">Staking</a><a href="#real-estate">Real estate</a><a href="#wallets">Wallets</a><a href="#fees">Fees</a>
                </div>
            </div>
            <div class="sv-page-hero__visual">
                <img src="{{ asset('assets/guest/img/people-professional.jpg') }}" alt="A professional reviewing information on a laptop in a bright office" width="800" height="900" fetchpriority="high">
                <span class="sv-photo-stamp"><span>Before you commit</span><strong>Read the terms and risks.</strong></span>
            </div>
        </div>
    </section>

    <section class="sv-section" id="ai-plans">
        <div class="container">
            <div class="sv-section__heading">
                <p class="sv-kicker"><span></span>Plan-based products</p>
                <h2>Three plan families, three different purposes.</h2>
                <p>A plan is a fixed commitment for a stated period. Review its amount, duration and any target return together; a target is not a promise.</p>
            </div>
            <div class="sv-product-grid">
                <article class="sv-product-card">
                    <div class="sv-product-card__top"><span class="sv-product-card__icon"><x-guest.icon name="cpu" :size="21" /></span><span>01</span></div>
                    <p class="sv-overline">Allocation</p><h3>AI strategy plans</h3>
                    <p>An allocation held for a fixed duration under the plan’s stated strategy. The plan shows a target ROI; it does not guarantee that result.</p>
                    <dl><div><dt>Plan amount</dt><dd>Shown in-account</dd></div><div><dt>Duration</dt><dd>Set per plan</dd></div><div><dt>Target ROI</dt><dd>Disclosed, not guaranteed</dd></div></dl>
                    <a href="{{ route('register') }}" class="sv-card-link">View live plans after sign-up <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-product-card">
                    <div class="sv-product-card__top"><span class="sv-product-card__icon"><x-guest.icon name="activity" :size="21" /></span><span>02</span></div>
                    <p class="sv-overline">Market signals</p><h3>Signal plans</h3>
                    <p>Access to market signal plans with a stated strength and duration. Signal strength is a plan parameter, not a probability of profit.</p>
                    <dl><div><dt>Plan amount</dt><dd>Shown in-account</dd></div><div><dt>Duration</dt><dd>Set per plan</dd></div><div><dt>Signal strength</dt><dd>Stated per plan</dd></div></dl>
                    <a href="{{ route('register') }}" class="sv-card-link">View available plans <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-product-card sv-product-card--pine">
                    <div class="sv-product-card__top"><span class="sv-product-card__icon"><x-guest.icon name="layers" :size="21" /></span><span>03</span></div>
                    <p class="sv-overline">Account access</p><h3>Account status plans</h3>
                    <p>Time-bound account tiers. A status plan changes your account level for the stated term; it does not add a market return by itself.</p>
                    <dl><div><dt>Tier fee</dt><dd>Shown in-account</dd></div><div><dt>Duration</dt><dd>Set per tier</dd></div><div><dt>Account level</dt><dd>Applies for term</dd></div></dl>
                    <a href="{{ route('register') }}" class="sv-card-link">View available tiers <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
            </div>
            <div class="sv-inline-note"><x-guest.icon name="alert" :size="18" /><p>Plan availability and parameters can change. The authoritative terms are the ones displayed in your account when you confirm a purchase, together with the risk disclosure.</p></div>
        </div>
    </section>

    <section class="sv-feature sv-feature--paper" id="staking">
        <div class="container sv-feature__grid">
            <div class="sv-feature__copy">
                <p class="sv-kicker"><span></span>Crypto staking</p>
                <h2>Short terms. <em>Recorded outcomes.</em></h2>
                <p>Staking lets you commit a supported asset for a term of one to six days. When the term completes, the result is recorded against the stake — and that result can be a loss as well as a gain.</p>
                <ul class="sv-check-list">
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>Supported assets.</strong> Bitcoin, Ethereum, Tether, Solana, Polygon, Avalanche and other assets listed in your account.</span></li>
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>Terms from one to six days.</strong> Select an available duration before confirming.</span></li>
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>Result recorded at completion.</strong> Profit or loss is posted to staking history.</span></li>
                </ul>
                <a href="{{ route('register') }}" class="btn btn--primary">Open an account to review staking <x-guest.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="sv-staking-visual">
                <div class="sv-staking-visual__heading"><span class="sv-overline">Example term</span><span class="sv-staking-visual__badge">Illustrative</span></div>
                <h3>How a stake is structured</h3>
                <div class="sv-staking-visual__asset"><span class="sv-coin-mark">₿</span><span><strong>Bitcoin</strong><small>Supported asset · example only</small></span></div>
                <div class="sv-staking-visual__line"><span>Amount</span><strong>Chosen by you</strong></div>
                <div class="sv-staking-visual__line"><span>Duration</span><strong>1 to 6 days</strong></div>
                <div class="sv-staking-visual__line"><span>Outcome</span><strong>Profit or loss at completion</strong></div>
                <p>Supported assets and available terms appear in the staking screen. Staking is not risk-free.</p>
            </div>
        </div>
    </section>

    <section class="sv-section" id="real-estate">
        <div class="container">
            <div class="sv-section__split">
                <div class="sv-section__heading"><p class="sv-kicker"><span></span>Real estate</p><h2>Property listings with the documents attached.</h2></div>
                <div class="sv-section__copy"><p>Opportunities are listed with a minimum participation, stated strategy, target ROI and supporting documents. Property commitments can be long-term and illiquid; target returns are not guaranteed.</p></div>
            </div>
            <div class="sv-property-grid">
                <article><span class="sv-property-grid__num">01</span><x-guest.icon name="home" :size="23" /><h3>What each listing shows</h3><p>Minimum participation, target ROI, strategy type and a description of the property or project.</p></article>
                <article><span class="sv-property-grid__num">02</span><x-guest.icon name="file-text" :size="23" /><h3>Documents before commitment</h3><p>Depending on the listing, review site plans, investment decks, demographics and sponsor information.</p></article>
                <article><span class="sv-property-grid__num">03</span><x-guest.icon name="briefcase" :size="23" /><h3>Strategy types</h3><p>Listings describe whether the approach is fixed income or growth and income.</p></article>
                <article class="sv-property-grid__warning"><span class="sv-property-grid__num">04</span><x-guest.icon name="alert" :size="23" /><h3>Risk and liquidity</h3><p>Property values can fall, income may be lower than targeted and capital may be locked for long periods.</p></article>
            </div>
            <p class="sv-footnote">Property listings may not be suitable for everyone or available in every jurisdiction. Review listing documents and your own circumstances before committing capital.</p>
        </div>
    </section>

    <section class="sv-everyday" id="wallets">
        <div class="container">
            <div class="sv-section__heading">
                <p class="sv-kicker sv-kicker--light"><span></span>Everyday services</p>
                <h2>Wallets, swaps and card requests.</h2>
                <p>Availability depends on the tools shown in your account. Account actions are recorded in transaction history.</p>
            </div>
            <div class="sv-everyday-grid">
                <article><x-guest.icon name="wallet" :size="22" /><h3>Crypto wallets</h3><p>In-platform wallets are available for the assets shown in your account. Supported assets can change.</p><span>BTC · ETH · USDT · SOL · MATIC · XRP</span></article>
                <article><x-guest.icon name="refresh" :size="22" /><h3>Wallet swap</h3><p>Review the amount and resulting balance before confirming a swap between supported wallet balances.</p><span>Supported assets only</span></article>
                <article><x-guest.icon name="credit-card" :size="22" /><h3>Virtual cards</h3><p>Request a card funded from your available balance. The one-time issuance fee is shown before confirmation.</p><span>Fee shown in-account</span></article>
                <article><x-guest.icon name="arrow-up-right" :size="22" /><h3>Deposits &amp; withdrawals</h3><p>Deposit methods are managed by the administrator. Withdrawal requests are recorded and reviewed before release.</p><span>Manual review</span></article>
            </div>
        </div>
    </section>

    <section class="sv-section sv-fees" id="fees">
        <div class="container">
            <div class="sv-section__heading"><p class="sv-kicker"><span></span>Fees &amp; charges</p><h2>Know where the amount is shown.</h2><p>Charges differ by service. Network fees, where applicable, are set by the relevant network rather than by {{ config('app.name') }}.</p></div>
            <div class="sv-table-wrap"><table class="sv-fee-table">
                <caption class="sr-only">{{ config('app.name') }} service charges and where each amount is shown</caption>
                <thead><tr><th scope="col">Service</th><th scope="col">What is charged</th><th scope="col">Where the amount is shown</th></tr></thead>
                <tbody>
                    <tr><td>AI strategy plan</td><td>The plan’s allocation amount for its stated duration</td><td>On the plan before confirmation</td></tr>
                    <tr><td>Signal plan</td><td>The plan amount for its stated duration</td><td>On the plan before confirmation</td></tr>
                    <tr><td>Account status plan</td><td>The tier fee for its stated duration</td><td>On the tier before activation</td></tr>
                    <tr><td>Crypto staking</td><td>The amount staked for the chosen one-to-six-day term</td><td>On the staking form before confirmation</td></tr>
                    <tr><td>Real estate</td><td>The minimum participation stated on a listing</td><td>In the listing and its documents</td></tr>
                    <tr><td>Virtual card</td><td>A one-time issuance fee (default $250; your account may differ)</td><td>Before the card request is confirmed</td></tr>
                    <tr><td>Deposits &amp; withdrawals</td><td>Any network or payment-provider fee, where applicable</td><td>On the relevant request screen</td></tr>
                </tbody>
            </table></div>
            <div class="sv-inline-note"><x-guest.icon name="shield-check" :size="18" /><p>If a confirmation amount is unclear, stop and contact support before proceeding. No fee should first appear after you have committed.</p></div>
        </div>
    </section>

    <section class="sv-final-cta">
        <div class="container sv-final-cta__inner">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Explore carefully</p><h2>Review current terms<br><em>inside your account.</em></h2></div>
            <div class="sv-final-cta__action"><a href="{{ route('register') }}" class="btn btn--lime">Open an account <x-guest.icon name="arrow-right" :size="16" /></a><p>Account creation is free. Deposits are optional.</p></div>
        </div>
    </section>
</x-guest.layout>
