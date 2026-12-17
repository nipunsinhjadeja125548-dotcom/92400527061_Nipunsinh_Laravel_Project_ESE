<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    @include('layouts.partials_head')
    <title>@yield('title', 'Dashboard') | Coupon Manager</title>
</head>
<body>
@php $u = auth()->user(); $filter = request('filter', 'available'); @endphp
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="brand"><span class="brand-logo"><i class="bi bi-ticket-perforated-fill"></i></span>CouponHub</a>
        <div>
            <div class="nav-label">{{ $u->isAdmin() ? 'Admin Menu' : 'User Menu' }}</div>
            <nav class="side-nav">
                <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                @if($u->isAdmin())
                    <a href="{{ route('coupons.index') }}" class="side-link {{ request()->routeIs('coupons.index','coupons.edit') ? 'active' : '' }}"><i class="bi bi-list-ul"></i> All Coupons</a>
                    <a href="{{ route('coupons.create') }}" class="side-link {{ request()->routeIs('coupons.create') ? 'active' : '' }}"><i class="bi bi-plus-circle-fill"></i> Add Coupon</a>
                @else
                    <a href="{{ route('user.coupons.index', ['filter'=>'available']) }}" class="side-link {{ request()->routeIs('user.coupons.index') && $filter=='available' ? 'active' : '' }}"><i class="bi bi-stars"></i> Available</a>
                    <a href="{{ route('user.coupons.index', ['filter'=>'active']) }}" class="side-link {{ request()->routeIs('user.coupons.index') && $filter=='active' ? 'active' : '' }}"><i class="bi bi-check-circle-fill"></i> Active</a>
                    <a href="{{ route('user.coupons.index', ['filter'=>'inactive']) }}" class="side-link {{ request()->routeIs('user.coupons.index') && $filter=='inactive' ? 'active' : '' }}"><i class="bi bi-x-circle-fill"></i> Inactive / Expired</a>
                @endif
            </nav>
        </div>
        <div class="sidebar-foot"><i class="bi bi-shield-check"></i> Logged in as <b>{{ $u->role }}</b>.<br>{{ $u->isAdmin() ? 'Full access enabled.' : 'Read-only access.' }}</div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn" id="sidebarToggle" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1>@yield('heading', 'Dashboard')</h1>
            <button class="icon-btn" data-theme-toggle aria-label="Toggle theme"><i class="bi bi-moon-stars-fill theme-icon-light"></i><i class="bi bi-sun-fill theme-icon-dark"></i></button>
            <div class="user-chip"><div class="avatar">{{ strtoupper(substr($u->name,0,1)) }}</div><span><b>{{ $u->name }}</b><small>{{ $u->role }}</small></span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-btn" title="Logout"><i class="bi bi-box-arrow-right"></i></button></form>
        </header>
        <main class="content">@yield('content')</main>
    </div>
</div>

@if(session('success'))
<div class="toast-box"><div class="toast-item"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div></div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
