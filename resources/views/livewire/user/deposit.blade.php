<div>
    <div class="rx-row">
        <div class="rx-col-7">
            <section class="card">
                <div class="card-header">
                    <div><h2 class="card-title">Choose a deposit method</h2><p class="card-subtitle">Only use the network and wallet instructions shown here.</p></div>
                </div>
                <div class="card-body">
                    @if ($methods->isEmpty())
                        <div class="rx-empty">
                            <div class="rx-empty__icon"><i class="fe fe-alert-circle"></i></div>
                            <h3 class="rx-empty__title">No deposit methods available</h3>
                            <p class="rx-empty__text">The administrator has not configured an active deposit destination yet.</p>
                        </div>
                    @else
                        <div class="rx-row mb-3">
                            @foreach ($methods as $method)
                                <div class="rx-col-4 mb-2">
                                    <button type="button" wire:click="$set('payment_method_id', {{ $method->id }})"
                                        class="btn w-100 {{ $payment_method_id === $method->id ? 'btn-primary' : 'btn-light' }}"
                                        aria-pressed="{{ $payment_method_id === $method->id ? 'true' : 'false' }}">
                                        @if ($method->image_url)
                                            <img src="{{ $method->image_url }}" alt="" width="24" height="24" loading="lazy" class="me-2">
                                        @else
                                            <span class="badge bg-secondary me-2">{{ $method->ticker ?: strtoupper(substr($method->name,0,3)) }}</span>
                                        @endif
                                        {{ $method->name }} @if($method->ticker)({{ $method->ticker }})@endif
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        @if ($selectedMethod)
                            <div class="rx-panel mb-4">
                                <div class="rx-panel__head">
                                    <div><h3 class="rx-panel__title">Deposit to {{ $selectedMethod->name }} @if($selectedMethod->ticker)({{ $selectedMethod->ticker }})@endif</h3>
                                        <p class="rx-panel__sub">Confirm the ticker, address and any network instructions before sending.</p></div>
                                </div>
                                <div class="rx-panel__body">
                                    @if ($selectedMethod->wallet_address)
                                        <label class="form-label">Wallet address</label>
                                        <div class="input-group mb-3">
                                            <input id="deposit-wallet-address" class="form-control" value="{{ $selectedMethod->wallet_address }}" readonly>
                                            <button type="button" class="btn btn-light" data-copy-address>Copy</button>
                                        </div>
                                    @endif
                                    @if ($selectedMethod->instructions)
                                        <div class="alert alert-info mb-0">{{ $selectedMethod->instructions }}</div>
                                    @endif
                                </div>
                            </div>

                            <form wire:submit.prevent="deposit">
                                <div class="form-group">
                                    <label for="deposit-amount">Amount (USD)</label>
                                    <div class="input-group"><span class="input-group-text">$</span>
                                        <input id="deposit-amount" type="number" min="0.01" step="0.01" wire:model="amount"
                                            class="form-control" placeholder="0.00" required>
                                    </div>
                                    @error('amount')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="deposit-reference">Transaction hash / payment reference (optional)</label>
                                    <input id="deposit-reference" type="text" wire:model="reference" maxlength="255"
                                        class="form-control" placeholder="Paste the transaction ID after sending">
                                    @error('reference')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="deposit-proof">Payment proof (optional)</label>
                                    <input id="deposit-proof" type="file" wire:model="proof" accept="image/png,image/jpeg,image/webp" class="form-control">
                                    @error('proof')<span class="text-danger">{{ $message }}</span>@enderror
                                </div>
                                <label class="d-flex align-items-start gap-2 mb-3">
                                    <input type="checkbox" wire:model="confirmed" class="mt-1">
                                    <span>I have sent, or am submitting the details for, this payment to the displayed destination.</span>
                                </label>
                                @error('confirmed')<span class="text-danger d-block mb-2">{{ $message }}</span>@enderror
                                <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="deposit,proof">
                                    Submit deposit for confirmation <i class="fe fe-arrow-right"></i><x-spinner />
                                </button>
                                <p class="small text-muted mt-3 mb-0">Your request stays pending until an administrator reviews it. Submission does not credit your balance.</p>
                            </form>
                        @endif
                    @endif
                </div>
            </section>
        </div>

        <div class="rx-col-5">
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Recent deposit requests</h2><p class="card-subtitle">Status updates after administrator review.</p></div></div>
                <div class="card-body p-0">
                    <ul class="rx-list px-3">
                        @forelse($transactions as $transaction)
                            <li class="rx-list__item">
                                <span><strong>{{ $transaction->transaction_asset }}</strong><small class="d-block text-muted">{{ $transaction->created_at->format('M d, Y') }}</small></span>
                                <span class="text-end"><strong>${{ number_format((float)$transaction->transaction_amount,2) }}</strong>
                                    <small class="d-block">{{ config('app.transaction_status')[$transaction->transaction_status] ?? 'Pending' }}</small></span>
                            </li>
                        @empty
                            <li class="rx-list__item text-muted">No deposits submitted yet.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer"><a href="{{ route('user_deposit_history') }}">View deposit history</a></div>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('click', function (event) {
                var button = event.target.closest('[data-copy-address]');
                if (!button) return;
                var field = document.getElementById('deposit-wallet-address');
                if (!field) return;
                field.select();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(field.value).then(function () { button.textContent = 'Copied'; });
                } else {
                    document.execCommand('copy');
                    button.textContent = 'Copied';
                }
            });
        </script>
    @endpush
</div>
