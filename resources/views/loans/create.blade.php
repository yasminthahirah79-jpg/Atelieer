@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('heading', 'Ajukan Peminjaman')
@section('subheading', 'Pengajuan akan diproses oleh Admin.')
@section('content')
<form method="POST" action="{{ route('loans.store') }}" class="card-lux" style="max-width:760px">@csrf
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Aset *</label>
            <select name="asset_id" class="form-select" required><option value="">Pilih aset tersedia</option>
                @foreach($assets as $a)<option value="{{ $a->id }}" @selected(old('asset_id', request('asset')) == $a->id)>{{ $a->code }} — {{ $a->name }} (tersedia {{ $a->available_quantity }})</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Jumlah *</label><input type="number" min="1" name="quantity" class="form-control" value="{{ old('quantity', 1) }}" required></div>
        <div class="col-md-6"><label class="form-label">Tanggal Pinjam *</label><input type="date" name="loan_date" class="form-control" value="{{ old('loan_date', now()->format('Y-m-d')) }}" required></div>
        <div class="col-md-6"><label class="form-label">Jatuh Tempo *</label><input type="date" name="due_date" class="form-control" value="{{ old('due_date', now()->addDays(3)->format('Y-m-d')) }}" required></div>
        <div class="col-12"><label class="form-label">Keperluan *</label><input name="purpose" class="form-control" value="{{ old('purpose') }}" required></div>
        <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-lux">Kirim Pengajuan</button><a href="{{ route('loans.index') }}" class="btn btn-outline-lux">Batal</a></div>
</form>
@endsection
