<div class="stat-grid">
    <div class="stat g-total"><i class="bi bi-ticket-perforated"></i><div class="label">Total Coupons</div><div class="num" data-count="<?php echo e($stats['total']); ?>">0</div></div>
    <div class="stat g-active"><i class="bi bi-check2-circle"></i><div class="label">Active Coupons</div><div class="num" data-count="<?php echo e($stats['active']); ?>">0</div></div>
    <div class="stat g-inactive"><i class="bi bi-pause-circle"></i><div class="label">Inactive Coupons</div><div class="num" data-count="<?php echo e($stats['inactive']); ?>">0</div></div>
    <div class="stat g-expire"><i class="bi bi-hourglass-split"></i><div class="label">Expiring in 7 days</div><div class="num" data-count="<?php echo e($stats['expiring']); ?>">0</div></div>
</div>
<?php /**PATH C:\laragon\www\discount-coupon\resources\views/partials/stats.blade.php ENDPATH**/ ?>