@extends('layouts.app')
@section('title', 'Semua Laporan Barang - Admin CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard Admin</a></li>
    <li class="breadcrumb-item active" aria-current="page">Semua Laporan Barang</li>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <h4 class="fw-bold text-primary mb-0">Semua Laporan Barang</h4>
    <a href="{{ route('admin.items.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Input Barang Temuan
    </a>
</div>

{{-- Filter & Pencarian --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari Nama Barang / Lokasi</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="Contoh: Dompet, Parkiran...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Jenis Laporan</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="hilang" {{ $type === 'hilang' ? 'selected' : '' }}>Barang Hilang</option>
                    <option value="temuan" {{ $type === 'temuan' ? 'selected' : '' }}>Barang Temuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="open" {{ $status === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="claimed" {{ $status === 'claimed' ? 'selected' : '' }}>Claimed</option>
                    <option value="closed" {{ $status === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Semua Laporan --}}
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Barang & Kategori</th>
                        <th>Jenis</th>
                        <th>Pelapor</th>
                        <th>Lokasi & Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->photo_path)
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto"
                                         class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->title }}</div>
                                <small class="text-muted">{{ $item->category->name ?? '-' }}</small>
                            </td>
                            <td>
                                @if($item->type === 'hilang')
                                    <span class="badge bg-danger">Hilang</span>
                                @else
                                    <span class="badge bg-info text-dark">Temuan</span>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $item->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $item->contact_phone ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="small">{{ $item->location }}</div>
                                <small class="text-muted">{{ $item->incident_date }}</small>
                            </td>
                            <td>
                                <form action="{{ route('admin.reports.updateStatus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="open" {{ $item->status === 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="claimed" {{ $item->status === 'claimed' ? 'selected' : '' }}>Claimed</option>
                                        <option value="closed" {{ $item->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.reports.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-laporan">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada laporan barang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-hapus-laporan').forEach(btn => {
    btn.addEventListener('click', function () {
        const form = this.closest('form');
        Swal.fire({
            title: 'Hapus Laporan Ini?',
            text: 'Data laporan barang akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#c8102e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush
