<?php $__env->startSection('title','Menu - Cali Social Area'); ?>
<?php $__env->startSection('content'); ?>
<div class="container"><h1 class="mb-4">Menu</h1>
<form class="row g-2 mb-3"><div class="col-md-6"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Cari menu..."></div>
 <?php if(request('category')): ?><input type="hidden" name="category" value="<?php echo e(request('category')); ?>"><?php endif; ?>
 <div class="col-auto"><button class="btn btn-cali">Cari</button></div></form>
<div class="mb-4 d-flex flex-wrap gap-2"><a class="chip <?php echo e(request('category')?'':'on'); ?>" href="<?php echo e(route('menu')); ?>">Semua</a>
 <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="chip <?php echo e(request('category')==$c->id?'on':''); ?>" href="<?php echo e(route('menu',['category'=>$c->id])); ?>"><?php echo e($c->name); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<div class="row g-4"><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="col-6 col-lg-4"><?php echo $__env->make('partials.product-card', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-muted">Menu tidak ditemukan. Coba kata kunci atau kategori lain.</p><?php endif; ?></div>
<div class="mt-4"><?php echo e($products->links()); ?></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cali\resources\views/menu.blade.php ENDPATH**/ ?>