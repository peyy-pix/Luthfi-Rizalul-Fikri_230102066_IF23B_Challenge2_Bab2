{{-- resources/views/pages/portofolio.blade.php --}}
@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')
<h1 class="mb-1 fw-bold">Portofolio</h1>
<p class="text-secondary mb-4">Kumpulan proyek yang telah dikerjakan</p>

<div class="row g-4">
    @foreach($proyek as $p)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-bold mb-0">{{ $p['judul'] }}</h6>
                    <x-badge :color="$p['warna']" :label="$p['status']" />
                </div>
                <p class="text-secondary small mb-0">{{ $p['teknologi'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection