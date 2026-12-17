<?php $__env->startSection('title','Add Coupon'); ?>
<?php $__env->startSection('heading','Add New Coupon'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel">
    <form method="POST" action="<?php echo e(route('coupons.store')); ?>" data-coupon-form><?php echo csrf_field(); ?>
        <?php echo $__env->make('admin.coupons._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="mt-4 d-flex gap-2"><button class="btn btn-grad"><i class="bi bi-save"></i> Save Coupon</button><a href="<?php echo e(route('coupons.index')); ?>" class="btn-soft">Cancel</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/admin/coupons/create.blade.php ENDPATH**/ ?>