<x-user.layout title="Transaction history">
    <x-user.page-head eyebrow="<i class='fe fe-list'></i> Activity" title="Transaction history"
        subtitle="Deposits, withdrawals, bonuses and investment principal/profit movements in one ledger.">
        <x-slot:actions>
            <a href="{{ route('user_deposit') }}" class="btn btn-light"><i class="fe fe-arrow-down-circle"></i> Deposit</a>
        </x-slot:actions>
    </x-user.page-head>
    <section class="card">
        <div class="card-header"><div><h2 class="card-title">All account transactions</h2></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Asset / method</th><th>Account</th><th>Status</th><th>Details</th></tr></thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                        <td>{{ config('app.transaction_category')[$transaction->transaction_category] ?? 'Transaction' }}</td>
                        <td>${{ number_format((float)$transaction->transaction_amount,2) }}</td>
                        <td>{{ $transaction->transaction_asset }} @if($transaction->transaction_method)<small class="d-block text-muted">{{ ucfirst($transaction->transaction_method) }}</small>@endif</td>
                        <td>{{ match($transaction->transaction_balance_source) { 'balance' => 'Total Balance', 'earnings_balance' => 'Total Earnings', default => '—' } }}</td>
                        <td>{{ config('app.transaction_status')[$transaction->transaction_status] ?? $transaction->transaction_status }}</td>
                        <td>{{ $transaction->transaction_description ?: ($transaction->transaction_reference ?: '—') }}</td>
                    </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">No transactions are recorded yet.</td></tr>@endforelse
            </tbody>
        </table></div>
        <div class="card-footer">{{ $transactions->links() }}</div>
    </section>
</x-user.layout>
