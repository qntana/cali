@extends('layouts.staff')
@section('title','Kategori')
@section('content')
<a href="{{ route('staff.categories.create') }}" class="btn btn-cali mb-3">+ Tambah Kategori</a>
<div class="bg-white"><table class="table mb-0"><thead><tr><th>Nama</th><th>Deskripsi</th><th>Produk</th><th></th></tr></thead><tbody>
@forelse($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->description }}</td><td>{{ $c->products_count }}</td><td class="text-end text-nowrap"><a href="{{ route('staff.categories.edit',$c) }}" class="btn btn-sm btn-outline-cali">Edit</a>
<form method="POST" action="{{ route('staff.categories.destroy',$c) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="4" class="text-muted">Belum ada kategori.</td></tr>@endforelse</tbody></table></div>
@endsection
