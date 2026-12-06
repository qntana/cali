<?php $__env->startSection('title','Customer'); ?>
<?php $__env->startSection('content'); ?>
<div class="table-responsive bg-white"><table class="table mb-0"><thead><tr><th>Nama</th><th>Email</th><th>HP</th><th>Pesanan</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><?php echo e($c->name); ?></td><td><?php echo e($c->email); ?></td><td><?php echo e($c->phone); ?></td><td><?php echo e($c->orders_count); ?></td><td><a href="<?php echo e(route('staff.customers.show',$c)); ?>">Detail</a></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="text-muted">Belum ada customer.</td></tr><?php endif; ?></tbody></table></div><div class="mt-3"><?php echo e($customers->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/customers/index.blade.php ENDPATH**/ ?>