<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — ATELIER</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/brand.css') }}" rel="stylesheet">
    <style>
        body { min-height: 100vh; font-family: var(--font-sans); background: radial-gradient(circle at 20% 10%, #4a5340 0%, var(--deep-olive) 45%, var(--obsidian) 100%); color: var(--butter-cream); display: grid; place-items: center; padding: 1.5rem; }
        .wrap { width: 100%; max-width: 440px; }
        .brand { font-family: var(--font-serif); font-size: 3rem; letter-spacing: .3em; text-align: center; }
        .tag { text-align: center; letter-spacing: .4em; font-size: .68rem; color: var(--champagne); margin-bottom: 2rem; }
        .panel { background: rgba(244,238,220,.07); border: 1px solid rgba(185,164,119,.45); border-radius: 22px; padding: 2rem; backdrop-filter: blur(10px); }
        label { font-size: .7rem; letter-spacing: .16em; text-transform: uppercase; color: var(--warm-sand); margin-bottom: .35rem; }
        .form-control { background: rgba(244,238,220,.95); border: 0; border-radius: 12px; padding: .75rem 1rem; }
        .form-control:focus { box-shadow: 0 0 0 .2rem rgba(185,164,119,.55); }
        .btn-go { background: var(--champagne); color: #fff; border-radius: 999px; padding: .8rem; letter-spacing: .2em; font-size: .8rem; text-transform: uppercase; border: 0; }
        .btn-go:hover { background: #cdb986; color: var(--obsidian); }
        a { color: var(--warm-sand); }
        .demo { font-size: .76rem; color: #c9c3ad; border-top: 1px dashed rgba(185,164,119,.4); margin-top: 1.4rem; padding-top: 1rem; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">ATELIER</div>
    <div class="tag">BEYOND ORDINARY.</div>
    <div class="panel">
        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-4 small">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-uppercase" for="remember" style="letter-spacing:.1em">Ingat saya</label>
            </div>
            <button class="btn btn-go w-100">Masuk</button>
        </form>
        <div class="demo">
            Akun demo (kata sandi: <strong>password</strong>)<br>
            admin@atelier.test · manager@atelier.test · staff@atelier.test
        </div>
    </div>
    <div class="text-center mt-4 small"><a href="{{ route('landing') }}">&larr; Kembali ke beranda</a></div>
</div>
</body>
</html>
