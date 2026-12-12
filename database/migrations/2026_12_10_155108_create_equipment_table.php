<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Gitar Elektrik Fender, Mic Condenser
            $table->string('category'); // Gitar, Bass, Drum, Keyboard, Audio
            $table->integer('stock'); // Jumlah unit tersedia
            $table->decimal('rental_price', 10, 2); // Harga sewa tambahan per sesi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};