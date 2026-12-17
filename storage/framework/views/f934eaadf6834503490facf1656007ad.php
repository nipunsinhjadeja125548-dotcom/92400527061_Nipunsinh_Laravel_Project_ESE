<?php $__env->startSection('title','Coupon Details'); ?>
<?php $__env->startSection('heading','Coupon Details'); ?>
<?php $__env->startSection('content'); ?>
<?php $st=$coupon->state(); $tone = $st=='valid' ? 'ok' : ($st=='upcoming' ? 'warn' : 'bad'); ?>
<div class="panel">
    <div class="d-flex flex-wrap gap-4 align-items-center mb-4">
        <div class="ring-wrap"><div class="ring <?php echo e($tone); ?>" style="--p:<?php echo e($coupon->lifePercent()); ?>"></div>
            <div class="ring-label"><b><?php echo e($coupon->daysLeft()); ?></b><small>days left</small></div></div>
        <div>
            <span class="code-chip fs-4"><?php echo e($coupon->couponCode); ?>

                <button class="copy-btn" data-copy="<?php echo e($coupon->couponCode); ?>" title="Copy"><i class="bi bi-clipboard"></i></button></span>
            <div class="display-6 fw-bold mt-2"><?php echo e($coupon->displayValue()); ?> <small class="fs-6 text-secondary">OFF</small></div>
            <span class="pill pill-<?php echo e($st); ?> mt-1"><?php echo e($coupon->stateLabel()); ?></span>
        </div>
    </div>
    <div class="detail-grid mb-4">
        <div class="detail-item"><span>Discount Type</span><b><?php echo e($coupon->discountType); ?></b></div>
        <div class="detail-item"><span>Discount Value</span><b><?php echo e($coupon->displayValue()); ?></b></div>
        <div class="detail-item"><span>Valid From</span><b><?php echo e($coupon->validFrom->format('d M Y')); ?></b></div>
        <div class="detail-item"><span>Valid Until</span><b><?php echo e($coupon->validUntil->format('d M Y')); ?></b></div>
        <div class="detail-item"><span>Status</span><b><?php echo e($coupon->status); ?></b></div>
    </div>
    <div class="verdict <?php echo e($tone); ?>"><i class="bi bi-<?php echo e($tone=='ok' ? 'patch-check-fill' : ($tone=='warn' ? 'exclamation-triangle-fill' : 'x-octagon-fill')); ?> fs-4"></i><?php echo e($coupon->validityMessage()); ?></div>
    <a href="<?php echo e(route('user.coupons.index')); ?>" class="btn-soft d-inline-block mt-4"><i class="bi bi-arrow-left"></i> Back to coupons</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/user/coupons/show.blade.php ENDPATH**/ ?>