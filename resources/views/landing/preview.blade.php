<section class="section-space" id="pratinjau" data-preview>
    <div class="container-atelier">
        <div class="max-w-2xl">
            <p class="eyebrow">Pratinjau</p>
            <h2 class="mt-4 text-4xl md:text-6xl">Seluruh aset, terbaca sekilas.</h2>
        </div>

        <div class="mt-16 grid items-start gap-12 lg:grid-cols-12" data-preview-stage>

            {{-- Callout (di Fase 6 berganti saat scroll pada layar besar) --}}
            <ol class="space-y-8 lg:col-span-4">
                <li data-callout>
                    <p class="eyebrow">01</p>
                    <h3 class="mt-2 text-3xl">Pantau seluruh aset</h3>
                    <p class="mt-2 text-espresso-soft">Total aset dan sebarannya per divisi dalam satu pandangan.</p>
                </li>
                <li data-callout>
                    <p class="eyebrow">02</p>
                    <h3 class="mt-2 text-3xl">Kondisi sekilas</h3>
                    <p class="mt-2 text-espresso-soft">Aset yang perlu perhatian langsung terlihat, tanpa membuka satu per satu.</p>
                </li>
                <li data-callout>
                    <p class="eyebrow">03</p>
                    <h3 class="mt-2 text-3xl">Perawatan terjadwal</h3>
                    <p class="mt-2 text-espresso-soft">Jadwal terdekat dan yang terlambat selalu tampil di depan.</p>
                </li>
            </ol>

            {{-- Tampilan contoh dashboard (statis). Ganti dengan tangkapan layar asli di Fase 18. --}}
            <div class="lg:col-span-8" data-preview-frame>
                <div class="overflow-hidden rounded-md border border-muted-beige bg-paper shadow-overlay">
                    <div class="flex items-center gap-2 border-b border-muted-beige px-4 py-3">
                        <span class="h-2.5 w-2.5 rounded-full bg-muted-beige"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-muted-beige"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-muted-beige"></span>
                        <span class="ml-4 text-xs text-espresso-soft">atelier / dashboard</span>
                    </div>

                    <div class="grid min-h-[340px] grid-cols-12">
                        <aside class="col-span-3 hidden space-y-3 border-r border-muted-beige bg-cream p-5 text-xs md:block">
                            <p class="font-display text-lg tracking-[0.2em]">ATELIER</p>
                            <p class="border-l-2 border-espresso pl-2 font-medium">Dashboard</p>
                            <p class="pl-3 text-espresso-soft">Semua Aset</p>
                            <p class="pl-3 text-espresso-soft">Perawatan</p>
                            <p class="pl-3 text-espresso-soft">Riwayat</p>
                            <p class="pl-3 text-espresso-soft">Laporan</p>
                        </aside>

                        <div class="col-span-12 p-6 md:col-span-9">
                            <p class="font-display text-2xl">Selamat pagi</p>

                            <div class="mt-5 grid grid-cols-2 gap-4 border-b border-muted-beige pb-5 sm:grid-cols-4" data-preview-part="stats">
                                <div><p class="font-display text-4xl font-light">21</p><p class="eyebrow mt-1">Total aset</p></div>
                                <div><p class="font-display text-4xl font-light">71%</p><p class="eyebrow mt-1">Kondisi baik</p></div>
                                <div><p class="font-display text-4xl font-light">1</p><p class="eyebrow mt-1">Perawatan</p></div>
                                <div><p class="font-display text-4xl font-light">2</p><p class="eyebrow mt-1">Terlambat</p></div>
                            </div>

                            <div class="mt-5 grid gap-6 sm:grid-cols-2">
                                <div data-preview-part="division">
                                    <p class="eyebrow">Aset per divisi</p>
                                    <div class="mt-3 flex h-24 items-end gap-3">
                                        <span class="w-1/4 bg-taupe" style="height: 80%"></span>
                                        <span class="w-1/4 bg-soft-brown" style="height: 80%"></span>
                                        <span class="w-1/4 bg-muted-beige" style="height: 50%"></span>
                                    </div>
                                    <p class="mt-2 text-xs text-espresso-soft">Fashion · Beauty · Shared</p>
                                </div>
                                <div data-preview-part="condition">
                                    <p class="eyebrow">Kondisi aset</p>
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                        <span class="rounded-full bg-status-good-bg px-3 py-1 text-status-good-text">Baik</span>
                                        <span class="rounded-full bg-status-fair-bg px-3 py-1 text-status-fair-text">Cukup</span>
                                        <span class="rounded-full bg-status-poor-bg px-3 py-1 text-status-poor-text">Rusak</span>
                                    </div>
                                    <p class="mt-4 text-xs text-espresso-soft">Contoh tampilan dengan data demo.</p>
                                </div>
                            </div>
                            <div class="mt-6 border-t border-muted-beige pt-5" data-preview-part="maintenance">
                                <p class="eyebrow">Perawatan mendatang</p>
                                <ul class="mt-3 divide-y divide-muted-beige text-sm">
                                    <li class="flex justify-between py-2"><span>Facial Steamer</span><span class="text-espresso-soft">20 Nov</span></li>
                                    <li class="flex justify-between py-2"><span>Cermin Fitting Room</span><span class="text-espresso-soft">2 Des</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
