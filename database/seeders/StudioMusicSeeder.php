<?php

namespace Database\Seeders;

use App\Models\Equipment;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudioMusicSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin & Pelanggan Contoh
        User::updateOrCreate(
            ['email' => 'admin@studiomusik.com'],
            [
                'name' => 'Admin Studio',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'band@studiomusik.com'],
            [
                'name' => 'Indah Band',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Buat Data Ruangan Studio
        $studios = [
            [
                'name' => 'Studio A (Reguler)',
                'type' => 'Reguler',
                'capacity' => 6,
                'price_per_hour' => 75000,
                'description' => 'Ruang latihan standar dengan akustik peredam penuh, 2 ampli gitar, 1 ampli bass, dan set drum akustik.',
                'status' => 'available',
            ],
            [
                'name' => 'Studio B (VIP Band)',
                'type' => 'VIP',
                'capacity' => 10,
                'price_per_hour' => 125000,
                'description' => 'Ruang latihan luas ber-AC dingin, sound system JBL Pro, keyboard workstation, dan monitoring panggung.',
                'status' => 'available',
            ],
            [
                'name' => 'Studio C (Recording & Mixing)',
                'type' => 'Recording',
                'capacity' => 5,
                'price_per_hour' => 200000,
                'description' => 'Ruang rekaman kedap suara dengan ruang kontrol terpisah, audio interface 16-channel, dan mic condenser.',
                'status' => 'available',
            ],
        ];

        foreach ($studios as $studio) {
            Studio::updateOrCreate(['name' => $studio['name']], $studio);
        }

        // 3. Buat Data Alat Musik Tambahan
        $equipments = [
            [
                'name' => 'Gitar Elektrik Fender Stratocaster',
                'category' => 'Gitar',
                'stock' => 4,
                'rental_price' => 25000,
            ],
            [
                'name' => 'Bass Elektrik Ibanez 5-String',
                'category' => 'Bass',
                'stock' => 3,
                'rental_price' => 25000,
            ],
            [
                'name' => 'Keyboard Yamaha PSR-SX700',
                'category' => 'Keyboard',
                'stock' => 2,
                'rental_price' => 40000,
            ],
            [
                'name' => 'Double Pedal Drum Tama Iron Cobra',
                'category' => 'Drum',
                'stock' => 2,
                'rental_price' => 20000,
            ],
            [
                'name' => 'Mic Condenser Shure SM7B',
                'category' => 'Audio',
                'stock' => 3,
                'rental_price' => 35000,
            ],
        ];

        foreach ($equipments as $equipment) {
            Equipment::updateOrCreate(['name' => $equipment['name']], $equipment);
        }
    }
}