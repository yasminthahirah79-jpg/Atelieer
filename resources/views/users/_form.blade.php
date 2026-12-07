@php $isEdit = isset($user); @endphp
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama *</label><input name="name" class="form-control" value="{{ old('name', $user->name ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" required></div>
    <div class="col-md-6"><label class="form-label">Kata Sandi {{ $isEdit ? '(kosongkan jika tidak diubah)' : '*' }}</label><input type="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }}></div>
    <div class="col-md-6"><label class="form-label">Konfirmasi Kata Sandi</label><input type="password" name="password_confirmation" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Peran *</label>
        <select name="role" class="form-select">@foreach(\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected(old('role', $user->role ?? 'staff') == $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Telepon</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}"></div>
    <div class="col-md-4 d-flex align-items-end"><div class="form-check form-switch mb-2">
        <input type="hidden" name="is_active" value="0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $user->is_active ?? true))>
        <label class="form-check-label" for="is_active">Akun aktif</label></div></div>
</div>
<div class="mt-4 d-flex gap-2"><button class="btn btn-lux">Simpan</button><a href="{{ route('users.index') }}" class="btn btn-outline-lux">Batal</a></div>
