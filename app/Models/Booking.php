<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'studio_id',
        'booking_date',
        'start_time',
        'duration_hours',
        'total_price',
        'status',
        'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_price' => 'decimal:2',
        'duration_hours' => 'integer',
    ];

    // Relasi OOP: Booking dimiliki oleh 1 User (Pelanggan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi OOP: Booking memesan 1 Studio
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    // Relasi OOP: Booking dapat menyewa banyak alat musik tambahan
    public function equipments()
    {
        return $this->belongsToMany(Equipment::class, 'booking_equipment')
                    ->withPivot('quantity', 'subtotal')
                    ->withTimestamps();
    }
}
