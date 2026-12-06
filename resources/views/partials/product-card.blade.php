<div class="pcard d-flex flex-column">
  <a href="{{ route('product.show',$p) }}" class="pimg">@if($p->image_url)<img src="{{ $p->image_url }}" alt="{{ $p->name }}">@else<i class="bi bi-cup-hot"></i>@endif</a>
  <div class="p-3 d-flex flex-column flex-grow-1">
    <small class="text-muted">{{ $p->category->name }}</small>
    <h5 class="mt-1"><a class="text-decoration-none text-dark" href="{{ route('product.show',$p) }}">{{ $p->name }}</a></h5>
    <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($p->description,70) }}</p>
    <div class="d-flex justify-content-between align-items-center">
      <span class="price">{{ $p->rupiah }}</span>
      @if(!auth()->check()||auth()->user()->role==='customer')
      <form method="POST" action="{{ route('cart.add',$p) }}">@csrf<button class="btn btn-cali btn-sm" @disabled($p->stock<1)>{{ $p->stock<1?'Habis':'Add to Cart' }}</button></form>
      @endif
    </div>
  </div>
</div>
