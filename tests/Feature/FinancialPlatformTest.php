<?php

namespace Tests\Feature;

use App\Livewire\Auth\Register;
use App\Livewire\User\Deposit;
use App\Livewire\User\SubDeposit;
use App\Livewire\User\Withdrawal;
use App\Mail\AppMail;
use App\Models\Admin_wallets;
use App\Models\BonusAward;
use App\Models\BonusSetting;
use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Models\PaymentMethod;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FinancialPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_awards_welcome_and_referral_bonuses_once_to_configured_accounts(): void
    {
        Mail::fake();
        $referrer = $this->user(['referral_code' => 'INVITE1234', 'balance' => 100]);
        BonusSetting::where('kind', 'welcome')->update([
            'enabled' => true,
            'amount' => 20,
            'destination' => 'total_earnings',
        ]);
        BonusSetting::where('kind', 'referral')->update([
            'enabled' => true,
            'amount' => 35,
            'destination' => 'total_balance',
        ]);

        $this->get(route('register', ['ref' => $referrer->referral_code]))->assertOk();
        Livewire::test(Register::class)
            ->set('first_name', 'New')
            ->set('last_name', 'Investor')
            ->set('email', 'new-investor@example.test')
            ->set('phone', '+12025550129')
            ->set('country', 'United States')
            ->set('gender', 'female')
            ->set('password', 'secret123')
            ->set('password_confirmation', 'secret123')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect('/login');

        $newUser = User::where('email', 'new-investor@example.test')->firstOrFail();
        $referrer->refresh();
        $this->assertSame('20.00', $newUser->earnings_balance);
        $this->assertSame('135.00', $referrer->balance);
        $this->assertSame($referrer->id, $newUser->referred_by);
        $this->assertSame(2, BonusAward::count());
        $this->assertSame(2, Transactions::where('transaction_category', 4)->count());

        app(\App\Services\BonusService::class)->awardConfigured('welcome', $newUser);
        app(\App\Services\BonusService::class)->awardConfigured('referral', $referrer, $newUser);

        $this->assertSame(2, BonusAward::count(), 'Repeated registration rewards must be idempotent.');
        $this->assertSame('20.00', $newUser->fresh()->earnings_balance);
        Mail::assertSent(AppMail::class, fn (AppMail $mail) => str_contains($mail->render(), '$20.00'));
        Mail::assertSent(AppMail::class, fn (AppMail $mail) => str_contains($mail->render(), '$35.00'));
        $this->assertStringNotContainsString('secret123', Mail::sent(AppMail::class)->first()->render());
    }

    public function test_admin_can_award_normal_bonus_and_it_is_recorded(): void
    {
        $admin = $this->user(['role' => 1]);
        $customer = $this->user(['email' => 'bonus-customer@example.test']);
        $this->actingAs($admin)->post(route('admin_bonus_settings'), [
            'welcome' => ['enabled' => 1, 'amount' => '20.00', 'destination' => 'total_balance'],
            'normal' => ['enabled' => 1, 'amount' => '10.00', 'destination' => 'total_balance'],
            'referral' => ['enabled' => 1, 'amount' => '15.00', 'destination' => 'total_earnings'],
        ])->assertRedirect(route('admin_bonuses'));
        $this->assertDatabaseHas('bonus_settings', [
            'kind' => 'referral',
            'enabled' => true,
            'amount' => '15.00',
            'destination' => 'total_earnings',
        ]);

        $this->actingAs($admin)->post(route('admin_bonus_award'), [
            'user_id' => $customer->id,
            'amount' => '42.75',
            'destination' => 'total_earnings',
            'description' => 'Service recovery',
        ])->assertRedirect(route('admin_bonuses'));

        $this->assertSame('42.75', $customer->fresh()->earnings_balance);
        $this->assertDatabaseHas('bonus_awards', [
            'user_id' => $customer->id,
            'awarded_by' => $admin->id,
            'kind' => 'normal',
            'description' => 'Service recovery',
        ]);
        $this->assertSame($admin->id, BonusAward::with('awardedBy')->firstOrFail()->awardedBy->id);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'transaction_category' => 4,
            'transaction_amount' => '42.75',
            'transaction_status' => 2,
        ]);
        $this->actingAs($admin)->get(route('admin_bonuses'))
            ->assertOk()
            ->assertSee('Awarded by')
            ->assertSee('Test Customer');
    }

    public function test_crypto_and_bank_withdrawals_reserve_earnings_and_admin_review_is_safe(): void
    {
        Mail::fake();
        $admin = $this->user(['role' => 1]);
        $customer = $this->user(['earnings_balance' => 2000]);
        $crypto = PaymentMethod::where('ticker', 'BTC')->firstOrFail();
        $crypto->update([
            'wallet_address' => 'admin-deposit-address',
            'visibility' => 'withdrawal',
            'enabled' => true,
        ]);

        Livewire::actingAs($customer)->test(Withdrawal::class)
            ->set('withdrawal_type', 'crypto')
            ->set('payment_method_id', $crypto->id)
            ->set('amount', '500.25')
            ->set('wallet_address', 'bc1qcustomerreceivingaddress')
            ->call('handleWithdraw')
            ->assertHasNoErrors();

        Livewire::actingAs($customer)->test(Withdrawal::class)
            ->set('withdrawal_type', 'bank')
            ->set('amount', '500')
            ->set('bank_name', 'Example Bank')
            ->set('account_name', 'Customer Name')
            ->set('account_number', '1234567890')
            ->call('handleWithdraw')
            ->assertHasNoErrors();

        $this->assertSame('999.75', $customer->fresh()->earnings_balance);
        $cryptoRequest = Transactions::where('user_id', $customer->id)->where('transaction_method', 'crypto')->firstOrFail();
        $bankRequest = Transactions::where('user_id', $customer->id)->where('transaction_method', 'bank')->firstOrFail();
        $this->assertSame($crypto->id, $cryptoRequest->payment_method_id);
        $this->assertSame('bc1qcustomerreceivingaddress', $cryptoRequest->transaction_ewallet_address);
        $this->assertSame('Example Bank', json_decode($bankRequest->transaction_ewallet_address, true)['bank_name']);

        $this->actingAs($admin)->post(route('edit_user_post', $customer), [
            'action' => 'approve_transaction',
            'id' => $cryptoRequest->transaction_id,
        ])->assertRedirect(route('edit_user', $customer));
        $this->assertSame(2, (int) $cryptoRequest->fresh()->transaction_status);
        $this->assertSame('999.75', $customer->fresh()->earnings_balance, 'Approval must not debit reserved funds twice.');

        $this->actingAs($admin)->post(route('edit_user_post', $customer), [
            'action' => 'decline_transaction',
            'id' => $bankRequest->transaction_id,
        ])->assertRedirect(route('edit_user', $customer));
        $this->assertSame(3, (int) $bankRequest->fresh()->transaction_status);
        $this->assertSame('1499.75', $customer->fresh()->earnings_balance, 'Declining a request refunds the reserved amount once.');
    }

    public function test_deposit_submission_uses_an_enabled_database_method_and_remains_pending(): void
    {
        Mail::fake();
        Storage::fake('public');
        $customer = $this->user();
        $method = PaymentMethod::where('ticker', 'BTC')->firstOrFail();
        $method->update([
            'wallet_address' => 'bc1qconfigureddepositaddress',
            'instructions' => "Use the Bitcoin network.\nSend BTC to the wallet address shown.\nWarning: Never use another network.",
            'visibility' => 'deposit',
            'enabled' => true,
        ]);

        Livewire::actingAs($customer)->test(Deposit::class)
            ->set('payment_method_id', $method->id)
            ->call('continueToNextStep')
            ->assertSet('currentStep', 2)
            ->set('amount', '100.00')
            ->call('continueToNextStep')
            ->assertHasNoErrors('amount')
            ->assertSet('currentStep', 3)
            ->call('previousStep')
            ->assertSet('currentStep', 2)
            ->call('continueToNextStep')
            ->assertSet('currentStep', 3)
            ->call('continueToNextStep')
            ->assertSet('currentStep', 4)
            ->assertSee('Complete your payment')
            ->assertSee('data-address="bc1qconfigureddepositaddress"', false)
            ->assertSee('Payment Instructions')
            ->assertSee('Network reminder')
            ->assertSee('Use the Bitcoin network.')
            ->assertSee('Warning: Never use another network.')
            ->set('reference', 'tx-reference-123')
            ->set('proof', UploadedFile::fake()->image('deposit-proof.png'))
            ->set('confirmed', true)
            ->call('deposit')
            ->assertHasNoErrors()
            ->assertRedirect(route('user_deposit'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'payment_method_id' => $method->id,
            'transaction_category' => 1,
            'transaction_status' => 1,
            'transaction_reference' => 'tx-reference-123',
            'transaction_amount' => '100.00',
        ]);
        $this->assertSame('0.00', $customer->fresh()->balance);

        $admin = $this->user(['role' => 1]);
        $deposit = Transactions::where('user_id', $customer->id)
            ->where('transaction_category', 1)
            ->firstOrFail();
        Storage::disk('public')->assertExists($deposit->transaction_proof);
        $this->actingAs($admin)->post(route('edit_user_post', $customer), [
            'action' => 'approve_transaction',
            'id' => $deposit->transaction_id,
        ])->assertRedirect(route('edit_user', $customer));
        $this->assertSame('100.00', $customer->fresh()->balance);
        $this->assertSame(2, (int) $deposit->fresh()->transaction_status);

        $this->actingAs($admin)->post(route('edit_user_post', $customer), [
            'action' => 'approve_transaction',
            'id' => $deposit->transaction_id,
        ])->assertSessionHas('error');
        $this->assertSame('100.00', $customer->fresh()->balance, 'A duplicate approval must not credit the deposit twice.');
    }

    public function test_deposits_below_100_are_rejected_during_amount_review_and_final_submission(): void
    {
        $customer = $this->user();
        $method = PaymentMethod::where('ticker', 'BTC')->firstOrFail();
        $method->update([
            'wallet_address' => 'bc1qminimumdepositaddress',
            'visibility' => 'deposit',
            'enabled' => true,
        ]);

        Livewire::actingAs($customer)->test(Deposit::class)
            ->set('payment_method_id', $method->id)
            ->call('continueToNextStep')
            ->set('amount', '99.00')
            ->call('continueToNextStep')
            ->assertHasErrors('amount')
            ->assertSee('min="100"', false)
            ->assertSee('$100.00 USD')
            ->assertSee('The minimum deposit is $100.00 USD.')
            ->assertSet('currentStep', 2)
            ->set('amount', '100.00')
            ->call('continueToNextStep')
            ->assertHasNoErrors('amount')
            ->assertSet('currentStep', 3)
            ->set('amount', '99.00')
            ->call('continueToNextStep')
            ->assertHasErrors('amount')
            ->assertSet('currentStep', 3)
            ->set('confirmed', true)
            ->call('deposit')
            ->assertHasErrors('amount');

        $this->assertDatabaseMissing('transactions', [
            'user_id' => $customer->id,
            'transaction_category' => 1,
        ]);
    }

    public function test_admin_can_create_edit_and_control_payment_method_visibility(): void
    {
        $admin = $this->user(['role' => 1]);
        $customer = $this->user();
        $this->assertDatabaseHas('payment_methods', ['ticker' => 'BTC', 'enabled' => false]);
        $this->assertDatabaseHas('payment_methods', ['ticker' => 'USDT', 'enabled' => false]);
        $this->assertDatabaseHas('payment_methods', ['ticker' => 'XRP', 'enabled' => false]);

        $this->actingAs($admin)->post(route('admin_payment_methods_save'), [
            'name' => 'US Dollar Token',
            'ticker' => 'USDX',
            'wallet_address' => 'T-configured-address',
            'instructions' => 'Use the TRC20 network.',
            'image_url' => 'https://example.test/usdt.png',
            'visibility' => 'deposit',
            'enabled' => 1,
        ])->assertRedirect(route('admin_payment_methods'));

        $method = PaymentMethod::where('ticker', 'USDX')->firstOrFail();
        $this->actingAs($customer)->get(route('user_deposit'))->assertOk()->assertSee('US Dollar Token');
        $this->actingAs($customer)->get(route('user_withdraw'))->assertOk()->assertDontSee('US Dollar Token');

        $this->actingAs($admin)->post(route('admin_payment_methods_save'), [
            'id' => $method->id,
            'name' => 'USDX',
            'ticker' => 'USDX',
            'wallet_address' => 'T-configured-address',
            'instructions' => 'TRC20',
            'image_url' => 'https://example.test/usdt.png',
            'visibility' => 'both',
            'enabled' => 1,
        ])->assertRedirect(route('admin_payment_methods'));

        $this->actingAs($customer)->get(route('user_withdraw'))->assertOk()->assertSee('USDX');
    }

    public function test_admin_can_create_and_edit_investment_plan_terms(): void
    {
        $admin = $this->user(['role' => 1]);
        $this->actingAs($admin)->post(route('admin_investment_plans_save'), [
            'name' => 'Short horizon',
            'description' => 'A sample plan with an explicitly stated term.',
            'minimum_amount' => '100',
            'maximum_amount' => '1000',
            'roi_percentage' => '8.5',
            'duration' => 3,
            'duration_unit' => 'days',
            'enabled' => 1,
        ])->assertRedirect(route('admin_investment_plans'));

        $plan = InvestmentPlan::where('name', 'Short horizon')->firstOrFail();
        $this->assertTrue($plan->enabled);

        $this->actingAs($admin)->post(route('admin_investment_plans_save'), [
            'id' => $plan->id,
            'name' => 'Short horizon revised',
            'description' => 'Updated plan terms.',
            'minimum_amount' => '125',
            'maximum_amount' => '900',
            'roi_percentage' => '7.25',
            'duration' => 2,
            'duration_unit' => 'weeks',
        ])->assertRedirect(route('admin_investment_plans'));

        $this->assertDatabaseHas('investment_plans', [
            'id' => $plan->id,
            'name' => 'Short horizon revised',
            'minimum_amount' => '125.00',
            'maximum_amount' => '900.00',
            'duration_unit' => 'weeks',
            'enabled' => false,
        ]);
    }

    public function test_admin_and_customer_finance_pages_render(): void
    {
        $admin = $this->user(['role' => 1]);
        $this->actingAs($admin)->get(route('admin_dashboard'))
            ->assertOk()
            ->assertSee('assets/css/revamp.css?v=9')
            ->assertSee('assets/guest/brand/mark-light.png')
            ->assertSee('assets/guest/brand/mark-dark.png');
        foreach ([
            'admin_bonuses',
            'admin_investment_plans',
            'admin_investments',
            'admin_payment_methods',
        ] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }

        $customer = $this->user();
        $this->actingAs($customer)->get(route('user_dashboard'))
            ->assertOk()
            ->assertSee('assets/css/royal.css?v=6')
            ->assertSee('assets/guest/brand/mark-light.png')
            ->assertSee('assets/guest/brand/mark-dark.png')
            ->assertSee('rx-rail');
        foreach (['user_investments', 'user_transactions', 'user_referrals'] as $routeName) {
            $this->actingAs($customer)->get(route($routeName))->assertOk();
        }
    }

    public function test_subscription_wallet_page_handles_empty_configuration_and_saved_addresses(): void
    {
        $admin = $this->user(['role' => 1]);
        $customer = $this->user();
        $this->assertDatabaseMissing('admin_wallets', ['id' => 1]);

        $this->actingAs($customer)->get(route('user_sub_deposit'))
            ->assertOk()
            ->assertSee('Subscription deposit is not configured');

        $this->actingAs($admin)->get(route('admin_wallets'))
            ->assertOk()
            ->assertSee('No subscription wallet addresses configured')
            ->assertSee('Bitcoin (BTC)')
            ->assertDontSee('Ethereum');

        $wallet = Admin_wallets::firstOrFail();
        $this->assertSame('', $wallet->btc);

        $this->actingAs($admin)->post(route('admin_wallets_post'), [
            'btc' => 'bc1qsubscriptiondestination',
            'usdt' => 'TSubscriptionDestination',
            'cash_app' => '',
            'paypal' => '',
            'zelle' => '',
            'bnb' => '',
            'bch' => '',
            'ltc' => '',
            'xrp' => '',
        ])->assertRedirect(route('admin_wallets'));

        $this->assertDatabaseHas('admin_wallets', [
            'id' => $wallet->id,
            'btc' => 'bc1qsubscriptiondestination',
            'usdt' => 'TSubscriptionDestination',
        ]);
        $this->actingAs($customer)->get(route('user_sub_deposit'))
            ->assertOk()
            ->assertSee('Bitcoin BTC')
            ->assertSee('bc1qsubscriptiondestination')
            ->assertSee('Tether USDT TRC20');

        Mail::fake();
        Storage::fake('public');
        Livewire::actingAs($customer)->test(SubDeposit::class)
            ->set('asset', 'Bitcoin')
            ->set('amount', '100.00')
            ->set('proof', UploadedFile::fake()->image('subscription-proof.png'))
            ->call('sub_deposit')
            ->assertHasNoErrors()
            ->assertRedirect(route('user_sub_deposit'));
        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'transaction_category' => 3,
            'transaction_asset' => 'Bitcoin BTC',
            'transaction_amount' => '100.00',
            'transaction_status' => 1,
        ]);
    }

    public function test_investment_purchase_and_admin_payout_credit_only_the_approved_profit_once(): void
    {
        Mail::fake();
        $admin = $this->user(['role' => 1]);
        $customer = $this->user(['balance' => 1000]);
        $plan = InvestmentPlan::create([
            'name' => 'Balanced',
            'description' => 'A sample plan for testing.',
            'minimum_amount' => 100,
            'maximum_amount' => 800,
            'roi_percentage' => 20,
            'duration' => 2,
            'duration_unit' => 'days',
            'enabled' => true,
        ]);

        $this->actingAs($customer)->post(route('user_investment_purchase'), [
            'investment_plan_id' => $plan->id,
            'amount' => '500',
        ])->assertRedirect(route('user_investments'));

        $investment = Investment::firstOrFail();
        $this->assertSame('500.00', $investment->principal_amount);
        $this->assertSame('100.00', $investment->expected_profit);
        $this->assertSame('500.00', $customer->fresh()->balance);

        $this->actingAs($customer)->from(route('user_investments'))
            ->post(route('user_investment_purchase'), ['investment_plan_id' => $plan->id, 'amount' => '99'])
            ->assertSessionHasErrors('amount');

        $this->actingAs($admin)->from(route('admin_investments'))
            ->post(route('admin_investment_complete', $investment), [
                'actual_profit' => '73.42',
                'principal_return_amount' => '500.01',
            ])
            ->assertSessionHasErrors('investment');
        $this->assertSame('active', $investment->fresh()->status);
        $this->assertSame('500.00', $customer->fresh()->balance);

        $this->actingAs($admin)->post(route('admin_investment_complete', $investment), [
            'actual_profit' => '73.42',
            'principal_return_amount' => '500.00',
        ])->assertRedirect(route('admin_investments'));

        $this->assertSame('73.42', $customer->fresh()->earnings_balance);
        $this->assertSame('1000.00', $customer->fresh()->balance, 'Principal is returned only because the administrator approved it separately.');
        $this->assertSame('73.42', $investment->fresh()->actual_profit);
        $this->assertSame('500.00', $investment->fresh()->principal_returned_amount);
        $this->assertTrue($investment->fresh()->principal_returned);
        $this->assertSame(1, Transactions::where('idempotency_key', 'investment-profit:'.$investment->id)->count());
        $this->assertDatabaseHas('transactions', [
            'idempotency_key' => 'investment-principal-return:'.$investment->id,
            'transaction_amount' => '500.00',
            'transaction_category' => 7,
            'transaction_balance_source' => 'balance',
        ]);

        $this->actingAs($admin)->from(route('admin_investments'))
            ->post(route('admin_investment_complete', $investment), [
                'actual_profit' => '73.42',
                'principal_return_amount' => '500.00',
            ])
            ->assertSessionHasErrors('investment');
        $this->assertSame('73.42', $customer->fresh()->earnings_balance);
        $this->assertSame('1000.00', $customer->fresh()->balance);
        Mail::assertSent(AppMail::class, fn (AppMail $mail) => str_contains($mail->render(), '$73.42'));
        Mail::assertSent(AppMail::class, fn (AppMail $mail) => str_contains($mail->render(), '$500.00'));
    }

    private function user(array $overrides = []): User
    {
        static $counter = 0;
        $counter++;

        return User::create(array_merge([
            'first_name' => 'Test',
            'last_name' => 'Customer',
            'email' => 'customer-'.$counter.'@example.test',
            'phone' => '+12025550'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
            'balance' => 0,
            'earnings_balance' => 0,
            'sub_balance' => 0,
            'password' => 'secret123',
            'gender' => 'other',
            'country' => 'United States',
            'verify_status' => 0,
            'role' => 0,
            'account_status' => 'None',
        ], $overrides));
    }
}
