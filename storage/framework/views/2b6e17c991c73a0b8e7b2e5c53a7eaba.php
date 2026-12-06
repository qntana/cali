<div class="pcard d-flex flex-column">
  <a href="<?php echo e(route('product.show',$p)); ?>" class="pimg"><?php if($p->image_url): ?><img src="<?php echo e($p->image_url); ?>" alt="<?php echo e($p->name); ?>"><?php else: ?><i class="bi bi-cup-hot"></i><?php endif; ?></a>
  <div class="p-3 d-flex flex-column flex-grow-1">
    <small class="text-muted"><?php echo e($p->category->name); ?></small>
    <h5 class="mt-1"><a class="text-decoration-none text-dark" href="<?php echo e(route('product.show',$p)); ?>"><?php echo e($p->name); ?></a></h5>
    <p class="small text-muted flex-grow-1"><?php echo e(\Illuminate\Support\Str::limit($p->description,70)); ?></p>
    <div class="d-flex justify-content-between align-items-center">
      <span class="price"><?php echo e($p->rupiah); ?></span>
      <?php if(!auth()->check()||auth()->user()->role==='customer'): ?>
      <form method="POST" action="<?php echo e(route('cart.add',$p)); ?>"><?php echo csrf_field(); ?><button class="btn btn-cali btn-sm" <?php if($p->stock<1): echo 'disabled'; endif; ?>><?php echo e($p->stock<1?'Habis':'Add to Cart'); ?></button></form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php /**PATH C:\laragon\www\cali\resources\views/partials/product-card.blade.php ENDPATH**/ ?>