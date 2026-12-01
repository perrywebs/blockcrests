<x-user.layout title="Referral programme">
    <x-user.page-head eyebrow="<i class='fe fe-users'></i> Rewards" title="Refer a friend"
        subtitle="Share your referral link. If the referral bonus is enabled, it is credited to you when a new account registers through your link.">
    </x-user.page-head>
    <div class="rx-row">
        <div class="rx-col-6">
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Your referral link</h2><p class="card-subtitle">The link attributes new registrations to your account.</p></div></div>
                <div class="card-body">
                    <label for="referral-url">Share this link</label>
                    <div class="input-group">
                        <input id="referral-url" class="form-control" value="{{ $referralUrl }}" readonly>
                        <button class="btn btn-primary" type="button" data-copy-referral>Copy link</button>
                    </div>
                    <p class="rx-help mt-3 mb-0">A referral is attributed when the person opens the registration page using this link and completes registration. Only one referral reward can be issued per referred account.</p>
                </div>
            </section>
        </div>
        <div class="rx-col-6">
            <section class="card">
                <div class="card-header"><div><h2 class="card-title">Referral rewards</h2><p class="card-subtitle">Credits appear in your transaction history.</p></div></div>
                <div class="card-body">
                    <ul class="rx-list">
                        <li class="rx-list__item"><span class="rx-list__label">Attributed registrations</span><span class="rx-list__value">{{ $referrals->count() }}</span></li>
                        <li class="rx-list__item"><span class="rx-list__label">Bonuses credited</span><span class="rx-list__value">{{ $awards->count() }}</span></li>
                        <li class="rx-list__item"><span class="rx-list__label">Total referral bonus</span><span class="rx-list__value">${{ number_format((float)$awards->sum('amount'),2) }}</span></li>
                    </ul>
                    <a class="btn btn-light mt-3" href="{{ route('user_transactions') }}">View transaction history</a>
                </div>
            </section>
        </div>
    </div>
    <section class="card mt-4">
        <div class="card-header"><div><h2 class="card-title">Your referrals</h2></div></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead><tr><th>Joined</th><th>Member</th><th>Reward status</th></tr></thead>
            <tbody>
                @forelse($referrals as $referral)
                    @php($award = $awards->firstWhere('referred_user_id', $referral->id))
                    <tr><td>{{ $referral->created_at->format('M d, Y') }}</td><td>{{ $referral->first_name }} {{ substr($referral->last_name,0,1) }}.</td>
                        <td>{{ $award ? 'Credited · $'.number_format((float)$award->amount,2) : 'No reward credited' }}</td></tr>
                @empty<tr><td colspan="3" class="text-center text-muted py-4">No referrals have joined using your link yet.</td></tr>@endforelse
            </tbody>
        </table></div>
    </section>
    @push('scripts')
        <script>
            document.querySelector('[data-copy-referral]')?.addEventListener('click', function () {
                var input = document.getElementById('referral-url');
                input.select();
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(input.value).then(() => { this.textContent = 'Copied'; });
                } else {
                    document.execCommand('copy');
                    this.textContent = 'Copied';
                }
            });
        </script>
    @endpush
</x-user.layout>
