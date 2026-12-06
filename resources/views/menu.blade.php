@extends('layouts.app')
@section('title','Menu - Cali Social Area')
@section('content')
<div class="container"><h1 class="mb-4">Menu</h1>
<form class="row g-2 mb-3"><div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari menu..."></div>
 @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
 <div class="col-auto"><button class="btn btn-cali">Cari</button></div></form>
<div class="mb-4 d-flex flex-wrap gap-2"><a class="chip {{ request('category')?'':'on' }}" href="{{ route('menu') }}">Semua</a>
 @foreach($categories as $c)<a class="chip {{ request('category')==$c->id?'on':'' }}" href="{{ route('menu',['category'=>$c->id]) }}">{{ $c->name }}</a>@endforeach</div>
<div class="row g-4">@forelse($products as $p)<div class="col-6 col-lg-4">@include('partials.product-card')</div>@empty<p class="text-muted">Menu tidak ditemukan. Coba kata kunci atau kategori lain.</p>@endforelse</div>
<div class="mt-4">{{ $products->links() }}</div></div>
@endsection
