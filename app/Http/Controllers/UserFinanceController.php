<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use App\Models\InvestmentPlan;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserFinanceController extends Controller
{
    public function transactions()
    {
        return view('users.transactions', [
            'title' => 'Transaction history',
            'transactions' => auth()->user()->transactions()->latest()->paginate(25),
        ]);
    }

    public function referrals()
    {
        $user = auth()->user();
        if (!$user->referral_code) {
            $user->update(['referral_code' => User::generateReferralCode()]);
            $user->refresh();
        }

        return view('users.referrals', [
            'title' => 'Referral programme',
            'referrals' => $user->referrals()->with('bonusAwards')->latest()->get(),
            'awards' => $user->bonusAwards()->where('kind', 'referral')->latest()->get(),
            'referralUrl' => route('register', ['ref' => $user->referral_code]),
        ]);
    }

    public function investments()
    {
        return view('users.investments', [
            'title' => 'Investments',
            'plans' => InvestmentPlan::where('enabled', true)->orderBy('minimum_amount')->get(),
            'investments' => auth()->user()->investments()->latest()->get(),
            'availableBalance' => auth()->user()->balance,
        ]);
    }

    public function purchaseInvestment(Request $request)
    {
        $validated = $request->validate([
            'investment_plan_id' => ['required', 'integer', 'exists:investment_plans,id'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
        ]);

        DB::transaction(function () use ($validated) {
            $plan = InvestmentPlan::whereKey($validated['investment_plan_id'])
                ->where('enabled', true)
                ->lockForUpdate()
                ->firstOrFail();
            $user = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $amountCents = (int) round((float) $validated['amount'] * 100);
            $minimumCents = (int) round((float) $plan->minimum_amount * 100);
            $maximumCents = (int) round((float) $plan->maximum_amount * 100);
            $availableCents = (int) round((float) $user->balance * 100);

            if ($amountCents < $minimumCents || $amountCents > $maximumCents) {
                throw ValidationException::withMessages([
                    'amount' => sprintf(
                        'Enter an amount between $%s and $%s for this plan.',
                        number_format((float) $plan->minimum_amount, 2),
                        number_format((float) $plan->maximum_amount, 2)
                    ),
                ]);
            }
            if ($amountCents > $availableCents) {
                throw ValidationException::withMessages(['amount' => 'Your Total Balance is not sufficient for this investment.']);
            }

            $principal = number_format($amountCents / 100, 2, '.', '');
            $expectedProfit = number_format(
                round(($amountCents / 100) * (float) $plan->roi_percentage / 100, 2),
                2,
                '.',
                ''
            );
            $maturesAt = $plan->duration_unit === 'weeks'
                ? now()->addWeeks((int) $plan->duration)
                : now()->addDays((int) $plan->duration);
            $investment = Investment::create([
                'user_id' => $user->id,
                'investment_plan_id' => $plan->id,
                'plan_name' => $plan->name,
                'principal_amount' => $principal,
                'roi_percentage' => $plan->roi_percentage,
                'expected_profit' => $expectedProfit,
                'purchased_from' => 'balance',
                'matures_at' => $maturesAt,
                'status' => 'active',
            ]);

            $user->update(['balance' => number_format(($availableCents - $amountCents) / 100, 2, '.', '')]);

            Transactions::create([
                'user_id' => $user->id,
                'transaction_id' => Str::uuid()->toString(),
                'idempotency_key' => 'investment-principal:' . $investment->id,
                'transaction_date' => now()->toDateString(),
                'transaction_status' => 2,
                'transaction_amount' => $principal,
                'transaction_category' => 5,
                'transaction_asset' => 'USD',
                'transaction_balance_source' => 'balance',
                'transaction_description' => 'Investment principal allocated to ' . $plan->name . '. Principal is not included in the completion profit payout.',
            ]);
        });

        return redirect()->route('user_investments')->with('success', 'Investment created. Its terms and maturity date are shown below.');
    }
}
