<?php ($c=['pending'=>'secondary','processing'=>'warning text-dark','ready'=>'info text-dark','completed'=>'success','cancelled'=>'danger'][$s]??'secondary'); ?>
<span class="badge bg-<?php echo e($c); ?>"><?php echo e(ucfirst($s)); ?></span>
<?php /**PATH C:\laragon\www\cali\resources\views/partials/status.blade.php ENDPATH**/ ?>