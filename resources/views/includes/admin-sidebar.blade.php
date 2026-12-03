@php
    $adminUser = auth()->user();
    $adminInitials = strtoupper(substr($adminUser->first_name ?? '', 0, 1) . substr($adminUser->last_name ?? '', 0, 1));
    $planRoutesActive = request()->routeIs('create_ai_plan', 'create_status_plan', 'create_signal_plan', 'admin_investment_plans');
@endphp

<div class="sticky">
    <div class="app-sidebar__overlay" data-bs-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="side-header">
            <a class="header-brand1" href="{{ route('admin_dashboard') }}">
                <span class="rg-brand">
                    <img src="{{ asset('assets/guest/brand/mark-light.png') }}" alt="" class="rg-brand__logo rg-brand__logo--light">
                    <img src="{{ asset('assets/guest/brand/mark-dark.png') }}" alt="" class="rg-brand__logo rg-brand__logo--dark">
                    <span class="rg-brand__text">
                        <strong>{{ config('app.name') }}</strong>
                        <small>Administration</small>
                    </span>
                </span>
            </a>
        </div>

        <div class="main-sidemenu">
            <ul class="side-menu">
                <li class="sub-category"><h3>Overview</h3></li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_dashboard') ? 'active' : '' }}" href="{{ route('admin_dashboard') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span class="side-menu__label">Dashboard</span>
                    </a>
                </li>

                <li class="sub-category"><h3>Operations</h3></li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_wallets') ? 'active' : '' }}" href="{{ route('admin_wallets') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                            <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                            <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
                        </svg>
                        <span class="side-menu__label">Subscription wallet addresses</span>
                    </a>
                </li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_payment_methods') ? 'active' : '' }}" href="{{ route('admin_payment_methods') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        <span class="side-menu__label">Payment methods</span>
                    </a>
                </li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_bonuses') ? 'active' : '' }}" href="{{ route('admin_bonuses') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 12 20 22 4 22 4 12"></polyline>
                            <rect x="2" y="7" width="20" height="5"></rect>
                            <line x1="12" y1="22" x2="12" y2="7"></line>
                            <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
                            <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
                        </svg>
                        <span class="side-menu__label">Bonuses & referrals</span>
                    </a>
                </li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_investments') ? 'active' : '' }}" href="{{ route('admin_investments') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>
                        <span class="side-menu__label">Purchased investments</span>
                    </a>
                </li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('admin_email_users*') ? 'active' : '' }}" href="{{ route('admin_email_users') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <span class="side-menu__label">Email users</span>
                    </a>
                </li>

                <li class="slide {{ $planRoutesActive ? 'is-expanded' : '' }}">
                    <a class="side-menu__item {{ $planRoutesActive ? 'active' : '' }}" data-bs-toggle="slide" href="javascript:void(0);">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                        </svg>
                        <span class="side-menu__label">Create plans</span>
                        <svg class="angle" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </a>
                    <ul class="slide-menu">
                        <li><a href="{{ route('create_ai_plan') }}" class="slide-item {{ request()->routeIs('create_ai_plan') ? 'active' : '' }}">AI plans</a></li>
                        <li><a href="{{ route('create_status_plan') }}" class="slide-item {{ request()->routeIs('create_status_plan') ? 'active' : '' }}">Status plans</a></li>
                        <li><a href="{{ route('create_signal_plan') }}" class="slide-item {{ request()->routeIs('create_signal_plan') ? 'active' : '' }}">Signal plans</a></li>
                        <li><a href="{{ route('admin_investment_plans') }}" class="slide-item {{ request()->routeIs('admin_investment_plans') ? 'active' : '' }}">Investment plans</a></li>
                    </ul>
                </li>

                <li class="sub-category"><h3>Account</h3></li>

                <li class="slide">
                    <a class="side-menu__item {{ request()->routeIs('profile_settings') ? 'active' : '' }}" href="{{ route('profile_settings') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <polyline points="17 11 19 13 23 9"></polyline>
                        </svg>
                        <span class="side-menu__label">Profile settings</span>
                    </a>
                </li>

                <li class="slide">
                    <a class="side-menu__item" href="{{ route('user_dashboard') }}">
                        <svg class="side-menu__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <polyline points="15 3 21 3 21 9"></polyline>
                            <line x1="10" y1="14" x2="21" y2="3"></line>
                        </svg>
                        <span class="side-menu__label">Client website</span>
                    </a>
                </li>
            </ul>

            <div class="rg-sidebar-profile">
                <div class="rg-sidebar-profile__avatar">
                    @if ($adminUser->profile_pic)
                        <img src="{{ asset('storage/' . $adminUser->profile_pic) }}" alt="{{ $adminUser->first_name }}">
                    @else
                        {{ $adminInitials ?: 'A' }}
                    @endif
                </div>
                <div class="rg-sidebar-profile__copy">
                    <strong>{{ $adminUser->first_name }} {{ $adminUser->last_name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>
        </div>
    </aside>
</div>