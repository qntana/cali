<?php $__env->startSection('title','Laporan Penjualan'); ?>
<?php $__env->startSection('content'); ?>
<form class="row g-2 mb-4 bg-white p-3"><div class="col-md-3"><label class="form-label">Dari</label><input type="date" name="from" value="<?php echo e(request('from')); ?>" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Sampai</label><input type="date" name="to" value="<?php echo e(request('to')); ?>" class="form-control"></div>
<div class="col-md-3 d-flex align-items-end gap-2"><button class="btn btn-cali">Filter</button><a href="<?php echo e(route('staff.report')); ?>" class="btn btn-link">Reset</a></div></form>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="stat"><small>Total Transaksi</small><div><b><?php echo e($count); ?></b></div></div></div><div class="col-md-6"><div class="stat"><small>Total Pendapatan</small><div><b>Rp <?php echo e(number_format($revenue,0,',','.')); ?></b></div></div></div></div>
<div class="table-responsive bg-white"><table class="table mb-0"><thead><tr><th>Kode</th><th>Tanggal</th><th>Customer</th><th>Total</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><tr><td><?php echo e($o->code); ?></td><td><?php echo e($o->created_at->format('d M Y')); ?></td><td><?php echo e($o->customer_name); ?></td><td>Rp <?php echo e(number_format($o->total,0,',','.')); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="text-muted">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?></tbody></table></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.staff', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/staff/report.blade.php ENDPATH**/ ?>