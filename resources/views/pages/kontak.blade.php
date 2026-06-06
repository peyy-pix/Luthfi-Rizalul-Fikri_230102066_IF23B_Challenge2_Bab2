{{-- resources/views/pages/kontak.blade.php --}}
@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<h1 class="mb-1 fw-bold">Hubungi Kami</h1>
<p class="text-secondary mb-4">Ada pertanyaan? Kami siap membantu</p>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <p><strong>📧 Email:</strong><br><span class="text-secondary">admin@laravel.test</span></p>
                <p><strong>📞 Telepon:</strong><br><span class="text-secondary">0812-3456-7890</span></p>
                <p class="mb-0"><strong>📍 Alamat:</strong><br><span class="text-secondary">Bandung, Jawa Barat</span></p>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Kirim Pesan</h6>
                <div class="mb-3">
                    <label class="form-label small">Nama</label>
                    <input type="text" class="form-control" placeholder="Nama lengkap Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label small">Email</label>
                    <input type="email" class="form-control" placeholder="email@contoh.com">
                </div>
                <div class="mb-3">
                    <label class="form-label small">Pesan</label>
                    <textarea class="form-control" rows="3" placeholder="Tulis pesan..."></textarea>
                </div>
                <x-button label="Kirim Pesan" color="danger" />
            </div>
        </div>
    </div>
</div>
@endsection