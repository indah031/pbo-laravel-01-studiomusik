<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    // Encapsulation: melindungi atribut yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'type',
        'capacity',
        'price_per_hour',
        'description',
        'status',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'capacity' => 'integer',
    ];

    // Relasi OOP: 1 Studio memiliki banyak Booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Method OOP: menghitung harga sewa studio berdasarkan durasi
    public function calculateBaseCost(int $hours): float
    {
        return (float) ($this->price_per_hour * $hours);
    }
}