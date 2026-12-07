@extends('layouts.app')
@section('title', 'Pemeliharaan')
@section('heading', 'Pemeliharaan Aset')
@section('subheading', 'Catatan perawatan dan servis aset studio.')
@section('actions')
    @if(auth()->user()->hasRole('admin'))<a href="{{ route('maintenance.create') }}" class="btn btn-lux"><i class="bi bi-plus-lg"></i> Catat Pemeliharaan</a>@endif
@endsection
@section('content')
<div class="card-lux">
<div class="table-responsive"><table class="table table-lux">
    <thead><tr><th>Aset</th><th>Jenis</th><th>Deskripsi</th><th>Mulai</th><th>Selesai</th><th class="text-end">Biaya</th><th>Status</th>@if(auth()->user()->hasRole('admin'))<th></th>@endif</tr></thead>
    <tbody>
    @forelse($records as $r)
        <tr>
            <td class="fw-semibold">{{ $r->asset->name }}<div class="small text-muted">{{ $r->technician }}</div></td>
            <td>{{ ucfirst($r->type) }}</td>
            <td class="small">{{ \Illuminate\Support\Str::limit($r->description, 70) }}</td>
            <td>{{ $r->start_date->format('d/m/Y') }}</td>
            <td>{{ $r->end_date?->format('d/m/Y') ?? '-' }}</td>
            <td class="text-end">Rp {{ number_format($r->cost, 0, ',', '.') }}</td>
            <td>@include('partials.badges', ['type' => 'maintenance', 'value' => $r->status])</td>
            @if(auth()->user()->hasRole('admin'))
            <td class="text-end">@if($r->status === 'in_progress')<button class="btn btn-sm btn-gold" data-bs-toggle="modal" data-bs-target="#doneModal" data-action="{{ route('maintenance.complete', $r) }}" data-start="{{ $r->start_date->format('Y-m-d') }}" data-cost="{{ $r->cost }}">Selesaikan</button>@endif</td>
            @endif
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada catatan pemeliharaan.</td></tr>
    @endforelse
    </tbody>
</table></div>
<div class="mt-3">{{ $records->links() }}</div>
</div>

@if(auth()->user()->hasRole('admin'))
<div class="modal fade" id="doneModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content" style="background:var(--butter-cream);border-radius:18px" id="doneForm">@csrf
    <div class="modal-header border-0"><h5 class="modal-title serif fs-4">Selesaikan Pemeliharaan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
        <label class="form-label">Tanggal Selesai *</label><input type="date" name="end_date" id="doneEnd" class="form-control mb-3" value="{{ now()->format('Y-m-d') }}" required>
        <label class="form-label">Biaya Akhir (Rp)</label><input type="number" min="0" step="0.01" name="cost" id="doneCost" class="form-control mb-3">
        <label class="form-label">Kondisi aset setelah perawatan *</label>
        <select name="asset_condition" class="form-select">@foreach(\App\Models\Asset::CONDITIONS as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
    </div>
    <div class="modal-footer border-0"><button type="button" class="btn btn-outline-lux" data-bs-dismiss="modal">Batal</button><button class="btn btn-lux">Simpan</button></div>
</form></div></div>
@push('scripts')
<script>
    document.getElementById('doneModal').addEventListener('show.bs.modal', e => {
        document.getElementById('doneForm').action = e.relatedTarget.dataset.action;
        document.getElementById('doneEnd').min = e.relatedTarget.dataset.start;
        document.getElementById('doneCost').value = e.relatedTarget.dataset.cost;
    });
</script>
@endpush
@endif
@endsection
