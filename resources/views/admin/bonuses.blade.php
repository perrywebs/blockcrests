<x-admin.layout title="Bonus management">
    <div class="rg-page-head">
        <div>
            <span class="rg-eyebrow"><i class="fe fe-gift"></i> Customer rewards</span>
            <h1>Bonuses &amp; referrals</h1>
            <p>Configure reward amounts and destinations. Each credit is recorded in the customer ledger.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin_bonus_settings') }}" method="post">
        @csrf
        <div class="row">
            @foreach (['welcome' => 'Welcome bonus', 'normal' => 'Normal bonus', 'referral' => 'Referral bonus'] as $kind => $label)
                @php($setting = $settings->get($kind))
                <div class="col-lg-4 mb-4">
                    <section class="card h-100">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">{{ $label }}</h2>
                                <p class="rg-panel__sub mb-0">
                                    @if ($kind === 'welcome') Credited after a new account is created.
                                    @elseif ($kind === 'referral') Credited to the referring account after a referred user registers.
                                    @else Admin-triggered one-off customer awards.@endif
                                </p>
                            </div>
                        </div>
                        <div class="card-body">
                            <label class="d-flex align-items-center gap-2 mb-4">
                                <input type="checkbox" name="{{ $kind }}[enabled]" value="1"
                                    @checked(old($kind . '.enabled', $setting?->enabled))>
                                <span>Enable this bonus</span>
                            </label>
                            <div class="form-group">
                                <label for="{{ $kind }}-amount">Bonus amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input id="{{ $kind }}-amount" class="form-control" type="number" min="0"
                                        step="0.01" name="{{ $kind }}[amount]"
                                        value="{{ old($kind . '.amount', $setting?->amount ?? '0.00') }}" required>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label for="{{ $kind }}-destination">Destination account</label>
                                <select id="{{ $kind }}-destination" class="form-control form-select"
                                    name="{{ $kind }}[destination]" required>
                                    <option value="total_balance" @selected(old($kind . '.destination', $setting?->destination) === 'total_balance')>Total Balance</option>
                                    <option value="total_earnings" @selected(old($kind . '.destination', $setting?->destination) === 'total_earnings')>Total Earnings</option>
                                </select>
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-primary"><i class="fe fe-save"></i> Save bonus settings</button>
        </div>
    </form>

    <section class="card mb-4">
        <div class="card-header">
            <div>
                <h2 class="card-title">Award a normal bonus</h2>
                <p class="rg-panel__sub mb-0">The configured normal bonus must be enabled. The amount and destination can be chosen for each award.</p>
            </div>
        </div>
        <form action="{{ route('admin_bonus_award') }}" method="post">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 form-group">
                        <label for="bonus-user">Customer</label>
                        <select id="bonus-user" name="user_id" class="form-control form-select" required>
                            <option value="">Select a customer</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                    {{ $user->first_name }} {{ $user->last_name }} · {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 form-group">
                        <label for="bonus-award-amount">Amount</label>
                        <input id="bonus-award-amount" name="amount" type="number" min="0.01" step="0.01"
                            value="{{ old('amount', $settings->get('normal')?->amount ?? '') }}" class="form-control" required>
                    </div>
                    <div class="col-lg-3 form-group">
                        <label for="bonus-award-destination">Destination</label>
                        <select id="bonus-award-destination" name="destination" class="form-control form-select" required>
                            <option value="total_balance" @selected(old('destination', $settings->get('normal')?->destination) === 'total_balance')>Total Balance</option>
                            <option value="total_earnings" @selected(old('destination', $settings->get('normal')?->destination) === 'total_earnings')>Total Earnings</option>
                        </select>
                    </div>
                    <div class="col-lg-3 form-group">
                        <label for="bonus-description">Reason (optional)</label>
                        <input id="bonus-description" name="description" value="{{ old('description') }}"
                            maxlength="500" class="form-control" placeholder="Reason shown in transaction history">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end">
                <button class="btn btn-primary" type="submit" @disabled(!$settings->get('normal')?->enabled)>
                    <i class="fe fe-plus"></i> Award bonus
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <div><h2 class="card-title">Bonus audit history</h2><p class="rg-panel__sub mb-0">System and admin awards, recipients and credited accounts.</p></div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Date</th><th>Customer</th><th>Type</th><th>Amount</th><th>Destination</th><th>Awarded by</th><th>Reason</th></tr></thead>
                <tbody>
                    @forelse ($awards as $award)
                        <tr>
                            <td>{{ $award->created_at->format('M d, Y H:i') }}</td>
                            <td>{{ $award->user?->first_name }} {{ $award->user?->last_name }}<small class="d-block text-muted">{{ $award->user?->email }}</small></td>
                            <td>{{ ucfirst($award->kind) }} @if($award->referred_user_id)<small class="d-block text-muted">Referral: {{ $award->referredUser?->email }}</small>@endif</td>
                            <td>${{ number_format((float) $award->amount, 2) }}</td>
                            <td>{{ $award->destination === 'total_earnings' ? 'Total Earnings' : 'Total Balance' }}</td>
                            <td>{{ $award->awardedBy ? trim($award->awardedBy->first_name . ' ' . $award->awardedBy->last_name) : 'System' }}</td>
                            <td>{{ $award->description ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No bonuses have been awarded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $awards->links() }}</div>
    </section>
</x-admin.layout>
