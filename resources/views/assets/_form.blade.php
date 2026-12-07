@php $v = fn ($f, $d = '') => old($f, isset($asset) ? ($asset->{$f} instanceof \Carbon\Carbon ? $asset->{$f}->format('Y-m-d') : $asset->{$f}) : $d); @endphp
<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Kode Aset *</label><input name="code" class="form-control" value="{{ $v('code', $suggestedCode ?? '') }}" required></div>
    <div class="col-md-8"><label class="form-label">Nama Aset *</label><input name="name" class="form-control" value="{{ $v('name') }}" required></div>
    <div class="col-md-4"><label class="form-label">Kategori *</label>
        <select name="category_id" class="form-select" required><option value="">Pilih kategori</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected($v('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label">Jumlah *</label><input type="number" min="1" name="quantity" class="form-control" value="{{ $v('quantity', 1) }}" required></div>
    <div class="col-md-6"><label class="form-label">Lokasi *</label><input name="location" class="form-control" value="{{ $v('location') }}" placeholder="mis. Ruang Rias / Rak B2" required></div>
    <div class="col-md-4"><label class="form-label">Kondisi *</label>
        <select name="asset_condition" class="form-select">@foreach(\App\Models\Asset::CONDITIONS as $k => $l)<option value="{{ $k }}" @selected($v('asset_condition', 'baik') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Status *</label>
        <select name="status" class="form-select">@foreach(\App\Models\Asset::STATUSES as $k => $l)<option value="{{ $k }}" @selected($v('status', 'available') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Tanggal Pembelian</label><input type="date" name="purchase_date" class="form-control" value="{{ $v('purchase_date') }}"></div>
    <div class="col-md-4"><label class="form-label">Harga Pembelian (per unit, Rp)</label><input type="number" min="0" step="0.01" name="purchase_price" class="form-control" value="{{ $v('purchase_price', 0) }}"></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ $v('description') }}</textarea></div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-lux">Simpan</button>
    <a href="{{ route('assets.index') }}" class="btn btn-outline-lux">Batal</a>
</div>
