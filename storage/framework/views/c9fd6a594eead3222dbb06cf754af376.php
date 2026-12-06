<?php $__env->startSection('title','Keranjang'); ?>
<?php $__env->startSection('content'); ?>
<div class="container"><h1 class="mb-4">Keranjang</h1>
<?php if($items->isEmpty()): ?><p class="text-muted">Keranjang masih kosong.</p><a href="<?php echo e(route('menu')); ?>" class="btn btn-cali">Lihat Menu</a>
<?php else: ?>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th style="width:170px">Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($i->product->name); ?></td><td><?php echo e($i->product->rupiah); ?></td>
 <td><form method="POST" action="<?php echo e(route('cart.update',$i->id)); ?>" class="d-flex gap-1"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><input type="number" name="qty" value="<?php echo e($i->qty); ?>" min="1" max="<?php echo e($i->product->stock); ?>" class="form-control form-control-sm"><button class="btn btn-outline-cali btn-sm">Ubah</button></form></td>
 <td>Rp <?php echo e(number_format($i->product->price*$i->qty,0,',','.')); ?></td>
 <td><form method="POST" action="<?php echo e(route('cart.remove',$i->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button></form></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<div class="text-end"><h4>Total: <span class="price">Rp <?php echo e(number_format($items->sum(fn($i)=>$i->product->price*$i->qty),0,',','.')); ?></span></h4><a href="<?php echo e(route('checkout')); ?>" class="btn btn-cali mt-2">Checkout</a></div>
<?php endif; ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/cart.blade.php ENDPATH**/ ?>