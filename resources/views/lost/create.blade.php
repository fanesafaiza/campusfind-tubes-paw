@extends('layouts.app')

@section('title', 'Form Pelaporan Barang Hilang - CampusFind')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Lapor Kehilangan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold fs-5 text-primary">
                Form Pelaporan Barang Hilang
            </div>
            <div class="card-body p-4">
                <form id="formLaporHilang" action="{{ route('lost.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" placeholder="Contoh: Dompet Kulit Coklat" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Ciri-ciri Khusus</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror"
                            placeholder="Jelaskan warna, merek, stiker, atau ciri khusus lainnya..." required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Lokasi Kejadian</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                                value="{{ old('location') }}" placeholder="Contoh: Parkiran Motor Selatan" required>
                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Kejadian</label>
                            <input type="date" name="incident_date" class="form-control @error('incident_date') is-invalid @enderror"
                                value="{{ old('incident_date') }}" required>
                            @error('incident_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor HP yang Bisa Dihubungi</label>
                        <input type="text" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror"
                            value="{{ old('contact_phone') }}" placeholder="Contoh: 081234567890" required>
                        @error('contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Barang (JPG, JPEG, PNG Maks 2 MB)</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="button" id="btnSubmitLaporan" class="btn btn-primary w-100 py-2 fw-semibold">
                        Submit Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btnSubmitLaporan').addEventListener('click', function () {
        const form = document.getElementById('formLaporHilang');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin untuk submit?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#c8102e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Submit',
            cancelButtonText: 'Batal, ingin saya cek lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
@endpush
