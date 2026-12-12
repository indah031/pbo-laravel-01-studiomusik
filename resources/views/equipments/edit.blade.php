@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-dark text-white fw-bold">
        Edit Alat Musik: {{ $equipment->name }}
    </div>
    <div class="card-body">
        <form action="{{ route('equipments.update', $equipment->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Alat Musik</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $equipment->category) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $equipment->stock) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Sewa Tambahan (Rp)</label>
                <input type="number" name="rental_price" class="form-control" min="0" value="{{ old('rental_price', $equipment->rental_price) }}" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Update Alat</button>
            </div>
        </form>
    </div>
</div>
@endsection