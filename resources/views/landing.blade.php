<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ATELIER — Beyond Ordinary. Beauty & Fashion Studio Management</title>
    <meta name="description" content="ATELIER adalah sistem manajemen aset untuk studio Beauty & Fashion. Futuristic Organic Luxury.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/brand.css') }}" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body class="landing">

<nav class="nav" id="nav">
    <a href="#hero" class="nav-brand">ATELIER</a>
    <div class="nav-links d-none d-lg-flex">
        <a href="#universe">Universe</a>
        <a href="#about">About</a>
        <a href="#management">Assets</a>
        <a href="#features">Features</a>
        <a href="#how">How It Works</a>
        <a href="#access">Access</a>
    </div>
    @auth
        <a href="{{ route('dashboard') }}" class="nav-cta">Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="nav-cta">Masuk</a>
    @endauth
</nav>

{{-- Panggung 3D tetap (fixed): lingkaran, judul, dan kanvas Three.js --}}
<div id="stage" aria-hidden="true">
    <div class="disc"></div>
    <div class="stage-title">@foreach(str_split('ATELIER') as $ch)<span>{{ $ch }}</span>@endforeach</div>
    <canvas id="webgl"></canvas>
</div>

<main>
    <div id="scene-wrap">
        {{-- 1. HERO EXPERIENCE --}}
        <section id="hero" class="scene-sec hero">
            <div class="container-fluid px-4 px-lg-5 h-100 d-flex flex-column justify-content-end pb-5">
                <h1 class="visually-hidden">ATELIER</h1>
                <div class="hero-copy">
                    <div class="eyebrow">Futuristic Organic Luxury</div>
                    <p class="hero-tag">BEYOND ORDINARY.</p>
                    <p class="lead-s">Sistem manajemen aset untuk studio Beauty &amp; Fashion. Setiap perlengkapan tercatat, terpantau, dan terawat dengan keanggunan.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-champ">Masuk ke Sistem</a>
                        <a href="#universe" class="btn-ghost">Jelajahi</a>
                    </div>
                </div>
                <div class="scroll-cue"><span></span> SCROLL</div>
            </div>
        </section>

        {{-- 2. THE ATELIER UNIVERSE --}}
        <section id="universe" class="scene-sec">
            <div class="container-fluid px-4 px-lg-5">
                <div class="row"><div class="col-lg-5 col-xl-4 copy-block">
                    <div class="eyebrow reveal">02 — The Atelier Universe</div>
                    <h2 class="display reveal">Satu semesta,<br><em>banyak keindahan.</em></h2>
                    <p class="reveal">Beauty, fashion, dan fotografi bertemu dalam satu studio. ATELIER menyatukan seluruh perlengkapan operasional ke dalam satu ekosistem digital yang tenang, presisi, dan elegan.</p>
                    <ul class="pillars reveal">
                        <li><strong>Beauty</strong><span>Hair dryer, facial steamer, makeup lamp</span></li>
                        <li><strong>Fashion</strong><span>Mesin jahit, mannequin, garment steamer</span></li>
                        <li><strong>Visual</strong><span>Kamera, tripod, ring light</span></li>
                    </ul>
                </div></div>
            </div>
        </section>

        {{-- 3. ABOUT ATELIER --}}
        <section id="about" class="scene-sec">
            <div class="container-fluid px-4 px-lg-5">
                <div class="row justify-content-end"><div class="col-lg-5 col-xl-4 copy-block">
                    <div class="eyebrow reveal">03 — About Atelier</div>
                    <h2 class="display reveal">Aset yang tertata,<br><em>karya yang bebas.</em></h2>
                    <p class="reveal">ATELIER lahir dari kebutuhan nyata studio kreatif: mengetahui apa yang dimiliki, di mana letaknya, siapa yang memakainya, dan kapan perlu dirawat.</p>
                    <p class="reveal">Dengan desain yang terinspirasi bahan alami dan teknologi minimalis, pekerjaan administratif berubah menjadi pengalaman yang menyenangkan.</p>
                </div></div>
            </div>
        </section>
    </div>

    {{-- 4. STUDIO ASSET MANAGEMENT --}}
    <section id="management" class="solid s-olive">
        <div class="marquee" aria-hidden="true"><div>BEYOND ORDINARY. — BEYOND ORDINARY. — BEYOND ORDINARY. — BEYOND ORDINARY. — BEYOND ORDINARY. — BEYOND ORDINARY. —&nbsp;</div></div>
        <div class="container py-5">
            <div class="eyebrow reveal">04 — Studio Asset Management</div>
            <h2 class="display reveal mb-5">Lima kategori,<br><em>satu kendali penuh.</em></h2>
            <div class="row g-4">
                @foreach([
                    ['bi-stars', 'Beauty Equipment', ['Hair dryer', 'Facial steamer', 'Makeup lamp']],
                    ['bi-brush', 'Makeup Tools', ['Makeup chair', 'Brush set', 'Mirror']],
                    ['bi-scissors', 'Fashion Equipment', ['Sewing machine', 'Mannequin', 'Garment steamer']],
                    ['bi-camera', 'Photography Equipment', ['Camera', 'Tripod', 'Ring light']],
                    ['bi-grid-3x3-gap', 'Studio Furniture', ['Table', 'Cabinet', 'Clothing rack']],
                ] as [$icon, $title, $items])
                <div class="col-md-6 col-lg-4"><div class="glass reveal h-100">
                    <i class="bi {{ $icon }} glass-icon"></i>
                    <h3>{{ $title }}</h3>
                    <ul>@foreach($items as $i)<li>{{ $i }}</li>@endforeach</ul>
                </div></div>
                @endforeach
                <div class="col-md-6 col-lg-4"><div class="glass glass-accent reveal h-100 d-flex flex-column justify-content-center">
                    <h3>Satu tempat untuk semuanya.</h3>
                    <p class="mb-0">Catat, pinjamkan, kembalikan, dan rawat — tanpa lembar kerja yang berserakan.</p>
                </div></div>
            </div>
        </div>
    </section>

    {{-- 5. FEATURES --}}
    <section id="features" class="solid s-cream">
        <div class="container py-5">
            <div class="eyebrow reveal">05 — Features</div>
            <h2 class="display reveal mb-5">Dirancang untuk<br><em>kerja sehari-hari.</em></h2>
            <div class="row g-4">
                @foreach([
                    ['bi-shield-lock', 'Autentikasi & Hak Akses', 'Login aman dengan tiga peran. Hak akses dijaga di sisi server.'],
                    ['bi-speedometer2', 'Dashboard Informatif', 'Statistik aset, grafik inventaris, dan aktivitas terbaru.'],
                    ['bi-box-seam', 'Manajemen Aset', 'Tambah, lihat, ubah, hapus aset lengkap dengan harga dan tanggal beli.'],
                    ['bi-search', 'Pencarian & Filter', 'Temukan aset berdasarkan nama, kategori, kondisi, dan status.'],
                    ['bi-geo-alt', 'Pelacakan Lokasi', 'Setiap aset memiliki lokasi penyimpanan yang jelas.'],
                    ['bi-arrow-left-right', 'Peminjaman & Pengembalian', 'Pengajuan, persetujuan, jatuh tempo, dan riwayat lengkap.'],
                    ['bi-tools', 'Pemeliharaan', 'Catat servis, biaya, teknisi, dan status perawatan.'],
                    ['bi-file-earmark-bar-graph', 'Laporan Inventaris', 'Ringkasan nilai aset, cetak, dan ekspor CSV.'],
                    ['bi-people', 'Manajemen Pengguna', 'Kelola akun Admin, Staff, dan Manager dengan mudah.'],
                ] as [$icon, $title, $desc])
                <div class="col-md-6 col-lg-4"><div class="feat reveal h-100">
                    <i class="bi {{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $desc }}</p>
                </div></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. HOW IT WORKS --}}
    <section id="how" class="solid s-sand">
        <div class="container py-5">
            <div class="eyebrow dark reveal">06 — How It Works</div>
            <h2 class="display dark reveal mb-5">Empat langkah<br><em>yang tenang.</em></h2>
            <div class="steps">
                @foreach([
                    ['Catat', 'Admin mendaftarkan aset beserta kategori, lokasi, kondisi, dan harga.'],
                    ['Ajukan', 'Staff memilih aset tersedia dan mengajukan peminjaman.'],
                    ['Setujui & Pantau', 'Admin menyetujui. Stok otomatis berkurang, jatuh tempo terpantau.'],
                    ['Rawat & Laporkan', 'Aset dikembalikan, dirawat bila perlu, dan seluruh data tersaji dalam laporan.'],
                ] as $n => [$t, $d])
                <div class="step reveal"><div class="num">0{{ $n + 1 }}</div><h3>{{ $t }}</h3><p>{{ $d }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. ACCESS SYSTEM --}}
    <section id="access" class="solid s-dark">
        <div class="container py-5">
            <div class="eyebrow reveal">07 — Access System</div>
            <h2 class="display reveal mb-5">Tiga peran,<br><em>satu harmoni.</em></h2>
            <div class="row g-4">
                @foreach([
                    ['Admin', 'Pengelola penuh', ['Mengelola seluruh data aset', 'Mengelola pengguna & peran', 'Menyetujui peminjaman', 'Pemeliharaan & laporan']],
                    ['Staff', 'Pelaksana harian', ['Melihat data aset', 'Mengajukan peminjaman', 'Mengembalikan pinjaman sendiri', 'Melihat riwayat peminjaman']],
                    ['Manager', 'Pemantau', ['Melihat dashboard', 'Memantau kondisi aset', 'Melihat laporan inventaris', 'Memantau aktivitas peminjaman']],
                ] as [$role, $sub, $perms])
                <div class="col-lg-4"><div class="role reveal h-100">
                    <div class="role-sub">{{ $sub }}</div><h3>{{ $role }}</h3>
                    <ul>@foreach($perms as $p)<li><i class="bi bi-check2"></i> {{ $p }}</li>@endforeach</ul>
                </div></div>
                @endforeach
            </div>
            <div class="text-center mt-5 reveal">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-champ">{{ auth()->check() ? 'Buka Dashboard' : 'Masuk ke Sistem' }}</a>
            </div>
        </div>
    </section>
</main>

{{-- 8. FOOTER --}}
<footer class="footer">
    <div class="container py-5">
        <div class="row gy-4 align-items-end">
            <div class="col-md-7"><div class="foot-brand">ATELIER</div><div class="foot-tag">BEYOND ORDINARY.</div></div>
            <div class="col-md-5 text-md-end small foot-links">
                <a href="#hero">Beranda</a> · <a href="#features">Fitur</a> · <a href="#access">Akses</a> · <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
        <hr>
        <div class="d-flex flex-wrap justify-content-between small foot-copy">
            <span>© {{ date('Y') }} ATELIER. A new perspective on beauty, fashion, and studio management.</span>
            <span>FUTURISTIC ORGANIC LUXURY.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
