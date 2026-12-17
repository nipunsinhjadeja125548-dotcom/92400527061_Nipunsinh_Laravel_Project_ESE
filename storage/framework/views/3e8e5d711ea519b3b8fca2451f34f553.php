<?php $__env->startSection('title','Admin Dashboard'); ?>
<?php $__env->startSection('heading','Admin Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.stats', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head"><h5>Recent Coupons</h5><a href="<?php echo e(route('coupons.create')); ?>" class="btn btn-grad btn-sm"><i class="bi bi-plus-lg"></i> Add Coupon</a></div>
            <div class="table-responsive"><table class="table table-modern">
                <thead><tr><th>Code</th><th>Discount</th><th>Valid Until</th><th>State</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="--i:<?php echo e($loop->index); ?>"><td><span class="code-chip"><?php echo e($c->couponCode); ?></span></td><td><?php echo e($c->displayValue()); ?></td>
                        <td><?php echo e($c->validUntil->format('d M Y')); ?></td><td><span class="pill pill-<?php echo e($c->state()); ?>"><?php echo e($c->stateLabel()); ?></span></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="text-center text-secondary py-4">No coupons yet.</td></tr><?php endif; ?>
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel text-center">
            <h5 class="text-start mb-3">Active Ratio</h5>
            <div class="ring-wrap mx-auto"><div class="ring ok" style="--p:<?php echo e($activePercent); ?>"></div>
                <div class="ring-label"><b><?php echo e($activePercent); ?>%</b><small>active</small></div></div>
            <p class="text-secondary small mt-3 mb-0"><?php echo e($stats['active']); ?> of <?php echo e($stats['total']); ?> coupons are currently active.</p>
        </div>
    </div>
</div>
<?php if($expiringSoon->count()): ?>
<h5 class="mt-4 mb-3"><i class="bi bi-alarm text-warning"></i> Expiring soon</h5>
<div class="ticket-grid"><?php $__currentLoopData = $expiringSoon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.ticket',['coupon'=>$c,'i'=>$loop->index], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>