@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold">Dashboard Admin</h3>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Barang</h6>
                    <h2 class="fw-bold mb-0">{{ $totalItems }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Klaim</h6>
                    <h2 class="fw-bold mb-0">{{ $totalClaims }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Kategori</h6>
                    <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Pengumuman</h6>
                    <h2 class="fw-bold mb-0">{{ $totalAnnouncements }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Barang Terbaru</div>
        <div class="card-body">
            @if($latestItems->isEmpty())
                <p class="text-muted mb-0">Belum ada data barang.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($latestItems as $item)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $item->title ?? $item->name ?? 'Barang #' . $item->id }}</span>
                            <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
