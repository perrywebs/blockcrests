<!doctype html>
<html lang="en" dir="ltr">

<head>

    @include('includes.admin-head')

</head>

<body class="app sidebar-mini ltr light-mode">

    @include('includes.loader')

    <div class="page">
        <div class="page-main">

            @include('includes.admin-nav')
            @include('includes.admin-sidebar')

            <div class="main-content app-content mt-0">
                <div class="side-app">
                    <div class="main-container container-fluid">

                        @include('includes.flash-alerts')

                        <div class="rg-page-head">
                            <div>
                                <span class="rg-eyebrow"><i class="fe fe-wallet"></i> Settings</span>
                                <h1>Subscription wallet addresses</h1>
                                <p>Configure the existing subscription-wallet destinations. Standard deposits and cryptocurrency withdrawal choices are managed under Payment methods.</p>
                            </div>
                            <div class="rg-page-actions">
                                <span class="rg-chip rg-chip--neutral"><i class="fe fe-check-circle"></i> {{ $configured_wallet_count }} configured</span>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-header">
                                        <div>
                                            <h2 class="card-title">Current subscription addresses</h2>
                                            <p class="rg-panel__sub mb-0">Review the destinations used by the subscription deposit workflow.</p>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        @if ($configured_wallet_count === 0)
                                            <div class="rg-empty">
                                                <div class="rg-empty__icon"><i class="fe fe-inbox"></i></div>
                                                <h3 class="rg-empty__title">No subscription wallet addresses configured</h3>
                                                <p class="rg-empty__text">Add one or more addresses using the form. Until then, subscription deposit instructions will not be available to customers.</p>
                                            </div>
                                        @else
                                            <div class="d-flex flex-column gap-2">
                                            @foreach ($wallet_fields as $field => $label)
                                                @if (\App\Models\Admin_wallets::addressConfigured($admin_wallets->{$field}))
                                                <div class="rg-wallet">
                                                    <div class="rg-wallet__meta">
                                                        <strong>{{ $label }}</strong>
                                                        <small class="text-break">{{ $admin_wallets->{$field} }}</small>
                                                    </div>
                                                    <span class="rg-chip rg-chip--success"><i class="fe fe-check"></i></span>
                                                </div>
                                                @endif
                                            @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-8">
                                <div class="card">
                                        <div class="card-header">
                                            <div>
                                            <h2 class="card-title">Add or update addresses</h2>
                                            <p class="rg-panel__sub mb-0">Leave a field empty to remove that subscription destination. Changes here do not affect the standard Deposit page.</p>
                                        </div>
                                    </div>
                                    <form action="{{ route('admin_wallets_post') }}" method="POST">
                                        @csrf
                                        <div class="card-body">
                                            <div class="row">
                                                @foreach ($wallet_fields as $field => $label)
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="{{ $field }}">{{ $label }}</label>
                                                            <input type="text" class="form-control" name="{{ $field }}"
                                                                id="{{ $field }}" value="{{ old($field, \App\Models\Admin_wallets::addressConfigured($admin_wallets->{$field}) ? $admin_wallets->{$field} : '') }}"
                                                                placeholder="Enter address or payment tag">
                                                            @error($field)<small class="text-danger">{{ $message }}</small>@enderror
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end gap-2">
                                            <button type="reset" class="btn btn-light">Undo</button>
                                            <button class="btn btn-primary please-wait-btn" type="submit">
                                                <i class="fe fe-save"></i> Update wallets
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        @include('includes.admin-footer')
    </div>

    @include('includes.admin-script')

</body>

</html>
