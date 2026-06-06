<?php
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    $fitur = [
        ['icon' => '🚀', 'judul' => 'MVC Architecture',   'desc' => 'Struktur kode rapi dan terorganisir'],
        ['icon' => '🗄',  'judul' => 'Eloquent ORM',       'desc' => 'Akses database dengan cara elegan'],
        ['icon' => '🎨', 'judul' => 'Blade Template',     'desc' => 'Template engine powerful & fleksibel'],
    ];
    return view('pages.home', compact('fitur'));
})->name('home');

// Tentang
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Dina Budhi Utami, M.T.', 'peran' => 'Dosen Pengampu'],
        ['nama' => 'Firayza',                 'peran' => 'Asisten Lab'],
        ['nama' => 'Fahmy',                   'peran' => 'Asisten Lab'],
    ];
    return view('pages.tentang', compact('tim'));
})->name('tentang');

// Portofolio
Route::get('/portofolio', function () {
    $proyek = [
        ['judul' => 'Website Toko Online',  'teknologi' => 'Laravel + Bootstrap', 'status' => 'Selesai',   'warna' => 'success'],
        ['judul' => 'Sistem Absensi',       'teknologi' => 'Laravel + Vue.js',    'status' => 'Selesai',   'warna' => 'success'],
        ['judul' => 'Aplikasi Kasir',       'teknologi' => 'Laravel + React',     'status' => 'Proses',    'warna' => 'warning'],
        ['judul' => 'Dashboard Admin',      'teknologi' => 'Laravel + Tailwind',  'status' => 'Proses',    'warna' => 'warning'],
        ['judul' => 'REST API Service',     'teknologi' => 'Laravel Sanctum',     'status' => 'Rencana',   'warna' => 'secondary'],
        ['judul' => 'Blog Platform',        'teknologi' => 'Laravel + Inertia',   'status' => 'Rencana',   'warna' => 'secondary'],
    ];
    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

// Blog
Route::get('/blog', function () {
    $artikel = [
        ['judul' => 'Memulai Laravel 13',         'tanggal' => '01 Jun 2026', 'penulis' => 'Dina',   'kategori' => 'Tutorial'],
        ['judul' => 'Blade Template Lengkap',     'tanggal' => '02 Jun 2026', 'penulis' => 'Firayza','kategori' => 'Blade'],
        ['judul' => 'Eloquent ORM Dasar',         'tanggal' => '03 Jun 2026', 'penulis' => 'Fahmy',  'kategori' => 'Database'],
        ['judul' => 'Membuat REST API Laravel',   'tanggal' => '04 Jun 2026', 'penulis' => 'Dina',   'kategori' => 'API'],
        ['judul' => 'Authentication Breeze',      'tanggal' => '05 Jun 2026', 'penulis' => 'Firayza','kategori' => 'Auth'],
    ];
    return view('pages.blog', compact('artikel'));
})->name('blog');

// Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');