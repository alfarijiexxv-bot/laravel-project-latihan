@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-4 mb-4">Halo, Saya Salman fauzie</h1>

    <img src="{{ asset('images/profile.jpg') }}" alt="Foto Profil"
         class="rounded-circle mb-4"
         style="width: 280px; height: 280px; object-fit: cover;">

    <p class="lead">Saya seorang mahasiswa universitas pamulang, saya sedang belajar laravel, bootstrap, dan dll.</p>
    <hr class="w-50 mx-auto">
    <p class="mx-auto" style="max-width: 800px;">
        Selamat datang di portfolio website saya. ini hasil belajar saya di universitas pamulang
    </p>
    <a href="{{ route('project.index') }}" class="btn btn-primary btn-lg">Lihat Projects</a>
</div>
@endsection