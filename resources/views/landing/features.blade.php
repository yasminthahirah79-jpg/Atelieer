@php
    $features = [
        ['title' => 'Pencatatan Aset', 'text' => 'Setiap aset punya kode unik, data pembelian, kategori, dan foto.', 'icon' => '<path d="M9 5h11M9 12h11M9 19h11M4 5h.01M4 12h.01M4 19h.01"/>'],
        ['title' => 'Kondisi & Lokasi', 'text' => 'Ketahui di mana aset berada dan bagaimana keadaannya saat ini.', 'icon' => '<path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>'],
        ['title' => 'Manajemen Perawatan', 'text' => 'Jadwalkan perawatan, catat biayanya, dan pantau statusnya.', 'icon' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>'],
        ['title' => 'Riwayat Lengkap', 'text' => 'Setiap perpindahan dan perubahan tercatat dan dapat ditelusuri.', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
        ['title' => 'Laporan & Analitik', 'text' => 'Ringkasan per divisi, kondisi, kategori, dan biaya perawatan.', 'icon' => '<path d="M4 20V10M10 20V4M16 20v-7M2 20h20"/>'],
        ['title' => 'Akses per Peran', 'text' => 'Admin dan Staff melihat serta mengelola sesuai tanggung jawabnya.', 'icon' => '<path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6z"/>'],
    ];
@endphp

<section class="section-space bg-cream" id="fitur">
    <div class="container-atelier">
        <div class="max-w-2xl">
            <p class="eyebrow">Fitur</p>
            <h2 class="mt-4 text-4xl md:text-6xl">Semua yang dibutuhkan, tanpa yang berlebihan.</h2>
        </div>

        {{-- Grid dengan garis tipis (hairline), tanpa kotak card --}}
        <div class="mt-16 grid border-l border-t border-muted-beige sm:grid-cols-2 lg:grid-cols-3" data-features>
            @foreach ($features as $feature)
                <article class="group border-b border-r border-muted-beige p-8 md:p-10" data-feature>
                    <svg viewBox="0 0 24 24" class="h-7 w-7 text-taupe transition-colors duration-200 group-hover:text-soft-brown"
                         fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $feature['icon'] !!}
                    </svg>
                    <h3 class="mt-8 text-3xl">{{ $feature['title'] }}</h3>
                    <p class="mt-3 text-espresso-soft">{{ $feature['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
