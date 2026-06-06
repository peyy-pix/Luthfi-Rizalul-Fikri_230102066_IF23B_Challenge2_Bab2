{{-- resources/views/pages/tentang.blade.php --}}
@extends('layouts.app')
@section('title', 'Tentang')

@section('content')
<h1 class="mb-1 fw-bold">Tentang Modul Ini</h1>
<p class="text-secondary mb-4">Panduan lengkap belajar Laravel 13 dari nol</p>

<div class="row g-4">
    <div class="col-md-8">
        <p class="lead">Modul Praktikum Laravel adalah panduan lengkap untuk mempelajari pengembangan web menggunakan framework Laravel 13.</p>
        <p>Modul ini dirancang untuk mahasiswa semester awal. Setiap bab disusun sistematis dengan penjelasan yang mudah dipahami dan contoh kode yang dapat langsung dipraktikkan.</p>

        <h5 class="mt-4 mb-3">Tim Pengajar</h5>
        <div class="row g-3">
            @foreach($tim as $anggota)
            <div class="col-md-4">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body py-4">
                        <div class="bg-secondary bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:70px;height:70px;font-size:1.8rem;">👤</div>
                        <h6 class="fw-bold mb-1">{{ $anggota['nama'] }}</h6>
                        <small class="text-secondary">{{ $anggota['peran'] }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header fw-bold bg-dark text-white">📊 Info Modul</div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">Versi Laravel <strong>13.x</strong></li>
                <li class="list-group-item d-flex justify-content-between">Total Bab <strong>9 Bab</strong></li>
                <li class="list-group-item d-flex justify-content-between">Bahasa <strong>Indonesia</strong></li>
                <li class="list-group-item d-flex justify-content-between">Level <strong>Pemula</strong></li>
            </ul>
        </div>
    </div>
</div>
@endsection