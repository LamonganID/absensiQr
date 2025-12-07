<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Ruang 101',
                'capacity' => 50,
                'active_qr_token' => null,
            ],
            [
                'name' => 'Ruang 102',
                'capacity' => 40,
                'active_qr_token' => null,
            ],
            [
                'name' => 'Ruang 201',
                'capacity' => 60,
                'active_qr_token' => null,
            ],
            [
                'name' => 'Ruang 202',
                'capacity' => 45,
                'active_qr_token' => null,
            ],
            [
                'name' => 'Ruang 301',
                'capacity' => 55,
                'active_qr_token' => null,
            ],
        ];

        foreach ($rooms as $room) {
            \App\Models\Room::updateOrCreate(
                ['name' => $room['name']],
                $room
            );
        }
    }
}
