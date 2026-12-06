<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') - Staff Cali</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/cali.css') }}" rel="stylesheet"></head><body style="background:var(--cream)">
<div class="d-flex staff-wrap">
<aside class="side">
  <div class="p-3 bg-white"><img src="{{ asset('images/logo.jpg') }}" height="56" alt="Cali"></div>
  @php($nav=['staff.dashboard'=>['Dashboard','speedometer2'],'staff.products.index'=>['Produk','cup-hot'],'staff.categories.index'=>['Kategori','tags'],'staff.tables.index'=>['Meja & QR','qr-code'],'staff.orders.index'=>['Pesanan','receipt'],'staff.customers.index'=>['Customer','people'],'staff.report'=>['Laporan','graph-up'],'staff.profile'=>['Profil Cafe','shop']])
  @foreach($nav as $r=>[$l,$i])<a href="{{ route($r) }}" class="{{ (request()->routeIs($r)||request()->routeIs(\Illuminate\Support\Str::beforeLast($r,'.').'.*'))?'on':'' }}"><i class="bi bi-{{ $i }} me-2"></i>{{ $l }}</a>@endforeach
  <a href="{{ route('home') }}"><i class="bi bi-box-arrow-up-right me-2"></i>Lihat Website</a>
  <form method="POST" action="{{ route('logout') }}" class="p-3">@csrf<button class="btn btn-light btn-sm w-100">Logout ({{ auth()->user()->name }})</button></form>
</aside>
<main class="flex-grow-1 p-4"><h2 class="mb-4">@yield('title')</h2>@include('partials.flash')@yield('content')</main>
</div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>@stack('scripts')</body></html>
