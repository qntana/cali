@extends('layouts.staff')
@section('title','Laporan Penjualan')
@section('content')
<form class="row g-2 mb-4 bg-white p-3"><div class="col-md-3"><label class="form-label">Dari</label><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
<div class="col-md-3"><label class="form-label">Sampai</label><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
<div class="col-md-3 d-flex align-items-end gap-2"><button class="btn btn-cali">Filter</button><a href="{{ route('staff.report') }}" class="btn btn-link">Reset</a></div></form>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="stat"><small>Total Transaksi</small><div><b>{{ $count }}</b></div></div></div><div class="col-md-6"><div class="stat"><small>Total Pendapatan</small><div><b>Rp {{ number_format($revenue,0,',','.') }}</b></div></div></div></div>
<div class="table-responsive bg-white"><table class="table mb-0"><thead><tr><th>Kode</th><th>Tanggal</th><th>Customer</th><th>Total</th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>{{ $o->code }}</td><td>{{ $o->created_at->format('d M Y') }}</td><td>{{ $o->customer_name }}</td><td>Rp {{ number_format($o->total,0,',','.') }}</td></tr>@empty<tr><td colspan="4" class="text-muted">Tidak ada transaksi pada periode ini.</td></tr>@endforelse</tbody></table></div>
@endsection
