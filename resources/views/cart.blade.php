@extends('layouts.app')
@section('title','Keranjang')
@section('content')
<div class="container"><h1 class="mb-4">Keranjang</h1>
@if($items->isEmpty())<p class="text-muted">Keranjang masih kosong.</p><a href="{{ route('menu') }}" class="btn btn-cali">Lihat Menu</a>
@else
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th style="width:170px">Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>
@foreach($items as $i)<tr><td>{{ $i->product->name }}</td><td>{{ $i->product->rupiah }}</td>
 <td><form method="POST" action="{{ route('cart.update',$i->id) }}" class="d-flex gap-1">@csrf @method('PATCH')<input type="number" name="qty" value="{{ $i->qty }}" min="1" max="{{ $i->product->stock }}" class="form-control form-control-sm"><button class="btn btn-outline-cali btn-sm">Ubah</button></form></td>
 <td>Rp {{ number_format($i->product->price*$i->qty,0,',','.') }}</td>
 <td><form method="POST" action="{{ route('cart.remove',$i->id) }}">@csrf @method('DELETE')<button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button></form></td></tr>@endforeach
</tbody></table></div>
<div class="text-end"><h4>Total: <span class="price">Rp {{ number_format($items->sum(fn($i)=>$i->product->price*$i->qty),0,',','.') }}</span></h4><a href="{{ route('checkout') }}" class="btn btn-cali mt-2">Checkout</a></div>
@endif</div>
@endsection
