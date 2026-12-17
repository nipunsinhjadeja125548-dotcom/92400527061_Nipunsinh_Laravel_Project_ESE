<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <?php echo $__env->make('layouts.partials_head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <title><?php echo $__env->yieldContent('title'); ?> | Coupon Manager</title>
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
        <div class="glass"><?php echo $__env->yieldContent('content'); ?></div>
    </section>
</div>
<?php if(session('success')): ?>
<div class="toast-box"><div class="toast-item"><i class="bi bi-check-circle-fill"></i><span><?php echo e(session('success')); ?></span></div></div>
<?php endif; ?>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\discount-coupon\resources\views/layouts/guest.blade.php ENDPATH**/ ?>