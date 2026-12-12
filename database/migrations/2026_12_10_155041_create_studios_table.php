<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Studio A (Reguler), Studio B (VIP)
            $table->string('type'); // Reguler, VIP, Recording
            $table->integer('capacity'); // Kapasitas orang
            $table->decimal('price_per_hour', 10, 2); // Harga sewa per jam
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'maintenance'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};