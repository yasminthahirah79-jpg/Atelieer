@if(session('success'))
    <div class="alert alert-lux alert-dismissible fade show" style="background:#e4ead3;border-color:#9fae7a;color:#33401f" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-lux alert-dismissible fade show" style="background:#f2d9d0;border-color:#cf9a88;color:#6e2a19" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any() && !request()->routeIs('login'))
    <div class="alert alert-lux" style="background:#f2d9d0;border-color:#cf9a88;color:#6e2a19">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
