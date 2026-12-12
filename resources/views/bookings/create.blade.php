@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 700px;">
    <div class="card-header bg-dark text-white fw-bold">
        + Buat Booking Studio Musik
    </div>
    <div class="card-body">
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Ruangan Studio</label>
                <select name="studio_id" class="form-select" required>
                    <option value="">-- Pilih Studio Tersedia --</option>
                    @foreach($studios as $studio)
                        <option value="{{ $studio->id }}" {{ old('studio_id') == $studio->id ? 'selected' : '' }}>
                            {{ $studio->name }} ({{ $studio->type }}) - Rp {{ number_format($studio->price_per_hour, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Tanggal Main</label>
                    <input type="date" name="booking_date" class="form-control" value="{{ old('booking_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control" value="{{ old('start_time', '14:00') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Durasi (Jam)</label>
                    <input type="number" name="duration_hours" class="form-control" min="1" max="12" value="{{ old('duration_hours', 2) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Sewa Alat Musik Tambahan (Opsional)</label>
                <div class="border rounded p-3 bg-light">
                    @forelse($equipments as $eq)
                        <div class="form-check mb-1">
                            <input class="form-check-input" type="checkbox" name="equipments[]" value="{{ $eq->id }}" id="eq_{{ $eq->id }}">
                            <label class="form-check-label" for="eq_{{ $eq->id }}">
                                {{ $eq->name }} <span class="text-muted">(+Rp {{ number_format($eq->rental_price, 0, ',', '.') }})</span>
                            </label>
                        </div>
                    @empty
                        <small class="text-muted">Tidak ada alat musik tersedia.</small>
                    @endforelse
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan Tambahan</label>
                <textarea name="notes" rows="2" class="form-control" placeholder="Contoh: Nama band, request mic tambahan, dll...">{{ old('notes') }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan & Hitung Total</button>
            </div>
        </form>
    </div>
</div>
@endsection