@extends('layouts.app')

@section('title', 'Riwayat Saya - CampusFind')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Riwayat</li>
@endsection

@section('content')
{{-- Tabel 1: Riwayat Laporan Kehilangan --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold text-primary d-flex justify-content-between align-items-center">
        <span>Riwayat Laporan Kehilangan</span>
        <a href="{{ route('lost.create') }}" class="btn btn-sm btn-primary">+ Lapor Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Ciri Khusus</th>
                        <th>Bukti Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lostReports as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td>{{ $item->description }}</td>
                            <td>
                                @if($item->photo_path)
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto"
                                        class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->status === 'open' ? 'warning text-dark' : ($item->status === 'claimed' ? 'success' : 'secondary') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                @if($item->status === 'open')
                                    <a href="{{ route('lost.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('lost.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Belum ada riwayat laporan kehilangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Tabel 2: Riwayat Pengajuan Klaim --}}
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold text-primary">
        Riwayat Pengajuan Klaim
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Ciri Khusus yang Diajukan</th>
                        <th>Bukti Foto</th>
                        <th>Status</th>
                        <th>Token / Tiket</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($claims as $index => $claim)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $claim->item->title ?? '-' }}</td>
                            <td>{{ $claim->item->category->name ?? '-' }}</td>
                            <td>{{ $claim->proof_description }}</td>
                            <td>
                                @if($claim->proof_photo)
                                    <img src="{{ asset('storage/' . $claim->proof_photo) }}" alt="Bukti"
                                        class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $claim->status === 'approved' ? 'success' : ($claim->status === 'rejected' ? 'danger' : 'warning text-dark') }}">
                                    {{ ucfirst($claim->status) }}
                                </span>
                            </td>
                            <td>
                                @if($claim->status === 'approved' && $claim->ticket_code)
                                    <span class="badge bg-dark d-block mb-1">{{ $claim->ticket_code }}</span>
                                    @if(Route::has('claims.pdf'))
                                        <a href="{{ route('claims.pdf', $claim->id) }}" class="btn btn-sm btn-outline-primary">Unduh PDF</a>
                                    @endif
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Belum ada riwayat pengajuan klaim.</td>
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
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function () {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Laporan?',
                text: 'Data laporan yang dihapus tidak dapat dikembalikan.',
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
