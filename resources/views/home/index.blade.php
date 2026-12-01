<x-guest.layout
    title="Digital asset management and investment tools"
    description="{{ config('app.name') }} brings supported digital assets, deposits, withdrawals and investment plans into one account, with terms and risks shown before you decide."
    image="assets/guest/img/business-review.jpg">

    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Organization',
                        '@id' => url('/') . '#organization',
                        'name' => config('app.name'),
                        'url' => url('/'),
                        'logo' => asset('home-assets/assets/img/blockcrests-favicon.png'),
                        'email' => config('app.Admin_email'),
                        'description' => 'Digital finance platform for supported digital assets and structured account products.',
                    ],
                    [
                        '@type' => 'WebSite',
                        '@id' => url('/') . '#website',
                        'url' => url('/'),
                        'name' => config('app.name'),
                        'publisher' => ['@id' => url('/') . '#organization'],
                    ],
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <section class="sv-hero" aria-labelledby="hero-title">
        <div class="sv-hero__backdrop" aria-hidden="true">
            <svg viewBox="0 0 760 620" fill="none">
                <circle cx="460" cy="170" r="220" stroke="rgba(220,240,111,.15)" />
                <circle cx="460" cy="170" r="165" stroke="rgba(220,240,111,.1)" />
                <path d="M265 418c88-90 153-30 228-119s113-92 202-140" stroke="rgba(220,240,111,.35)" stroke-width="2" stroke-dasharray="5 9" />
                <circle cx="695" cy="158" r="7" fill="#D9EF64" />
            </svg>
        </div>
        <div class="container sv-hero__grid">
            <div class="sv-hero__copy">
                <p class="sv-kicker sv-kicker--light"><span></span>Digital asset management</p>
                <h1 id="hero-title">A clearer view of your <em>financial picture.</em></h1>
                <p class="sv-hero__lead">
                    {{ config('app.name') }} brings deposits, withdrawals, supported crypto wallets and
                    structured investment plans into one account — with fees, durations and risks shown
                    before you commit.
                </p>
                <div class="sv-hero__actions">
                    <a href="{{ route('register') }}" class="btn btn--lime btn--lg">
                        Open an account <x-guest.icon name="arrow-right" :size="17" />
                    </a>
                    <a href="{{ route('funding') }}" class="sv-text-link sv-text-link--light">
                        Explore services <x-guest.icon name="arrow-up-right" :size="16" />
                    </a>
                </div>
                <div class="sv-hero__assurance">
                    <span><x-guest.icon name="shield-check" :size="17" /> Verification built in</span>
                    <span><x-guest.icon name="file-text" :size="17" /> Activity is recorded</span>
                    <span><x-guest.icon name="clock" :size="17" /> Withdrawals reviewed</span>
                </div>
                <p class="sv-hero__disclosure">Account creation is free. Product participation is optional and subject to eligibility, the terms shown in your account, and your assessment of risk.</p>
            </div>

            <div class="sv-hero__visual">
                <figure class="sv-hero__photo">
                    <img src="{{ asset('assets/guest/img/business-review.jpg') }}"
                        alt="Business professionals reviewing details around a meeting table"
                        width="1200" height="800" fetchpriority="high">
                    <figcaption>Photo by RDNE Stock project on <a href="https://www.pexels.com/photo/high-angle-shot-of-a-man-shaking-hands-with-a-client-7821947/" target="_blank" rel="noopener noreferrer">Pexels</a></figcaption>
                </figure>
                <div class="sv-account-card" data-reveal>
                    <div class="sv-account-card__top">
                        <div>
                            <span class="sv-overline">Your account</span>
                            <strong>One view. Clear activity.</strong>
                        </div>
                        <span class="sv-account-card__mark"><x-guest.icon name="pie-chart" :size="19" /></span>
                    </div>
                    <div class="sv-account-card__chart">
                        <div class="sv-account-card__chart-label">
                            <span>Illustrative activity</span><span>Example only</span>
                        </div>
                        <svg viewBox="0 0 360 112" preserveAspectRatio="none" role="img" aria-label="Illustrative, non-performance chart">
                            <path d="M0 91 C32 82 43 84 67 73 S104 68 128 76 160 60 187 62 221 43 245 51 277 42 300 33 332 37 360 18"
                                stroke="#D9EF64" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M0 91 C32 82 43 84 67 73 S104 68 128 76 160 60 187 62 221 43 245 51 277 42 300 33 332 37 360 18V112H0Z"
                                fill="url(#accountGradient)" opacity=".34"/>
                            <defs><linearGradient id="accountGradient" x1="180" y1="0" x2="180" y2="112" gradientUnits="userSpaceOnUse"><stop stop-color="#D9EF64"/><stop offset="1" stop-color="#D9EF64" stop-opacity="0"/></linearGradient></defs>
                        </svg>
                    </div>
                    <div class="sv-account-card__items">
                        <span><i class="sv-status-dot"></i> Available and committed balances</span>
                        <span><i class="sv-status-dot sv-status-dot--lime"></i> Deposits and requests</span>
                        <span><i class="sv-status-dot sv-status-dot--gold"></i> Plans and account activity</span>
                    </div>
                    <p class="sv-account-card__note">Illustrative interface only. No live balances or investment performance.</p>
                </div>
                <div class="sv-floating-note"><span class="sv-floating-note__icon"><x-guest.icon name="lock" :size="17" /></span><span><strong>Review before you decide</strong><small>Product terms appear before confirmation.</small></span></div>
            </div>
        </div>
    </section>

    <section class="sv-credibility" aria-label="Account features">
        <div class="container sv-credibility__inner">
            <span class="sv-credibility__label">Designed for a more considered way to manage</span>
            <div class="sv-credibility__items">
                <span><x-guest.icon name="wallet" :size="17" /> Supported assets</span>
                <span><x-guest.icon name="activity" :size="17" /> Recorded activity</span>
                <span><x-guest.icon name="file-text" :size="17" /> Clear product terms</span>
                <span><x-guest.icon name="message" :size="17" /> Direct support</span>
            </div>
        </div>
    </section>

    <section class="sv-section sv-section--intro" id="platform" aria-labelledby="platform-title">
        <div class="container sv-section__split">
            <div class="sv-section__heading">
                <p class="sv-kicker"><span></span>The platform</p>
                <h2 id="platform-title">One account for the parts that usually live in five.</h2>
            </div>
            <div class="sv-section__copy">
                <p>Balances, supported wallets, plans and card requests sit inside the same account, so you can see what is available, what is committed and what is still in review.</p>
                <a href="{{ route('about') }}" class="sv-text-link">Learn about the platform <x-guest.icon name="arrow-up-right" :size="16" /></a>
            </div>
        </div>

        <div class="container sv-overview">
            <div class="sv-overview__main">
                <div class="sv-overview__number">01</div>
                <span class="sv-overview__icon"><x-guest.icon name="pie-chart" :size="22" /></span>
                <h3>A considered overview</h3>
                <p>See available balance, active plans, wallet allocations and recent account activity in one view.</p>
                <div class="sv-overview__diagram" aria-hidden="true">
                    <div class="sv-overview__diagram-head"><span>Account activity</span><span>Illustrative</span></div>
                    <div class="sv-overview__bars"><i style="--bar:34%"></i><i style="--bar:52%"></i><i style="--bar:45%"></i><i style="--bar:72%"></i><i style="--bar:58%"></i><i style="--bar:88%"></i><i style="--bar:70%"></i><i style="--bar:98%"></i></div>
                    <span class="sv-overview__legend">Example activity only · not investment performance</span>
                </div>
            </div>
            <article class="sv-overview__tile">
                <span class="sv-overview__number">02</span>
                <span class="sv-overview__icon"><x-guest.icon name="arrow-up-right" :size="21" /></span>
                <h3>Deposits &amp; withdrawals</h3>
                <p>Submit deposit requests through the methods enabled in your account. Withdrawal requests are recorded and reviewed before release.</p>
            </article>
            <article class="sv-overview__tile sv-overview__tile--soft">
                <span class="sv-overview__number">03</span>
                <span class="sv-overview__icon"><x-guest.icon name="layers" :size="21" /></span>
                <h3>Plans with visible terms</h3>
                <p>Review the amount, stated duration and target ROI before confirming an available plan.</p>
            </article>
        </div>
    </section>

    <section class="sv-section sv-services" id="products" aria-labelledby="products-title">
        <div class="container">
            <div class="sv-section__heading sv-section__heading--center">
                <p class="sv-kicker"><span></span>Products &amp; services</p>
                <h2 id="products-title">Different ways to use your account.<br><em>Terms that come first.</em></h2>
                <p>Availability, minimums, durations, fees and target returns are shown in your account before you confirm a product.</p>
            </div>
            <div class="sv-service-grid">
                <article class="sv-service-card">
                    <span class="sv-service-card__icon"><x-guest.icon name="cpu" :size="21" /></span>
                    <span class="sv-service-card__index">01 / ALLOCATION</span>
                    <h3>AI strategy plans</h3>
                    <p>Duration-based plans with a defined allocation and stated target ROI. The target is not a guaranteed result.</p>
                    <a href="{{ route('funding') }}#ai-plans" class="sv-card-link">Plan details <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-service-card">
                    <span class="sv-service-card__icon"><x-guest.icon name="activity" :size="21" /></span>
                    <span class="sv-service-card__index">02 / INFORMATION</span>
                    <h3>Signal plans</h3>
                    <p>Market signal plans show their amount, duration and signal strength. Signal strength is not a probability of profit.</p>
                    <a href="{{ route('funding') }}#signal-plans" class="sv-card-link">Plan details <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-service-card">
                    <span class="sv-service-card__icon"><x-guest.icon name="layers" :size="21" /></span>
                    <span class="sv-service-card__index">03 / ACCOUNT ACCESS</span>
                    <h3>Account status plans</h3>
                    <p>Time-bound account tiers with a stated fee and duration. Status does not create a market return by itself.</p>
                    <a href="{{ route('funding') }}#status-plans" class="sv-card-link">Plan details <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-service-card sv-service-card--dark">
                    <span class="sv-service-card__icon"><x-guest.icon name="coins" :size="21" /></span>
                    <span class="sv-service-card__index">04 / DIGITAL ASSETS</span>
                    <h3>Crypto staking</h3>
                    <p>Commit a supported asset for a stated term. Results, including a possible loss, are recorded at completion.</p>
                    <a href="{{ route('funding') }}#staking" class="sv-card-link">Staking details <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-service-card">
                    <span class="sv-service-card__icon"><x-guest.icon name="home" :size="21" /></span>
                    <span class="sv-service-card__index">05 / REAL ASSETS</span>
                    <h3>Real estate opportunities</h3>
                    <p>Review each listing’s minimum, strategy and supporting documents. Property can be illiquid and capital is at risk.</p>
                    <a href="{{ route('funding') }}#real-estate" class="sv-card-link">Property details <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
                <article class="sv-service-card sv-service-card--lime">
                    <span class="sv-service-card__icon"><x-guest.icon name="credit-card" :size="21" /></span>
                    <span class="sv-service-card__index">06 / EVERYDAY</span>
                    <h3>Wallets, swaps &amp; cards</h3>
                    <p>Manage supported in-platform wallet balances, review swaps, and see the virtual-card fee before you request a card.</p>
                    <a href="{{ route('funding') }}#wallets" class="sv-card-link">Explore services <x-guest.icon name="arrow-up-right" :size="15" /></a>
                </article>
            </div>
        </div>
    </section>

    <section class="sv-feature" aria-labelledby="property-title">
        <div class="container sv-feature__grid">
            <div class="sv-feature__image">
                <img src="{{ asset('assets/guest/img/property-blockcrests.jpg') }}" alt="Glass-fronted commercial office towers viewed from street level" width="1200" height="900" loading="lazy" decoding="async">
                <span class="sv-image-caption"><x-guest.icon name="file-text" :size="16" /> Documents before commitment</span>
            </div>
            <div class="sv-feature__copy">
                <p class="sv-kicker"><span></span>Real assets</p>
                <h2 id="property-title">Property opportunities, <em>documented.</em></h2>
                <p>Selected real estate listings include the minimum participation, stated strategy, target ROI and supporting documents. Review the material in your account before deciding whether the risk fits you.</p>
                <ul class="sv-check-list">
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>Clear minimums and strategy.</strong> Each listing states its minimum and approach.</span></li>
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>Supporting documentation.</strong> Site plans, decks and track records where provided.</span></li>
                    <li><x-guest.icon name="check-circle" :size="18" /><span><strong>No guaranteed outcome.</strong> Target ROI is a target, not a promise of return.</span></li>
                </ul>
                <div class="sv-risk-note"><x-guest.icon name="alert" :size="18" /><p>Property investments can be illiquid, and asset values can fall. Only commit capital you can afford to lose.</p></div>
                <a href="{{ route('funding') }}#real-estate" class="btn btn--outline-dark">Explore real estate <x-guest.icon name="arrow-up-right" :size="16" /></a>
            </div>
        </div>
    </section>

    <section class="sv-steps" aria-labelledby="steps-title">
        <div class="container">
            <div class="sv-section__heading sv-section__heading--center">
                <p class="sv-kicker"><span></span>How it works</p>
                <h2 id="steps-title">A straightforward path from account to activity.</h2>
                <p>You can stop after verification and use the dashboard without committing capital.</p>
            </div>
            <ol class="sv-step-grid">
                <li><span>01</span><h3>Create your account</h3><p>Register with your email, phone number and country. No deposit is required to open an account.</p></li>
                <li><span>02</span><h3>Complete verification</h3><p>Submit requested identity details in Security settings so the team can review your account.</p></li>
                <li><span>03</span><h3>Fund and choose</h3><p>Use an enabled payment method, then review the plans and terms available to your account.</p></li>
                <li><span>04</span><h3>Track and request</h3><p>Review activity and submit a withdrawal request when you want to move eligible funds out.</p></li>
            </ol>
            <div class="sv-steps__footer"><a href="{{ route('how_it_works') }}" class="sv-text-link">See the complete process <x-guest.icon name="arrow-up-right" :size="16" /></a></div>
        </div>
    </section>

    <section class="sv-clarity" aria-labelledby="clarity-title">
        <div class="container sv-clarity__grid">
            <div>
                <p class="sv-kicker sv-kicker--light"><span></span>Transparency</p>
                <h2 id="clarity-title">The details belong <em>before</em> the decision.</h2>
                <p>Each product carries its own duration, fee and risk. Review those details next to the confirmation step — not after you have committed.</p>
                <a href="{{ route('terms') }}#risk-disclosure" class="btn btn--lime">Read the risk disclosure <x-guest.icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="sv-clarity__diagram" aria-label="Three steps to review a financial product">
                <div><span>01</span><strong>Read the terms</strong><small>Amount · duration · fee</small></div>
                <i></i>
                <div><span>02</span><strong>Understand the risk</strong><small>Targets are not guarantees</small></div>
                <i></i>
                <div><span>03</span><strong>Decide for yourself</strong><small>Participation is optional</small></div>
                <svg viewBox="0 0 340 110" aria-hidden="true"><path d="M5 87C60 83 60 24 118 30s57 56 113 47S287 18 335 13" fill="none" stroke="#D9EF64" stroke-width="2" stroke-dasharray="5 7"/><circle cx="335" cy="13" r="5" fill="#D9EF64"/></svg>
            </div>
        </div>
    </section>

    <section class="sv-section sv-faq-preview" aria-labelledby="faq-title">
        <div class="container sv-section__split">
            <div class="sv-section__heading">
                <p class="sv-kicker"><span></span>Common questions</p>
                <h2 id="faq-title">Know how it works before you begin.</h2>
                <p>Clear answers about accounts, deposits, investment plans and withdrawals.</p>
            </div>
            <div class="sv-faq-preview__items" data-faq-accordion>
                <details class="sv-accordion" open><summary>Do I have to deposit to create an account?</summary><p>No. Account creation is free. Deposits and product participation are optional.</p></details>
                <details class="sv-accordion"><summary>Are investment returns guaranteed?</summary><p>No. Target ROI figures are estimates, not guarantees. Capital can be lost.</p></details>
                <details class="sv-accordion"><summary>How are withdrawal requests handled?</summary><p>Requests are recorded and reviewed before release. Status is shown in withdrawal history.</p></details>
                <a href="{{ route('faq') }}" class="sv-card-link">Browse all questions <x-guest.icon name="arrow-up-right" :size="15" /></a>
            </div>
        </div>
    </section>

    <section class="sv-final-cta">
        <div class="container sv-final-cta__inner">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Start with a clear view</p><h2>Start with an account,<br><em>not a deposit.</em></h2><p>Create your account, complete verification and look around. Deposits and product participation remain optional.</p></div>
            <div class="sv-final-cta__action"><a href="{{ route('register') }}" class="btn btn--lime btn--lg">Open an account <x-guest.icon name="arrow-right" :size="17" /></a><a href="{{ route('contact') }}" class="sv-text-link sv-text-link--light">Talk to support <x-guest.icon name="arrow-up-right" :size="15" /></a></div>
        </div>
    </section>
</x-guest.layout>
