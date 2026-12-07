@extends('layouts.app')
@section('title', 'Aset')
@section('heading', 'Manajemen Aset')
@section('subheading', 'Cari, filter, dan pantau seluruh aset studio.')
@section('actions')
    @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('assets.create') }}" class="btn btn-lux"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
    @endif
@endsection

@section('content')
<form method="GET" class="card-lux mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-lg-3"><label class="form-label">Pencarian</label><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / kode / lokasi"></div>
        <div class="col-6 col-lg-2"><label class="form-label">Kategori</label>
            <select name="category" class="form-select"><option value="">Semua</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-6 col-lg-2"><label class="form-label">Status</label>
            <select name="status" class="form-select"><option value="">Semua</option>@foreach(\App\Models\Asset::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-6 col-lg-2"><label class="form-label">Kondisi</label>
            <select name="condition" class="form-select"><option value="">Semua</option>@foreach(\App\Models\Asset::CONDITIONS as $k => $l)<option value="{{ $k }}" @selected(request('condition') == $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-6 col-lg-3 d-flex gap-2"><button class="btn btn-lux flex-fill">Terapkan</button><a href="{{ route('assets.index') }}" class="btn btn-outline-lux">Reset</a></div>
    </div>
</form>

<div class="card-lux">
    <div class="table-responsive">
        <table class="table table-lux">
            <thead><tr><th>Kode</th><th>Aset</th><th>Kategori</th><th>Lokasi</th><th class="text-center">Tersedia / Total</th><th>Kondisi</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($assets as $a)
                <tr>
                    <td class="fw-semibold">{{ $a->code }}</td>
                    <td>{{ $a->name }}</td>
                    <td>{{ $a->category->name }}</td>
                    <td><i class="bi bi-geo-alt text-muted"></i> {{ $a->location }}</td>
                    <td class="text-center">{{ $a->available_quantity }} / {{ $a->quantity }}</td>
                    <td>@include('partials.badges', ['type' => 'condition', 'value' => $a->asset_condition])</td>
                    <td>@include('partials.badges', ['type' => 'asset-status', 'value' => $a->status])</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('assets.show', $a) }}" class="btn btn-sm btn-outline-lux" title="Detail"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('assets.edit', $a) }}" class="btn btn-sm btn-outline-lux" title="Ubah"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('assets.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus aset {{ $a->name }}?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-pill" title="Hapus"><i class="bi bi-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada aset ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $assets->links() }}</div>
</div>
@endsection
