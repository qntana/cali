@extends('layouts.app')
@section('title','Mulai Pesan - Cali Social Area')
@section('content')
<div class="bg-cream pb-5"><div class="start mx-auto">
  <div class="start-hero"></div>
  <div class="start-body">
    <h1>Selamat datang di {{ $cafe->name ?? 'Cali Social Area' }}</h1>
    <p class="text-muted fs-5">Pesan langsung dari HP: tanpa antre, tanpa download aplikasi.</p>
    <h5 class="mt-4 mb-3 fw-semibold" style="font-family:Montserrat">Mau dinikmati di mana?</h5>
    @include('partials.context-form', ['pf' => 'st', 'btn' => 'Mulai pesan  →', 'to' => 'menu'])
    <p class="small text-center text-muted mt-3">Bayar di kasir, transfer, atau QRIS.</p>
  </div>
</div></div>
@endsection
