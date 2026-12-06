@extends('layouts.app')
@section('hero')
<section class="hero"><div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-6"><h1>Where good company meets good coffee</h1>
    <p class="my-4 fs-5 opacity-75">{{ $cafe->description??'' }}Come as you are, stay as long as you like. At Cali Social Area, we're always open and always social, so whether it's sunrise coffee or a midnight catch-up, there's a spot waiting for you.</p>
    <a href="{{ route('menu') }}" class="btn btn-light btn-lg">Explore Menu</a></div>
  <div class="col-lg-6"><div class="photo"></div></div></div></div></section>
@endsection
@section('content')

<section class="sec bg-cream">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h1>About Us</h1>

        <p class="mt-3" style="
          text-align: justify;
          font-size: 18px;
          line-height: 1.9;
          color: var(--ink);
          font-weight: 400;
          letter-spacing: .01em;
          width: 100%;
        ">
          {{ $cafe->description??'' }} Welcome to Cali Social Area, a 24-hour hangout in the heart of Tangerang where good coffee meets good company. Wrapped in a tropical atmosphere with a spacious outdoor area, cozy indoor rooms, and private VIP spaces, we're built for every kind of moment: a quiet morning brew, a late-night catch-up, a team meeting, or a birthday celebration. Sip on our signature Social Coffee, enjoy a hearty Mix Platter or Chicken Salted Egg, and join our weekly events, from open mic and karaoke to painting sessions. Come as you are, stay as long as you like. We're always open, always social.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="sec"><div class="container"><h2 class="mb-4">Best Seller</h2><div class="row g-4">
  @forelse($best as $p)<div class="col-6 col-lg-3">@include('partials.product-card')</div>@empty<p class="text-muted">Belum ada produk best seller.</p>@endforelse</div></div></section>
<section class="sec bg-cream"><div class="container"><h2 class="mb-4">Kategori Menu</h2><div class="row g-3">
  @foreach($categories as $c)<div class="col-6 col-md-3"><a href="{{ route('menu',['category'=>$c->id]) }}" class="pcard d-block p-4 text-decoration-none text-center"><i class="bi bi-cup-straw fs-2"></i><h5 class="mt-2 text-dark">{{ $c->name }}</h5><small class="text-muted">{{ $c->products_count }} menu</small></a></div>@endforeach</div></div></section>
<section class="sec"><div class="container"><h2 class="mb-4">Lokasi & Jam Operasional</h2>
  <p><i class="bi bi-geo-alt text-danger"></i> {{ $cafe->address??'-' }}</p><p><i class="bi bi-clock text-danger"></i> {{ $cafe->opening_hours??'-' }}</p></div></section>
@endsection
