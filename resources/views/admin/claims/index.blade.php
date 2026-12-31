@extends('layouts.app')
@section('title', 'Peninjauan Klaim - Admin CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard Admin</a></li>
    <li class="breadcrumb-item active" aria-current="page">Peninjauan Klaim</li>
@endsection

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <h4 class="fw-bold text-primary mb-0">Daftar Peninjauan Klaim</h4>

    {{-- Filter Status --}}
    <div class="btn-group" role="group">
        <a href="{{ route('admin.claims.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
        <a href="{{ route('admin.claims.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }}">Pending</a>
        <a href="{{ route('admin.claims.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-success' : 'btn-outline-success' }}">Disetujui</a>
        <a href="{{ route('admin.claims.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">Ditolak</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pengaju (NIM)</th>
                        <th>Barang yang Diklaim</th>
                        <th>Status</th>
                        <th>Kode Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($claims as $index => $claim)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="small text-muted">{{ $claim->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $claim->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $claim->user->nim ?? '-' }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $claim->item->title ?? '-' }}</div>
                                <small class="text-muted">{{ $claim->item->category->name ?? '-' }}</small>
                            </td>
                            <td>
                                @if($claim->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($claim->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($claim->ticket_code)
                                    <span class="badge bg-dark">{{ $claim->ticket_code }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.claims.show', $claim->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada pengajuan klaim ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
