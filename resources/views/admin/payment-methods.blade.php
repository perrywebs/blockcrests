<x-admin.layout title="Payment methods">
    <div class="rg-page-head">
        <div><span class="rg-eyebrow"><i class="fe fe-credit-card"></i> Funding configuration</span><h1>Payment methods</h1>
            <p>Manage the payment choices shown to customers. New methods remain disabled until a valid destination and instructions are configured.</p></div>
    </div>
    @if ($errors->any())<div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <section class="card mb-4">
        <div class="card-header"><div><h2 class="card-title">{{ $editMethod ? 'Edit payment method' : 'Add payment method' }}</h2></div></div>
        <form action="{{ route('admin_payment_methods_save') }}" method="post">
            @csrf
            @if($editMethod)<input type="hidden" name="id" value="{{ $editMethod->id }}">@endif
            <div class="card-body"><div class="row">
                <div class="col-md-4 form-group"><label for="method-name">Method name</label><input id="method-name" name="name" value="{{ old('name',$editMethod?->name) }}" class="form-control" maxlength="100" required></div>
                <div class="col-md-2 form-group"><label for="method-ticker">Ticker / network</label><input id="method-ticker" name="ticker" value="{{ old('ticker',$editMethod?->ticker) }}" class="form-control" maxlength="20" placeholder="BTC"></div>
                <div class="col-md-6 form-group"><label for="method-address">Wallet address / payment instructions</label><textarea id="method-address" name="wallet_address" class="form-control" rows="2" maxlength="10000">{{ old('wallet_address',$editMethod?->wallet_address) }}</textarea></div>
                <div class="col-md-6 form-group"><label for="method-instructions">Additional instructions</label><textarea id="method-instructions" name="instructions" class="form-control" rows="2" maxlength="10000">{{ old('instructions',$editMethod?->instructions) }}</textarea></div>
                <div class="col-md-3 form-group"><label for="method-image">Image / logo URL</label><input id="method-image" type="url" name="image_url" value="{{ old('image_url',$editMethod?->image_url) }}" class="form-control" maxlength="2048" placeholder="https://…"></div>
                <div class="col-md-3 form-group"><label for="method-visibility">Appears in</label>
                    <select id="method-visibility" name="visibility" class="form-control form-select" required>
                        <option value="deposit" @selected(old('visibility',$editMethod?->visibility ?? 'deposit') === 'deposit')>Deposits</option>
                        <option value="withdrawal" @selected(old('visibility',$editMethod?->visibility) === 'withdrawal')>Withdrawals</option>
                        <option value="both" @selected(old('visibility',$editMethod?->visibility) === 'both')>Both</option>
                    </select>
                </div>
                <div class="col-12"><label class="d-flex align-items-center gap-2"><input type="checkbox" name="enabled" value="1" @checked(old('enabled',$editMethod?->enabled ?? false))> Enabled (deposits require a destination; crypto withdrawals require a ticker)</label></div>
            </div></div>
            <div class="card-footer d-flex justify-content-end gap-2">
                @if($editMethod)<a href="{{ route('admin_payment_methods') }}" class="btn btn-light">Cancel</a>@endif
                <button type="submit" class="btn btn-primary"><i class="fe fe-save"></i> Save method</button>
            </div>
        </form>
    </section>
    <section class="card">
        <div class="card-header"><div><h2 class="card-title">Configured methods</h2><p class="rg-panel__sub mb-0">BTC, USDT and XRP are seeded as disabled examples until your addresses are added.</p></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Method</th><th>Destination</th><th>Visibility</th><th>Status</th><th>Transactions</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($methods as $method)
                    <tr>
                        <td>@if($method->image_url)<img src="{{ $method->image_url }}" alt="" width="28" height="28" loading="lazy" class="me-2">@endif
                            <strong>{{ $method->name }}</strong> @if($method->ticker)<span class="text-muted">({{ $method->ticker }})</span>@endif</td>
                        <td><span class="text-muted">{{ \Illuminate\Support\Str::limit($method->wallet_address ?: $method->instructions ?: 'Not configured', 48) }}</span></td>
                        <td>{{ ucfirst($method->visibility) }}</td><td>{{ $method->enabled ? 'Enabled' : 'Disabled' }}</td><td>{{ $method->transactions_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin_payment_methods',['edit'=>$method->id]) }}" class="btn btn-light btn-sm">Edit</a>
                            <form method="post" action="{{ route('admin_payment_methods_delete',$method) }}" class="d-inline">@csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button></form>
                        </td>
                    </tr>
                @empty<tr><td colspan="6" class="text-center text-muted py-4">No payment methods are configured.</td></tr>@endforelse
            </tbody>
        </table></div>
    </section>
</x-admin.layout>
