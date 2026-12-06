<?php ($tbl = \App\Support\Cart::table()); ?>
<?php ($ty = \App\Support\Cart::type()); ?>
<button type="button" class="ctx-chip" data-bs-toggle="modal" data-bs-target="#ctxSheet">
  <span><?php if($ty==='takeaway'): ?>TAKEAWAY <?php elseif($ty==='dine_in' && $tbl): ?>MEJA <?php echo e(strtoupper($tbl->number)); ?> <?php else: ?> PILIH TIPE PESANAN <?php endif; ?></span><span class="ctx-ganti">Ganti</span>
</button>
<?php /**PATH C:\laragon\www\cali\resources\views/partials/context-chip.blade.php ENDPATH**/ ?>