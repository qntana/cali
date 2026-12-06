<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo $__env->yieldContent('title','Cali Social Area'); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="<?php echo e(asset('css/cali.css')); ?>" rel="stylesheet"></head><body>
<?php ($cafe=\App\Models\CafeProfile::first()); ?>
<?php ($cartCount=\App\Support\Cart::count()); ?>
<nav class="navbar navbar-expand-lg nav-cali sticky-top"><div class="container">
  <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('images/logo.jpg')); ?>" height="52" alt="Cali Social Area"></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nv">
    <ul class="navbar-nav me-auto ms-lg-4">
      <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="<?php echo e(route('menu')); ?>">Menu</a></li>
    </ul>
    <ul class="navbar-nav align-items-lg-center gap-lg-2">
    <?php if(!auth()->check()||auth()->user()->role==='customer'): ?><li class="nav-item"><?php echo $__env->make('partials.context-chip', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></li><?php endif; ?>
      <?php if(!auth()->check()||auth()->user()->role==='customer'): ?><li class="nav-item"><a class="nav-link" href="<?php echo e(route('cart')); ?>"><i class="bi bi-bag"></i> Cart <?php if($cartCount): ?><span class="badge bg-danger"><?php echo e($cartCount); ?></span><?php endif; ?></a></li><?php endif; ?>
      <li class="nav-item"><a class="nav-link" href="<?php echo e(route('track')); ?>">Lacak Pesanan</a></li>
    <?php if(auth()->guard()->guest()): ?>
      <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a></li>
      <li class="nav-item"><a class="btn btn-cali btn-sm" href="<?php echo e(route('register')); ?>">Register</a></li>
    <?php else: ?>
      <?php if(auth()->user()->role==='customer'): ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('orders')); ?>">Pesanan</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('staff.dashboard')); ?>">Dashboard</a></li>
      <?php endif; ?>
      <li class="nav-item"><form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-outline-cali btn-sm">Logout</button></form></li>
    <?php endif; ?>
    </ul>
  </div></div></nav>
<main><?php if (! empty(trim($__env->yieldContent('hero')))): ?><?php echo $__env->yieldContent('hero'); ?><?php endif; ?><div class="container py-4"><?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div><?php echo $__env->yieldContent('content'); ?></main>
<footer class="footer mt-5"><div class="container"><div class="row g-4">
  <div class="col-md-5"><h4 class="text-white"><?php echo e($cafe->name??'Cali Social Area'); ?></h4><p class="small"><?php echo e($cafe->description??''); ?></p></div>
  <div class="col-md-4 small"><div><i class="bi bi-geo-alt"></i> <?php echo e($cafe->address??'-'); ?></div><div><i class="bi bi-clock"></i> <?php echo e($cafe->opening_hours??'-'); ?></div></div>
  <div class="col-md-3 small"><div><i class="bi bi-telephone"></i> <?php echo e($cafe->phone??'-'); ?></div><div><i class="bi bi-envelope"></i> <?php echo e($cafe->email??'-'); ?></div><div><i class="bi bi-instagram"></i> <?php echo e($cafe->instagram??'-'); ?></div></div>
</div><hr><div class="small">&copy; <?php echo e(date('Y')); ?> Cali Social Area</div></div></footer>
<?php if(!auth()->check()||auth()->user()->role==='customer'): ?>
<div class="modal fade sheet" id="ctxSheet" tabindex="-1" aria-label="Pesanan untuk"><div class="modal-dialog"><div class="modal-content">
  <div class="sheet-grip"></div><h4 class="px-4 pt-3 mb-0">Pesanan untuk</h4>
  <div class="p-4 pt-3"><?php echo $__env->make('partials.context-form',['pf'=>'sh','btn'=>'Selesai','to'=>'back'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
</div></div></div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
<?php /**PATH C:\laragon\www\cali\resources\views/layouts/app.blade.php ENDPATH**/ ?>