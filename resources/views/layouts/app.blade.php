<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Cali Social Area')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/cali.css') }}" rel="stylesheet"></head><body>
@php($cafe=\App\Models\CafeProfile::first())
@php($cartCount=\App\Support\Cart::count())
<nav class="navbar navbar-expand-lg nav-cali sticky-top"><div class="container">
  <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('images/logo.jpg') }}" height="52" alt="Cali Social Area"></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nv">
    <ul class="navbar-nav me-auto ms-lg-4">
      <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menu</a></li>
    </ul>
    <ul class="navbar-nav align-items-lg-center gap-lg-2">
    @if(!auth()->check()||auth()->user()->role==='customer')<li class="nav-item">@include('partials.context-chip')</li>@endif
      @if(!auth()->check()||auth()->user()->role==='customer')<li class="nav-item"><a class="nav-link" href="{{ route('cart') }}"><i class="bi bi-bag"></i> Cart @if($cartCount)<span class="badge bg-danger">{{ $cartCount }}</span>@endif</a></li>@endif
      <li class="nav-item"><a class="nav-link" href="{{ route('track') }}">Lacak Pesanan</a></li>
    @guest
      <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
      <li class="nav-item"><a class="btn btn-cali btn-sm" href="{{ route('register') }}">Register</a></li>
    @else
      @if(auth()->user()->role==='customer')
        <li class="nav-item"><a class="nav-link" href="{{ route('orders') }}">Pesanan</a></li>
      @else
        <li class="nav-item"><a class="nav-link" href="{{ route('staff.dashboard') }}">Dashboard</a></li>
      @endif
      <li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-cali btn-sm">Logout</button></form></li>
    @endguest
    </ul>
  </div></div></nav>
<main>@hasSection('hero')@yield('hero')@endif<div class="container py-4">@include('partials.flash')</div>@yield('content')</main>
<footer class="footer mt-5"><div class="container"><div class="row g-4">
  <div class="col-md-5"><h4 class="text-white">{{ $cafe->name??'Cali Social Area' }}</h4><p class="small">{{ $cafe->description??'' }}</p></div>
  <div class="col-md-4 small"><div><i class="bi bi-geo-alt"></i> {{ $cafe->address??'-' }}</div><div><i class="bi bi-clock"></i> {{ $cafe->opening_hours??'-' }}</div></div>
  <div class="col-md-3 small"><div><i class="bi bi-telephone"></i> {{ $cafe->phone??'-' }}</div><div><i class="bi bi-envelope"></i> {{ $cafe->email??'-' }}</div><div><i class="bi bi-instagram"></i> {{ $cafe->instagram??'-' }}</div></div>
</div><hr><div class="small">&copy; {{ date('Y') }} Cali Social Area</div></div></footer>
@if(!auth()->check()||auth()->user()->role==='customer')
<div class="modal fade sheet" id="ctxSheet" tabindex="-1" aria-label="Pesanan untuk"><div class="modal-dialog"><div class="modal-content">
  <div class="sheet-grip"></div><h4 class="px-4 pt-3 mb-0">Pesanan untuk</h4>
  <div class="p-4 pt-3">@include('partials.context-form',['pf'=>'sh','btn'=>'Selesai','to'=>'back'])</div>
</div></div></div>
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
