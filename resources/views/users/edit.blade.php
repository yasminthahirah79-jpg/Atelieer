@extends('layouts.app')
@section('title', 'Ubah Pengguna')
@section('heading', 'Ubah Pengguna')
@section('subheading', $user->email)
@section('content')
<form method="POST" action="{{ route('users.update', $user) }}" class="card-lux" style="max-width:820px">@csrf @method('PUT') @include('users._form')</form>
@endsection
