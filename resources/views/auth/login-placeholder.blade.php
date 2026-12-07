@extends('layouts.landing')

@section('title', 'Masuk')

@section('content')
    <section class="grid min-h-screen place-items-center px-6">
        <div class="text-center">
            <p class="eyebrow">Segera hadir</p>
            <h1 class="mt-4 text-5xl">Halaman login</h1>
            <p class="mt-4 text-espresso-soft">Dibuat pada Fase 7 (Authentication).</p>
            <a href="{{ route('home') }}" class="btn btn-secondary mt-8">Kembali ke beranda</a>
        </div>
    </section>
@endsection
