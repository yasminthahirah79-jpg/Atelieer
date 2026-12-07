<footer class="bg-espresso text-ivory">
    <div class="container-atelier border-t border-ivory/15 py-16">
        <div class="grid gap-12 md:grid-cols-12">
            <div class="md:col-span-5">
                <p class="font-display text-3xl tracking-[0.25em]">ATELIER</p>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-muted-beige">
                    Sistem manajemen aset terpadu untuk divisi Fashion dan Beauty.
                </p>
            </div>

            <nav class="md:col-span-3" aria-label="Navigasi footer">
                <p class="text-xs uppercase tracking-[0.12em] text-taupe">Jelajahi</p>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#divisi" class="link-underline">Divisi</a></li>
                    <li><a href="#tentang" class="link-underline">Tentang</a></li>
                    <li><a href="#fitur" class="link-underline">Fitur</a></li>
                    <li><a href="{{ route('login') }}" class="link-underline">Masuk</a></li>
                </ul>
            </nav>

            <div class="md:col-span-4">
                <p class="text-xs uppercase tracking-[0.12em] text-taupe">Kontak</p>
                {{-- GANTI dengan alamat dan kontak bisnis yang sebenarnya --}}
                <ul class="mt-4 space-y-3 text-sm text-muted-beige">
                    <li>[Alamat boutique]</li>
                    <li>[Email atau telepon]</li>
                </ul>
            </div>
        </div>

        <p class="mt-16 text-xs text-muted-beige">&copy; {{ date('Y') }} ATELIER. Seluruh hak dilindungi.</p>
    </div>
</footer>
