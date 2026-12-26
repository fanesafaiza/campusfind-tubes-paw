@extends('layouts.app')

@section('title', 'Edit Laporan Kehilangan - CampusFind')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('history.index') }}" class="text-decoration-none">Riwayat</a></li>
<li class="breadcrumb-item active" aria-current="page">Edit Laporan</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold fs-5 text-primary">
                Edit Laporan Barang Hilang
            </div>
            <div class="card-body p-4">
                <form action="{{ route('lost.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Ciri-ciri Khusus</label>
                        <textarea name="description" rows="3" class="form-control" required>{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Lokasi Kejadian</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $item->location) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Kejadian</label>
                            <input type="date" name="incident_date" class="form-control" value="{{ old('incident_date', $item->incident_date) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $item->contact_phone) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Ganti Foto Barang (Opsional, Maks 2 MB)</label>
                        @if($item->photo_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $item->photo_path) }}" alt="Foto" class="img-thumbnail" style="max-height: 120px;">
                            </div>
                        @endif
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control">
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('history.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
