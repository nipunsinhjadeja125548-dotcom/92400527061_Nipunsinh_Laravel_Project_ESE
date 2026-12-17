<?php $st = $coupon->state(); $cls = $st=='expired' ? 'is-expired' : ($st=='valid' ? '' : 'is-off'); ?>
<div class="ticket-wrap" style="--i:<?php echo e($i ?? 0); ?>">
  <div class="ticket <?php echo e($cls); ?>">
    <div class="ticket-left"><small><?php echo e($coupon->discountType == 'Percentage' ? 'Percent off' : 'Flat off'); ?></small><span class="val"><?php echo e($coupon->displayValue()); ?></span><small>OFF</small></div>
    <div class="ticket-right">
        <div class="ticket-top">
            <span class="code-chip"><?php echo e($coupon->couponCode); ?>

                <button class="copy-btn" data-copy="<?php echo e($coupon->couponCode); ?>" title="Copy code"><i class="bi bi-clipboard"></i></button></span>
            <span class="pill pill-<?php echo e($st); ?>"><?php echo e($coupon->stateLabel()); ?></span>
        </div>
        <div class="ticket-meta"><span><i class="bi bi-calendar-event"></i> <?php echo e($coupon->validFrom->format('d M')); ?> - <?php echo e($coupon->validUntil->format('d M Y')); ?></span>
            <span><?php echo e($st=='valid' ? $coupon->daysLeft().' days left' : ''); ?></span></div>
        <div class="mini-bar <?php echo e($coupon->lifePercent() < 25 ? 'low' : ''); ?>" style="--w:<?php echo e($coupon->lifePercent()); ?>%"><span></span></div>
        <a href="<?php echo e(route('user.coupons.show', $coupon)); ?>" class="small fw-semibold">Details / Check validity <i class="bi bi-arrow-right-short"></i></a>
    </div>
  </div>
</div>
<?php /**PATH C:\laragon\www\discount-coupon\resources\views/partials/ticket.blade.php ENDPATH**/ ?>