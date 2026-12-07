@php
    $statement = 'Aset dirawat seteliti koleksi yang dipamerkan. Setiap pencatatan, perpindahan, dan perawatan tersimpan rapi, sehingga boutique dapat berjalan dengan tenang.';
@endphp

<section class="section-space" id="intro">
    <div class="container-atelier">
        <p class="eyebrow text-center">Tentang cara kami bekerja</p>

        {{-- Setiap kata dibungkus span agar bisa dianimasikan (scrub) di Fase 6 --}}
        <p class="mx-auto mt-8 max-w-[900px] text-center font-display text-3xl font-light leading-snug md:text-5xl" data-intro-text>
            @foreach (explode(' ', $statement) as $word)
                <span data-word>{{ $word }}</span>
            @endforeach
        </p>
    </div>
</section>
