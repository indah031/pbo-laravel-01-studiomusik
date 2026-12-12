@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 650px;">
    <div class="card-header bg-dark text-white fw-bold">
        + Tambah Ruangan Studio Baru
    </div>
    <div class="card-body">
        <form action="{{ route('studios.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Studio</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Studio D (Akustik)" value="{{ old('name') }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe Studio</label>
                    <input type="text" name="type" class="form-control" placeholder="Reguler / VIP / Recording" value="{{ old('type') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" class="form-control" min="1" value="{{ old('capacity', 5) }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Sewa per Jam (Rp)</label>
                    <input type="number" name="price_per_hour" class="form-control" min="0" value="{{ old('price_per_hour', 80000) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Perbaikan (Maintenance)</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Fasilitas</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Deskripsi singkat fasilitas ruangan...">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('studios.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Studio</button>
            </div>
        </form>
    </div>
</div>
@endsection