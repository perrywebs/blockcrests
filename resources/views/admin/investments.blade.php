<x-admin.layout title="Purchased investments">
    <div class="rg-page-head">
        <div><span class="rg-eyebrow"><i class="fe fe-trending-up"></i> Investment operations</span><h1>Purchased investments</h1>
            <p>Review principal, saved plan terms and maturity. Only the exact profit you approve is credited to Total Earnings. Any principal return must be entered separately and is credited to Total Balance.</p></div>
    </div>
    @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <section class="card">
        <div class="card-header"><div><h2 class="card-title">Investment ledger</h2><p class="rg-panel__sub mb-0">Status, actual payout and maturity dates are audit-visible.</p></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Customer</th><th>Plan</th><th>Principal</th><th>ROI / expected profit</th><th>Maturity</th><th>Status</th><th>Approved profit / action</th></tr></thead>
            <tbody>
                @forelse($investments as $investment)
                    <tr>
                        <td>{{ $investment->user?->first_name }} {{ $investment->user?->last_name }}<small class="d-block text-muted">{{ $investment->user?->email }}</small></td>
                        <td>{{ $investment->plan_name }}</td>
                        <td>${{ number_format((float)$investment->principal_amount,2) }}<small class="d-block text-muted">Principal is separate</small></td>
                        <td>{{ number_format((float)$investment->roi_percentage,2) }}%<small class="d-block text-muted">Expected profit ${{ number_format((float)$investment->expected_profit,2) }}</small></td>
                        <td>{{ $investment->matures_at->format('M d, Y H:i') }}</td>
                        <td>{{ ucfirst($investment->status) }}</td>
                        <td style="min-width:260px">
                            @if($investment->status === 'active')
                                <form method="post" action="{{ route('admin_investment_complete', $investment) }}" class="d-flex flex-column gap-2 mb-2">
                                    @csrf
                                    <input aria-label="Actual approved profit" name="actual_profit" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="Profit only" required>
                                    <input aria-label="Separately approved principal return" name="principal_return_amount" type="number" min="0" max="{{ $investment->principal_amount }}" step="0.01" class="form-control form-control-sm" placeholder="Principal return (optional; max ${{ number_format((float)$investment->principal_amount,2) }})">
                                    <button class="btn btn-primary btn-sm text-nowrap" type="submit">Complete</button>
                                    <small class="text-muted">Profit credits Total Earnings. Any amount entered above is separately credited to Total Balance.</small>
                                </form>
                                <form method="post" action="{{ route('admin_investment_close', $investment) }}">
                                    @csrf
                                    <button class="btn btn-outline-secondary btn-sm" type="submit">Close without payout</button>
                                </form>
                            @else
                                ${{ number_format((float)($investment->actual_profit ?? 0),2) }} profit
                                <small class="d-block text-muted">Principal returned: ${{ number_format((float)$investment->principal_returned_amount,2) }}</small>
                                @if($investment->completed_at)<small class="d-block text-muted">{{ $investment->completed_at->format('M d, Y H:i') }}</small>@endif
                            @endif
                        </td>
                    </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">No user investments yet.</td></tr>@endforelse
            </tbody>
        </table></div>
        <div class="card-footer">{{ $investments->links() }}</div>
    </section>
</x-admin.layout>
