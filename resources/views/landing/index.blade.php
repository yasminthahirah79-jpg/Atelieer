@extends('layouts.landing')

@section('title', 'Fashion & Beauty Asset Management')

@section('content')
    @include('landing.navbar')

    <main>
        @include('landing.hero')
        @include('landing.intro')
        @include('landing.divisions')
        @include('landing.about')
        @include('landing.features')
        @include('landing.preview')
        @include('landing.cta')
    </main>

    @include('landing.footer')
@endsection
