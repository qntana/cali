<?php $__env->startSection('title','Kategori'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('staff.categories.create')); ?>" class="btn btn-cali mb-3">+ Tambah Kategori</a>
<div class="bg-white"><table class="table mb-0"><thead><tr><th>Nama</th><th>Deskripsi</th><th>Produk</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><?php echo e($c->name); ?></td><td><?php echo e($c->description); ?></td><td><?php echo e($c->products_count); ?></td><td class="text-end text-nowrap"><a href="<?php echo e(route('staff.categories.edit',$c)); ?>" class="btn btn-sm btn-outline-cali">Edit</a>
<form method="POST" action="<?php echo e(route('staff.categories.destroy',$c)); ?>" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="text-muted">Belum ada kategori.</td></tr><?php endif; ?></tbody></table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/categories/index.blade.php ENDPATH**/ ?>