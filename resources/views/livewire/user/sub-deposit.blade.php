<div>
    @if ($depositMethods->isEmpty())
        <div class="rx-panel">
            <div class="rx-panel__body">
                <div class="rx-empty">
                    <div class="rx-empty__icon"><i class="fe fe-wallet"></i></div>
                    <h2 class="rx-empty__title">Subscription deposit is not configured</h2>
                    <p class="rx-empty__text">
                        There are no subscription wallet addresses available yet. Contact support or try again after the administrator configures a destination.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="rx-row">
            <div class="rx-col-7">
                <section class="card">
                    <div class="card-header">
                        <div>
                            <h2 class="card-title">Add funds to your subscription wallet</h2>
                            <p class="card-subtitle">Choose a configured destination and submit payment proof for review.</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" wire:submit.prevent="sub_deposit">
                            <div class="form-group">
                                <label for="subscription-payment-method">Payment method</label>
                                <select id="subscription-payment-method" class="form-control form-select" wire:model.live="asset" required>
                                    <option value="">Select a configured method</option>
                                    @foreach ($depositMethods as $method)
                                        <option value="{{ $method['value'] }}">{{ $method['label'] }}</option>
                                    @endforeach
                                </select>
                                @error('asset')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="subscription-deposit-amount">Amount (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input id="subscription-deposit-amount" type="number" min="100" step="0.01"
                                        wire:model="amount" class="form-control" placeholder="Minimum $100" required>
                                </div>
                                @error('amount')<small class="text-danger">{{ $message }}</small>@enderror
                                <span class="input-group-text mt-2">
                                    <span>Current subscription balance</span>
                                    <strong class="ms-auto">${{ number_format((float) auth()->user()->sub_balance, 2) }}</strong>
                                </span>
                            </div>

                            @if ($modalName)
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal"
                                    data-bs-target="{{ $modalName }}">
                                    Continue to payment <i class="fe fe-arrow-right"></i>
                                </button>
                            @else
                                <button type="button" class="btn btn-light w-100" disabled>Select a payment method first</button>
                            @endif
                        </form>
                    </div>
                </section>
            </div>

            <div class="rx-col-5">
                <section class="rx-panel">
                    <div class="rx-panel__head">
                        <div>
                            <h2 class="rx-panel__title">Subscription wallet</h2>
                            <p class="rx-panel__sub">Used for eligible plan purchases and account upgrades.</p>
                        </div>
                        <span class="rx-stat__icon rx-stat__icon--accent"><i class="fe fe-layers"></i></span>
                    </div>
                    <div class="rx-panel__body">
                        <p class="rx-help mb-0">Your submitted request appears in deposit history and is credited only after administrator review.</p>
                        <a class="btn btn-light mt-3" href="{{ route('user_deposit_history') }}">View deposit history</a>
                    </div>
                </section>
            </div>
        </div>

        <form method="post" wire:submit.prevent="sub_deposit">
            @foreach ($depositMethods as $method)
                @php($walletAddress = $admin_wallet->{$method['prop']})
                <div class="modal fade" wire:ignore.self id="{{ $method['id'] }}" tabindex="-1"
                    aria-labelledby="{{ $method['id'] }}-title" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="rx-modal__title-block">
                                    <h2 class="modal-title" id="{{ $method['id'] }}-title">Deposit {{ $method['label'] }}</h2>
                                    <p>Send funds to the saved subscription address, then attach your proof.</p>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="rx-pay">
                                    <div>
                                        <label class="form-label">{{ $method['kind'] === 'tag' ? 'Payment tag / handle' : 'Wallet address' }}</label>
                                        <div class="rx-pay__address">
                                            <span class="rx-pay__addr" id="rx-sub-addr-{{ $method['id'] }}">{{ $walletAddress }}</span>
                                            <button type="button" class="rx-pay__copy"
                                                onclick="copyAddress('rx-sub-addr-{{ $method['id'] }}')"
                                                aria-label="Copy subscription address">
                                                <i class="fe fe-copy"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @if ($method['kind'] === 'address')
                                        <div class="rx-pay__qr">
                                            <img src="https://chart.googleapis.com/chart?chs=225x225&amp;chld=L|2&amp;cht=qr&amp;chl={{ urlencode($walletAddress) }}"
                                                alt="QR code for {{ $method['label'] }}">
                                        </div>
                                    @endif
                                    <div>
                                        <label for="subscription-proof-{{ $method['id'] }}" class="form-label">Proof of payment (required)</label>
                                        <input id="subscription-proof-{{ $method['id'] }}" type="file" wire:model="proof"
                                            accept="image/png,image/jpeg" class="form-control" required>
                                        @error('proof')<small class="text-danger d-block mt-2">{{ $message }}</small>@enderror
                                        <small class="text-muted d-block mt-2">JPG or PNG, up to 3 MB.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Back</button>
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="sub_deposit,proof">
                                    Submit for review <x-spinner />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </form>
    @endif
</div>
