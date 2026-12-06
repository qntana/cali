@extends('layouts.staff')
@section('title',$customer->name)
@section('content')
<div class="bg-white p-3 mb-3">{{ $customer->email }} &middot; {{ $customer->phone ?: '-' }} &middot; Bergabung {{ $customer->created_at->format('d M Y') }}</div>
<div class="bg-white"><table class="table mb-0"><thead><tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $o)<tr><td><a href="{{ route('staff.orders.show',$o) }}">{{ $o->code }}</a></td><td>{{ $o->created_at->format('d M Y') }}</td><td>Rp {{ number_format($o->total,0,',','.') }}</td><td>@include('partials.status',['s'=>$o->status])</td></tr>
@empty<tr><td colspan="4" class="text-muted">Belum ada pesanan.</td></tr>@endforelse</tbody></table></div>
@endsection
