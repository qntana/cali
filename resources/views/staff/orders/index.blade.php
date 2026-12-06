@extends('layouts.staff')
@section('title','Pesanan')
@section('content')
<div class="mb-3 d-flex flex-wrap gap-2"><a class="chip {{ request('status')?'':'on' }}" href="{{ route('staff.orders.index') }}">Semua</a>@foreach(\App\Models\Order::STATUSES as $s)<a class="chip {{ request('status')==$s?'on':'' }}" href="{{ route('staff.orders.index',['status'=>$s]) }}">{{ ucfirst($s) }}</a>@endforeach</div>
<div class="table-responsive bg-white"><table class="table align-middle mb-0"><thead><tr><th>Kode</th><th>Tipe</th><th>Customer</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>{{ $o->code }}</td><td>{{ $o->order_type==='takeaway' ? 'Takeaway' : 'Meja '.($o->table->number ?? '-') }}</td><td>{{ $o->customer_name }}</td><td>{{ $o->created_at->format('d M Y H:i') }}</td><td>Rp {{ number_format($o->total,0,',','.') }}</td><td>@include('partials.status',['s'=>$o->status])</td><td><a href="{{ route('staff.orders.show',$o) }}">Detail</a></td></tr>
@empty<tr><td colspan="7" class="text-muted">Tidak ada pesanan.</td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $orders->links() }}</div>
@endsection
