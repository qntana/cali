<?php $__env->startSection('title','Meja & QR'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-3 mb-4 bg-white p-3 mx-0">
 <form method="POST" action="<?php echo e(route('staff.tables.store')); ?>" class="col-md-4 d-flex gap-2 align-items-end"><?php echo csrf_field(); ?>
  <div class="flex-grow-1"><label class="form-label">Nomor / nama meja</label><input name="number" class="form-control" placeholder="mis. 11 atau VIP-1"></div><button class="btn btn-cali">Tambah</button></form>
 <div class="col-md-6"><label class="form-label">Alamat website (yang dibuka HP pelanggan)</label>
  <input id="base" class="form-control" placeholder="http://192.168.1.10:8000">
  <small class="text-muted">Jangan pakai 127.0.0.1 / localhost untuk QR: HP tidak bisa membukanya. Pakai IP komputer (satu WiFi) atau domain.</small></div>
 <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-cali w-100" onclick="window.print()" type="button"><i class="bi bi-printer"></i> Cetak</button></div>
</div>
<div class="row g-3">
<?php $__empty_1 = true; $__currentLoopData = $tables; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
 <div class="col-6 col-md-4 col-xl-3"><div class="stat text-center">
  <h5 class="brand-font">Meja <?php echo e($t->number); ?></h5><div class="qr d-inline-block my-2" data-token="<?php echo e($t->token); ?>"></div>
  <div class="small text-break"><a class="lnk" href="<?php echo e(route('table.scan',$t->token)); ?>" target="_blank">Tes buka link</a></div>
  <form method="POST" action="<?php echo e(route('staff.tables.destroy',$t)); ?>" class="mt-2 d-print-none" onsubmit="return confirm('Hapus meja ini? QR yang sudah dicetak tidak akan berlaku.')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
 </div></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-muted">Belum ada meja. Tambahkan meja pertama di atas.</p><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const base=document.getElementById('base'); base.value=localStorage.getItem('cali_base')||location.origin;
function draw(){const b=base.value.replace(/\/$/,'');localStorage.setItem('cali_base',b);
 document.querySelectorAll('.qr').forEach(el=>{el.innerHTML='';const u=b+'/meja/'+el.dataset.token;new QRCode(el,{text:u,width:170,height:170,colorDark:'#8B1A1A'});el.closest('.stat').querySelector('.lnk').href=u;});}
base.addEventListener('input',draw);draw();
</script>
<style>@media print{.side,form,.d-print-none{display:none!important}main{padding:0!important}}</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/tables.blade.php ENDPATH**/ ?>