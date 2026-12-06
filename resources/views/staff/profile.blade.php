@extends('layouts.staff')
@section('title','Profil Coffee Shop')
@section('content')
<form method="POST" action="{{ route('staff.profile.update') }}" class="bg-white p-4" style="max-width:720px">@csrf @method('PUT')
@foreach([['name','Nama Cafe'],['address','Alamat'],['opening_hours','Jam Operasional'],['phone','Telepon'],['email','Email'],['instagram','Instagram']] as [$n,$l])
<div class="mb-3"><label class="form-label">{{ $l }}</label><input name="{{ $n }}" class="form-control" value="{{ old($n,$cafe->$n) }}"></div>@endforeach
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description',$cafe->description) }}</textarea></div>
<button class="btn btn-cali">Simpan Perubahan</button></form>
@endsection
