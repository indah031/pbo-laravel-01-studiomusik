<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'stock',
        'rental_price',
    ];

    protected $casts = [
        'rental_price' => 'decimal:2',
        'stock' => 'integer',
    ];

    // Relasi OOP: Many-to-Many dengan Booking
    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_equipment')
                    ->withPivot('quantity', 'subtotal')
                    ->withTimestamps();
    }

    // Method OOP: mengecek ketersediaan stok alat
    public function isAvailable(int $requestedQty = 1): bool
    {
        return $this->stock >= $requestedQty;
    }
}