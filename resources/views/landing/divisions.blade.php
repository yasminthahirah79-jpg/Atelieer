<section class="section-space bg-cream" id="divisi">
    <div class="container-atelier">
        <div class="max-w-2xl">
            <p class="eyebrow">Dua divisi, satu sistem</p>
            <h2 class="mt-4 text-4xl md:text-6xl">Fashion &amp; Beauty,<br>dikelola bersama.</h2>
        </div>

        <div class="mt-16 grid gap-12 md:grid-cols-2 md:gap-10">

            {{-- Fashion --}}
            <article class="group" data-division>
                <div class="aspect-[4/5] overflow-hidden">
                    <div class="h-full w-full transition-transform duration-700 ease-soft group-hover:scale-[1.04]">
                        <x-photo name="fashion" alt="Area display divisi Fashion" />
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-3">
                    <span class="h-2 w-2 rounded-full bg-taupe"></span>
                    <span class="eyebrow">Divisi</span>
                </div>
                <h3 class="mt-3 text-4xl">Fashion</h3>
                <p class="mt-3 max-w-md text-espresso-soft">
                    Perlengkapan display, fitting, dan kasir yang membentuk pengalaman di lantai butik.
                </p>
                <ul class="mt-6 divide-y divide-muted-beige border-y border-muted-beige text-sm">
                    <li class="py-3">Mannequin</li>
                    <li class="py-3">Clothing rack</li>
                    <li class="py-3">Display shelf</li>
                    <li class="py-3">Fitting room &amp; kasir</li>
                </ul>
            </article>

            {{-- Beauty (digeser turun agar ritme tidak kaku) --}}
            <article class="group md:mt-20" data-division>
                <div class="aspect-[4/5] overflow-hidden">
                    <div class="h-full w-full transition-transform duration-700 ease-soft group-hover:scale-[1.04]">
                        <x-photo name="beauty" alt="Studio dan ruang treatment divisi Beauty" />
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-3">
                    <span class="h-2 w-2 rounded-full bg-soft-brown"></span>
                    <span class="eyebrow">Divisi</span>
                </div>
                <h3 class="mt-3 text-4xl">Beauty</h3>
                <p class="mt-3 max-w-md text-espresso-soft">
                    Peralatan studio dan ruang treatment yang perlu selalu siap dan terawat.
                </p>
                <ul class="mt-6 divide-y divide-muted-beige border-y border-muted-beige text-sm">
                    <li class="py-3">Beauty chair &amp; makeup mirror</li>
                    <li class="py-3">Treatment bed</li>
                    <li class="py-3">Facial equipment</li>
                    <li class="py-3">Skincare display</li>
                </ul>
            </article>
        </div>

        <p class="mt-16 flex items-start gap-3 text-sm text-espresso-soft md:items-center">
            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-muted-beige ring-1 ring-taupe md:mt-0"></span>
            Aset bersama seperti komputer, printer, CCTV, dan pendingin ruangan juga dikelola dalam sistem yang sama.
        </p>
    </div>
</section>
