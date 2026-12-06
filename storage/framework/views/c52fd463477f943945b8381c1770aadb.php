<?php $__env->startSection('title','Lacak Pesanan'); ?>
<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:480px"><h1 class="mb-4">Lacak Pesanan</h1>
<form method="POST" action="<?php echo e(route('track.check')); ?>"><?php echo csrf_field(); ?>
 <div class="mb-3"><label class="form-label">Kode pesanan</label><input name="code" class="form-control" placeholder="CSA-XXXXXXXX" value="<?php echo e(old('code')); ?>"></div>
 <div class="mb-3"><label class="form-label">No. HP saat memesan</label><input name="phone" class="form-control" value="<?php echo e(old('phone')); ?>"></div>
 <button class="btn btn-cali">Cari Pesanan</button></form></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/track.blade.php ENDPATH**/ ?>