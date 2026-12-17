<?php $__env->startSection('title','Coupons'); ?>
<?php $__env->startSection('heading', ['available'=>'Available Coupons','active'=>'Active Coupons','inactive'=>'Inactive / Expired Coupons'][$filter] ?? 'Coupons'); ?>
<?php $__env->startSection('content'); ?>
<div class="panel-head">
    <div class="chips">
        <?php $__currentLoopData = ['available'=>'Available','active'=>'Active','inactive'=>'Inactive / Expired']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('user.coupons.index',['filter'=>$k])); ?>" class="chip <?php echo e($filter==$k ? 'active':''); ?>"><?php echo e($l); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <form method="GET" class="d-flex gap-2">
        <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
        <div class="input-icon"><i class="bi bi-search"></i><input name="code" value="<?php echo e(request('code')); ?>" class="form-control" placeholder="Search by code"></div>
        <button class="btn btn-grad">Search</button>
    </form>
</div>
<?php if($coupons->count()): ?>
<div class="ticket-grid"><?php $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('partials.ticket',['coupon'=>$c,'i'=>$loop->index], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php else: ?>
<div class="panel text-center text-secondary py-5"><i class="bi bi-inbox fs-1 d-block"></i>No coupons found.</div>
<?php endif; ?>
<div class="mt-4"><?php echo e($coupons->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/user/coupons/index.blade.php ENDPATH**/ ?>