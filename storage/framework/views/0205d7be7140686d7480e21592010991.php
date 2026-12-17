<?php $__env->startSection('title','Register'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="fw-bold mb-1">Create account ✨</h3>
<p class="text-secondary mb-4">Register to view available coupons.</p>
<form method="POST" action="<?php echo e(route('register')); ?>"><?php echo csrf_field(); ?>
    <?php $__currentLoopData = [['name','Name','text','bi-person'],['email','Email','email','bi-envelope'],['password','Password','password','bi-lock'],['password_confirmation','Confirm Password','password','bi-lock-fill']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$f,$l,$t,$ic]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-3"><label class="form-label"><?php echo e($l); ?></label>
        <div class="input-icon"><i class="bi <?php echo e($ic); ?>"></i><input type="<?php echo e($t); ?>" name="<?php echo e($f); ?>" value="<?php echo e($t=='password' ? '' : old($f)); ?>" class="form-control <?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"></div>
        <?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <button class="btn btn-grad w-100 py-2 mt-2">Register <i class="bi bi-arrow-right"></i></button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">Already registered? <a href="<?php echo e(route('login')); ?>" class="fw-semibold">Login</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\discount-coupon\resources\views/auth/register.blade.php ENDPATH**/ ?>