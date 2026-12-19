<?php

namespace Database\Seeders;

use App\Models\SportEquipment;
use Illuminate\Database\Seeder;

class SportEquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Bola Sepak',
                'sport_type' => 'Football',
                'stock' => 15,
            ],
            [
                'name' => 'Raket Badminton',
                'sport_type' => 'Badminton',
                'stock' => 20,
            ],
            [
                'name' => 'Bola Basket',
                'sport_type' => 'Basketball',
                'stock' => 12,
            ],
            [
                'name' => 'Raket Tenis',
                'sport_type' => 'Tennis',
                'stock' => 8,
            ],
            [
                'name' => 'Matras Yoga',
                'sport_type' => 'Yoga',
                'stock' => 10,
            ],
        ];

        foreach ($items as $item) {
            SportEquipment::query()->firstOrCreate(
                ['name' => $item['name']],
                [
                    'sport_type' => $item['sport_type'],
                    'stock' => $item['stock'],
                ]
            );
        }
    }
}
