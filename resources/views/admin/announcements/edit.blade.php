@extends('layouts.app')

@section('title', 'Edit Pengumuman - CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.announcements.index') }}" class="text-decoration-none">Kelola Pengumuman</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit Pengumuman</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold fs-5 text-primary">Edit Pengumuman</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Pengumuman</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Terkait Barang (Opsional)</label>
                        <select name="item_id" class="form-select">
                            <option value="">-- Tidak Terkait Barang Tertentu --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id', $announcement->item_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->title }} ({{ ucfirst($item->type) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Pengumuman</label>
                        <textarea name="content" rows="4" class="form-control" required>{{ old('content', $announcement->content) }}</textarea>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" {{ $announcement->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Tampilkan ke Mahasiswa (Aktif)</label>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
