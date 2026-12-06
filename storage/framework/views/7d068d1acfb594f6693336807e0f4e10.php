<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo $__env->yieldContent('title'); ?> - Staff Cali</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="<?php echo e(asset('css/cali.css')); ?>" rel="stylesheet"></head><body style="background:var(--cream)">
<div class="d-flex staff-wrap">
<aside class="side">
  <div class="p-3 bg-white"><img src="<?php echo e(asset('images/logo.jpg')); ?>" height="56" alt="Cali"></div>
  <?php ($nav=['staff.dashboard'=>['Dashboard','speedometer2'],'staff.products.index'=>['Produk','cup-hot'],'staff.categories.index'=>['Kategori','tags'],'staff.tables.index'=>['Meja & QR','qr-code'],'staff.orders.index'=>['Pesanan','receipt'],'staff.customers.index'=>['Customer','people'],'staff.report'=>['Laporan','graph-up'],'staff.profile'=>['Profil Cafe','shop']]); ?>
  <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r=>[$l,$i]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($r)); ?>" class="<?php echo e((request()->routeIs($r)||request()->routeIs(\Illuminate\Support\Str::beforeLast($r,'.').'.*'))?'on':''); ?>"><i class="bi bi-<?php echo e($i); ?> me-2"></i><?php echo e($l); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <a href="<?php echo e(route('home')); ?>"><i class="bi bi-box-arrow-up-right me-2"></i>Lihat Website</a>
  <form method="POST" action="<?php echo e(route('logout')); ?>" class="p-3"><?php echo csrf_field(); ?><button class="btn btn-light btn-sm w-100">Logout (<?php echo e(auth()->user()->name); ?>)</button></form>
</aside>
<main class="flex-grow-1 p-4"><h2 class="mb-4"><?php echo $__env->yieldContent('title'); ?></h2><?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php echo $__env->yieldContent('content'); ?></main>
</div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><?php echo $__env->yieldPushContent('scripts'); ?></body></html>
<?php /**PATH C:\laragon\www\cali\resources\views/layouts/staff.blade.php ENDPATH**/ ?>