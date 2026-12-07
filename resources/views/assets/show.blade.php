@extends('layouts.app')
@section('title', $asset->name)
@section('heading', $asset->name)
@section('subheading', $asset->code.' · '.$asset->category->name)
@section('actions')
    @if(auth()->user()->hasRole('admin'))<a href="{{ route('assets.edit', $asset) }}" class="btn btn-lux"><i class="bi bi-pencil"></i> Ubah</a>@endif
    @if(auth()->user()->hasRole('admin','staff') && $asset->available_quantity > 0)<a href="{{ route('loans.create', ['asset' => $asset->id]) }}" class="btn btn-gold">Ajukan Peminjaman</a>@endif
    <a href="{{ route('assets.index') }}" class="btn btn-outline-lux">Kembali</a>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-5"><div class="card-lux h-100">
        <h3 class="h5 mb-3">Informasi Aset</h3>
        <dl class="detail-grid row mb-0">
            <div class="col-6"><dt>Status</dt><dd>@include('partials.badges', ['type' => 'asset-status', 'value' => $asset->status])</dd></div>
            <div class="col-6"><dt>Kondisi</dt><dd>@include('partials.badges', ['type' => 'condition', 'value' => $asset->asset_condition])</dd></div>
            <div class="col-6"><dt>Jumlah Total</dt><dd>{{ $asset->quantity }} unit</dd></div>
            <div class="col-6"><dt>Tersedia</dt><dd>{{ $asset->available_quantity }} unit</dd></div>
            <div class="col-12"><dt>Lokasi</dt><dd><i class="bi bi-geo-alt"></i> {{ $asset->location }}</dd></div>
            <div class="col-6"><dt>Tanggal Pembelian</dt><dd>{{ $asset->purchase_date?->translatedFormat('d F Y') ?? '-' }}</dd></div>
            <div class="col-6"><dt>Harga Pembelian</dt><dd>Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</dd></div>
            <div class="col-12"><dt>Deskripsi</dt><dd>{{ $asset->description ?: '-' }}</dd></div>
        </dl>
    </div></div>
    <div class="col-lg-7">
        <div class="card-lux mb-3">
            <h3 class="h5">Riwayat Peminjaman</h3>
            <div class="table-responsive"><table class="table table-lux">
                <thead><tr><th>Peminjam</th><th>Jml</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                <tbody>@forelse($loans as $l)
                    <tr><td>{{ $l->borrower->name }}</td><td>{{ $l->quantity }}</td><td>{{ $l->loan_date->format('d/m/Y') }}</td><td>{{ $l->due_date->format('d/m/Y') }}</td><td>@include('partials.badges', ['type' => 'loan', 'value' => $l->status])</td></tr>
                @empty <tr><td colspan="5" class="text-muted text-center">Belum ada peminjaman.</td></tr> @endforelse</tbody>
            </table></div>
        </div>
        <div class="card-lux">
            <h3 class="h5">Riwayat Pemeliharaan</h3>
            <div class="table-responsive"><table class="table table-lux">
                <thead><tr><th>Mulai</th><th>Jenis</th><th>Deskripsi</th><th>Status</th></tr></thead>
                <tbody>@forelse($maintenance as $m)
                    <tr><td>{{ $m->start_date->format('d/m/Y') }}</td><td>{{ ucfirst($m->type) }}</td><td>{{ \Illuminate\Support\Str::limit($m->description, 60) }}</td><td>@include('partials.badges', ['type' => 'maintenance', 'value' => $m->status])</td></tr>
                @empty <tr><td colspan="4" class="text-muted text-center">Belum ada pemeliharaan.</td></tr> @endforelse</tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
