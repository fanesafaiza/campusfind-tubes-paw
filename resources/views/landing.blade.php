@extends('layouts.app')
@section('title', 'Welcome to Campus Find')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-primary">Welcome to Campus Find</h1>
    <p class="fs-5 text-muted">Portal resmi pelaporan barang hilang dan klaim barang temuan di lingkungan kampus.</p>
    <div class="mt-4">
        <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">Login</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register Mahasiswa</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Tata Cara Penggunaan Website</div>
    <div class="card-body">
        <ol class="mb-0">
            <li>Mahasiswa membuat akun melalui menu <strong>Register</strong>, lalu masuk di menu <strong>Login</strong>.</li>
            <li>Cek menu <strong>Katalog Barang</strong> atau <strong>Pengumuman</strong> untuk melihat barang yang ditemukan di kampus.</li>
            <li>Jika barang Anda hilang dan belum ada di katalog, isi formulir di menu <strong>Lapor Kehilangan</strong>.</li>
            <li>Jika menemukan barang Anda di katalog, klik <strong>Ajukan Klaim</strong> dan sertakan ciri khusus/bukti kepemilikan.</li>
            <li>Pantau status laporan dan unduh <strong>Token/Tiket PDF</strong> di menu <strong>Riwayat</strong> setelah disetujui Admin.</li>
        </ol>
    </div>
</div>
@endsection
