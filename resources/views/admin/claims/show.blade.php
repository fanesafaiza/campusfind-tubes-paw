@extends('layouts.app')
@section('title', 'Detail Peninjauan Klaim - Admin CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard Admin</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.claims.index') }}" class="text-decoration-none">Peninjauan Klaim</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail #{{ $claim->id }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold text-primary mb-0">Detail Peninjauan Klaim #{{ $claim->id }}</h4>
    <a href="{{ route('admin.claims.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

{{-- Perbandingan Side-by-Side --}}
<div class="row g-4 mb-4">
    {{-- Kolom Kiri: Data Barang Temuan --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-top border-4 border-secondary">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-box-seam me-1 text-primary"></i> Data Barang Temuan
            </div>
            <div class="card-body">
                @if($claim->item && $claim->item->photo_path)
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $claim->item->photo_path) }}" alt="Foto Barang"
                             class="img-fluid rounded border" style="max-height: 240px; object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal" data-bs-target="#modalFotoBarang">
                        <div class="small text-muted mt-1">Klik foto untuk memperbesar</div>
                    </div>
                @endif

                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="35%" class="text-muted">Nama Barang</th>
                        <td class="fw-semibold">{{ $claim->item->title ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kategori</th>
                        <td>{{ $claim->item->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Lokasi Temuan</th>
                        <td>{{ $claim->item->location ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Temuan</th>
                        <td>{{ $claim->item->incident_date ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Deskripsi</th>
                        <td>{{ $claim->item->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Data Bukti Klaim Mahasiswa --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-top border-4 border-primary">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-check me-1 text-primary"></i> Bukti Klaim Mahasiswa</span>
                @if($claim->status === 'pending')
                    <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                @elseif($claim->status === 'approved')
                    <span class="badge bg-success">Disetujui</span>
                @else
                    <span class="badge bg-danger">Ditolak</span>
                @endif
            </div>
            <div class="card-body">
                @if($claim->proof_photo)
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $claim->proof_photo) }}" alt="Bukti Foto Klaim"
                             class="img-fluid rounded border" style="max-height: 240px; object-fit: cover; cursor: pointer;"
                             data-bs-toggle="modal" data-bs-target="#modalFotoBukti">
                        <div class="small text-muted mt-1">Klik foto untuk memperbesar</div>
                    </div>
                @else
                    <div class="alert alert-light border text-center small text-muted mb-3">
                        Mahasiswa tidak mengunggah foto bukti tambahan.
                    </div>
                @endif

                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th width="35%" class="text-muted">Nama Pengaju</th>
                        <td class="fw-semibold">{{ $claim->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">NIM</th>
                        <td>{{ $claim->user->nim ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Waktu Pengajuan</th>
                        <td>{{ $claim->created_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Ciri Khusus / Bukti</th>
                        <td>{{ $claim->proof_description }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Panel Keputusan Verifikasi --}}
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold text-primary">
        Keputusan Verifikasi Admin
    </div>
    <div class="card-body">
        @if($claim->status === 'pending')
            <form id="formVerifikasi" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Admin <span class="text-muted fw-normal">(Wajib diisi jika menolak klaim)</span></label>
                    <textarea name="admin_note" id="adminNote" rows="3"
                              class="form-control @error('admin_note') is-invalid @enderror"
                              placeholder="Contoh: Ciri khusus cocok, silakan ambil di Bagian Logistik dengan membawa KTM.">{{ old('admin_note') }}</textarea>
                    @error('admin_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="button" id="btnApprove" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-1"></i> Setujui Klaim
                    </button>
                    <button type="button" id="btnReject" class="btn btn-danger px-4">
                        <i class="bi bi-x-circle me-1"></i> Tolak Klaim
                    </button>
                </div>
            </form>
        @else
            <div class="mb-2">
                <strong>Status Akhir:</strong>
                <span class="badge bg-{{ $claim->status === 'approved' ? 'success' : 'danger' }}">
                    {{ $claim->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                </span>
            </div>
            @if($claim->ticket_code)
                <div class="mb-2">
                    <strong>Kode Tiket Pengambilan:</strong>
                    <span class="badge bg-dark fs-6">{{ $claim->ticket_code }}</span>
                </div>
            @endif
            <div class="mb-3">
                <strong>Catatan Admin:</strong>
                <p class="mb-0 text-muted">{{ $claim->admin_note ?: '-' }}</p>
            </div>
            @if($claim->status === 'approved' && Route::has('claims.pdf'))
                <a href="{{ route('claims.pdf', $claim->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Bukti PDF & QR
                </a>
            @endif
        @endif
    </div>
</div>

{{-- Modal Perbesar Foto Barang --}}
@if($claim->item && $claim->item->photo_path)
<div class="modal fade" id="modalFotoBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Foto Barang Temuan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('storage/' . $claim->item->photo_path) }}" class="img-fluid rounded" alt="Foto Barang">
            </div>
        </div>
    </div>
</div>
@endif

{{-- Modal Perbesar Foto Bukti --}}
@if($claim->proof_photo)
<div class="modal fade" id="modalFotoBukti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Foto Bukti Klaim Mahasiswa</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('storage/' . $claim->proof_photo) }}" class="img-fluid rounded" alt="Foto Bukti">
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if($claim->status === 'pending')
<script>
const form = document.getElementById('formVerifikasi');

document.getElementById('btnApprove').addEventListener('click', function () {
    Swal.fire({
        title: 'Setujui Klaim Ini?',
        text: 'Sistem akan menerbitkan kode tiket dan mengubah status barang menjadi claimed.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.action = "{{ route('admin.claims.approve', $claim->id) }}";
            form.submit();
        }
    });
});

document.getElementById('btnReject').addEventListener('click', function () {
    const note = document.getElementById('adminNote').value.trim();
    if (!note) {
        Swal.fire({
            icon: 'warning',
            title: 'Catatan Kosong',
            text: 'Silakan isi alasan penolakan pada kolom Catatan Admin terlebih dahulu.'
        });
        return;
    }

    Swal.fire({
        title: 'Tolak Klaim Ini?',
        text: 'Pengajuan klaim akan ditandai sebagai ditolak.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#c8102e',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.action = "{{ route('admin.claims.reject', $claim->id) }}";
            form.submit();
        }
    });
});
</script>
@endif
@endpush
