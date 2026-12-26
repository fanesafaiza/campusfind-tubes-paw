@extends('layouts.app')

@section('title', $item->title . ' - CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-decoration-none">Katalog Barang</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail Barang</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            @if($item->photo_path)
                <img src="{{ asset('storage/' . $item->photo_path) }}" class="card-img-top" alt="{{ $item->title }}" style="max-height: 380px; object-fit: cover;">
            @else
                <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted" style="height: 300px;">
                    <i class="bi bi-image fs-1"></i>
                </div>
            @endif
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="mb-2">
                    <span class="badge bg-{{ $item->type === 'temuan' ? 'success' : 'danger' }}">
                        {{ $item->type === 'temuan' ? 'Barang Temuan' : 'Laporan Kehilangan' }}
                    </span>
                    <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
                    <span class="badge bg-{{ $item->status === 'open' ? 'warning text-dark' : 'dark' }}">
                        Status: {{ ucfirst($item->status) }}
                    </span>
                </div>
                <h3 class="fw-bold text-primary mb-3">{{ $item->title }}</h3>
                <p class="mb-2"><strong>Lokasi:</strong> {{ $item->location }}</p>
                <p class="mb-2"><strong>Tanggal Kejadian:</strong> {{ \Carbon\Carbon::parse($item->incident_date)->format('d M Y') }}</p>
                <p class="mb-2"><strong>Kontak:</strong> {{ $item->contact_phone ?? '-' }}</p>
                <hr>
                <h6 class="fw-bold">Deskripsi / Ciri-ciri:</h6>
                <p class="text-secondary mb-0">{{ $item->description }}</p>
            </div>
        </div>

        @if($item->type === 'temuan' && $item->status === 'open')
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="bi bi-hand-index-thumb me-1"></i> Ajukan Klaim Kepemilikan
                </div>
                <div class="card-body p-4">
                    <form id="formKlaim" action="{{ route('claims.store', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Ciri Khusus / Bukti Kepemilikan</label>
                            <textarea name="proof_description" rows="3" class="form-control @error('proof_description') is-invalid @enderror" placeholder="Sebutkan ciri khusus yang hanya diketahui pemilik (isi dompet, wallpaper HP, goresan, dll)..." required>{{ old('proof_description') }}</textarea>
                            @error('proof_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload Bukti Foto (Opsional, JPG/PNG Maks 2 MB)</label>
                            <input type="file" name="proof_photo" accept=".jpg,.jpeg,.png" class="form-control @error('proof_photo') is-invalid @enderror">
                            @error('proof_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="button" id="btnAjukanKlaim" class="btn btn-primary w-100 fw-semibold">
                            Kirim Pengajuan Klaim
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const btnKlaim = document.getElementById('btnAjukanKlaim');
    if (btnKlaim) {
        btnKlaim.addEventListener('click', function () {
            const form = document.getElementById('formKlaim');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            Swal.fire({
                title: 'Ajukan Klaim?',
                text: 'Pastikan ciri khusus yang Anda masukkan sudah benar untuk verifikasi Admin.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#c8102e',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Ajukan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    }
</script>
@endpush
