@php
    $dashboardActive = request()->routeIs('admin.dashboard');
    $productsActive = request()->routeIs('admin.products.*');
@endphp

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">E</span>
        <span class="brand-name">
            <strong>ecommerce</strong>
            <small>ADMIN STUDIO</small>
        </span>
    </div>

    <p class="sidebar-caption">WORKSPACE</p>

    <nav class="sidebar-nav" aria-label="Admin navigation">
        <a class="sidebar-link{{ $dashboardActive ? ' is-active' : '' }}" href="{{ route('admin.dashboard') }}" @if ($dashboardActive) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="4" y="4" width="6" height="6" rx="1.5"></rect>
                <rect x="14" y="4" width="6" height="6" rx="1.5"></rect>
                <rect x="4" y="14" width="6" height="6" rx="1.5"></rect>
                <rect x="14" y="14" width="6" height="6" rx="1.5"></rect>
            </svg>
            {{-- <span>Dashboard</span> --}}
            @if ($dashboardActive)
                <span class="active-indicator" aria-hidden="true"></span>
            @endif
        </a>
        <a class="sidebar-link{{ $productsActive ? ' is-active' : '' }}" href="{{ route('admin.products.index') }}" @if ($productsActive) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m4 8 8-4 8 4-8 4-8-4Z"></path>
                <path d="m4 12 8 4 8-4M4 16l8 4 8-4"></path>
            </svg>
            <span>Products</span>
            @if ($productsActive)
                <span class="active-indicator" aria-hidden="true"></span>
            @endif
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-profile">
            <span class="profile-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-copy">
                <strong>{{ auth()->user()->name }}</strong>
                <small>Administrator</small>
            </span>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="logout-button" type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M10 17l5-5-5-5M15 12H3"></path>
                    <path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"></path>
                </svg>
                <span>Sign out</span>
            </button>
        </form>
    </div>
</aside>
