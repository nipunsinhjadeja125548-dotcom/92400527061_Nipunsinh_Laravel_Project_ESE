<?php $__env->startSection('title','User Dashboard'); ?>
<?php $__env->startSection('heading','Welcome, '.auth()->user()->name); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.stats', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="panel mb-4 d-flex flex-wrap align-items-center gap-4">
    <div class="ring-wrap"><div class="ring ok" style="--p:<?php echo e($activePercent); ?>"></div><div class="ring-label"><b><?php echo e($activePercent); ?>%</b><small>active</small></div></div>
    <div class="flex-1"><h5 class="mb-1">Grab your savings 🎉</h5>
        <p class="text-secondary mb-3">Browse available coupons, copy a code and check its validity in one click.</p>
        <a href="<?php echo e(route('user.coupons.index',['filter'=>'available'])); ?>" class="btn btn-grad">View Available Coupons</a></div>
</div>
<?php if($expiringSoon->count()): ?>
<h5 class="mb-3"><i class="bi bi-alarm text-warning"></i> Hurry up - expiring soon</h5>
<div class="ticket-grid"><?php $__currentLoopData = $expiringSoon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.ticket',['coupon'=>$c,'i'=>$loop->index], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/user/dashboard.blade.php ENDPATH**/ ?>