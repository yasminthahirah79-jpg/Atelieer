@extends('layouts.app')
@section('title', 'Peminjaman')
@section('heading', 'Peminjaman & Pengembalian')
@section('subheading', auth()->user()->hasRole('staff') ? 'Riwayat peminjaman Anda.' : 'Pantau seluruh aktivitas peminjaman aset.')
@section('actions')
    @if(auth()->user()->hasRole('admin','staff'))<a href="{{ route('loans.create') }}" class="btn btn-lux"><i class="bi bi-plus-lg"></i> Ajukan Peminjaman</a>@endif
@endsection
@section('content')
<form method="GET" class="card-lux mb-3"><div class="row g-2 align-items-end">
    <div class="col-md-5"><label class="form-label">Pencarian</label><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama aset / kode / peminjam"></div>
    <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">Semua</option>@foreach(\App\Models\AssetLoan::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-lux flex-fill">Terapkan</button><a href="{{ route('loans.index') }}" class="btn btn-outline-lux">Reset</a></div>
</div></form>

<div class="card-lux">
<div class="table-responsive"><table class="table table-lux">
    <thead><tr><th>Aset</th><th>Peminjam</th><th class="text-center">Jml</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse($loans as $l)
        <tr>
            <td><a href="{{ route('assets.show', $l->asset_id) }}" class="fw-semibold text-decoration-none" style="color:var(--deep-olive)">{{ $l->asset->name }}</a><div class="small text-muted">{{ $l->purpose }}</div></td>
            <td>{{ $l->borrower->name }}</td>
            <td class="text-center">{{ $l->quantity }}</td>
            <td>{{ $l->loan_date->format('d/m/Y') }}</td>
            <td>{{ $l->due_date->format('d/m/Y') }} @if($l->is_overdue)<span class="badge badge-lux b-red">Terlambat</span>@endif</td>
            <td>@include('partials.badges', ['type' => 'loan', 'value' => $l->status])
                @if($l->returned_at)<div class="small text-muted">{{ $l->returned_at->format('d/m/Y H:i') }}</div>@endif</td>
            <td class="text-nowrap">
                @if($l->status === 'pending' && auth()->user()->hasRole('admin'))
                    <form method="POST" action="{{ route('loans.approve', $l) }}" class="d-inline">@csrf<button class="btn btn-sm btn-lux">Setujui</button></form>
                    <form method="POST" action="{{ route('loans.reject', $l) }}" class="d-inline" onsubmit="return confirm('Tolak pengajuan ini?')">@csrf<button class="btn btn-sm btn-outline-danger rounded-pill">Tolak</button></form>
                @elseif($l->status === 'borrowed' && (auth()->user()->hasRole('admin') || (auth()->user()->hasRole('staff') && $l->user_id === auth()->id())))
                    <button class="btn btn-sm btn-gold" data-bs-toggle="modal" data-bs-target="#returnModal" data-action="{{ route('loans.return', $l) }}" data-name="{{ $l->asset->name }}">Kembalikan</button>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $loans->links() }}</div>
</div>

<div class="modal fade" id="returnModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content" style="background:var(--butter-cream);border-radius:18px" id="returnForm">@csrf
    <div class="modal-header border-0"><h5 class="modal-title serif fs-4">Pengembalian: <span id="returnName"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <label class="form-label">Kondisi saat dikembalikan *</label>
        <select name="return_condition" class="form-select mb-3">@foreach(\App\Models\Asset::CONDITIONS as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
        <label class="form-label">Catatan</label><textarea name="notes" rows="2" class="form-control"></textarea>
    </div>
    <div class="modal-footer border-0"><button type="button" class="btn btn-outline-lux" data-bs-dismiss="modal">Batal</button><button class="btn btn-lux">Konfirmasi Pengembalian</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
    document.getElementById('returnModal').addEventListener('show.bs.modal', e => {
        document.getElementById('returnForm').action = e.relatedTarget.dataset.action;
        document.getElementById('returnName').textContent = e.relatedTarget.dataset.name;
    });
</script>
@endpush
