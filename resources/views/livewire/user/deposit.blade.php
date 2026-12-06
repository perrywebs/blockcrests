<div class="deposit-flow">
    @push('styles')
        <style>
            .deposit-flow { --deposit-ink: #17233c; --deposit-muted: #748198; --deposit-line: #e7ebf2; --deposit-accent: #3567e8; }
            .deposit-flow__card { overflow: hidden; border: 1px solid var(--deposit-line); border-radius: 18px; box-shadow: 0 12px 35px rgba(28, 43, 74, .06); }
            .deposit-flow__progress { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; padding: 22px 24px; border-bottom: 1px solid var(--deposit-line); background: #fbfcfe; }
            .deposit-flow__step { display: flex; align-items: center; gap: 10px; min-width: 0; color: var(--deposit-muted); }
            .deposit-flow__number { display: grid; flex: 0 0 32px; width: 32px; height: 32px; place-items: center; border: 1px solid #dce2ed; border-radius: 50%; background: #fff; font-size: 13px; font-weight: 700; }
            .deposit-flow__step-label { overflow: hidden; font-size: 13px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
            .deposit-flow__step.is-active, .deposit-flow__step.is-complete { color: var(--deposit-ink); }
            .deposit-flow__step.is-active .deposit-flow__number, .deposit-flow__step.is-complete .deposit-flow__number { border-color: var(--deposit-accent); background: var(--deposit-accent); color: #fff; }
            .deposit-flow__content { max-width: 900px; min-height: 390px; margin: 0 auto; padding: 32px; }
            .deposit-flow__heading { margin: 0 0 8px; color: var(--deposit-ink); font-size: 22px; font-weight: 700; }
            .deposit-flow__intro { margin: 0 0 26px; color: var(--deposit-muted); }
            .deposit-method-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(205px, 1fr)); gap: 14px; }
            .deposit-method { display: flex; width: 100%; min-height: 92px; align-items: center; gap: 14px; padding: 16px; border: 1px solid var(--deposit-line); border-radius: 14px; background: #fff; color: var(--deposit-ink); text-align: left; transition: border-color .15s, box-shadow .15s, background .15s; }
            .deposit-method:hover { border-color: #a9bced; }
            .deposit-method.is-selected { border: 2px solid var(--deposit-accent); background: #f5f8ff; box-shadow: 0 0 0 3px rgba(53, 103, 232, .08); }
            .deposit-method__logo { display: grid; flex: 0 0 46px; width: 46px; height: 46px; place-items: center; overflow: hidden; border-radius: 50%; background: #f1f4f9; color: var(--deposit-accent); font-size: 13px; font-weight: 700; }
            .deposit-method__logo img { width: 100%; height: 100%; object-fit: cover; }
            .deposit-method__name { display: block; font-weight: 700; }
            .deposit-method__ticker { display: block; margin-top: 3px; color: var(--deposit-muted); font-size: 12px; }
            .deposit-method__check { margin-left: auto; color: var(--deposit-accent); }
            .deposit-flow__limits { display: flex; flex-wrap: wrap; gap: 8px 18px; margin-top: 14px; color: var(--deposit-muted); font-size: 13px; }
            .deposit-flow__limits strong { color: var(--deposit-ink); }
            .deposit-flow__selected { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; padding: 14px; border: 1px solid var(--deposit-line); border-radius: 12px; background: #fbfcfe; }
            .deposit-flow__summary { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin: 22px 0; }
            .deposit-flow__summary-item { padding: 17px; border: 1px solid var(--deposit-line); border-radius: 12px; }
            .deposit-flow__summary-label { display: block; margin-bottom: 6px; color: var(--deposit-muted); font-size: 12px; }
            .deposit-flow__summary-value { color: var(--deposit-ink); font-size: 17px; font-weight: 700; overflow-wrap: anywhere; }
            .deposit-wallet { display: grid; grid-template-columns: minmax(0, 1fr); grid-template-areas: "qr" "details"; gap: 18px; margin: 20px 0; padding: 20px; border: 1px solid var(--deposit-line); border-radius: 16px; background: #fbfcfe; }
            .deposit-wallet__details { grid-area: details; min-width: 0; }
            .deposit-wallet__qr { display: grid; grid-area: qr; width: min(100%, 190px); aspect-ratio: 1; place-items: center; justify-self: center; overflow: hidden; padding: 8px; border: 1px solid var(--deposit-line); border-radius: 12px; background: #fff; box-shadow: 0 2px 12px rgba(28, 43, 74, .1); }
            .deposit-wallet__address { display: flex; min-width: 0; align-items: center; gap: 10px; }
            .deposit-wallet__address input { width: 0; min-width: 0; flex: 1 1 auto; overflow: hidden; font-family: monospace; font-size: 13px; text-overflow: ellipsis; }
            .deposit-wallet__address button { flex: 0 0 auto; }
            .deposit-wallet__qr canvas, .deposit-wallet__qr img, .deposit-wallet__qr svg { display: block; width: 100% !important; height: 100% !important; image-rendering: pixelated; }
            .deposit-instructions { margin: 20px 0; padding: 20px; border: 1px solid var(--deposit-line); border-radius: 16px; background: #fbfcfe; }
            .deposit-instructions__heading { display: flex; align-items: center; gap: 9px; margin: 0 0 16px; color: var(--deposit-ink); font-size: 17px; font-weight: 700; }
            .deposit-instructions__heading i { color: #15966a; }
            .deposit-instructions__list { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; }
            .deposit-instructions__step { display: flex; align-items: flex-start; gap: 12px; min-width: 0; padding: 13px; border: 1px solid var(--deposit-line); border-radius: 12px; background: #fff; color: var(--deposit-ink); line-height: 1.55; overflow-wrap: anywhere; }
            .deposit-instructions__number { display: grid; flex: 0 0 28px; width: 28px; height: 28px; place-items: center; border-radius: 50%; background: #e8f6f0; color: #138258; font-size: 13px; font-weight: 700; }
            .deposit-instructions__notice { margin-top: 14px; padding: 14px; border: 1px solid #f1d89a; border-radius: 12px; background: #fff9e9; color: #604b1c; line-height: 1.5; overflow-wrap: anywhere; }
            .deposit-instructions__notice-title { display: block; margin-bottom: 4px; font-weight: 700; }
            .deposit-instructions__custom-warning { display: block; margin-top: 8px; }
            @media (min-width: 641px) {
                .deposit-wallet { grid-template-columns: minmax(0, 1fr) 188px; grid-template-areas: "details qr"; align-items: center; gap: 20px; }
            }
            .deposit-flow__actions { display: flex; justify-content: space-between; gap: 12px; padding: 18px 24px; border-top: 1px solid var(--deposit-line); background: #fbfcfe; }
            .deposit-flow__actions--end { justify-content: flex-end; }
            .deposit-flow__submit { display: inline-flex; min-width: 0; max-width: 100%; min-height: 48px; align-items: center; justify-content: center; gap: 6px; padding: 11px 16px; font-size: clamp(.82rem, 1.5vw, .95rem); line-height: 1.35; text-align: center; white-space: normal; }
            .deposit-flow__submit > span:first-child { min-width: 0; overflow-wrap: anywhere; white-space: normal; }
            .deposit-flow__hint { color: var(--deposit-muted); font-size: 13px; }
            .deposit-history { margin-top: 22px; border-radius: 16px; }
            @media (max-width: 640px) {
                .deposit-flow__progress { gap: 4px; padding: 16px 12px; }
                .deposit-flow__step { flex-direction: column; gap: 5px; text-align: center; }
                .deposit-flow__step-label { max-width: 100%; font-size: 10px; }
                .deposit-flow__content { min-height: 0; padding: 23px 17px; }
                .deposit-flow__heading { font-size: 19px; }
                .deposit-flow__summary { grid-template-columns: 1fr; }
                .deposit-flow__actions { padding: 14px 16px; }
                .deposit-flow__actions .btn { flex: 1; }
                .deposit-flow__actions--payment { flex-direction: column; align-items: stretch; }
                .deposit-flow__actions--payment .deposit-flow__submit { width: 100%; min-height: 52px; padding: 12px 14px; font-size: clamp(.84rem, 4vw, .95rem); }
                .deposit-flow__actions--payment .deposit-flow__back { align-self: flex-start; }
            }
        </style>
    @endpush

    <section class="card deposit-flow__card" aria-label="Crypto deposit">
        <div class="deposit-flow__progress" aria-label="Deposit progress">
            @foreach (['Method', 'Amount', 'Review', 'Payment'] as $index => $label)
                @php($stepNumber = $index + 1)
                <div class="deposit-flow__step {{ $currentStep === $stepNumber ? 'is-active' : '' }} {{ $currentStep > $stepNumber ? 'is-complete' : '' }}"
                    @if ($currentStep === $stepNumber) aria-current="step" @endif>
                    <span class="deposit-flow__number">
                        @if ($currentStep > $stepNumber)<i class="fe fe-check" aria-hidden="true"></i>@else{{ $stepNumber }}@endif
                    </span>
                    <span class="deposit-flow__step-label">{{ $label }}</span>
                </div>
            @endforeach
        </div>

        @if ($currentStep === 1)
            <div class="deposit-flow__content">
                <h2 class="deposit-flow__heading">Choose a cryptocurrency</h2>
                <p class="deposit-flow__intro">Select a supported asset. Confirm its network and wallet details before sending funds.</p>

                @if ($methods->isEmpty())
                    <div class="rx-empty">
                        <div class="rx-empty__icon"><i class="fe fe-alert-circle"></i></div>
                        <h3 class="rx-empty__title">No crypto deposit methods available</h3>
                        <p class="rx-empty__text">An administrator has not configured an active deposit destination yet.</p>
                    </div>
                @else
                    <div class="deposit-method-grid">
                        @foreach ($methods as $method)
                            <button type="button" wire:click="selectMethod({{ $method->id }})"
                                class="deposit-method {{ $payment_method_id === $method->id ? 'is-selected' : '' }}"
                                aria-pressed="{{ $payment_method_id === $method->id ? 'true' : 'false' }}">
                                <span class="deposit-method__logo">
                                    @if ($method->image_url)
                                        <img src="{{ $method->image_url }}" alt="{{ $method->name }} logo" loading="lazy">
                                    @else
                                        {{ strtoupper(substr($method->ticker ?: $method->name, 0, 3)) }}
                                    @endif
                                </span>
                                <span>
                                    <span class="deposit-method__name">{{ $method->name }}</span>
                                    <span class="deposit-method__ticker">{{ $method->ticker ?: 'Cryptocurrency' }}</span>
                                </span>
                                @if ($payment_method_id === $method->id)<i class="fe fe-check-circle deposit-method__check" aria-hidden="true"></i>@endif
                            </button>
                        @endforeach
                    </div>
                    @error('payment_method_id')<div class="text-danger mt-3" role="alert">{{ $message }}</div>@enderror
                    <p class="deposit-flow__hint mt-4 mb-0"><i class="fe fe-shield"></i> Crypto deposits only. Always use the network specified in the payment instructions.</p>
                @endif
            </div>
            <div class="deposit-flow__actions deposit-flow__actions--end">
                <button type="button" class="btn btn-primary" wire:click="continueToNextStep" @disabled($methods->isEmpty())>
                    Continue <i class="fe fe-arrow-right"></i>
                </button>
            </div>
        @elseif ($currentStep === 2)
            <div class="deposit-flow__content">
                <h2 class="deposit-flow__heading">Enter your deposit amount</h2>
                <p class="deposit-flow__intro">Enter the USD value you intend to deposit. Send the equivalent crypto amount using your wallet’s exchange quote.</p>

                @if ($selectedMethod)
                    <div class="deposit-flow__selected">
                        <span class="deposit-method__logo">
                            @if ($selectedMethod->image_url)<img src="{{ $selectedMethod->image_url }}" alt="">@else{{ strtoupper(substr($selectedMethod->ticker ?: $selectedMethod->name, 0, 3)) }}@endif
                        </span>
                        <span><strong>{{ $selectedMethod->name }}</strong><small class="d-block text-muted">{{ $selectedMethod->ticker }}</small></span>
                        <button type="button" class="btn btn-sm btn-light ms-auto" wire:click="previousStep">Change</button>
                    </div>
                @endif

                <div class="form-group">
                    <label for="deposit-amount">Deposit amount (USD)</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input id="deposit-amount" type="number" min="100" max="999999999999.99" step="0.01"
                            wire:model="amount" class="form-control form-control-lg" placeholder="100.00 minimum" inputmode="decimal" required>
                    </div>
                    @error('amount')<span class="text-danger d-block mt-2" role="alert">{{ $message }}</span>@enderror
                    <div class="deposit-flow__limits">
                        <span>Minimum: <strong>$100.00 USD</strong></span>
                        <span>Maximum per request: <strong>$999,999,999,999.99</strong></span>
                    </div>
                </div>
            </div>
            <div class="deposit-flow__actions">
                <button type="button" class="btn btn-light" wire:click="previousStep"><i class="fe fe-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" wire:click="continueToNextStep">Review deposit <i class="fe fe-arrow-right"></i></button>
            </div>
        @elseif ($currentStep === 3)
            <div class="deposit-flow__content">
                <h2 class="deposit-flow__heading">Review your deposit</h2>
                <p class="deposit-flow__intro">Check the asset and amount before continuing to the payment instructions.</p>

                @if ($selectedMethod)
                    <div class="deposit-flow__selected">
                        <span class="deposit-method__logo">
                            @if ($selectedMethod->image_url)<img src="{{ $selectedMethod->image_url }}" alt="">@else{{ strtoupper(substr($selectedMethod->ticker ?: $selectedMethod->name, 0, 3)) }}@endif
                        </span>
                        <span><strong>{{ $selectedMethod->name }}</strong><small class="d-block text-muted">{{ $selectedMethod->ticker }}</small></span>
                    </div>
                    <div class="deposit-flow__summary">
                        <div class="deposit-flow__summary-item">
                            <span class="deposit-flow__summary-label">Cryptocurrency</span>
                            <span class="deposit-flow__summary-value">{{ $selectedMethod->name }}{{ $selectedMethod->ticker ? ' (' . $selectedMethod->ticker . ')' : '' }}</span>
                        </div>
                        <div class="deposit-flow__summary-item">
                            <span class="deposit-flow__summary-label">Deposit amount</span>
                            <span class="deposit-flow__summary-value">${{ number_format((float) $amount, 2) }} USD</span>
                        </div>
                    </div>
                    <div class="alert alert-warning mb-0" role="note">
                        <i class="fe fe-alert-triangle"></i> Only send {{ $selectedMethod->ticker ?: $selectedMethod->name }} using the exact network shown in the next step. Sending another asset or network may result in lost funds.
                    </div>
                @else
                    <div class="alert alert-danger">This payment method is no longer available. Go back and choose another method.</div>
                @endif
            </div>
            <div class="deposit-flow__actions">
                <button type="button" class="btn btn-light" wire:click="previousStep"><i class="fe fe-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary" wire:click="continueToNextStep">Continue to payment <i class="fe fe-arrow-right"></i></button>
            </div>
        @else
            <div class="deposit-flow__content">
                <h2 class="deposit-flow__heading">Complete your payment</h2>
                <p class="deposit-flow__intro">Send your crypto to the destination below, then submit the transaction details for review.</p>

                @if ($selectedMethod)
                    <div class="deposit-flow__selected">
                        <span class="deposit-method__logo">
                            @if ($selectedMethod->image_url)<img src="{{ $selectedMethod->image_url }}" alt="">@else{{ strtoupper(substr($selectedMethod->ticker ?: $selectedMethod->name, 0, 3)) }}@endif
                        </span>
                        <span><strong>{{ $selectedMethod->name }}</strong><small class="d-block text-muted">${{ number_format((float) $amount, 2) }} USD deposit</small></span>
                    </div>

                    @if ($selectedMethod->wallet_address)
                        <div class="deposit-wallet">
                            <div id="deposit-qr" class="deposit-wallet__qr" data-address="{{ $selectedMethod->wallet_address }}"
                                role="img" aria-label="QR code for the {{ $selectedMethod->name }} wallet address"></div>
                            <div class="deposit-wallet__details">
                                <label for="deposit-wallet-address" class="form-label fw-bold">Wallet address</label>
                                <div class="deposit-wallet__address">
                                    <input id="deposit-wallet-address" class="form-control" value="{{ $selectedMethod->wallet_address }}" readonly aria-label="Deposit wallet address">
                                    <button type="button" class="btn btn-light" data-copy-address aria-label="Copy wallet address"><i class="fe fe-copy"></i><span class="d-none d-sm-inline"> Copy</span></button>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($selectedMethod->instructions || $selectedMethod->wallet_address)
                        <section class="deposit-instructions" aria-labelledby="deposit-instructions-heading">
                            <h3 id="deposit-instructions-heading" class="deposit-instructions__heading"><i class="fe fe-list"></i> Payment Instructions</h3>
                            <ol class="deposit-instructions__list">
                                @forelse ($instructionSteps as $instruction)
                                    <li class="deposit-instructions__step">
                                        <span class="deposit-instructions__number">{{ $loop->iteration }}</span>
                                        <span>{{ preg_replace('/^(?:\d+[\.\)]|[-*•])\s*/u', '', $instruction) }}</span>
                                    </li>
                                @empty
                                    <li class="deposit-instructions__step">
                                        <span class="deposit-instructions__number">1</span>
                                        <span>Send only {{ $selectedMethod->ticker ?: $selectedMethod->name }} using the configured deposit destination and network.</span>
                                    </li>
                                    <li class="deposit-instructions__step">
                                        <span class="deposit-instructions__number">2</span>
                                        <span>Keep the transaction hash or payment reference, then submit it below with any proof of payment available.</span>
                                    </li>
                                @endforelse
                            </ol>
                            <div class="deposit-instructions__notice" role="note">
                                <span class="deposit-instructions__notice-title"><i class="fe fe-alert-triangle"></i> Network reminder</span>
                                Only send the selected cryptocurrency using the correct network. Check any required memo or tag before confirming the transfer.
                                @foreach ($instructionWarnings as $warning)
                                    <span class="deposit-instructions__custom-warning">{{ $warning }}</span>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <form wire:submit.prevent="deposit">
                        <div class="form-group">
                            <label for="deposit-reference">Transaction hash / reference <span class="text-muted">(optional)</span></label>
                            <input id="deposit-reference" type="text" wire:model="reference" maxlength="255"
                                class="form-control" placeholder="Paste your transaction ID">
                            @error('reference')<span class="text-danger" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="deposit-proof">Proof of payment <span class="text-muted">(optional)</span></label>
                            <input id="deposit-proof" type="file" wire:model="proof" accept="image/png,image/jpeg,image/webp" class="form-control">
                            <small class="text-muted d-block mt-1">Upload a JPG, PNG, or WebP image up to 2 MB, if available.</small>
                            @error('proof')<span class="text-danger d-block mt-1" role="alert">{{ $message }}</span>@enderror
                        </div>
                        <label class="d-flex align-items-start gap-2 mb-0">
                            <input type="checkbox" wire:model="confirmed" class="mt-1">
                            <span>I confirm I sent, or am submitting the details for, this payment to the displayed destination.</span>
                        </label>
                        @error('confirmed')<span class="text-danger d-block mt-2" role="alert">{{ $message }}</span>@enderror
                        <p class="deposit-flow__hint mt-3 mb-0">Your request remains pending until administrator review. Submission does not credit your balance.</p>
                    </form>
                @else
                    <div class="alert alert-danger">This payment method is no longer available. Go back and choose another method.</div>
                @endif
            </div>
            <div class="deposit-flow__actions deposit-flow__actions--payment">
                <button type="button" class="btn btn-light deposit-flow__back" wire:click="previousStep"><i class="fe fe-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary deposit-flow__submit" wire:click="deposit" wire:loading.attr="disabled" wire:target="deposit,proof">
                    <span>Submit deposit for confirmation</span> <i class="fe fe-arrow-right"></i><x-spinner />
                </button>
            </div>
        @endif
    </section>

    <section class="card deposit-history">
        <div class="card-header">
            <div><h2 class="card-title">Recent deposit requests</h2><p class="card-subtitle mb-0">Requests remain pending until administrator review.</p></div>
            <a href="{{ route('user_deposit_history') }}" class="btn btn-light btn-sm">Full history <i class="fe fe-arrow-right"></i></a>
        </div>
        <div class="card-body p-0">
            <ul class="rx-list px-3 mb-0">
                @forelse($transactions as $transaction)
                    <li class="rx-list__item">
                        <span><strong>{{ $transaction->transaction_asset }}</strong><small class="d-block text-muted">{{ $transaction->created_at->format('M d, Y') }}</small></span>
                        <span class="text-end"><strong>${{ number_format((float) $transaction->transaction_amount, 2) }}</strong>
                            <small class="d-block">{{ config('app.transaction_status')[$transaction->transaction_status] ?? 'Pending' }}</small></span>
                    </li>
                @empty
                    <li class="rx-list__item text-muted">No deposits submitted yet.</li>
                @endforelse
            </ul>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
        <script>
            (function () {
                var root = document.querySelector('.deposit-flow');
                if (!root || !window.QRCode) return;

                var renderDepositQr = function () {
                    var container = root.querySelector('#deposit-qr');
                    if (!container) return;
                    var address = container.getAttribute('data-address') || '';
                    if (!address || container.dataset.qrAddress === address) return;

                    container.dataset.qrAddress = address;
                    container.replaceChildren();
                    new QRCode(container, {
                        text: address,
                        width: 256,
                        height: 256,
                        colorDark: '#111827',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.M
                    });
                };

                renderDepositQr();
                new MutationObserver(renderDepositQr).observe(root, {
                    attributes: true,
                    attributeFilter: ['data-address'],
                    childList: true,
                    subtree: true
                });
            })();

            document.addEventListener('click', function (event) {
                var button = event.target.closest('[data-copy-address]');
                if (!button) return;
                var field = document.getElementById('deposit-wallet-address');
                if (!field) return;
                var copied = function () {
                    button.innerHTML = '<i class="fe fe-check"></i><span class="d-none d-sm-inline"> Copied</span>';
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(field.value).then(copied);
                } else {
                    field.select();
                    document.execCommand('copy');
                    copied();
                }
            });
        </script>
    @endpush
</div>
