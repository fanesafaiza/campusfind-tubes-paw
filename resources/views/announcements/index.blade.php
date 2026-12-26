@extends('layouts.app')

@section('title', 'Pengumuman - CampusFind')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
@endsection

@section('content')
<h4 class="fw-bold text-primary mb-3">Pengumuman Barang Hilang & Temuan</h4>

@forelse($announcements as $ann)
    <div class="card shadow-sm mb-3 border-start border-4 border-primary">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="fw-bold mb-0">{{ $ann->title }}</h5>
                <small class="text-muted">{{ $ann->created_at->format('d M Y, H:i') }}</small>
            </div>
            <p class="mb-0 text-secondary">{{ $ann->content }}</p>
        </div>
    </div>
@empty
    <div class="alert alert-light border text-center text-muted py-4">
        Belum ada pengumuman aktif saat ini.
    </div>
@endforelse
@endsection
