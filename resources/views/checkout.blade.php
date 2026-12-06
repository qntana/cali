@extends('layouts.app')
@section('title','Checkout')
@section('content')
<div class="container"><h1 class="mb-4">Checkout</h1><div class="row g-4">
<div class="col-lg-7"><form method="POST" action="{{ route('checkout.store') }}">@csrf
 <h5>Data Pemesan</h5>
 @if(\App\Support\Cart::type()==='takeaway')<p class="fw-semibold"><i class="bi bi-bag"></i> Takeaway, ambil di bar saat siap</p>@elseif($t=\App\Support\Cart::table())<p class="fw-semibold"><i class="bi bi-geo-alt"></i> Dine-in, Meja {{ $t->number }}</p>@endif
 @guest<p class="small text-muted">Tidak perlu akun. Isi nama dan nomor HP agar pesananmu bisa dilacak. <a href="{{ route('login') }}">Sudah punya akun? Login</a></p>@endguest
 <div class="row g-3">
  <div class="col-md-6"><label class="form-label">Nama</label><input name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name',auth()->user()->name??'') }}">@error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  <div class="col-md-6"><label class="form-label">No. HP</label><input name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" value="{{ old('customer_phone',auth()->user()->phone??'') }}">@error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
 </div>
 <h5 class="mt-4">Metode Pembayaran</h5>
 @foreach(['cash'=>'Bayar di kasir (Cash)','transfer'=>'Transfer bank','qris'=>'QRIS'] as $k=>$l)
 <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="{{ $k }}" id="p{{ $k }}" @checked(old('payment_method','cash')==$k)><label class="form-check-label" for="p{{ $k }}">{{ $l }}</label></div>@endforeach
 <div class="mt-3"><label class="form-label">Catatan (opsional)</label><textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea></div>
 <button class="btn btn-cali mt-4">Konfirmasi Pesanan</button></form></div>
<div class="col-lg-5"><div class="pcard p-4"><h5>Ringkasan</h5>
 @foreach($items as $i)<div class="d-flex justify-content-between small my-2"><span>{{ $i->product->name }} x{{ $i->qty }}</span><span>Rp {{ number_format($i->product->price*$i->qty,0,',','.') }}</span></div>@endforeach
 <hr><div class="d-flex justify-content-between"><b>Total</b><b class="price">Rp {{ number_format($items->sum(fn($i)=>$i->product->price*$i->qty),0,',','.') }}</b></div></div></div>
</div></div>
@endsection
