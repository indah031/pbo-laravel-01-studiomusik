@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-dark text-white fw-bold">
        + Tambah Alat Musik Baru
    </div>
    <div class="card-body">
        <form action="{{ route('equipments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Alat Musik</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Gitar Akustik Yamaha APX600" value="{{ old('name') }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" placeholder="Gitar / Bass / Drum / Keyboard / Audio" value="{{ old('category') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', 1) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Sewa Tambahan (Rp)</label>
                <input type="number" name="rental_price" class="form-control" min="0" value="{{ old('rental_price', 25000) }}" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('equipments.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Alat</button>
            </div>
        </form>
    </div>
</div>
@endsection