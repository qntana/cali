<?php $__env->startSection('title','Checkout'); ?>
<?php $__env->startSection('content'); ?>
<div class="container"><h1 class="mb-4">Checkout</h1><div class="row g-4">
<div class="col-lg-7"><form method="POST" action="<?php echo e(route('checkout.store')); ?>"><?php echo csrf_field(); ?>
 <h5>Data Pemesan</h5>
 <?php if(\App\Support\Cart::type()==='takeaway'): ?><p class="fw-semibold"><i class="bi bi-bag"></i> Takeaway, ambil di bar saat siap</p><?php elseif($t=\App\Support\Cart::table()): ?><p class="fw-semibold"><i class="bi bi-geo-alt"></i> Dine-in, Meja <?php echo e($t->number); ?></p><?php endif; ?>
 <?php if(auth()->guard()->guest()): ?><p class="small text-muted">Tidak perlu akun. Isi nama dan nomor HP agar pesananmu bisa dilacak. <a href="<?php echo e(route('login')); ?>">Sudah punya akun? Login</a></p><?php endif; ?>
 <div class="row g-3">
  <div class="col-md-6"><label class="form-label">Nama</label><input name="customer_name" class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('customer_name',auth()->user()->name??'')); ?>"><?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
  <div class="col-md-6"><label class="form-label">No. HP</label><input name="customer_phone" class="form-control <?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('customer_phone',auth()->user()->phone??'')); ?>"><?php $__errorArgs = ['customer_phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 </div>
 <h5 class="mt-4">Metode Pembayaran</h5>
 <?php $__currentLoopData = ['cash'=>'Bayar di kasir (Cash)','transfer'=>'Transfer bank','qris'=>'QRIS']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="<?php echo e($k); ?>" id="p<?php echo e($k); ?>" <?php if(old('payment_method','cash')==$k): echo 'checked'; endif; ?>><label class="form-check-label" for="p<?php echo e($k); ?>"><?php echo e($l); ?></label></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <div class="mt-3"><label class="form-label">Catatan (opsional)</label><textarea name="note" class="form-control" rows="2"><?php echo e(old('note')); ?></textarea></div>
 <button class="btn btn-cali mt-4">Konfirmasi Pesanan</button></form></div>
<div class="col-lg-5"><div class="pcard p-4"><h5>Ringkasan</h5>
 <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="d-flex justify-content-between small my-2"><span><?php echo e($i->product->name); ?> x<?php echo e($i->qty); ?></span><span>Rp <?php echo e(number_format($i->product->price*$i->qty,0,',','.')); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 <hr><div class="d-flex justify-content-between"><b>Total</b><b class="price">Rp <?php echo e(number_format($items->sum(fn($i)=>$i->product->price*$i->qty),0,',','.')); ?></b></div></div></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/checkout.blade.php ENDPATH**/ ?>