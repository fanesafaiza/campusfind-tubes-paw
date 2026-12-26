@extends('layouts.app')

@section('title', 'Katalog Temuan Admin - CampusFind')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Katalog Temuan</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold text-primary fs-5">Katalog Barang Temuan (Admin)</span>
        <a href="{{ route('admin.items.create') }}" class="btn btn-primary btn-sm">+ Input Temuan Baru</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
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
                                    <img src="{{ asset('storage/' . $item->photo_path) }}" class="img-thumbnail" style="width: 65px; height: 65px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->title }}</td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td class="small">
                                {{ $item->location }} <br>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($item->incident_date)->format('d M Y') }}</span>
                            </td>
                            <td>
                                <form action="{{ route('admin.items.updateStatus', $item->id) }}" method="POST" class="d-flex gap-1">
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
                                <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data barang temuan.</td>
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
                title: 'Hapus Barang Temuan?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c8102e',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endpush
