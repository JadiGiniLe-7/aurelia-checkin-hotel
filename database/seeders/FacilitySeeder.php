<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Room;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilitiesData = [
            ['name' => 'WiFi',            'icon' => 'bi-wifi'],
            ['name' => 'Air Conditioner', 'icon' => 'bi-snow'],
            ['name' => 'TV',              'icon' => 'bi-tv'],
            ['name' => 'Bathtub',         'icon' => 'bi-droplet'],
            ['name' => 'Mini Bar',        'icon' => 'bi-cup-straw'],
            ['name' => 'Water Heater',    'icon' => 'bi-thermometer-sun'],
            ['name' => 'Balcony',         'icon' => 'bi-building'],
        ];

        $facilities = [];
        foreach ($facilitiesData as $item) {
            $facilities[$item['name']] = Facility::firstOrCreate(
                ['name' => $item['name']],
                ['icon' => $item['icon']]
            );
        }

        // Assign sample facilities per room
        $roomMap = [
            '101' => ['WiFi', 'Air Conditioner', 'TV'],
            '102' => ['WiFi', 'Air Conditioner', 'TV', 'Bathtub', 'Mini Bar'],
            '103' => ['WiFi', 'Air Conditioner', 'TV'],
            '201' => ['WiFi', 'Air Conditioner', 'TV', 'Water Heater'],
            '202' => ['WiFi', 'Air Conditioner', 'TV', 'Bathtub', 'Water Heater'],
            '301' => ['WiFi', 'Air Conditioner', 'TV', 'Bathtub', 'Mini Bar', 'Water Heater', 'Balcony'],
        ];

        foreach ($roomMap as $roomNumber => $names) {
            $room = Room::where('room_number', $roomNumber)->first();
            if ($room) {
                $ids = collect($names)
                    ->map(fn($n) => $facilities[$n]->id_facility ?? null)
                    ->filter()
                    ->values()
                    ->all();
                $room->facilities()->syncWithoutDetaching($ids);
            }
        }
    }
}
