<?php

namespace Tests\Feature;

use Tests\TestCase;

class GuestPagesTest extends TestCase
{
    public function test_all_public_guest_pages_render_with_the_shared_brand_shell(): void
    {
        foreach (['/', '/home', '/about-us', '/how-it-works', '/funding', '/faq', '/contact', '/terms', '/login', '/register', '/forgot-password'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee(config('app.name'))
                ->assertSee('assets/guest/css/guest.css');
        }
    }

    public function test_faq_content_is_searchable_and_matches_current_financial_workflows(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertSee('data-faq-search')
            ->assertSee('How does the welcome bonus work?')
            ->assertSee('principal-return amount')
            ->assertSee('There is no published processing-time guarantee')
            ->assertSee('USDT and XRP are provided as initial method records');
    }

    public function test_public_page_sharing_metadata_uses_the_production_brand_asset(): void
    {
        $socialImage = rtrim(config('app.url'), '/') . '/assets/guest/img/social-share.png';

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta property="og:image" content="' . $socialImage . '">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="icon"', false)
            ->assertSee(rtrim(config('app.url'), '/') . '/', false)
            ->assertSee('assets/guest/img/property-blockcrests.jpg', false)
            ->assertDontSee('assets/guest/img/property.jpg', false);
    }

    public function test_new_about_and_process_pages_keep_existing_platform_workflows(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('supported crypto wallets')
            ->assertSee('MCF Group FZCO');

        $this->get(route('how_it_works'))
            ->assertOk()
            ->assertSee('does not require a deposit')
            ->assertSee('The exact profit entered is credited to Total Earnings')
            ->assertSee('Withdrawal requests use Total Earnings');
    }
}
