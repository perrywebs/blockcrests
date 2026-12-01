<?php

namespace App\Livewire\User;

use App\Mail\AppMail;
use App\Models\Admin_wallets;
use App\Models\Notifications;
use App\Models\Transactions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class SubDeposit extends Component
{
    use WithFileUploads;

    public string $asset = '';
    public string $amount = '';
    public $proof = null;
    public ?string $modalName = null;

    private function configuredMethods(Admin_wallets $wallet): Collection
    {
        $methods = [
            ['id' => 'bitcoin', 'value' => 'Bitcoin', 'label' => 'Bitcoin BTC', 'prop' => 'btc', 'kind' => 'address'],
            ['id' => 'usdt', 'value' => 'USDT Trc20', 'label' => 'Tether USDT TRC20', 'prop' => 'usdt', 'kind' => 'address'],
            ['id' => 'cashapp', 'value' => 'Cash App', 'label' => 'Cash App', 'prop' => 'cash_app', 'kind' => 'tag'],
            ['id' => 'paypal', 'value' => 'PayPal', 'label' => 'PayPal', 'prop' => 'paypal', 'kind' => 'tag'],
            ['id' => 'zelle', 'value' => 'Zelle', 'label' => 'Zelle', 'prop' => 'zelle', 'kind' => 'tag'],
            ['id' => 'bnb', 'value' => 'BNB Smart Chain (BEP20)', 'label' => 'BNB Smart Chain (BEP20)', 'prop' => 'bnb', 'kind' => 'address'],
            ['id' => 'bch', 'value' => 'Bitcoin Cash BCH', 'label' => 'Bitcoin Cash (BCH)', 'prop' => 'bch', 'kind' => 'address'],
            ['id' => 'ltc', 'value' => 'Litecoin LTC', 'label' => 'Litecoin (LTC)', 'prop' => 'ltc', 'kind' => 'address'],
            ['id' => 'xrp', 'value' => 'Ripple XRP', 'label' => 'XRP', 'prop' => 'xrp', 'kind' => 'address'],
        ];

        return collect($methods)
            ->filter(fn (array $method) => Admin_wallets::addressConfigured($wallet->{$method['prop']}))
            ->values();
    }

    public function updatedAsset(): void
    {
        $wallet = Admin_wallets::configuration();
        $method = $this->configuredMethods($wallet)->firstWhere('value', $this->asset);
        $this->modalName = $method ? '#' . $method['id'] : null;
        $this->resetErrorBag('asset');
    }

    public function sub_deposit()
    {
        $wallet = Admin_wallets::configuration();
        $methods = $this->configuredMethods($wallet);
        $method = $methods->firstWhere('value', $this->asset);

        if (!$method) {
            $this->addError('asset', 'Choose a configured subscription payment method.');
            return;
        }

        $validated = $this->validate([
            'asset' => ['required', Rule::in($methods->pluck('value')->all())],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'min:100', 'max:999999999999.99'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:3000'],
        ], [
            'amount.min' => 'The minimum subscription deposit is $100.',
            'proof.required' => 'Upload proof of payment to submit this request.',
        ]);

        $proofPath = $this->proof->store('proof', 'public');
        $amount = number_format((float) $validated['amount'], 2, '.', '');
        $user = Auth::user();
        $fullName = trim($user->first_name . ' ' . $user->last_name);

        $transaction = DB::transaction(fn () => Transactions::create([
            'user_id' => $user->id,
            'transaction_id' => Str::uuid()->toString(),
            'transaction_date' => now()->toDateString(),
            'transaction_status' => 1,
            'transaction_amount' => $amount,
            'transaction_category' => 3,
            'transaction_proof' => $proofPath,
            'transaction_asset' => $method['label'],
            'transaction_description' => 'Subscription deposit submitted for administrator review.',
        ]));

        try {
            Notifications::create([
                'user_id' => $user->id,
                'notifications_id' => Str::random(),
                'notifications_category' => 'Subscription deposit request',
                'notifications_message' => 'Your subscription deposit request of $' . $amount . ' was submitted for review.',
                'notifications_status' => 'Active',
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            Mail::to($user->email)->send(new AppMail('Subscription deposit request received', [
                'name' => $fullName,
                'title' => 'Subscription deposit request',
                'message' => 'Your subscription deposit request of $' . $amount . ' using ' . e($transaction->transaction_asset)
                    . ' was received. The request remains pending until administrator review and approval.',
            ]));
            Mail::to(config('app.Admin_email'))->send(new AppMail('Subscription deposit request received', [
                'name' => 'Admin',
                'title' => 'Subscription deposit request',
                'message' => $fullName . ' submitted a subscription deposit request of $' . $amount . '.',
            ]));
        } catch (\Throwable $exception) {
            report($exception);
        }

        session()->flash('success', 'Subscription deposit submitted for review.');

        return $this->redirectRoute('user_sub_deposit');
    }

    public function render()
    {
        $wallet = Admin_wallets::configuration();
        $methods = $this->configuredMethods($wallet);

        if ($this->asset !== '' && !$methods->contains('value', $this->asset)) {
            $this->asset = '';
            $this->modalName = null;
        }

        return view('livewire.user.sub-deposit', [
            'admin_wallet' => $wallet,
            'depositMethods' => $methods,
        ]);
    }
}
