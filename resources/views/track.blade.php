@extends('layouts.app')
@section('title','Lacak Pesanan')
@section('content')
<div class="container" style="max-width:480px"><h1 class="mb-4">Lacak Pesanan</h1>
<form method="POST" action="{{ route('track.check') }}">@csrf
 <div class="mb-3"><label class="form-label">Kode pesanan</label><input name="code" class="form-control" placeholder="CSA-XXXXXXXX" value="{{ old('code') }}"></div>
 <div class="mb-3"><label class="form-label">No. HP saat memesan</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div>
 <button class="btn btn-cali">Cari Pesanan</button></form></div>
@endsection
