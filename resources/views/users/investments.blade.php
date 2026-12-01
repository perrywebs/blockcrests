<x-user.layout title="Investments">
    <x-user.page-head eyebrow="<i class='fe fe-trending-up'></i> Portfolio" title="Investments"
        subtitle="Compare available terms, review an estimated profit, and track each investment through maturity.">
        <x-slot:actions>
            <a href="{{ route('user_transactions') }}" class="btn btn-light"><i class="fe fe-list"></i> Transaction history</a>
        </x-slot:actions>
    </x-user.page-head>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="rx-panel mb-4">
        <div class="rx-panel__body">
            <strong>Before investing:</strong> ROI is an estimate, not a guarantee. Investments are purchased from Total Balance.
            When an admin completes an investment, only the admin-approved profit is credited to Total Earnings.
            Any principal return is a separate, optional amount the admin must explicitly approve to Total Balance;
            principal is never silently added to the profit payout.
            Review the plan terms and risk disclosure before proceeding.
            <div class="mt-2">Available Total Balance: <strong>${{ number_format((float) $availableBalance, 2) }}</strong></div>
        </div>
    </div>

    <div class="rx-row">
        @forelse ($plans as $plan)
            <div class="rx-col-6 mb-4">
                <section class="card h-100">
                    <div class="card-header">
                        <div><h2 class="card-title">{{ $plan->name }}</h2><p class="card-subtitle">{{ $plan->description }}</p></div>
                        <span class="rx-chip rx-chip--accent">{{ number_format((float) $plan->roi_percentage, 2) }}% ROI</span>
                    </div>
                    <div class="card-body">
                        <ul class="rx-list">
                            <li class="rx-list__item"><span class="rx-list__label">Investment range</span><span class="rx-list__value">${{ number_format((float)$plan->minimum_amount,2) }} – ${{ number_format((float)$plan->maximum_amount,2) }}</span></li>
                            <li class="rx-list__item"><span class="rx-list__label">Duration</span><span class="rx-list__value">{{ $plan->duration }} {{ $plan->duration_unit }}</span></li>
                            <li class="rx-list__item"><span class="rx-list__label">Example estimated profit</span><span class="rx-list__value">${{ number_format((float)$plan->minimum_amount * (float)$plan->roi_percentage / 100, 2) }}</span></li>
                        </ul>
                        <form class="investment-purchase mt-3" method="post" action="{{ route('user_investment_purchase') }}" data-roi="{{ (float)$plan->roi_percentage }}">
                            @csrf
                            <input type="hidden" name="investment_plan_id" value="{{ $plan->id }}">
                            <label for="investment-amount-{{ $plan->id }}">Amount to invest (USD)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input id="investment-amount-{{ $plan->id }}" name="amount" type="number" step="0.01"
                                    min="{{ $plan->minimum_amount }}" max="{{ $plan->maximum_amount }}" class="form-control investment-amount"
                                    placeholder="{{ number_format((float)$plan->minimum_amount,2) }}" required>
                            </div>
                            <p class="small text-muted mt-2 mb-3">Estimated profit at the stated ROI: <strong>$<span data-estimated-profit>0.00</span></strong></p>
                            <button type="submit" class="btn btn-primary w-100">Invest from Total Balance</button>
                        </form>
                    </div>
                </section>
            </div>
        @empty
            <div class="rx-col-12"><div class="rx-empty"><h2 class="rx-empty__title">No plans are available</h2><p class="rx-empty__text">Please check back later or contact support.</p></div></div>
        @endforelse
    </div>

    <section class="card mt-4">
        <div class="card-header"><div><h2 class="card-title">Your investments</h2><p class="card-subtitle">Principal and admin-approved profit are tracked separately.</p></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Plan</th><th>Principal</th><th>Expected profit</th><th>Maturity</th><th>Status</th><th>Actual profit</th><th>Principal returned</th></tr></thead>
            <tbody>
                @forelse($investments as $investment)
                    <tr>
                        <td>{{ $investment->plan_name }}</td>
                        <td>${{ number_format((float)$investment->principal_amount,2) }}<small class="d-block text-muted">Returned separately only if approved</small></td>
                        <td>${{ number_format((float)$investment->expected_profit,2) }}<small class="d-block text-muted">{{ number_format((float)$investment->roi_percentage,2) }}% estimate</small></td>
                        <td>{{ $investment->matures_at->format('M d, Y') }}</td>
                        <td>{{ ucfirst($investment->status) }}</td>
                        <td>@if($investment->actual_profit !== null)${{ number_format((float)$investment->actual_profit,2) }}@else — @endif</td>
                        <td>${{ number_format((float)$investment->principal_returned_amount,2) }}</td>
                    </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">Your investments will appear here.</td></tr>@endforelse
            </tbody>
        </table></div>
    </section>

    @push('scripts')
        <script>
            document.querySelectorAll('.investment-purchase').forEach(function (form) {
                var input = form.querySelector('.investment-amount');
                var output = form.querySelector('[data-estimated-profit]');
                var roi = Number(form.dataset.roi || 0);
                input.addEventListener('input', function () {
                    var amount = Number(input.value || 0);
                    output.textContent = (amount * roi / 100).toFixed(2);
                });
            });
        </script>
    @endpush
</x-user.layout>
