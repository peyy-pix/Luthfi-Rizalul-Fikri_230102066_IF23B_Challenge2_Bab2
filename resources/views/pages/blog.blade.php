{{-- resources/views/pages/blog.blade.php --}}
@extends('layouts.app')
@section('title', 'Blog')

@section('content')
<h1 class="mb-1 fw-bold">Blog</h1>
<p class="text-secondary mb-4">Artikel seputar Laravel dan pengembangan web</p>

<div class="row g-3">
    @foreach($artikel as $a)
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1">{{ $a['judul'] }}</h6>
                    <small class="text-secondary">{{ $a['penulis'] }} · {{ $a['tanggal'] }}</small>
                </div>
                <x-badge color="primary" :label="$a['kategori']" />
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection