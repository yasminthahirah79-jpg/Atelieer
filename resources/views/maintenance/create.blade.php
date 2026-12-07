@extends('layouts.app')
@section('title', 'Catat Pemeliharaan')
@section('heading', 'Catat Pemeliharaan')
@section('subheading', 'Status aset akan otomatis berubah menjadi Perawatan.')
@section('content')
<form method="POST" action="{{ route('maintenance.store') }}" class="card-lux" style="max-width:760px">@csrf
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Aset *</label>
            <select name="asset_id" class="form-select" required><option value="">Pilih aset</option>@foreach($assets as $a)<option value="{{ $a->id }}" @selected(old('asset_id') == $a->id)>{{ $a->code }} — {{ $a->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Jenis *</label><select name="type" class="form-select"><option value="preventif" @selected(old('type') == 'preventif')>Preventif</option><option value="korektif" @selected(old('type') == 'korektif')>Korektif</option></select></div>
        <div class="col-md-4"><label class="form-label">Tanggal Mulai *</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date', now()->format('Y-m-d')) }}" required></div>
        <div class="col-md-4"><label class="form-label">Estimasi Biaya (Rp)</label><input type="number" min="0" step="0.01" name="cost" class="form-control" value="{{ old('cost', 0) }}"></div>
        <div class="col-md-4"><label class="form-label">Teknisi</label><input name="technician" class="form-control" value="{{ old('technician') }}"></div>
        <div class="col-12"><label class="form-label">Deskripsi *</label><textarea name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-lux">Simpan</button><a href="{{ route('maintenance.index') }}" class="btn btn-outline-lux">Batal</a></div>
</form>
@endsection
