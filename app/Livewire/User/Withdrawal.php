<?php

namespace App\Livewire\User;

use App\Mail\AppMail;
use App\Models\Notifications;
use App\Models\PaymentMethod;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Withdrawal extends Component
{
    public string $withdrawal_type = 'crypto';
    public ?int $payment_method_id = null;
    public string $amount = '';
    public string $wallet_address = '';
    public string $bank_name = '';
    public string $account_name = '';
    public string $account_number = '';

    public function handleWithdraw()
    {
        $validated = $this->validate([
            'withdrawal_type' => ['required', Rule::in(['crypto', 'bank'])],
            'payment_method_id' => ['nullable', 'required_if:withdrawal_type,crypto', 'integer', Rule::exists('payment_methods', 'id')],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:500', 'max:999999999999.99'],
            'wallet_address' => ['nullable', 'required_if:withdrawal_type,crypto', 'string', 'min:12', 'max:512'],
            'bank_name' => ['nullable', 'required_if:withdrawal_type,bank', 'string', 'min:2', 'max:120'],
            'account_name' => ['nullable', 'required_if:withdrawal_type,bank', 'string', 'min:2', 'max:120'],
            'account_number' => ['nullable', 'required_if:withdrawal_type,bank', 'string', 'min:4', 'max:64'],
        ], [
            'amount.min' => 'The minimum withdrawal amount is $500.',
            'wallet_address.required_if' => 'Enter the wallet address where you want to receive the withdrawal.',
            'bank_name.required_if' => 'Enter the receiving bank name.',
            'account_name.required_if' => 'Enter the bank account holder name.',
            'account_number.required_if' => 'Enter the receiving bank account number.',
        ]);

        $method = null;
        if ($validated['withdrawal_type'] === 'crypto') {
            $method = PaymentMethod::visibleFor('withdrawal')
                ->whereNotNull('ticker')
                ->where('ticker', '!=', '')
                ->whereKey($validated['payment_method_id'])
                ->first();

            if (!$method) {
                $this->addError('payment_method_id', 'This cryptocurrency withdrawal method is unavailable.');
                return;
            }
        }

        $details = $validated['withdrawal_type'] === 'bank'
            ? json_encode([
                'bank_name' => $validated['bank_name'],
                'account_name' => $validated['account_name'],
                'account_number' => $validated['account_number'],
            ], JSON_THROW_ON_ERROR)
            : $validated['wallet_address'];

        $amountCents = (int) round((float) $validated['amount'] * 100);
        $user = DB::transaction(function () use ($validated, $method, $details, $amountCents) {
            $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
            $availableCents = (int) round((float) $user->earnings_balance * 100);
            if ($amountCents > $availableCents) {
                $this->addError('amount', 'Your Total Earnings balance is not sufficient for this withdrawal.');
                return null;
            }

            // Reserve funds on request; approval changes status only. Declined requests are refunded.
            $user->update([
                'earnings_balance' => number_format(($availableCents - $amountCents) / 100, 2, '.', ''),
            ]);

            $asset = $method
                ? trim($method->name . ($method->ticker ? ' (' . $method->ticker . ')' : ''))
                : 'Bank transfer';

            Transactions::create([
                'user_id' => $user->id,
                'transaction_id' => Str::uuid()->toString(),
                'transaction_date' => now()->toDateString(),
                'transaction_status' => 1,
                'transaction_amount' => number_format($amountCents / 100, 2, '.', ''),
                'transaction_category' => 2,
                'transaction_ewallet_address' => $details,
                'transaction_asset' => $asset,
                'transaction_method' => $validated['withdrawal_type'],
                'transaction_balance_source' => 'earnings_balance',
                'payment_method_id' => $method?->id,
                'transaction_description' => 'Withdrawal amount reserved from Total Earnings pending admin review.',
            ]);

            return $user;
        });

        if (!$user) {
            return;
        }

        $amount = number_format($amountCents / 100, 2);
        $fullName = trim($user->first_name . ' ' . $user->last_name);
        try {
            Notifications::create([
                'user_id' => $user->id,
                'notifications_id' => Str::random(),
                'notifications_category' => 'Withdrawal request',
                'notifications_message' => 'Your $' . $amount . ' withdrawal request was submitted for review.',
                'notifications_status' => 'Active',
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            Mail::to($user->email)->send(new AppMail('Withdrawal request received', [
                'name' => $fullName,
                'title' => 'Withdrawal request',
                'message' => 'Your $' . $amount . ' ' . $validated['withdrawal_type']
                    . ' withdrawal request was submitted. The amount is reserved from Total Earnings while it is under admin review.',
            ]));
            Mail::to(config('app.Admin_email'))->send(new AppMail('Withdrawal request received', [
                'name' => 'Admin',
                'title' => 'Customer withdrawal request',
                'message' => $fullName . ' submitted a $' . $amount . ' ' . $validated['withdrawal_type'] . ' withdrawal request.',
            ]));
        } catch (\Throwable $exception) {
            report($exception);
        }

        session()->flash('success', 'Withdrawal request submitted. The amount is reserved until the request is approved or declined.');

        return $this->redirectRoute('user_withdraw');
    }

    public function render()
    {
        return view('livewire.user.withdrawal', [
            'cryptoMethods' => PaymentMethod::visibleFor('withdrawal')
                ->whereNotNull('ticker')
                ->where('ticker', '!=', '')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
