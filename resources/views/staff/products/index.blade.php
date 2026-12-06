@extends('layouts.staff')
@section('title','Produk')
@section('content')
<a href="{{ route('staff.products.create') }}" class="btn btn-cali mb-3">+ Tambah Produk</a>
<div class="table-responsive bg-white"><table class="table align-middle mb-0"><thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead><tbody>
@forelse($products as $p)<tr><td style="width:70px">@if($p->image_url)<img src="{{ $p->image_url }}" width="56" height="56" style="object-fit:cover">@else<i class="bi bi-cup-hot fs-3"></i>@endif</td>
<td>{{ $p->name }} @if($p->is_best_seller)<span class="badge bg-danger">Best</span>@endif</td><td>{{ $p->category->name }}</td><td>{{ $p->rupiah }}</td><td>{{ $p->stock }}</td>
<td class="text-end text-nowrap"><a href="{{ route('staff.products.edit',$p) }}" class="btn btn-sm btn-outline-cali">Edit</a>
<form method="POST" action="{{ route('staff.products.destroy',$p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="6" class="text-muted">Belum ada produk.</td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $products->links() }}</div>
@endsection
