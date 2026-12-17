<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    @include('layouts.partials_head')
    <title>@yield('title') | Coupon Manager</title>
</head>
<body>
<div class="auth-page">
    <section class="auth-hero">
        <span class="blob b1"></span><span class="blob b2"></span>
        <div class="brand text-white mb-4" style="position:relative"><span class="brand-logo"><i class="bi bi-ticket-perforated-fill"></i></span>CouponHub</div>
        <h2>Manage discount coupons the smart way.</h2>
        <p>Create, track and validate coupons for your shop in one beautiful dashboard.</p>
        <ul class="feature-list">
            <li><i class="bi bi-lightning-charge-fill"></i> Instant add, edit and search</li>
            <li><i class="bi bi-shield-lock-fill"></i> Role based Admin / User access</li>
            <li><i class="bi bi-calendar-check-fill"></i> Automatic validity and expiry check</li>
        </ul>
    </section>
    <section class="auth-form-side">
        <button class="icon-btn auth-theme" data-theme-toggle aria-label="Toggle theme"><i class="bi bi-moon-stars-fill theme-icon-light"></i><i class="bi bi-sun-fill theme-icon-dark"></i></button>
        <div class="glass">@yield('content')</div>
    </section>
</div>
@if(session('success'))
<div class="toast-box"><div class="toast-item"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div></div>
@endif
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
