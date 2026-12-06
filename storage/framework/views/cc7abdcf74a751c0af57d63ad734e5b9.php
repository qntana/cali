<?php ($type = \App\Support\Cart::type() ?? 'dine_in'); ?>
<?php ($cur = \App\Support\Cart::table()); ?>
<?php ($allTables = \App\Models\CafeTable::orderByRaw('CAST(number AS UNSIGNED), number')->get()); ?>
<form method="POST" action="<?php echo e(route('order.context')); ?>" id="<?php echo e($pf); ?>form"><?php echo csrf_field(); ?>
  <input type="hidden" name="to" value="<?php echo e($to); ?>">
  <div class="row g-2 mb-3">
    <div class="col-6"><label class="optcard w-100"><input type="radio" name="order_type" value="dine_in" class="d-none" <?php if($type==='dine_in'): echo 'checked'; endif; ?>>
      <i class="bi bi-shop fs-4"></i><b>Dine-in</b><small>Diantar ke meja<?php echo e($cur ? ' '.$cur->number : ''); ?></small></label></div>
    <div class="col-6"><label class="optcard w-100"><input type="radio" name="order_type" value="takeaway" class="d-none" <?php if($type==='takeaway'): echo 'checked'; endif; ?>>
      <i class="bi bi-bag fs-4"></i><b>Takeaway</b><small>Ambil di bar saat siap</small></label></div>
  </div>
  <div class="tablepick" <?php if($type!=='dine_in'): ?> hidden <?php endif; ?>>
    <b>Nomor meja</b> <small class="text-muted ms-1">Sesuai stiker QR di mejamu</small>
    <div class="tgrid"><?php $__empty_1 = true; $__currentLoopData = $allTables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><label><input type="radio" name="table_id" value="<?php echo e($t->id); ?>" class="d-none" <?php if($cur && $cur->id===$t->id): echo 'checked'; endif; ?>><span><?php echo e($t->number); ?></span></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><small class="text-muted">Belum ada meja terdaftar.</small><?php endif; ?></div>
  </div>
  <button class="btn btn-cali w-100 rounded-pill py-3 mt-4 fw-semibold"><?php echo e($btn); ?></button>
</form>
<script>(function(){var f=document.getElementById('<?php echo e($pf); ?>form'),p=f.querySelector('.tablepick');
f.addEventListener('change',function(){p.hidden=f.querySelector('[name=order_type]:checked').value!=='dine_in';});})();</script>
<?php /**PATH C:\laragon\www\cali\resources\views/partials/context-form.blade.php ENDPATH**/ ?>