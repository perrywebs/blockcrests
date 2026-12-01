<x-admin.layout title="Investment plans">
    <div class="rg-page-head">
        <div><span class="rg-eyebrow"><i class="fe fe-layers"></i> Product configuration</span><h1>Investment plans</h1>
            <p>Publish plan terms clearly. ROI is a target estimate, not a guaranteed outcome.</p></div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="card mb-4">
        <div class="card-header"><div><h2 class="card-title">{{ $editPlan ? 'Edit investment plan' : 'Create investment plan' }}</h2>
            <p class="rg-panel__sub mb-0">Amounts use USD. Edits to a plan do not change terms saved on existing investments.</p></div></div>
        <form action="{{ route('admin_investment_plans_save') }}" method="post">
            @csrf
            @if ($editPlan)<input type="hidden" name="id" value="{{ $editPlan->id }}">@endif
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group"><label for="plan-name">Plan name</label>
                        <input id="plan-name" name="name" class="form-control" maxlength="120" required value="{{ old('name', $editPlan?->name) }}"></div>
                    <div class="col-md-3 form-group"><label for="plan-min">Minimum investment</label>
                        <div class="input-group"><span class="input-group-text">$</span><input id="plan-min" name="minimum_amount" type="number" min="0.01" step="0.01" class="form-control" required value="{{ old('minimum_amount', $editPlan?->minimum_amount) }}"></div></div>
                    <div class="col-md-3 form-group"><label for="plan-max">Maximum investment</label>
                        <div class="input-group"><span class="input-group-text">$</span><input id="plan-max" name="maximum_amount" type="number" min="0.01" step="0.01" class="form-control" required value="{{ old('maximum_amount', $editPlan?->maximum_amount) }}"></div></div>
                    <div class="col-md-3 form-group"><label for="plan-roi">ROI percentage</label>
                        <div class="input-group"><input id="plan-roi" name="roi_percentage" type="number" min="0" step="0.0001" class="form-control" required value="{{ old('roi_percentage', $editPlan?->roi_percentage) }}"><span class="input-group-text">%</span></div></div>
                    <div class="col-md-3 form-group"><label for="plan-duration">Duration</label>
                        <input id="plan-duration" name="duration" type="number" min="1" step="1" class="form-control" required value="{{ old('duration', $editPlan?->duration) }}"></div>
                    <div class="col-md-3 form-group"><label for="plan-unit">Duration unit</label>
                        <select id="plan-unit" name="duration_unit" class="form-control form-select" required>
                            <option value="days" @selected(old('duration_unit', $editPlan?->duration_unit) === 'days')>Days</option>
                            <option value="weeks" @selected(old('duration_unit', $editPlan?->duration_unit) === 'weeks')>Weeks</option>
                        </select></div>
                    <div class="col-md-3 form-group d-flex align-items-end pb-2"><label class="d-flex align-items-center gap-2">
                        <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $editPlan?->enabled ?? true))> Available to users
                    </label></div>
                    <div class="col-12 form-group mb-0"><label for="plan-description">Description</label>
                        <textarea id="plan-description" name="description" class="form-control" rows="3" maxlength="5000" required>{{ old('description', $editPlan?->description) }}</textarea></div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                @if ($editPlan)<a href="{{ route('admin_investment_plans') }}" class="btn btn-light">Cancel edit</a>@endif
                <button type="submit" class="btn btn-primary"><i class="fe fe-save"></i> {{ $editPlan ? 'Save changes' : 'Create plan' }}</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header"><div><h2 class="card-title">All plans</h2><p class="rg-panel__sub mb-0">{{ $plans->count() }} configured plans.</p></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Plan</th><th>Investment range</th><th>ROI</th><th>Duration</th><th>Availability</th><th>Purchases</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($plans as $plan)
                    <tr>
                        <td><strong>{{ $plan->name }}</strong><small class="d-block text-muted">{{ \Illuminate\Support\Str::limit($plan->description, 90) }}</small></td>
                        <td>${{ number_format((float)$plan->minimum_amount,2) }} – ${{ number_format((float)$plan->maximum_amount,2) }}</td>
                        <td>{{ number_format((float)$plan->roi_percentage,2) }}%</td><td>{{ $plan->duration }} {{ $plan->duration_unit }}</td>
                        <td>{{ $plan->enabled ? 'Enabled' : 'Disabled' }}</td><td>{{ $plan->investments_count }}</td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-light btn-sm" href="{{ route('admin_investment_plans', ['edit' => $plan->id]) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('admin_investment_plans_delete', $plan) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty<tr><td colspan="7" class="text-center text-muted py-4">No investment plans yet.</td></tr>@endforelse
            </tbody>
        </table></div>
    </section>
</x-admin.layout>
