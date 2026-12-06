<?php $__env->startSection('title','Produk'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('staff.products.create')); ?>" class="btn btn-cali mb-3">+ Tambah Produk</a>
<div class="table-responsive bg-white"><table class="table align-middle mb-0"><thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td style="width:70px"><?php if($p->image_url): ?><img src="<?php echo e($p->image_url); ?>" width="56" height="56" style="object-fit:cover"><?php else: ?><i class="bi bi-cup-hot fs-3"></i><?php endif; ?></td>
<td><?php echo e($p->name); ?> <?php if($p->is_best_seller): ?><span class="badge bg-danger">Best</span><?php endif; ?></td><td><?php echo e($p->category->name); ?></td><td><?php echo e($p->rupiah); ?></td><td><?php echo e($p->stock); ?></td>
<td class="text-end text-nowrap"><a href="<?php echo e(route('staff.products.edit',$p)); ?>" class="btn btn-sm btn-outline-cali">Edit</a>
<form method="POST" action="<?php echo e(route('staff.products.destroy',$p)); ?>" class="d-inline" onsubmit="return confirm('Hapus produk ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="text-muted">Belum ada produk.</td></tr><?php endif; ?></tbody></table></div><div class="mt-3"><?php echo e($products->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/products/index.blade.php ENDPATH**/ ?>