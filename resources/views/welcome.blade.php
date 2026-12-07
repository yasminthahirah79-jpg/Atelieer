<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="grid min-h-screen place-items-center px-6 py-16">
        <div class="text-center">
            <p class="text-xs uppercase tracking-[0.12em] text-espresso-soft">Fashion &amp; Beauty Asset Management</p>
            <h1 class="mt-6 text-6xl tracking-[0.08em] md:text-7xl">ATELIER</h1>
            <p class="mt-6 font-display text-2xl italic text-soft-brown">Setiap aset, tertata dengan tenang.</p>

            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="#" class="btn btn-primary">Masuk ke Sistem</a>
                <a href="#" class="btn btn-secondary">Lihat Fitur</a>
            </div>

            <div class="mx-auto mt-16 flex max-w-md flex-wrap justify-center gap-2 text-xs">
                <span class="rounded-full bg-status-good-bg px-3 py-1 text-status-good-text">Baik</span>
                <span class="rounded-full bg-status-fair-bg px-3 py-1 text-status-fair-text">Cukup</span>
                <span class="rounded-full bg-status-poor-bg px-3 py-1 text-status-poor-text">Rusak</span>
                <span class="rounded-full bg-status-off-bg px-3 py-1 text-status-off-text">Dihapus</span>
            </div>
            <div class="mx-auto mt-6 flex max-w-xs justify-center">
                <span class="h-8 w-8 border border-muted-beige bg-ivory"></span>
                <span class="h-8 w-8 bg-cream"></span>
                <span class="h-8 w-8 bg-muted-beige"></span>
                <span class="h-8 w-8 bg-taupe"></span>
                <span class="h-8 w-8 bg-soft-brown"></span>
                <span class="h-8 w-8 bg-espresso"></span>
            </div>
        </div>
    </main>
</body>
</html>
