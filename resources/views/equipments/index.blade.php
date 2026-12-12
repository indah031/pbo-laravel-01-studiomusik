@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">🥁 Daftar Alat Musik Tambahan</h3>
    <a href="{{ route('equipments.create') }}" class="btn btn-primary">+ Tambah Alat Musik</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok Tersedia</th>
                    <th>Harga Sewa / Sesi</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipments as $index => $equipment)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $equipment->name }}</strong></td>
                    <td><span class="badge bg-secondary">{{ $equipment->category }}</span></td>
                    <td>
                        @if($equipment->stock > 0)
                            <span class="badge bg-success">{{ $equipment->stock }} Unit</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($equipment->rental_price, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('equipments.destroy', $equipment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus alat musik ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada data alat musik.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection