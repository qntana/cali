@extends('layouts.app')
@section('title','Riwayat Pesanan')
@section('content')
<div class="container"><h1 class="mb-4">Riwayat Pesanan</h1>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>{{ $o->code }}</td><td>{{ $o->created_at->format('d M Y H:i') }}</td><td>Rp {{ number_format($o->total,0,',','.') }}</td><td>@include('partials.status',['s'=>$o->status])</td><td><a href="{{ route('orders.show',$o->id) }}">Detail</a></td></tr>
@empty<tr><td colspan="5" class="text-muted">Belum ada pesanan. <a href="{{ route('menu') }}">Pesan sekarang</a>.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}</div>
@endsection
