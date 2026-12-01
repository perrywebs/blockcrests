<x-guest.layout
    title="Frequently asked questions"
    description="Practical answers about registering, verification, deposits, admin-reviewed withdrawals, investment plans, bonuses, referrals and account security."
    image="assets/guest/img/financial-consultation.jpg">

    @php
        $faqGroups = [
            'getting-started' => [
                'title' => 'Getting started',
                'items' => [
                    ['q' => 'How do I create an account?', 'a' => 'Register with your name, email, phone number, country and a password. Account creation is free. You do not need to deposit to register.'],
                    ['q' => 'How do I verify my account?', 'a' => 'Open Security settings from your account and submit the requested identity information and documents. The dashboard shows whether verification is required, pending or approved. Account verification is reviewed by an administrator.'],
                    ['q' => 'How do I get started after registering?', 'a' => 'Sign in, review your balances and available features, and complete any verification requested in Security settings. You can explore the account without depositing. Read a plan’s terms and risks before purchasing.'],
                    ['q' => 'How does the dashboard work?', 'a' => 'The dashboard summarizes Total Balance, Total Earnings, subscription balance and completed withdrawals. Deposit requests, withdrawals and plan activity are also available in their respective history pages; the Transactions page combines account transaction records.'],
                ],
            ],
            'deposits' => [
                'title' => 'Deposits',
                'items' => [
                    ['q' => 'How do I deposit money?', 'a' => 'Open Deposit, select an enabled method and follow its current wallet address or payment instructions. Enter the USD amount and, where available, a transaction hash/reference or proof image. Confirm and submit the request. It remains pending until an administrator reviews and approves or declines it; submitting does not add funds to your balance.'],
                    ['q' => 'Which cryptocurrencies are supported for deposits?', 'a' => 'Deposit choices are managed by the administrator and can change. BTC, USDT and XRP are provided as initial method records, but they only appear after an administrator configures a destination and enables them. Check the ticker, address and network shown on the deposit page before sending.'],
                    ['q' => 'How do I confirm a deposit?', 'a' => 'Use the confirmation checkbox on the deposit form and submit the request after sending or documenting your payment. A transaction reference and proof image are optional fields. The request status appears in Deposit history and changes after administrator review.'],
                    ['q' => 'How long does deposit processing take?', 'a' => 'There is no published processing-time guarantee. Requests are reviewed by an administrator; crypto confirmation time can also depend on the network. The request remains pending until it is approved or declined.'],
                ],
            ],
            'investments' => [
                'title' => 'Investments',
                'items' => [
                    ['q' => 'How do investment plans work?', 'a' => 'Each active plan displays its minimum and maximum, stated ROI percentage and duration. You enter an amount and see an estimated profit before confirming. The estimate is not guaranteed. The purchase amount is deducted from Total Balance and the saved terms and maturity date appear in Investments.'],
                    ['q' => 'How do I choose an investment plan?', 'a' => 'Compare the plan description, amount limits, ROI estimate and duration. Only proceed if the terms and risk are appropriate for you. The server checks that your amount is within the current plan limits and that your Total Balance is sufficient.'],
                    ['q' => 'What are the minimum and maximum investment amounts?', 'a' => 'They are set separately for each plan by the administrator and are shown on the Investments page before purchase.'],
                    ['q' => 'How is ROI calculated?', 'a' => 'The page’s estimate is the investment amount multiplied by the plan ROI percentage. It is an estimate only. When an investment is completed, an administrator enters the actual profit amount; only that exact approved profit is credited to Total Earnings.'],
                    ['q' => 'How long does an investment last?', 'a' => 'The plan’s configured duration is shown in days or weeks and the account displays a maturity date. Investments are not paid out automatically: an administrator must complete or close each investment.'],
                    ['q' => 'How do I receive investment returns?', 'a' => 'When an administrator completes an investment, the exact profit entered is credited to Total Earnings. The administrator may also enter a separate optional principal-return amount, limited to the recorded principal, which is credited to Total Balance and recorded as a separate transaction. Neither amount is calculated or added beyond what the administrator explicitly approves. If an investment is closed without a payout, no profit or principal return is credited.'],
                ],
            ],
            'withdrawals' => [
                'title' => 'Withdrawals',
                'items' => [
                    ['q' => 'How do I withdraw?', 'a' => 'Open Withdrawal, choose Cryptocurrency or Bank transfer, enter the amount and destination details, then submit. The current minimum request is $500 and the amount is reserved from Total Earnings while the request is pending.'],
                    ['q' => 'Can I withdraw to a bank account?', 'a' => 'Yes. Select Bank transfer and enter the bank name, account name and account number. The details are attached to the request for administrator review.'],
                    ['q' => 'Can I withdraw cryptocurrency?', 'a' => 'Yes, if an administrator has enabled a cryptocurrency method for withdrawals. Select the listed asset and provide your receiving wallet address. Check the asset and network carefully; crypto transfers may not be reversible after release.'],
                    ['q' => 'How are withdrawal requests processed?', 'a' => 'Each request is recorded as pending and reviewed by an administrator. If approved, the reserved amount remains deducted; if declined, the reserved amount is returned to Total Earnings. The request status is shown in Withdrawal history. No processing-time guarantee is provided.'],
                ],
            ],
            'bonuses' => [
                'title' => 'Bonuses & referrals',
                'items' => [
                    ['q' => 'How does the welcome bonus work?', 'a' => 'A welcome bonus is credited only when the administrator has enabled it and configured an amount. It is awarded once after successful registration and sent to the configured Total Balance or Total Earnings account. The welcome email states the credited amount, or says no bonus is currently available.'],
                    ['q' => 'How do referral bonuses work?', 'a' => 'Share the referral link shown in Refer a friend. When a new user registers through that link, the configured referral bonus is credited once to the referring account, if the programme is enabled. The destination account is set by the administrator.'],
                    ['q' => 'Where can I see my bonuses?', 'a' => 'Bonus credits are listed on the Transactions page and are also summarized in the Refer a friend page for referral rewards.'],
                ],
            ],
            'security' => [
                'title' => 'Account & security',
                'items' => [
                    ['q' => 'How do I update my profile?', 'a' => 'Use Account settings to update your basic profile details. Use Security settings for account verification and security-related tasks.'],
                    ['q' => 'How do I contact support?', 'a' => 'Use the Contact page or email ' . config('app.Admin_email') . '. Include your account email and a transaction reference when relevant. Never send your password, PIN or one-time code.'],
                    ['q' => 'How is my account protected?', 'a' => 'Passwords are stored as hashes, password recovery uses a one-time reset link, and deposit and withdrawal requests are reviewed before balances are changed or funds are released. Keep your password private. The platform does not currently advertise two-factor authentication.'],
                    ['q' => 'What should I do if I forget my password?', 'a' => 'Use Forgot password to request a reset link at your registered email address. If you no longer have access to that email, contact support.'],
                ],
            ],
        ];
        $faqs = collect($faqGroups)->flatMap(fn ($group) => $group['items'])->values();
    @endphp

    @push('head')
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ])->all(),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <section class="sv-page-hero sv-page-hero--paper">
        <div class="container sv-page-hero__grid">
            <div class="sv-page-hero__copy">
                <nav class="sv-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">FAQ</span></nav>
                <p class="sv-kicker"><span></span>Help centre</p>
                <h1>Good decisions start with <em>good questions.</em></h1>
                <p>Straight answers about the workflows actually available on the platform. If a term or payment instruction is unclear, ask support before sending funds or investing.</p>
                <div class="sv-page-hero__meta"><x-guest.icon name="message" :size="17" /> Need a person? <a href="{{ route('contact') }}">Contact the team</a></div>
            </div>
            <figure class="sv-page-hero__visual">
                <img src="{{ asset('assets/guest/img/financial-consultation.jpg') }}" alt="A couple reviewing financial documents with an advisor" width="1200" height="675" fetchpriority="high">
                <figcaption>Photo by Vitaly Gariev on <a href="https://www.pexels.com/photo/young-couple-meeting-financial-advisor-for-consultation-36729962/" target="_blank" rel="noopener noreferrer">Pexels</a></figcaption>
            </figure>
        </div>
    </section>

    <section class="sv-section sv-faq-section" aria-labelledby="faq-main-title">
        <div class="container sv-faq-layout">
            <aside class="sv-faq-sidebar" aria-label="FAQ categories">
                <span class="sv-overline">Browse topics</span>
                <nav>
                    @foreach($faqGroups as $key => $group)
                        <a href="#{{ $key }}">{{ $group['title'] }} <x-guest.icon name="arrow-up-right" :size="14" /></a>
                    @endforeach
                </nav>
                <div class="sv-faq-sidebar__note"><x-guest.icon name="alert" :size="17" /><p>Plan terms and currently enabled payment methods in your account take precedence over general information here.</p></div>
            </aside>

            <div class="sv-faq-content">
                <div class="sv-faq-heading">
                    <div><p class="sv-kicker"><span></span>Common questions</p><h2 id="faq-main-title">Find the answer you need.</h2></div>
                    <div class="sv-faq-search">
                        <label class="sr-only" for="faq-search-input">Search frequently asked questions</label>
                        <x-guest.icon name="search" :size="18" />
                        <input id="faq-search-input" type="search" placeholder="Search a topic…" data-faq-search autocomplete="off">
                    </div>
                </div>
                <p class="sv-faq-search__status" data-faq-search-status aria-live="polite"></p>

                <div class="sv-faq-groups" data-faq-search-root>
                    @foreach($faqGroups as $key => $group)
                        <section class="sv-faq-group" id="{{ $key }}" data-faq-category aria-labelledby="{{ $key }}-title">
                            <div class="sv-faq-group__heading"><span>{{ sprintf('%02d', $loop->iteration) }}</span><h3 id="{{ $key }}-title">{{ $group['title'] }}</h3></div>
                            <div class="sv-faq-accordion" data-faq-accordion>
                                @foreach($group['items'] as $faq)
                                    <details class="sv-accordion" data-faq-item>
                                        <summary>{{ $faq['q'] }}<span class="sv-accordion__plus" aria-hidden="true"></span></summary>
                                        <div class="sv-accordion__answer"><p>{{ $faq['a'] }}</p></div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
                <div class="sv-faq-no-results" data-faq-no-results hidden>
                    <strong>No matching answer found.</strong> Try a broader search, or <a href="{{ route('contact') }}">contact support</a>.
                </div>
            </div>
        </div>
    </section>

    <section class="sv-risk-band" id="risk" aria-labelledby="risk-title">
        <div class="container sv-risk-band__grid">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Risk, plainly</p><h2 id="risk-title">An estimate is<br><em>not a promise.</em></h2></div>
            <div><p>Investment and digital asset activity can result in loss. Plan ROI is an estimate; actual investment profit is entered by an administrator at completion. Review the terms and risk disclosure before committing funds.</p><p>Principal is not part of the profit payout. Any amount returned is separate and requires explicit administrator approval to Total Balance.</p><a href="{{ route('terms') }}#risk-disclosure" class="sv-text-link sv-text-link--light">Read the full risk disclosure <x-guest.icon name="arrow-up-right" :size="15" /></a></div>
            <img class="sv-risk-band__graphic" src="{{ asset('assets/guest/img/capital-path.svg') }}" alt="Illustrative account allocation graphic, not a financial forecast" width="960" height="680" loading="lazy" decoding="async">
        </div>
    </section>

    <section class="sv-final-cta">
        <div class="container sv-final-cta__inner">
            <div><p class="sv-kicker sv-kicker--light"><span></span>Still have questions?</p><h2>Ask before you commit.</h2><p>Support can explain platform workflows and current account terms, but cannot provide personal investment or tax advice.</p></div>
            <div class="sv-final-cta__action"><a href="{{ route('contact') }}" class="btn btn--lime">Contact support <x-guest.icon name="arrow-right" :size="16" /></a></div>
        </div>
    </section>
</x-guest.layout>
