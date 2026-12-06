@php($tbl = \App\Support\Cart::table())
@php($ty = \App\Support\Cart::type())
<button type="button" class="ctx-chip" data-bs-toggle="modal" data-bs-target="#ctxSheet">
  <span>@if($ty==='takeaway')TAKEAWAY @elseif($ty==='dine_in' && $tbl)MEJA {{ strtoupper($tbl->number) }} @else PILIH TIPE PESANAN @endif</span><span class="ctx-ganti">Ganti</span>
</button>
