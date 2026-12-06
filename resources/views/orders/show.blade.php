@extends('layouts.app')
@section('title','Pesanan '.$order->code)
@section('content')
<div class="container"><h1>{{ $order->code }}</h1><p>@include('partials.status',['s'=>$order->status]) &nbsp; {{ $order->created_at->format('d M Y H:i') }} &middot; {{ strtoupper($order->payment_method) }}&middot; @if($order->order_type==='takeaway')Takeaway @else Dine-in @if($order->table)- Meja {{ $order->table->number }}@endif @endif</p>
<table class="table"><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>
@foreach($order->details as $d)<tr><td>{{ $d->product_name }}</td><td>Rp {{ number_format($d->price,0,',','.') }}</td><td>{{ $d->qty }}</td><td>Rp {{ number_format($d->subtotal,0,',','.') }}</td></tr>@endforeach
</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th>Rp {{ number_format($order->total,0,',','.') }}</th></tr></tfoot></table>
@if($order->note)<p class="text-muted">Catatan: {{ $order->note }}</p>@endif<a href="{{ auth()->check()&&auth()->user()->role==='customer'?route('orders'):route('home') }}">Kembali</a></div>
@endsection
