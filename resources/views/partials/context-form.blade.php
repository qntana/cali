@php($type = \App\Support\Cart::type() ?? 'dine_in')
@php($cur = \App\Support\Cart::table())
@php($allTables = \App\Models\CafeTable::orderByRaw('CAST(number AS UNSIGNED), number')->get())
<form method="POST" action="{{ route('order.context') }}" id="{{ $pf }}form">@csrf
  <input type="hidden" name="to" value="{{ $to }}">
  <div class="row g-2 mb-3">
    <div class="col-6"><label class="optcard w-100"><input type="radio" name="order_type" value="dine_in" class="d-none" @checked($type==='dine_in')>
      <i class="bi bi-shop fs-4"></i><b>Dine-in</b><small>Diantar ke meja{{ $cur ? ' '.$cur->number : '' }}</small></label></div>
    <div class="col-6"><label class="optcard w-100"><input type="radio" name="order_type" value="takeaway" class="d-none" @checked($type==='takeaway')>
      <i class="bi bi-bag fs-4"></i><b>Takeaway</b><small>Ambil di bar saat siap</small></label></div>
  </div>
  <div class="tablepick" @if($type!=='dine_in') hidden @endif>
    <b>Nomor meja</b> <small class="text-muted ms-1">Sesuai stiker QR di mejamu</small>
    <div class="tgrid">@forelse($allTables as $t)<label><input type="radio" name="table_id" value="{{ $t->id }}" class="d-none" @checked($cur && $cur->id===$t->id)><span>{{ $t->number }}</span></label>@empty<small class="text-muted">Belum ada meja terdaftar.</small>@endforelse</div>
  </div>
  <button class="btn btn-cali w-100 rounded-pill py-3 mt-4 fw-semibold">{{ $btn }}</button>
</form>
<script>(function(){var f=document.getElementById('{{ $pf }}form'),p=f.querySelector('.tablepick');
f.addEventListener('change',function(){p.hidden=f.querySelector('[name=order_type]:checked').value!=='dine_in';});})();</script>
