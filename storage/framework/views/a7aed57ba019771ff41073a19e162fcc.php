<?php $__env->startSection('title','Login'); ?>
<?php $__env->startSection('form'); ?>
<form method="POST" action="<?php echo e(route('login')); ?>"><?php echo csrf_field(); ?>
 <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required autofocus><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
 <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="rm"><label for="rm" class="form-check-label">Ingat saya</label></div>
 <button class="btn btn-cali w-100">Login</button></form>
<p class="text-center small mt-3">Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/auth/login.blade.php ENDPATH**/ ?>