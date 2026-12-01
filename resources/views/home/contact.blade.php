<x-guest.layout
    title="Contact us"
    description="Contact the {{ config('app.name') }} support team about accounts, verification, deposits, withdrawals, plans or security. Never send your password."
    image="assets/guest/img/advisor.jpg">
    <section class="sv-page-hero sv-page-hero--green">
        <div class="container sv-page-hero__grid">
            <div class="sv-page-hero__copy">
                <nav class="sv-breadcrumb sv-breadcrumb--light" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span aria-current="page">Contact</span></nav>
                <p class="sv-kicker sv-kicker--light"><span></span>Support</p>
                <h1>Talk to a person <em>before you commit.</em></h1>
                <p>Ask about a fee, withdrawal, verification or plan before you put capital at risk. One clear message with the right context helps the team find the right account.</p>
                <div class="sv-contact-email"><x-guest.icon name="mail" :size="18" /><a href="mailto:{{ config('app.Admin_email') }}">{{ config('app.Admin_email') }}</a></div>
            </div>
            <div class="sv-contact-hero__card">
                <span class="sv-contact-hero__mark"><x-guest.icon name="shield-check" :size="22" /></span>
                <span class="sv-overline">A quick reminder</span>
                <h2>We will never ask for your password.</h2>
                <p>Include your registered email and a transaction reference when relevant. Never send a password, PIN, one-time code or full card details.</p>
                <a href="{{ route('faq') }}" class="sv-text-link">Browse common questions <x-guest.icon name="arrow-up-right" :size="15" /></a>
            </div>
        </div>
    </section>

    <section class="sv-section sv-contact-section">
        <div class="container sv-contact-layout">
            <div class="sv-contact-details">
                <p class="sv-kicker"><span></span>How to reach us</p>
                <h2>Support that answers the question you asked.</h2>
                <p class="sv-contact-details__intro">The team handles account, verification, funding and product questions. Share only information needed to identify the issue.</p>
                <div class="sv-contact-channel"><span><x-guest.icon name="user" :size="19" /></span><div><strong>Account &amp; verification</strong><p>Include the email on your account and the verification status shown in your dashboard.</p></div></div>
                <div class="sv-contact-channel"><span><x-guest.icon name="credit-card" :size="19" /></span><div><strong>Deposits, withdrawals &amp; cards</strong><p>Include the asset, network, amount and date shown in transaction history. Never include a full card number.</p></div></div>
                <div class="sv-contact-channel"><span><x-guest.icon name="lock" :size="19" /></span><div><strong>Security concerns</strong><p>If you see unfamiliar activity, reset your password and contact support promptly.</p></div></div>
                <figure class="sv-contact-photo">
                    <img src="{{ asset('assets/guest/img/advisor.jpg') }}" alt="A support advisor ready to help a client" width="1200" height="750" loading="lazy" decoding="async">
                    <figcaption>Account-specific questions are reviewed by the support team.</figcaption>
                </figure>
            </div>
            <div class="sv-contact-form">
                <div class="sv-contact-form__heading"><p class="sv-kicker"><span></span>Send a message</p><h2>How can we help?</h2><p>Required fields are marked in the form. You will see a confirmation here when your message is sent.</p></div>
                <livewire:home.contact />
            </div>
        </div>
    </section>

    <section class="sv-contact-footer">
        <div class="container">
            <div><x-guest.icon name="file-text" :size="20" /><strong>References help</strong><span>Transaction IDs can speed up an account review.</span></div>
            <div><x-guest.icon name="lock" :size="20" /><strong>Keep credentials private</strong><span>Support will never ask for your password or one-time code.</span></div>
            <div><x-guest.icon name="scale" :size="20" /><strong>Platform support, not advice</strong><span>The team can explain workflows but not your personal financial circumstances.</span></div>
        </div>
    </section>
</x-guest.layout>
