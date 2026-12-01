<?php

namespace App\Http\Controllers;

use App\Mail\AppMail;
use App\Models\BonusSetting;
use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Models\Notifications;
use App\Models\PaymentMethod;
use App\Models\Transactions;
use App\Models\User;
use App\Services\BonusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminFinanceController extends Controller
{
    public function bonuses()
    {
        return view('admin.bonuses', [
            'title' => 'Bonus management',
            'admin_data' => auth()->user(),
            'settings' => BonusSetting::orderBy('kind')->get()->keyBy('kind'),
            'users' => User::where('role', 0)->orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'email']),
            'awards' => \App\Models\BonusAward::with(['user', 'referredUser', 'awardedBy'])->latest()->paginate(25),
        ]);
    }

    public function saveBonusSettings(Request $request)
    {
        $validated = $request->validate([
            'welcome.enabled' => ['nullable', 'boolean'],
            'welcome.amount' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'welcome.destination' => ['required', Rule::in(['total_balance', 'total_earnings'])],
            'normal.enabled' => ['nullable', 'boolean'],
            'normal.amount' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'normal.destination' => ['required', Rule::in(['total_balance', 'total_earnings'])],
            'referral.enabled' => ['nullable', 'boolean'],
            'referral.amount' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'referral.destination' => ['required', Rule::in(['total_balance', 'total_earnings'])],
        ]);

        foreach (['welcome', 'normal', 'referral'] as $kind) {
            BonusSetting::updateOrCreate(['kind' => $kind], [
                'enabled' => (bool) ($validated[$kind]['enabled'] ?? false),
                'amount' => number_format((float) $validated[$kind]['amount'], 2, '.', ''),
                'destination' => $validated[$kind]['destination'],
            ]);
        }

        return redirect()->route('admin_bonuses')->with('success', 'Bonus settings saved.');
    }

    public function awardBonus(Request $request, BonusService $bonusService)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 0)],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'destination' => ['required', Rule::in(['total_balance', 'total_earnings'])],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $award = $bonusService->awardManual(
                User::findOrFail($validated['user_id']),
                (float) $validated['amount'],
                $validated['destination'],
                $validated['description'] ?? null,
                auth()->user()
            );
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['award' => $exception->getMessage()])->withInput();
        }

        return redirect()->route('admin_bonuses')->with('success', 'Bonus awarded and recorded in the user transaction history.');
    }

    public function investmentPlans()
    {
        return view('admin.investment-plans', [
            'title' => 'Investment plans',
            'admin_data' => auth()->user(),
            'plans' => InvestmentPlan::withCount('investments')->orderByDesc('created_at')->get(),
            'editPlan' => request()->integer('edit') ? InvestmentPlan::find(request()->integer('edit')) : null,
        ]);
    }

    public function saveInvestmentPlan(Request $request)
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:investment_plans,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'minimum_amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'maximum_amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'roi_percentage' => ['required', 'numeric', 'decimal:0,4', 'min:0', 'max:10000'],
            'duration' => ['required', 'integer', 'min:1', 'max:10000'],
            'duration_unit' => ['required', Rule::in(['days', 'weeks'])],
            'enabled' => ['nullable', 'boolean'],
        ]);

        if ((float) $validated['minimum_amount'] > (float) $validated['maximum_amount']) {
            return back()->withErrors(['maximum_amount' => 'The maximum investment must be at least the minimum.'])->withInput();
        }

        $attributes = $validated;
        unset($attributes['id']);
        $attributes['enabled'] = (bool) ($validated['enabled'] ?? false);

        if (!empty($validated['id'])) {
            InvestmentPlan::whereKey($validated['id'])->update($attributes);
        } else {
            InvestmentPlan::create($attributes);
        }

        return redirect()->route('admin_investment_plans')->with('success', 'Investment plan saved.');
    }

    public function deleteInvestmentPlan(InvestmentPlan $plan)
    {
        $plan->delete();

        return redirect()->route('admin_investment_plans')->with('success', 'Investment plan deleted. Existing investments retain their saved plan terms.');
    }

    public function investments()
    {
        return view('admin.investments', [
            'title' => 'Purchased investments',
            'admin_data' => auth()->user(),
            'investments' => Investment::with(['user', 'plan'])->latest()->paginate(30),
        ]);
    }

    public function completeInvestment(Request $request, Investment $investment)
    {
        $validated = $request->validate([
            'actual_profit' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
            'principal_return_amount' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:999999999999.99'],
        ]);

        $profit = number_format(round((float) $validated['actual_profit'], 2), 2, '.', '');
        $principalReturn = number_format(round((float) ($validated['principal_return_amount'] ?? 0), 2), 2, '.', '');

        $completed = DB::transaction(function () use ($investment, $profit, $principalReturn) {
            $lockedInvestment = Investment::whereKey($investment->id)->lockForUpdate()->firstOrFail();
            if ($lockedInvestment->status !== 'active') {
                return ['ok' => false, 'reason' => 'This investment has already been completed or closed.'];
            }

            if ((int) round((float) $principalReturn * 100) > (int) round((float) $lockedInvestment->principal_amount * 100)) {
                return ['ok' => false, 'reason' => 'A separately returned principal amount cannot exceed the recorded principal.'];
            }

            $user = User::whereKey($lockedInvestment->user_id)->lockForUpdate()->firstOrFail();
            $profitKey = 'investment-profit:' . $lockedInvestment->id;
            $principalKey = 'investment-principal-return:' . $lockedInvestment->id;

            if (Transactions::where('idempotency_key', $profitKey)->exists()
                || Transactions::where('idempotency_key', $principalKey)->exists()) {
                return ['ok' => false, 'reason' => 'This investment already has a payout record.'];
            }

            $user->increment('earnings_balance', $profit);
            if ((float) $principalReturn > 0) {
                $user->increment('balance', $principalReturn);
            }
            $lockedInvestment->update([
                'status' => 'completed',
                'actual_profit' => $profit,
                'principal_returned_amount' => $principalReturn,
                'principal_returned' => (int) round((float) $principalReturn * 100)
                    >= (int) round((float) $lockedInvestment->principal_amount * 100),
                'completed_by' => auth()->id(),
                'completed_at' => now(),
            ]);

            Transactions::create([
                'user_id' => $user->id,
                'transaction_id' => Str::uuid()->toString(),
                'idempotency_key' => $profitKey,
                'transaction_date' => now()->toDateString(),
                'transaction_status' => 2,
                'transaction_amount' => $profit,
                'transaction_category' => 6,
                'transaction_asset' => 'USD',
                'transaction_balance_source' => 'earnings_balance',
                'transaction_description' => 'Admin-approved profit for investment #' . $lockedInvestment->id
                    . '. Principal of $' . number_format((float) $lockedInvestment->principal_amount, 2)
                    . ' is not part of this payout.',
            ]);

            if ((float) $principalReturn > 0) {
                Transactions::create([
                    'user_id' => $user->id,
                    'transaction_id' => Str::uuid()->toString(),
                    'idempotency_key' => $principalKey,
                    'transaction_date' => now()->toDateString(),
                    'transaction_status' => 2,
                    'transaction_amount' => $principalReturn,
                    'transaction_category' => 7,
                    'transaction_asset' => 'USD',
                    'transaction_balance_source' => 'balance',
                    'transaction_description' => 'Separately admin-approved return of investment principal for investment #' . $lockedInvestment->id . '.',
                ]);
            }

            return ['ok' => true, 'user' => $user];
        });

        if (!$completed['ok']) {
            return back()->withErrors(['investment' => $completed['reason']]);
        }

        $completedUser = $completed['user'];
        $fullName = trim($completedUser->first_name . ' ' . $completedUser->last_name);
        try {
            Notifications::create([
                'user_id' => $completedUser->id,
                'notifications_id' => Str::random(),
                'notifications_category' => 'Investment completed',
                'notifications_message' => 'Investment #' . $investment->id . ' completed. $' . $profit
                    . ' profit was credited to Total Earnings; separately approved principal return: $' . $principalReturn . '.',
                'notifications_status' => 'Active',
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            Mail::to($completedUser->email)->send(new AppMail('Investment completed', [
                'name' => $fullName,
                'title' => 'Investment completed',
                'message' => 'Investment #' . $investment->id . ' has been completed. The admin-approved profit of $'
                    . number_format((float) $profit, 2)
                    . ' was credited to Total Earnings. A separately approved principal return of $'
                    . number_format((float) $principalReturn, 2)
                    . ' was credited to Total Balance. Principal and profit are separate transactions; only the amounts entered by the administrator were credited.',
            ]));
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()->route('admin_investments')->with('success', 'Investment completed; the exact approved profit was credited.');
    }

    public function closeInvestment(Investment $investment)
    {
        $closed = DB::transaction(function () use ($investment) {
            $record = Investment::whereKey($investment->id)->lockForUpdate()->firstOrFail();
            if ($record->status !== 'active') {
                return false;
            }

            $record->update([
                'status' => 'closed',
                'completed_by' => auth()->id(),
                'completed_at' => now(),
            ]);

            return true;
        });

        return $closed
            ? redirect()->route('admin_investments')->with('success', 'Investment closed without a payout. The principal was not returned.')
            : back()->withErrors(['investment' => 'This investment is already completed or closed.']);
    }

    public function paymentMethods()
    {
        return view('admin.payment-methods', [
            'title' => 'Payment methods',
            'admin_data' => auth()->user(),
            'methods' => PaymentMethod::withCount('transactions')->orderBy('name')->get(),
            'editMethod' => request()->integer('edit') ? PaymentMethod::find(request()->integer('edit')) : null,
        ]);
    }

    public function savePaymentMethod(Request $request)
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:payment_methods,id'],
            'name' => ['required', 'string', 'max:100'],
            'ticker' => ['nullable', 'string', 'max:20', Rule::unique('payment_methods', 'ticker')->ignore($request->input('id'))],
            'wallet_address' => ['nullable', 'string', 'max:10000'],
            'instructions' => ['nullable', 'string', 'max:10000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'visibility' => ['required', Rule::in(['deposit', 'withdrawal', 'both'])],
            'enabled' => ['nullable', 'boolean'],
        ]);

        $attributes = $validated;
        unset($attributes['id']);
        $attributes['enabled'] = (bool) ($validated['enabled'] ?? false);
        if (in_array($attributes['visibility'], ['withdrawal', 'both'], true) && empty($attributes['ticker'])) {
            return back()->withErrors([
                'ticker' => 'Withdrawal methods must identify a cryptocurrency ticker. Bank details use the separate bank transfer option.',
            ])->withInput();
        }
        if ($attributes['enabled']
            && in_array($attributes['visibility'], ['deposit', 'both'], true)
            && empty($attributes['wallet_address'])
            && empty($attributes['instructions'])) {
            return back()->withErrors([
                'wallet_address' => 'Add a deposit wallet address or payment instructions before enabling deposits.',
            ])->withInput();
        }
        if ($attributes['enabled']
            && empty($attributes['ticker'])
            && empty($attributes['wallet_address'])
            && empty($attributes['instructions'])) {
            return back()->withErrors([
                'wallet_address' => 'Add a ticker, wallet destination or payment instructions before enabling this method.',
            ])->withInput();
        }

        if (!empty($validated['id'])) {
            PaymentMethod::whereKey($validated['id'])->update($attributes);
        } else {
            PaymentMethod::create($attributes);
        }

        return redirect()->route('admin_payment_methods')->with('success', 'Payment method saved.');
    }

    public function deletePaymentMethod(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();

        return redirect()->route('admin_payment_methods')->with('success', 'Payment method deleted; existing transactions remain in history.');
    }
}
