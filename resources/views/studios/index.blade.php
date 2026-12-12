@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">🎙️ Daftar Ruangan Studio</h3>
    <a href="{{ route('studios.create') }}" class="btn btn-primary">+ Tambah Studio</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Studio</th>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Harga / Jam</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($studios as $index => $studio)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $studio->name }}</strong><br>
                        <small class="text-muted">{{ $studio->description }}</small>
                    </td>
                    <td><span class="badge bg-info text-dark">{{ $studio->type }}</span></td>
                    <td>{{ $studio->capacity }} Orang</td>
                    <td>Rp {{ number_format($studio->price_per_hour, 0, ',', '.') }}</td>
                    <td>
                        @if($studio->status === 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-warning text-dark">Perbaikan</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('studios.edit', $studio->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('studios.destroy', $studio->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus studio ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data ruangan studio.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection