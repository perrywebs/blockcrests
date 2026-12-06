<?php

namespace App\Livewire\User;

use App\Mail\AppMail;
use App\Models\Notifications;
use App\Models\PaymentMethod;
use App\Models\Transactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Deposit extends Component
{
    use WithFileUploads;

    private const MINIMUM_DEPOSIT = 100;

    public ?int $payment_method_id = null;

    public string $amount = '';

    public string $reference = '';

    public $proof = null;

    public bool $confirmed = false;

    public int $currentStep = 1;

    public function selectMethod(int $paymentMethodId): void
    {
        $this->payment_method_id = $paymentMethodId;
        $this->resetValidation('payment_method_id');
    }

    public function continueToNextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            ]);

            if (! $this->availableMethods()->contains('id', $this->payment_method_id)) {
                $this->addError('payment_method_id', 'This payment method is not currently available.');

                return;
            }

            $this->currentStep = 2;

            return;
        }

        if ($this->currentStep === 2) {
            $this->validate([
                'amount' => $this->amountRules(),
            ], $this->amountMessages());

            $this->currentStep = 3;

            return;
        }

        if ($this->currentStep === 3) {
            $this->validate([
                'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
                'amount' => $this->amountRules(),
            ], $this->amountMessages());

            if (! $this->availableMethods()->contains('id', $this->payment_method_id)) {
                $this->addError('payment_method_id', 'This payment method is no longer available.');
                $this->currentStep = 1;

                return;
            }

            $this->currentStep = 4;
        }
    }

    public function previousStep(): void
    {
        $this->currentStep = max(1, $this->currentStep - 1);
    }

    public function deposit()
    {
        $validated = $this->validate([
            'payment_method_id' => ['required', 'integer', Rule::exists('payment_methods', 'id')],
            'amount' => $this->amountRules(),
            'reference' => ['nullable', 'string', 'max:255'],
            'proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'confirmed' => ['accepted'],
        ], $this->amountMessages());

        $method = PaymentMethod::visibleFor('deposit')
            ->whereKey($validated['payment_method_id'])
            ->where(function ($query) {
                $query->where(function ($address) {
                    $address->whereNotNull('wallet_address')->where('wallet_address', '!=', '');
                })->orWhere(function ($instructions) {
                    $instructions->whereNotNull('instructions')->where('instructions', '!=', '');
                });
            })
            ->first();

        if (! $method) {
            $this->addError('payment_method_id', 'This payment method is not currently available.');

            return;
        }

        $proofPath = $this->proof?->store('proof', 'public');
        $amount = number_format(round((float) $validated['amount'], 2), 2, '.', '');
        $transaction = DB::transaction(function () use ($validated, $method, $proofPath, $amount) {
            return Transactions::create([
                'user_id' => Auth::id(),
                'transaction_id' => Str::uuid()->toString(),
                'transaction_date' => now()->toDateString(),
                'transaction_status' => 1,
                'transaction_amount' => $amount,
                'transaction_category' => 1,
                'transaction_proof' => $proofPath,
                'transaction_asset' => trim($method->name.($method->ticker ? ' ('.$method->ticker.')' : '')),
                'transaction_reference' => $validated['reference'] ?: null,
                'payment_method_id' => $method->id,
                'transaction_description' => 'Deposit submitted for admin review.',
            ]);
        });

        $user = Auth::user();
        $fullName = trim($user->first_name.' '.$user->last_name);
        try {
            Notifications::create([
                'user_id' => $user->id,
                'notifications_id' => Str::random(),
                'notifications_category' => 'Deposit request',
                'notifications_message' => 'Your deposit request of $'.$amount.' was submitted for review.',
                'notifications_status' => 'Active',
            ]);
        } catch (\Throwable $exception) {
            report($exception);
        }

        try {
            Mail::to($user->email)->send(new AppMail('Deposit request received', [
                'name' => $fullName,
                'title' => 'Deposit request',
                'message' => 'Your deposit of $'.$amount.' using '.e($transaction->transaction_asset)
                    .' was received and is pending admin review. It has not been credited yet.',
            ]));
        } catch (\Throwable $exception) {
            report($exception);
        }

        session()->flash('success', 'Deposit submitted for review. Your balance will update only after approval.');

        return $this->redirectRoute('user_deposit');
    }

    public function render()
    {
        $methods = $this->availableMethods();
        $selectedMethod = $methods->firstWhere('id', $this->payment_method_id);
        $instructions = $this->formatPaymentInstructions($selectedMethod);

        return view('livewire.user.deposit', [
            'methods' => $methods,
            'selectedMethod' => $selectedMethod,
            'instructionSteps' => $instructions['steps'],
            'instructionWarnings' => $instructions['warnings'],
            'transactions' => Auth::user()->transactions()->where('transaction_category', 1)->latest()->limit(8)->get(),
        ]);
    }

    private function formatPaymentInstructions(?PaymentMethod $method): array
    {
        $lines = $method?->instructions
            ? array_values(array_filter(array_map('trim', preg_split('/\R+/', trim($method->instructions)))))
            : [];
        $steps = [];
        $warnings = [];

        foreach ($lines as $line) {
            if (preg_match('/\b(?:warning|caution|important|do not|don\'t|never|must not|only send|send only|memo|tag)\b/i', $line)) {
                $warnings[] = $line;
            } else {
                $steps[] = $line;
            }
        }

        return ['steps' => $steps, 'warnings' => $warnings];
    }

    private function amountRules(): array
    {
        return [
            'required',
            'numeric',
            'decimal:0,2',
            'gt:0',
            'min:'.self::MINIMUM_DEPOSIT,
            'max:999999999999.99',
        ];
    }

    private function amountMessages(): array
    {
        return [
            'amount.min' => 'The minimum deposit is $100.00 USD.',
        ];
    }

    private function availableMethods()
    {
        return PaymentMethod::visibleFor('deposit')
            ->where(function ($query) {
                $query->where(function ($address) {
                    $address->whereNotNull('wallet_address')->where('wallet_address', '!=', '');
                })->orWhere(function ($instructions) {
                    $instructions->whereNotNull('instructions')->where('instructions', '!=', '');
                });
            })
            ->orderBy('name')
            ->get();
    }
}
