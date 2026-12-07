<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'ATELIER') · {{ config('app.name') }}</title>
    <meta name="description" content="ATELIER: sistem manajemen aset terpadu untuk divisi Fashion dan Beauty.">
    {{-- Transisi halus antarhalaman (browser yang belum mendukung tetap berfungsi normal) --}}
    <style>
        @media (prefers-reduced-motion: no-preference) {
            @view-transition { navigation: auto; }
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/landing.js'])
</head>
<body>
    @yield('content')
</body>
</html>
