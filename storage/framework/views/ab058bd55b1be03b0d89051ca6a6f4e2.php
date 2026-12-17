<?php $__env->startSection('title','All Coupons'); ?>
<?php $__env->startSection('heading','All Coupons'); ?>
<?php $__env->startSection('content'); ?>
<?php
  $sortLink = fn($col) => route('coupons.index', array_merge(request()->query(), ['sort'=>$col,'dir'=>($sort==$col && $dir=='asc') ? 'desc':'asc']));
  $arrow = fn($col) => $sort==$col ? ($dir=='asc' ? '↑' : '↓') : '';
?>
<div class="panel">
    <div class="panel-head">
        <form method="GET" class="d-flex gap-2 flex-wrap flex-grow-1">
            <div class="input-icon" style="min-width:240px;flex:1"><i class="bi bi-search"></i><input name="code" value="<?php echo e(request('code')); ?>" class="form-control" placeholder="Search by coupon code"></div>
            <select name="status" class="form-select" style="max-width:160px" onchange="this.form.submit()">
                <option value="">All Status</option>
                <?php $__currentLoopData = ['Active','Inactive','Expired']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status')==$s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn-soft"><i class="bi bi-funnel"></i> Filter</button>
            <a href="<?php echo e(route('coupons.index')); ?>" class="btn-soft">Reset</a>
        </form>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('coupons.export', request()->only('code','status'))); ?>" class="btn-soft"><i class="bi bi-download"></i> CSV</a>
            <a href="<?php echo e(route('coupons.create')); ?>" class="btn btn-grad"><i class="bi bi-plus-lg"></i> Add</a>
        </div>
    </div>

    <div class="table-responsive">
    <table class="table table-modern">
        <thead><tr>
            <th>#</th>
            <th><a href="<?php echo e($sortLink('couponCode')); ?>">Code <?php echo e($arrow('couponCode')); ?></a></th>
            <th>Type</th>
            <th><a href="<?php echo e($sortLink('discountValue')); ?>">Value <?php echo e($arrow('discountValue')); ?></a></th>
            <th>Valid From</th>
            <th><a href="<?php echo e($sortLink('validUntil')); ?>">Valid Until <?php echo e($arrow('validUntil')); ?></a></th>
            <th>Life</th>
            <th><a href="<?php echo e($sortLink('status')); ?>">Status <?php echo e($arrow('status')); ?></a></th>
            <th class="text-end">Actions</th>
        </tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $coupons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr style="--i:<?php echo e($loop->index); ?>">
                <td class="text-secondary"><?php echo e($loop->iteration + ($coupons->currentPage()-1)*$coupons->perPage()); ?></td>
                <td><span class="code-chip"><?php echo e($c->couponCode); ?></span></td>
                <td><?php echo e($c->discountType); ?></td>
                <td class="fw-bold"><?php echo e($c->displayValue()); ?></td>
                <td><?php echo e($c->validFrom->format('d M Y')); ?></td>
                <td><?php echo e($c->validUntil->format('d M Y')); ?></td>
                <td><div class="mini-bar <?php echo e($c->lifePercent() < 25 ? 'low':''); ?>" style="--w:<?php echo e($c->lifePercent()); ?>%"><span></span></div></td>
                <td><span class="pill pill-<?php echo e($c->state()); ?>"><?php echo e($c->stateLabel()); ?></span></td>
                <td class="text-end text-nowrap">
                    <a href="<?php echo e(route('coupons.edit',$c)); ?>" class="act act-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <form method="POST" action="<?php echo e(route('coupons.status',$c)); ?>" class="d-inline"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="act act-toggle" title="<?php echo e($c->status=='Active' ? 'Deactivate':'Activate'); ?>"><i class="bi bi-toggle-<?php echo e($c->status=='Active' ? 'on':'off'); ?>"></i></button></form>
                    <button type="button" class="act act-del" title="Delete" data-delete="<?php echo e(route('coupons.destroy',$c)); ?>" data-code="<?php echo e($c->couponCode); ?>"><i class="bi bi-trash3"></i></button>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="9" class="text-center text-secondary py-5"><i class="bi bi-inbox fs-1 d-block"></i>No coupons found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div class="mt-2"><?php echo e($coupons->links('pagination::bootstrap-5')); ?></div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center p-4">
    <div class="del-icon"><i class="bi bi-trash3-fill"></i></div>
    <h5 class="fw-bold">Delete coupon?</h5>
    <p class="text-secondary">Coupon <b id="deleteCode"></b> will be removed permanently.</p>
    <form method="POST" id="deleteForm" class="d-flex gap-2 justify-content-center"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button type="button" class="btn-soft" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" style="border-radius:10px">Yes, Delete</button>
    </form>
</div></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/admin/coupons/index.blade.php ENDPATH**/ ?>