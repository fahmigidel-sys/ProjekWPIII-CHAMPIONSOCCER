<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Sepatu Bola (Nike)',
                'price_per_unit' => 25000,
                'stock' => 20,
                'description' => 'Sepatu bola berkualitas tinggi ukuran 39-44.',
            ],
            [
                'name' => 'Sarung Tangan Kiper',
                'price_per_unit' => 15000,
                'stock' => 10,
                'description' => 'Sarung tangan kiper profesional dengan grip maksimal.',
            ],
            [
                'name' => 'Deker Pelindung',
                'price_per_unit' => 5000,
                'stock' => 30,
                'description' => 'Deker pelindung tulang kering.',
            ],
            [
                'name' => 'Satu Set Kostum',
                'price_per_unit' => 20000,
                'stock' => 15,
                'description' => 'Kaos dan celana satu set.',
            ],
        ];

        foreach ($items as $item) {
            Equipment::create($item);
        }
    }
}
