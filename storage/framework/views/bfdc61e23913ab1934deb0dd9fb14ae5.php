<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?php echo $__env->yieldContent('title'); ?> - Cali Social Area</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="<?php echo e(asset('css/cali.css')); ?>" rel="stylesheet"></head><body>
<div class="auth-wrap"><div class="auth-card"><a href="<?php echo e(route('home')); ?>"><img src="<?php echo e(asset('images/logo.jpg')); ?>" height="80" class="d-block mx-auto mb-3" alt="Cali Social Area"></a>
<h3 class="text-center mb-4"><?php echo $__env->yieldContent('title'); ?></h3><?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?> <?php echo $__env->yieldContent('form'); ?></div></div></body></html>
<?php /**PATH C:\laragon\www\cali\resources\views/layouts/auth.blade.php ENDPATH**/ ?>