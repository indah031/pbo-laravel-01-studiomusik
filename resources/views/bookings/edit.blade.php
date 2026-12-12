@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 550px;">
    <div class="card-header bg-dark text-white fw-bold">
        Update Status Booking #{{ $booking->id }}
    </div>
    <div class="card-body">
        <div class="mb-3 p-3 bg-light rounded">
            <div><strong>Studio:</strong> {{ $booking->studio->name ?? '-' }}</div>
            <div><strong>Jadwal:</strong> {{ $booking->booking_date }} ({{ $booking->start_time }} - {{ $booking->duration_hours }} Jam)</div>
            <div><strong>Total Biaya:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
        </div>

        <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Status Pemesanan</label>
                <select name="status" class="form-select" required>
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending (Menunggu Konfirmasi)</option>
                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed (Dikonfirmasi)</option>
                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="notes" rows="2" class="form-control">{{ old('notes', $booking->notes) }}</textarea>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection