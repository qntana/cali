@extends('layouts.staff')
@section('title',$product->exists?'Edit Produk':'Tambah Produk')
@section('content')
<form method="POST" enctype="multipart/form-data" class="bg-white p-4" style="max-width:720px" action="{{ $product->exists?route('staff.products.update',$product):route('staff.products.store') }}">@csrf @if($product->exists)@method('PUT')@endif
<div class="row g-3">
 <div class="col-md-8"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$product->name) }}"></div>
 <div class="col-md-4"><label class="form-label">Kategori</label><select name="category_id" class="form-select">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
 <div class="col-md-6"><label class="form-label">Harga (Rp)</label><input type="number" name="price" class="form-control" value="{{ old('price',$product->price) }}"></div>
 <div class="col-md-6"><label class="form-label">Stok</label><input type="number" name="stock" class="form-control" value="{{ old('stock',$product->stock??0) }}"></div>
 <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description',$product->description) }}</textarea></div>
 <div class="col-12"><label class="form-label">Foto (maks 2 MB)</label><input type="file" name="image" accept="image/*" class="form-control">@if($product->image_url)<img src="{{ $product->image_url }}" width="100" class="mt-2">@endif</div>
 <div class="col-12 form-check ms-2"><input type="checkbox" name="is_best_seller" value="1" class="form-check-input" id="bs" @checked(old('is_best_seller',$product->is_best_seller))><label for="bs" class="form-check-label">Tandai sebagai Best Seller</label></div>
</div><button class="btn btn-cali mt-4">Simpan</button> <a href="{{ route('staff.products.index') }}" class="btn btn-link">Batal</a></form>
@endsection
