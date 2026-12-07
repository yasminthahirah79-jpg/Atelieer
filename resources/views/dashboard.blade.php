@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Selamat datang, '.auth()->user()->name.' — ringkasan aset studio Anda.')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card-lux stat dark h-100"><div class="label">Total Aset</div><div class="value">{{ $stats['total_units'] }}</div><div class="hint">{{ $stats['total_types'] }} jenis aset terdaftar</div></div></div>
    <div class="col-6 col-xl-3"><div class="card-lux stat h-100"><div class="label">Tersedia</div><div class="value">{{ $stats['available'] }}</div><div class="hint">unit siap dipinjam</div></div></div>
    <div class="col-6 col-xl-3"><div class="card-lux stat h-100"><div class="label">Sedang Dipinjam</div><div class="value">{{ $stats['borrowed'] }}</div><div class="hint">{{ $stats['overdue'] }} melewati jatuh tempo</div></div></div>
    <div class="col-6 col-xl-3"><div class="card-lux stat h-100"><div class="label">Dalam Perawatan</div><div class="value">{{ $stats['maintenance'] }}</div><div class="hint">jenis aset sedang dirawat</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5"><div class="card-lux h-100"><h3 class="h5">Unit per Kategori</h3><div style="height:260px"><canvas id="chartCategory"></canvas></div></div></div>
    <div class="col-lg-4"><div class="card-lux h-100"><h3 class="h5">Kondisi Aset</h3><div style="height:260px"><canvas id="chartCondition"></canvas></div></div></div>
    <div class="col-lg-3"><div class="card-lux h-100">
        <h3 class="h5">Ringkasan Peminjaman</h3>
        @foreach(['pending' => 'Menunggu', 'borrowed' => 'Dipinjam', 'returned' => 'Dikembalikan', 'rejected' => 'Ditolak'] as $k => $label)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color:rgba(185,164,119,.4)!important">
                @include('partials.badges', ['type' => 'loan', 'value' => $k])
                <span class="serif fs-4">{{ $loanSummary[$k] ?? 0 }}</span>
            </div>
        @endforeach
        @if(auth()->user()->hasRole('admin') && $stats['pending_loans'] > 0)
            <a href="{{ route('loans.index', ['status' => 'pending']) }}" class="btn btn-gold btn-sm mt-3 w-100">{{ $stats['pending_loans'] }} menunggu persetujuan</a>
        @endif
    </div></div>
</div>

<div class="row g-3">
    <div class="col-lg-4"><div class="card-lux h-100"><h3 class="h5">Tren Peminjaman (6 Bulan)</h3><div style="height:240px"><canvas id="chartLoans"></canvas></div></div></div>
    <div class="col-lg-4"><div class="card-lux h-100">
        <h3 class="h5">Aset Terbaru</h3>
        <table class="table table-lux">
            <tbody>
            @foreach($recentAssets as $a)
                <tr><td><a class="text-decoration-none fw-semibold" style="color:var(--deep-olive)" href="{{ route('assets.show', $a) }}">{{ $a->name }}</a><div class="small text-muted">{{ $a->code }} · {{ $a->category->name }}</div></td><td class="text-end">@include('partials.badges', ['type' => 'asset-status', 'value' => $a->status])</td></tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
    <div class="col-lg-4"><div class="card-lux h-100">
        <h3 class="h5">Aktivitas Terbaru</h3>
        <ul class="activity">
            @forelse($activities as $log)
                <li><span class="dot"></span><div><div>{{ $log->description }}</div><div class="small text-muted">{{ $log->user?->name ?? 'Sistem' }} · {{ $log->created_at->diffForHumans() }}</div></div></li>
            @empty
                <li class="text-muted">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </div></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const palette = ['#343B2D', '#74785C', '#B9A477', '#D6C99F', '#22231F', '#a89f7a'];
    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#55574a';

    new Chart(document.getElementById('chartCategory'), {
        type: 'doughnut',
        data: { labels: @json($byCategory->keys()), datasets: [{ data: @json($byCategory->values()), backgroundColor: palette, borderColor: '#F4EEDC', borderWidth: 3 }] },
        options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } } }
    });
    new Chart(document.getElementById('chartCondition'), {
        type: 'bar',
        data: { labels: @json(array_keys($byCondition)), datasets: [{ label: 'Jenis aset', data: @json(array_values($byCondition)), backgroundColor: ['#74785C', '#D6C99F', '#343B2D'], borderRadius: 10 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(185,164,119,.25)' } }, x: { grid: { display: false } } } }
    });
    new Chart(document.getElementById('chartLoans'), {
        type: 'line',
        data: { labels: @json($loanTrend->keys()), datasets: [{ label: 'Peminjaman', data: @json($loanTrend->values()), borderColor: '#343B2D', backgroundColor: 'rgba(185,164,119,.3)', fill: true, tension: .4, pointBackgroundColor: '#B9A477' }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(185,164,119,.25)' } }, x: { grid: { display: false } } } }
    });
</script>
@endpush
