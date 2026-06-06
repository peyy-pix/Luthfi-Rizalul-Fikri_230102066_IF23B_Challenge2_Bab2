{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="p-5 mb-4 bg-dark text-white rounded-3">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold text-danger">🎓 Belajar Laravel 13</h1>
        <p class="col-md-8 fs-5">Selamat datang di modul praktikum Laravel. Mari belajar membangun aplikasi web modern!</p>
        <a class="btn btn-danger btn-lg me-2" href="{{ route('portofolio') }}">Lihat Portofolio →</a>
        <a class="btn btn-outline-light btn-lg" href="{{ route('blog') }}">Baca Blog</a>
    </div>
</div>

<h4 class="mb-3">Fitur Unggulan</h4>
<div class="row g-4">
    @foreach($fitur as $f)
    <div class="col-md-4">
        <x-card :title="$f['icon'] . ' ' . $f['judul']" :body="$f['desc']" />
    </div>
    @endforeach
</div>
@endsection