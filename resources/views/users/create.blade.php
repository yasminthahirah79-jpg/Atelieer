@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('heading', 'Tambah Pengguna')
@section('content')
<form method="POST" action="{{ route('users.store') }}" class="card-lux" style="max-width:820px">@csrf @include('users._form')</form>
@endsection
