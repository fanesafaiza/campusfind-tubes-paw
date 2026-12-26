@extends('layouts.app')

@section('title', 'Katalog Barang - CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Katalog Barang</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold text-primary mb-0">Katalog Barang Kampus</h4>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('catalog.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama barang, ciri, atau lokasi..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">-- Semua Tipe --</option>
                    <option value="temuan" {{ request('type') == 'temuan' ? 'selected' : '' }}>Barang Temuan</option>
                    <option value="hilang" {{ request('type') == 'hilang' ? 'selected' : '' }}>Laporan Hilang</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($items as $item)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                @if($item->photo_path)
                    <img src="{{ asset('storage/' . $item->photo_path) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-{{ $item->type === 'temuan' ? 'success' : 'danger' }}">
                            {{ $item->type === 'temuan' ? 'Temuan' : 'Hilang' }}
                        </span>
                        <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
                        <span class="badge bg-{{ $item->status === 'open' ? 'warning text-dark' : 'dark' }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <h5 class="card-title fw-bold">{{ $item->title }}</h5>
                    <p class="card-text small text-muted mb-2">
                        <i class="bi bi-geo-alt me-1"></i>{{ $item->location }} <br>
                        <i class="bi bi-calendar me-1"></i>{{ \Carbon\Carbon::parse($item->incident_date)->format('d M Y') }}
                    </p>
                    <p class="card-text small flex-grow-1">{{ \Illuminate\Support\Str::limit($item->description, 80) }}</p>
                    <a href="{{ route('catalog.show', $item->id) }}" class="btn btn-outline-primary w-100 mt-2">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center text-muted py-5">
                Belum ada data barang yang sesuai dengan pencarian.
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $items->links() }}
</div>
@endsection
