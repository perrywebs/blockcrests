<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEmailController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserFinanceController;
use App\Http\Controllers\AdminFinanceController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::view('/', 'home.index')->name('home');
    Route::view('/home', 'home.index')->name('home');
    Route::view('/login',  'auth.login')->name('login');
    Route::view('/funding',  'home.funding')->name('funding');
    Route::view('/about-us', 'home.about')->name('about');
    Route::view('/how-it-works', 'home.how-it-works')->name('how_it_works');
    Route::view('/faq',  'home.faq')->name('faq');
    Route::view('/contact',  'home.contact')->name('contact');
    Route::view('/terms',  'home.terms')->name('terms');
    Route::view('/forgot-password',  'auth.forgot-password')->name('forgot_password');
    Route::get('/password-reset/{email}/{token}',  [UserController::class, 'password_rest'])->name('password_reset');
    Route::post('/password-reset/{email}/{token}',  [UserController::class, 'password_rest'])->name('password_reset_post');
    Route::get('/register', function (Request $request) {
        $code = strtoupper((string) $request->query('ref', ''));
        if ($code !== '' && User::where('referral_code', $code)->where('role', 0)->exists()) {
            session(['registration_referral_code' => $code]);
        }

        return view('auth.register');
    })->name('register');

    // Home Routes 

});


Route::prefix('users')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/', [UserController::class, 'users'])->name('user_dashboard');
        Route::get('/deposit', [UserController::class, 'deposit'])->name('user_deposit');
        Route::get('/sub_deposit', [UserController::class, 'sub_deposit'])->name('user_sub_deposit');
        Route::get('/trade', [UserController::class, 'trade'])->name('user_trade');
        Route::get('/user-swap', [UserController::class, 'user_swap'])->name('user_swap');
        Route::get('/user-crypto-wallets', [UserController::class, 'user_crypto_wallets'])->name('user_crypto_wallets');
        Route::get('/withdraw', [UserController::class, 'withdraw'])->name('user_withdraw');
        Route::get('/ai-plans', [UserController::class, 'ai_plans'])->name('user_ai_plans');
        // Route::put('/ai-plans', [UserController::class, 'ai_plans'])->name('user_ai_plans_put');
        Route::get('/signal-plans', [UserController::class, 'signal_plans'])->name('user_signal_plans');
        Route::get('/status', [UserController::class, 'status'])->name('user_status');
        Route::get('/trade-history', [UserController::class, 'trade_history'])->name('user_trade_history');
        Route::get('/deposit-history', [UserController::class, 'deposit_history'])->name('user_deposit_history');
        Route::get('/withdraw-history', [UserController::class, 'withdraw_history'])->name('user_withdraw_history');
        Route::get('/stake', [UserController::class, 'stake'])->name('user_stake');
        Route::get('/realEstate', [UserController::class, 'realEstate'])->name('user_realEstate');
        Route::get('/card', [UserController::class, 'card'])->name('user_card');
        Route::get('/account-settings', [UserController::class, 'account_settings'])->name('account_settings');
        Route::post('/account-settings', [UserController::class, 'account_settings'])->name('account_settings_update');
        Route::get('/security-settings', [UserController::class, 'security_settings'])->name('security_settings');
        Route::get('/transactions', [UserFinanceController::class, 'transactions'])->name('user_transactions');
        Route::get('/referrals', [UserFinanceController::class, 'referrals'])->name('user_referrals');
        Route::get('/investments', [UserFinanceController::class, 'investments'])->name('user_investments');
        Route::post('/investments', [UserFinanceController::class, 'purchaseInvestment'])->name('user_investment_purchase');
    });
});

Route::prefix('admin')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::middleware('admin')->group(function () {
            Route::get('/', [AdminController::class, 'admin'])->name('admin_dashboard');
            Route::get('/edit-user/{user}', [AdminController::class, 'edit_user'])->name('edit_user');
            Route::post('/edit-user/{user}', [AdminController::class, 'edit_user'])->name('edit_user_post');
            Route::get('/edit-trade/{user}/{trades}', [AdminController::class, 'edit_trade'])->name('edit_trade');
            Route::get('/admin-ai-trade/{user}', [AdminController::class, 'admin_ai_trade'])->name('admin_ai_trade');
            Route::get('/admin-wallets', [AdminController::class, 'admin_wallets'])->name('admin_wallets');
            Route::post('/admin-wallets', [AdminController::class, 'admin_wallets'])->name('admin_wallets_post');

            Route::get('/create-ai-plan', [AdminController::class, 'create_ai_plan'])->name('create_ai_plan');
            Route::delete('/create-ai-plan', [AdminController::class, 'delete_ai_plan'])->name('delete_ai_plan');

            Route::get('/create-signal-plan', [AdminController::class, 'create_signal_plan'])->name('create_signal_plan');
            Route::delete('/create-signal-plan', [AdminController::class, 'delete_signal_plan'])->name('delete_signal_plan');

            Route::get('/create-status-plan', [AdminController::class, 'create_status_plan'])->name('create_status_plan');
            Route::delete('/create-status-plan', [AdminController::class, 'delete_status_plan'])->name('delete_status_plan');

            Route::get('/profile-settings', [AdminController::class, 'profile_settings'])->name('profile_settings');
            Route::post('/profile-settings', [AdminController::class, 'profile_settings'])->name('profile_settings_update');

            Route::get('/bonuses', [AdminFinanceController::class, 'bonuses'])->name('admin_bonuses');
            Route::post('/bonuses/settings', [AdminFinanceController::class, 'saveBonusSettings'])->name('admin_bonus_settings');
            Route::post('/bonuses/award', [AdminFinanceController::class, 'awardBonus'])->name('admin_bonus_award');

            Route::get('/investment-plans', [AdminFinanceController::class, 'investmentPlans'])->name('admin_investment_plans');
            Route::post('/investment-plans', [AdminFinanceController::class, 'saveInvestmentPlan'])->name('admin_investment_plans_save');
            Route::delete('/investment-plans/{plan}', [AdminFinanceController::class, 'deleteInvestmentPlan'])->name('admin_investment_plans_delete');
            Route::get('/investments', [AdminFinanceController::class, 'investments'])->name('admin_investments');
            Route::post('/investments/{investment}/complete', [AdminFinanceController::class, 'completeInvestment'])->name('admin_investment_complete');
            Route::post('/investments/{investment}/close', [AdminFinanceController::class, 'closeInvestment'])->name('admin_investment_close');

            Route::get('/payment-methods', [AdminFinanceController::class, 'paymentMethods'])->name('admin_payment_methods');
            Route::post('/payment-methods', [AdminFinanceController::class, 'savePaymentMethod'])->name('admin_payment_methods_save');
            Route::delete('/payment-methods/{paymentMethod}', [AdminFinanceController::class, 'deletePaymentMethod'])->name('admin_payment_methods_delete');

            Route::get('/email-users', [AdminEmailController::class, 'index'])->name('admin_email_users');
            Route::get('/email-users/search', [AdminEmailController::class, 'search'])->name('admin_email_users_search');
            Route::post('/email-users/preview', [AdminEmailController::class, 'preview'])->name('admin_email_users_preview');
            Route::post('/email-users', [AdminEmailController::class, 'send'])->name('admin_email_users_send');

            Route::delete('/{user}', [AdminController::class, 'delete_user'])->name('delete_user');
        });
    });
});
