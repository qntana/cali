@extends('layouts.staff')
@section('title','Pesanan '.$order->code)
@section('content')
<div class="row g-3"><div class="col-lg-8"><div class="bg-white p-3"><table class="table"><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>
@foreach($order->details as $d)<tr><td>{{ $d->product_name }}</td><td>Rp {{ number_format($d->price,0,',','.') }}</td><td>{{ $d->qty }}</td><td>Rp {{ number_format($d->subtotal,0,',','.') }}</td></tr>@endforeach
</tbody><tfoot><tr><th colspan="3" class="text-end">Total</th><th>Rp {{ number_format($order->total,0,',','.') }}</th></tr></tfoot></table></div></div>
<div class="col-lg-4"><div class="bg-white p-3"><p class="mb-1"><b>{{ $order->customer_name }}</b><br><small>{{ $order->customer_phone }}</small>{{ $order->user_id ? '' : ' (tamu)' }}</p><p class="small"><b>{{ $order->order_type==='takeaway' ? 'Takeaway' : 'Dine-in, Meja '.($order->table->number ?? '-') }}</b><br>Bayar: {{ strtoupper($order->payment_method) }}<br>{{ $order->note }}</p>
<form method="POST" action="{{ route('staff.orders.status',$order) }}">@csrf @method('PATCH')<label class="form-label">Status</label>
<select name="status" class="form-select mb-2">@foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($order->status==$s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-cali w-100">Update Status</button></form></div></div></div>
@endsection
