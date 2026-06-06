{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') | Belajar Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                🔴 Belajar Laravel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('portofolio') ? 'active' : '' }}" href="{{ route('portofolio') }}">Portofolio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
                
                <button id="darkModeBtn" class="btn btn-outline-light btn-sm" onclick="toggleDarkMode()" title="Ganti tema">
                    🌙
                </button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-alert type="danger" :message="session('error')" />
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="fw-bold text-danger">🔴 Belajar Laravel</h6>
                    <p class="small text-secondary mb-0">Modul Praktikum Laravel 13 — Edisi 2025/2026</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small text-secondary mb-0">&copy; {{ date('Y') }} Dina Budhi Utami. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')

    {{-- Script Dark Mode (Challenge 3) --}}
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
            updateBtn(saved);
        })();

        function toggleDarkMode() {
            const current = document.documentElement.getAttribute('data-bs-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            localStorage.setItem('theme', next);
            updateBtn(next);
        }

        function updateBtn(theme) {
            const btn = document.getElementById('darkModeBtn');
            if (btn) btn.textContent = theme === 'dark' ? '☀️' : '🌙';
        }
    </script>
</body>
</html>