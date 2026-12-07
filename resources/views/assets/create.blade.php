@extends('layouts.app')
@section('title', 'Tambah Aset')
@section('heading', 'Tambah Aset')
@section('content')
<form method="POST" action="{{ route('assets.store') }}" class="card-lux">@csrf
    @include('assets._form')
</form>
@endsection
