<section class="relative pb-16 pt-28 md:pb-24 md:pt-36" data-hero>
    <div class="container-atelier grid items-center gap-12 lg:grid-cols-12">

        <div class="lg:col-span-5">
            <p class="eyebrow" data-hero-item>Fashion &amp; Beauty Asset Management</p>

            <h1 class="mt-6 text-5xl leading-[1.05] md:text-7xl" data-hero-title>
                Setiap aset, tertata dengan <em class="italic text-soft-brown">tenang.</em>
            </h1>

            <p class="mt-8 max-w-md text-lg leading-relaxed text-espresso-soft" data-hero-item>
                Satu sistem untuk mencatat, memantau, merawat, dan menelusuri seluruh aset
                divisi Fashion dan Beauty.
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-8" data-hero-item>
                <a href="{{ route('login') }}" class="btn btn-primary h-12 px-8 text-xs uppercase tracking-[0.1em]">Masuk ke Sistem</a>
                <a href="#fitur" class="link-underline text-sm">Lihat fitur</a>
            </div>
        </div>

        {{-- Di mobile foto tampil di atas teks --}}
        <div class="order-first lg:order-last lg:col-span-7">
            <div class="aspect-[4/5] overflow-hidden md:aspect-[5/6]" data-hero-image>
                <x-photo name="hero" alt="Interior boutique ATELIER dengan cahaya alami" eager />
            </div>
        </div>
    </div>
</section>
