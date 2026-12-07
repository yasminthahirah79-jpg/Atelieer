<header class="navbar" data-navbar>
    <div class="container-atelier flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="font-display text-2xl tracking-[0.25em]">ATELIER</a>

        <nav class="hidden items-center gap-10 text-sm md:flex" aria-label="Navigasi utama">
            <a href="#divisi" class="link-underline">Divisi</a>
            <a href="#tentang" class="link-underline">Tentang</a>
            <a href="#fitur" class="link-underline">Fitur</a>
            <a href="#pratinjau" class="link-underline">Pratinjau</a>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="btn btn-secondary hidden md:inline-flex">Masuk</a>

            <button type="button" class="grid h-11 w-11 place-items-center md:hidden"
                    data-menu-toggle aria-expanded="false" aria-label="Buka menu">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.25">
                    <path d="M4 8h16M4 16h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu layar penuh untuk mobile --}}
    <div class="fixed inset-0 top-20 hidden bg-ivory md:hidden" data-menu>
        <nav class="container-atelier flex flex-col gap-6 pt-10" aria-label="Navigasi mobile">
            <a href="#divisi" class="font-display text-4xl">Divisi</a>
            <a href="#tentang" class="font-display text-4xl">Tentang</a>
            <a href="#fitur" class="font-display text-4xl">Fitur</a>
            <a href="#pratinjau" class="font-display text-4xl">Pratinjau</a>
            <a href="{{ route('login') }}" class="btn btn-primary mt-6 h-12">Masuk ke Sistem</a>
        </nav>
    </div>
</header>
