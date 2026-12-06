<?php $__env->startSection('title','Register'); ?>
<?php $__env->startSection('form'); ?>
<form method="POST" action="<?php echo e(route('register')); ?>"><?php echo csrf_field(); ?>
 <?php $__currentLoopData = [['name','Nama','text'],['email','Email','email'],['phone','No. HP (opsional)','text'],['password','Password (min. 8 karakter)','password'],['password_confirmation','Ulangi password','password']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <div class="mb-3"><label class="form-label"><?php echo e($l); ?></label><input type="<?php echo e($t); ?>" name="<?php echo e($n); ?>" value="<?php echo e($t=='password'?'':old($n)); ?>" class="form-control <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <button class="btn btn-cali w-100">Buat Akun</button></form>
<p class="text-center small mt-3">Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Login</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/auth/register.blade.php ENDPATH**/ ?>