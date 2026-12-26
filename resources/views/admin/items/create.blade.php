@extends('layouts.app')

@section('title', 'Input Barang Temuan - CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.items.index') }}" class="text-decoration-none">Katalog Temuan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Input Temuan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold fs-5 text-primary">Input Barang Temuan Baru</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.items.store') }}" method="POST" enctype="multipart/form-data">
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
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Contoh: Tumbler Corkcicle Hitam" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Ciri-ciri Umum</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Lokasi Ditemukan</label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="Contoh: Kantin Lantai 1" required>
                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Ditemukan</label>
                            <input type="date" name="incident_date" class="form-control @error('incident_date') is-invalid @enderror" value="{{ old('incident_date') }}" required>
                            @error('incident_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kontak Pos / Petugas (Opsional)</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', 'Bagian Logistik Tel-U Surabaya') }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Foto Barang (JPG/PNG, Maks 2 MB)</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.items.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Barang Temuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
