{{-- Pemakaian: @include('partials.badges', ['type' => 'asset-status', 'value' => $asset->status]) --}}
@php
    $maps = [
        'asset-status' => ['available' => ['b-green', 'Tersedia'], 'maintenance' => ['b-sand', 'Perawatan'], 'inactive' => ['b-grey', 'Nonaktif']],
        'condition' => ['baik' => ['b-green', 'Baik'], 'rusak_ringan' => ['b-sand', 'Rusak Ringan'], 'rusak_berat' => ['b-red', 'Rusak Berat']],
        'loan' => ['pending' => ['b-sand', 'Menunggu'], 'borrowed' => ['b-dark', 'Dipinjam'], 'returned' => ['b-green', 'Dikembalikan'], 'rejected' => ['b-red', 'Ditolak']],
        'maintenance' => ['in_progress' => ['b-sand', 'Berjalan'], 'completed' => ['b-green', 'Selesai']],
        'role' => ['admin' => ['b-dark', 'Admin'], 'staff' => ['b-gold', 'Staff'], 'manager' => ['b-sand', 'Manager']],
    ];
    [$cls, $label] = $maps[$type][$value] ?? ['b-grey', $value];
@endphp
<span class="badge badge-lux {{ $cls }}">{{ $label }}</span>
