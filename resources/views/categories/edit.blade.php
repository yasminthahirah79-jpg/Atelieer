@extends('layouts.app')
@section('title', 'Ubah Kategori')
@section('heading', 'Ubah Kategori')
@section('content')
<form method="POST" action="{{ route('categories.update', $category) }}" class="card-lux" style="max-width:640px">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama *</label><input name="name" class="form-control" value="{{ old('name', $category->name) }}" required></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea></div>
    <button class="btn btn-lux">Simpan</button> <a href="{{ route('categories.index') }}" class="btn btn-outline-lux">Batal</a>
</form>
@endsection
