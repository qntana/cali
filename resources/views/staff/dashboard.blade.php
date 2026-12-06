@extends('layouts.staff')
@section('title','Dashboard')
@section('content')
<div class="row g-3 mb-4">
@foreach([['Produk',$products],['Kategori',$categories],['Customer',$customers],['Pesanan',$orders],['Pendapatan','Rp '.number_format($revenue,0,',','.')]] as [$l,$v])
<div class="col-6 col-lg"><div class="stat"><small class="text-muted">{{ $l }}</small><div><b>{{ $v }}</b></div></div></div>@endforeach</div>
<div class="row g-3"><div class="col-lg-8"><div class="stat"><h5>Penjualan 7 Hari Terakhir</h5><canvas id="ch" height="110"></canvas></div></div>
<div class="col-lg-4"><div class="stat"><h5>Pesanan Terbaru</h5>@forelse($latest as $o)<div class="d-flex justify-content-between small py-1"><a href="{{ route('staff.orders.show',$o) }}">{{ $o->code }}</a>@include('partials.status',['s'=>$o->status])</div>@empty<p class="text-muted small">Belum ada pesanan.</p>@endforelse</div></div></div>
@endsection
@push('scripts')<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>new Chart(document.getElementById('ch'),{type:'bar',data:{labels:@json($labels),datasets:[{label:'Penjualan (Rp)',data:@json($data),backgroundColor:'#8B1A1A'}]},options:{plugins:{legend:{display:false}}}});</script>@endpush
