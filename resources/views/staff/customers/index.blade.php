@extends('layouts.staff')
@section('title','Customer')
@section('content')
<div class="table-responsive bg-white"><table class="table mb-0"><thead><tr><th>Nama</th><th>Email</th><th>HP</th><th>Pesanan</th><th></th></tr></thead><tbody>
@forelse($customers as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone }}</td><td>{{ $c->orders_count }}</td><td><a href="{{ route('staff.customers.show',$c) }}">Detail</a></td></tr>
@empty<tr><td colspan="5" class="text-muted">Belum ada customer.</td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $customers->links() }}</div>
@endsection
