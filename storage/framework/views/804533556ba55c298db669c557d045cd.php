<?php $__env->startSection('title','Profil Coffee Shop'); ?>
<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('staff.profile.update')); ?>" class="bg-white p-4" style="max-width:720px"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
<?php $__currentLoopData = [['name','Nama Cafe'],['address','Alamat'],['opening_hours','Jam Operasional'],['phone','Telepon'],['email','Email'],['instagram','Instagram']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="mb-3"><label class="form-label"><?php echo e($l); ?></label><input name="<?php echo e($n); ?>" class="form-control" value="<?php echo e(old($n,$cafe->$n)); ?>"></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control"><?php echo e(old('description',$cafe->description)); ?></textarea></div>
<button class="btn btn-cali">Simpan Perubahan</button></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/profile.blade.php ENDPATH**/ ?>