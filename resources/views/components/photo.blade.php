@props(['name', 'alt' => '', 'eager' => false])

{{--
    Menampilkan foto dari public/images/{name}.webp.
    Jika file belum ada, tampil kotak penanda supaya tata letak tetap terlihat.
--}}
@if (file_exists(public_path("images/{$name}.webp")))
    <img src="{{ asset("images/{$name}.webp") }}"
         alt="{{ $alt }}"
         loading="{{ $eager ? 'eager' : 'lazy' }}"
         class="h-full w-full object-cover">
@else
    <div class="flex h-full w-full items-end bg-muted-beige/60 p-4">
        <span class="text-xs uppercase tracking-[0.12em] text-espresso-soft">Foto: {{ $name }}.webp</span>
    </div>
@endif
