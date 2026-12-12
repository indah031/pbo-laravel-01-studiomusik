@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 650px;">
    <div class="card-header bg-dark text-white fw-bold">
        Edit Ruangan Studio: {{ $studio->name }}
    </div>
    <div class="card-body">
        <form action="{{ route('studios.update', $studio->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Studio</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $studio->name) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipe Studio</label>
                    <input type="text" name="type" class="form-control" value="{{ old('type', $studio->type) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" class="form-control" min="1" value="{{ old('capacity', $studio->capacity) }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Sewa per Jam (Rp)</label>
                    <input type="number" name="price_per_hour" class="form-control" min="0" value="{{ old('price_per_hour', $studio->price_per_hour) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available" {{ old('status', $studio->status) == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                        <option value="maintenance" {{ old('status', $studio->status) == 'maintenance' ? 'selected' : '' }}>Perbaikan (Maintenance)</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Fasilitas</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $studio->description) }}</textarea>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('studios.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Update Studio</button>
            </div>
        </form>
    </div>
</div>
@endsection