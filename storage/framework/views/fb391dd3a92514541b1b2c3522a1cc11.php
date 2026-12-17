<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <?php echo $__env->make('layouts.partials_head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> | Coupon Manager</title>
</head>
<body>
<?php $u = auth()->user(); $filter = request('filter', 'available'); ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="brand"><span class="brand-logo"><i class="bi bi-ticket-perforated-fill"></i></span>CouponHub</a>
        <div>
            <div class="nav-label"><?php echo e($u->isAdmin() ? 'Admin Menu' : 'User Menu'); ?></div>
            <nav class="side-nav">
                <a href="<?php echo e(route('dashboard')); ?>" class="side-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                <?php if($u->isAdmin()): ?>
                    <a href="<?php echo e(route('coupons.index')); ?>" class="side-link <?php echo e(request()->routeIs('coupons.index','coupons.edit') ? 'active' : ''); ?>"><i class="bi bi-list-ul"></i> All Coupons</a>
                    <a href="<?php echo e(route('coupons.create')); ?>" class="side-link <?php echo e(request()->routeIs('coupons.create') ? 'active' : ''); ?>"><i class="bi bi-plus-circle-fill"></i> Add Coupon</a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.coupons.index', ['filter'=>'available'])); ?>" class="side-link <?php echo e(request()->routeIs('user.coupons.index') && $filter=='available' ? 'active' : ''); ?>"><i class="bi bi-stars"></i> Available</a>
                    <a href="<?php echo e(route('user.coupons.index', ['filter'=>'active'])); ?>" class="side-link <?php echo e(request()->routeIs('user.coupons.index') && $filter=='active' ? 'active' : ''); ?>"><i class="bi bi-check-circle-fill"></i> Active</a>
                    <a href="<?php echo e(route('user.coupons.index', ['filter'=>'inactive'])); ?>" class="side-link <?php echo e(request()->routeIs('user.coupons.index') && $filter=='inactive' ? 'active' : ''); ?>"><i class="bi bi-x-circle-fill"></i> Inactive / Expired</a>
                <?php endif; ?>
            </nav>
        </div>
        <div class="sidebar-foot"><i class="bi bi-shield-check"></i> Logged in as <b><?php echo e($u->role); ?></b>.<br><?php echo e($u->isAdmin() ? 'Full access enabled.' : 'Read-only access.'); ?></div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn" id="sidebarToggle" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1><?php echo $__env->yieldContent('heading', 'Dashboard'); ?></h1>
            <button class="icon-btn" data-theme-toggle aria-label="Toggle theme"><i class="bi bi-moon-stars-fill theme-icon-light"></i><i class="bi bi-sun-fill theme-icon-dark"></i></button>
            <div class="user-chip"><div class="avatar"><?php echo e(strtoupper(substr($u->name,0,1))); ?></div><span><b><?php echo e($u->name); ?></b><small><?php echo e($u->role); ?></small></span></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="icon-btn" title="Logout"><i class="bi bi-box-arrow-right"></i></button></form>
        </header>
        <main class="content"><?php echo $__env->yieldContent('content'); ?></main>
    </div>
</div>

<?php if(session('success')): ?>
<div class="toast-box"><div class="toast-item"><i class="bi bi-check-circle-fill"></i><span><?php echo e(session('success')); ?></span></div></div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\discount-coupon\resources\views/layouts/app.blade.php ENDPATH**/ ?>