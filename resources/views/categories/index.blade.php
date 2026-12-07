@extends('layouts.app')
@section('title', 'Kategori')
@section('heading', 'Kategori Aset')
@section('subheading', 'Kelompokkan aset studio berdasarkan jenisnya.')
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><form method="POST" action="{{ route('categories.store') }}" class="card-lux">@csrf
        <h3 class="h5 mb-3">Tambah Kategori</h3>
        <div class="mb-3"><label class="form-label">Nama *</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea></div>
        <button class="btn btn-lux w-100">Simpan</button>
    </form></div>
    <div class="col-lg-8"><div class="card-lux">
        <table class="table table-lux">
            <thead><tr><th>Nama</th><th>Deskripsi</th><th class="text-center">Aset</th><th></th></tr></thead>
            <tbody>@foreach($categories as $c)
                <tr><td class="fw-semibold">{{ $c->name }}</td><td class="small">{{ $c->description }}</td><td class="text-center">{{ $c->assets_count }}</td>
                <td class="text-end text-nowrap"><a href="{{ route('categories.edit', $c) }}" class="btn btn-sm btn-outline-lux"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('categories.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button></form></td></tr>
            @endforeach</tbody>
        </table>
    </div></div>
</div>
@endsection
