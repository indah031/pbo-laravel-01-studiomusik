@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">📅 Daftar Booking Studio Musik</h3>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ Buat Booking Baru</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Ruangan Studio</th>
                    <th>Tanggal & Jam</th>
                    <th>Durasi</th>
                    <th>Alat Tambahan</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $index => $booking)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $booking->studio->name ?? '-' }}</strong></td>
                    <td>
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}<br>
                        <small class="text-muted">Pukul {{ $booking->start_time }}</small>
                    </td>
                    <td>{{ $booking->duration_hours }} Jam</td>
                    <td>
                        @if($booking->equipments->count() > 0)
                            <ul class="mb-0 ps-3 small">
                                @foreach($booking->equipments as $eq)
                                    <li>{{ $eq->name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="fw-bold text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $badge = match($booking->status) {
                                'confirmed' => 'bg-success',
                                'completed' => 'bg-primary',
                                'cancelled' => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badge }}">{{ strtoupper($booking->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Status</a>
                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada jadwal booking studio. Klik "+ Buat Booking Baru" untuk mencoba!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection