@extends('layouts.app')
@section('title', 'Pengguna')
@section('heading', 'Manajemen Pengguna')
@section('subheading', 'Kelola akun dan hak akses (Admin, Staff, Manager).')
@section('actions')<a href="{{ route('users.create') }}" class="btn btn-lux"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>@endsection
@section('content')
<form method="GET" class="card-lux mb-3"><div class="row g-2 align-items-end">
    <div class="col-md-5"><label class="form-label">Pencarian</label><input name="q" class="form-control" value="{{ request('q') }}" placeholder="Nama / email"></div>
    <div class="col-md-3"><label class="form-label">Peran</label><select name="role" class="form-select"><option value="">Semua</option>@foreach(\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected(request('role') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4 d-flex gap-2"><button class="btn btn-lux flex-fill">Terapkan</button><a href="{{ route('users.index') }}" class="btn btn-outline-lux">Reset</a></div>
</div></form>
<div class="card-lux"><div class="table-responsive"><table class="table table-lux">
    <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Peran</th><th>Status</th><th></th></tr></thead>
    <tbody>@foreach($users as $u)
        <tr><td class="fw-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone ?: '-' }}</td>
            <td>@include('partials.badges', ['type' => 'role', 'value' => $u->role])</td>
            <td>@if($u->is_active)<span class="badge badge-lux b-green">Aktif</span>@else<span class="badge badge-lux b-grey">Nonaktif</span>@endif</td>
            <td class="text-end text-nowrap"><a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-outline-lux"><i class="bi bi-pencil"></i></a>
                @if($u->id !== auth()->id())<form method="POST" action="{{ route('users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button></form>@endif</td></tr>
    @endforeach</tbody>
</table></div><div class="mt-3">{{ $users->links() }}</div></div>
@endsection
