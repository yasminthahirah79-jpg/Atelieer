<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — ATELIER</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/brand.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="app">
@php $u = auth()->user(); @endphp
<aside class="sidebar" id="sidebar">
    <a href="{{ route('landing') }}" class="brand">ATELIER</a>
    <div class="tagline">BEYOND ORDINARY.</div>

    <div class="nav-label">Menu</div>
    <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a class="nav-item {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}"><i class="bi bi-box-seam"></i> Aset</a>
    <a class="nav-item {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}"><i class="bi bi-arrow-left-right"></i> Peminjaman</a>
    @if($u->hasRole('admin','manager'))
        <a class="nav-item {{ request()->routeIs('maintenance.*') ? 'active' : '' }}" href="{{ route('maintenance.index') }}"><i class="bi bi-tools"></i> Pemeliharaan</a>
        <a class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.inventory') }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
    @endif
    @if($u->hasRole('admin'))
        <div class="nav-label">Administrasi</div>
        <a class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}"><i class="bi bi-tags"></i> Kategori</a>
        <a class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people"></i> Pengguna</a>
    @endif

    <div class="user-box">
        <div class="fw-semibold">{{ $u->name }}</div>
        <div class="mb-2" style="color:var(--champagne);font-size:.75rem;letter-spacing:.12em;text-transform:uppercase">{{ $u->role_label }}</div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="btn btn-sm w-100" style="border:1px solid var(--champagne);color:var(--butter-cream);border-radius:999px"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-lux menu-btn px-3" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
            <div>
                <h1>@yield('heading', 'Dashboard')</h1>
                <div class="sub">@yield('subheading')</div>
            </div>
        </div>
        <div class="d-flex gap-2 no-print">@yield('actions')</div>
    </div>

    @include('partials.flash')
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
