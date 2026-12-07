@extends('layouts.app')
@section('title', 'Laporan Inventaris')
@section('heading', 'Laporan Inventaris')
@section('subheading', 'Dicetak '.now()->translatedFormat('d F Y, H:i'))
@section('actions')
    <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-gold"><i class="bi bi-filetype-csv"></i> Ekspor CSV</a>
    <button onclick="window.print()" class="btn btn-lux"><i class="bi bi-printer"></i> Cetak</button>
@endsection
@section('content')
<form method="GET" class="card-lux mb-3 no-print"><div class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label">Kategori</label><select name="category" class="form-select"><option value="">Semua</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">Semua</option>@foreach(\App\Models\Asset::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Kondisi</label><select name="condition" class="form-select"><option value="">Semua</option>@foreach(\App\Models\Asset::CONDITIONS as $k => $l)<option value="{{ $k }}" @selected(request('condition') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-lux flex-fill">Terapkan</button><a href="{{ route('reports.inventory') }}" class="btn btn-outline-lux">Reset</a></div>
</div></form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card-lux stat"><div class="label">Jenis Aset</div><div class="value">{{ $assets->count() }}</div></div></div>
    <div class="col-md-4"><div class="card-lux stat"><div class="label">Total Unit</div><div class="value">{{ number_format($totalUnits, 0, ',', '.') }}</div></div></div>
    <div class="col-md-4"><div class="card-lux stat dark"><div class="label">Total Nilai Aset</div><div class="value" style="font-size:2rem">Rp {{ number_format($totalValue, 0, ',', '.') }}</div></div></div>
</div>

<div class="card-lux"><div class="table-responsive"><table class="table table-lux">
    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Lokasi</th><th class="text-center">Jml</th><th>Kondisi</th><th>Status</th><th class="text-end">Harga Satuan</th><th class="text-end">Nilai</th></tr></thead>
    <tbody>@forelse($assets as $a)
        <tr><td class="fw-semibold">{{ $a->code }}</td><td>{{ $a->name }}</td><td>{{ $a->category->name }}</td><td>{{ $a->location }}</td><td class="text-center">{{ $a->quantity }}</td>
            <td>@include('partials.badges', ['type' => 'condition', 'value' => $a->asset_condition])</td><td>@include('partials.badges', ['type' => 'asset-status', 'value' => $a->status])</td>
            <td class="text-end">{{ number_format($a->purchase_price, 0, ',', '.') }}</td><td class="text-end">{{ number_format($a->quantity * $a->purchase_price, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data.</td></tr> @endforelse</tbody>
</table></div></div>
@endsection
