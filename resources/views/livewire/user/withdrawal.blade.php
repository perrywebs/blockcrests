<div>
    <form wire:submit.prevent="handleWithdraw">
        <div class="form-group">
            <label class="form-label">Withdrawal method</label>
            <div class="d-flex gap-2 flex-wrap">
                <label class="btn {{ $withdrawal_type === 'crypto' ? 'btn-primary' : 'btn-light' }}">
                    <input type="radio" class="visually-hidden" wire:model.live="withdrawal_type" value="crypto">
                    <i class="fe fe-globe"></i> Cryptocurrency
                </label>
                <label class="btn {{ $withdrawal_type === 'bank' ? 'btn-primary' : 'btn-light' }}">
                    <input type="radio" class="visually-hidden" wire:model.live="withdrawal_type" value="bank">
                    <i class="fe fe-briefcase"></i> Bank transfer
                </label>
            </div>
            @error('withdrawal_type')<em class="text-danger">{{ $message }}</em>@enderror
        </div>

        @if ($withdrawal_type === 'crypto')
            <div class="form-group">
                <label for="withdraw-crypto-method">Cryptocurrency</label>
                <select id="withdraw-crypto-method" class="form-control form-select" wire:model="payment_method_id" required>
                    <option value="">Select a cryptocurrency</option>
                    @foreach($cryptoMethods as $method)
                        <option value="{{ $method->id }}">{{ $method->name }} @if($method->ticker)({{ $method->ticker }})@endif</option>
                    @endforeach
                </select>
                @error('payment_method_id')<em class="text-danger">{{ $message }}</em>@enderror
                @if($cryptoMethods->isEmpty())<small class="text-muted">No cryptocurrency methods are currently available.</small>@endif
            </div>
            <div class="form-group">
                <label for="withdraw-wallet">Receiving wallet address</label>
                <input id="withdraw-wallet" type="text" class="form-control" wire:model="wallet_address" maxlength="512"
                    placeholder="Enter your receiving wallet address" @required($withdrawal_type === 'crypto')>
                @error('wallet_address')<em class="text-danger">{{ $message }}</em>@enderror
            </div>
        @else
            <div class="form-group">
                <label for="withdraw-bank-name">Bank name</label>
                <input id="withdraw-bank-name" type="text" class="form-control" wire:model="bank_name" maxlength="120"
                    placeholder="Receiving bank" @required($withdrawal_type === 'bank')>
                @error('bank_name')<em class="text-danger">{{ $message }}</em>@enderror
            </div>
            <div class="form-group">
                <label for="withdraw-account-name">Account name</label>
                <input id="withdraw-account-name" type="text" class="form-control" wire:model="account_name" maxlength="120"
                    placeholder="Name on the account" @required($withdrawal_type === 'bank')>
                @error('account_name')<em class="text-danger">{{ $message }}</em>@enderror
            </div>
            <div class="form-group">
                <label for="withdraw-account-number">Account number</label>
                <input id="withdraw-account-number" type="text" inputmode="numeric" class="form-control" wire:model="account_number" maxlength="64"
                    placeholder="Receiving account number" @required($withdrawal_type === 'bank')>
                @error('account_number')<em class="text-danger">{{ $message }}</em>@enderror
            </div>
        @endif

        <div class="form-group">
            <label for="withdraw-amount">Amount (USD)</label>
            <div class="input-group"><span class="input-group-text">$</span>
                <input id="withdraw-amount" type="number" min="500" step="0.01" class="form-control" wire:model="amount"
                    placeholder="Minimum $500" required>
            </div>
            @error('amount')<em class="text-danger">{{ $message }}</em>@enderror
            <span class="input-group-text mt-2">
                <span>Available Total Earnings</span>
                <strong class="ms-auto">${{ number_format((float)auth()->user()->earnings_balance,2) }}</strong>
            </span>
        </div>

        <button wire:loading.attr="disabled" class="btn btn-primary w-100" type="submit">
            <i class="fe fe-send"></i> Request withdrawal <x-spinner />
        </button>
        <p class="small text-muted mt-3 mb-0">Requests are reviewed by an administrator. The requested amount is reserved while pending and returned if declined.</p>
    </form>
</div>
