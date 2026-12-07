@extends('layouts.app')
@section('title', 'Ubah Aset')
@section('heading', 'Ubah Aset')
@section('subheading', $asset->code.' — '.$asset->name)
@section('content')
<form method="POST" action="{{ route('assets.update', $asset) }}" class="card-lux">@csrf @method('PUT')
    @include('assets._form')
</form>
@endsection
