@extends('layouts.auth')
@section('title','Register')
@section('form')
<form method="POST" action="{{ route('register') }}">@csrf
 @foreach([['name','Nama','text'],['email','Email','email'],['phone','No. HP (opsional)','text'],['password','Password (min. 8 karakter)','password'],['password_confirmation','Ulangi password','password']] as [$n,$l,$t])
 <div class="mb-3"><label class="form-label">{{ $l }}</label><input type="{{ $t }}" name="{{ $n }}" value="{{ $t=='password'?'':old($n) }}" class="form-control @error($n) is-invalid @enderror">@error($n)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>@endforeach
 <button class="btn btn-cali w-100">Buat Akun</button></form>
<p class="text-center small mt-3">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
@endsection
