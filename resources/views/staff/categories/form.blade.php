@extends('layouts.staff')
@section('title',$category->exists?'Edit Kategori':'Tambah Kategori')
@section('content')
<form method="POST" class="bg-white p-4" style="max-width:520px" action="{{ $category->exists?route('staff.categories.update',$category):route('staff.categories.store') }}">@csrf @if($category->exists)@method('PUT')@endif
<div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$category->name) }}"></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><input name="description" class="form-control" value="{{ old('description',$category->description) }}"></div>
<button class="btn btn-cali">Simpan</button> <a href="{{ route('staff.categories.index') }}" class="btn btn-link">Batal</a></form>
@endsection
