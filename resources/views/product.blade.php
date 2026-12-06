@extends('layouts.app')
@section('title',$product->name)
@section('content')
<div class="container"><div class="row g-5">
 <div class="col-md-6"><div class="pimg" style="font-size:6rem">@if($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<i class="bi bi-cup-hot"></i>@endif</div></div>
 <div class="col-md-6"><small class="text-muted">{{ $product->category->name }}</small><h1>{{ $product->name }}</h1>
  <h3 class="price my-3">{{ $product->rupiah }}</h3><p>{{ $product->description }}</p>
  <p>Stok: @if($product->stock>0)<span class="text-success">{{ $product->stock }} tersedia</span>@else<span class="text-danger">Habis</span>@endif</p>
  @if(!auth()->check()||auth()->user()->role==='customer')
  <form method="POST" action="{{ route('cart.add',$product) }}" class="d-flex gap-2">@csrf
   <input type="number" name="qty" value="1" min="1" max="{{ max($product->stock,1) }}" class="form-control" style="width:90px">
   <button class="btn btn-cali" @disabled($product->stock<1)>Tambah ke Keranjang</button></form>@endif
  <a href="{{ route('menu') }}" class="d-inline-block mt-4">Kembali ke menu</a></div></div></div>
@endsection
