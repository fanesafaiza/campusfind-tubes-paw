<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CampusFind')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    {{-- Navigasi Utama (Merah Gradient) --}}
    <nav class="navbar navbar-expand-lg navbar-dark navbar-telkom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="bi bi-search-heart me-1"></i> CampusFind
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                @auth
                    <ul class="navbar-nav me-auto">
                        @if(Auth::user()->role === 'mahasiswa')
                            <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog Barang</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('lost.create') }}">Lapor Kehilangan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('announcements.index') }}">Pengumuman</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('history.index') }}">Riwayat</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.items.index') }}">Katalog Temuan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.announcements.index') }}">Pengumuman</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.items.create') }}">Input Temuan</a></li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Dashboard Admin</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Ringkasan Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ Route::has('admin.claims.index') ? route('admin.claims.index') : route('admin.dashboard') . '#verifikasi-klaim' }}">Verifikasi Pengajuan Klaim</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.reports.index') }}">Semua Laporan Barang</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">Kelola Kategori</a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @else
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    </ul>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container py-4 flex-grow-1">
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm small mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Beranda</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif

        @yield('content')
    </main>

    {{-- Footer (Warna Gelap Berbeda + Lokasi Logistik Tel-U Surabaya) --}}
    <footer class="footer-telkom mt-auto py-4">
        <div class="container">
            <div class="row gy-3">
                <div class="col-md-5">
                    <h6 class="fw-bold text-white mb-2">
                        <i class="bi bi-search-heart text-danger me-1"></i> CampusFind
                    </h6>
                    <p class="small mb-0">
                        Portal resmi pelaporan barang hilang dan klaim barang temuan di lingkungan Telkom University Surabaya. Membantu civitas akademika menemukan kembali barang berharga secara cepat, transparan, dan terverifikasi.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-white mb-2">Tautan Cepat</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><a href="{{ url('/') }}" class="text-decoration-none">Beranda</a></li>
                        @guest
                            <li class="mb-1"><a href="{{ route('login') }}" class="text-decoration-none">Login</a></li>
                            <li class="mb-1"><a href="{{ route('register') }}" class="text-decoration-none">Register Mahasiswa</a></li>
                        @else
                            @if(Auth::user()->role === 'mahasiswa')
                                <li class="mb-1"><a href="{{ route('catalog.index') }}" class="text-decoration-none">Katalog Barang</a></li>
                                <li class="mb-1"><a href="{{ route('lost.create') }}" class="text-decoration-none">Lapor Kehilangan</a></li>
                                <li class="mb-1"><a href="{{ route('history.index') }}" class="text-decoration-none">Riwayat Saya</a></li>
                            @else
                                <li class="mb-1"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard Admin</a></li>
                                <li class="mb-1"><a href="{{ route('admin.items.index') }}" class="text-decoration-none">Katalog Temuan</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-white mb-2">Kontak & Layanan</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Bagian Logistik, Telkom University Surabaya</li>
                        <li class="mb-1"><i class="bi bi-envelope-fill text-danger me-1"></i> logistik@surabaya.telkomuniversity.ac.id</li>
                        <li class="mb-1"><i class="bi bi-clock-fill text-danger me-1"></i> Senin – Jumat, 08.00 – 16.00 WIB</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-secondary">
                <span>© {{ date('Y') }} CampusFind – Telkom University Surabaya.</span>
                <span>Final Project Pengembangan Aplikasi Web (Laravel 13)</span>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('swal_success'))
                Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('swal_success')) });
            @endif
            @if(session('swal_error'))
                Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('swal_error')) });
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
