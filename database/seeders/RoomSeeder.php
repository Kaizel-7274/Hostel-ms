<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\Block;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = Block::all();

        $types = ['single', 'double', 'triple']; // ✅ matches new type enum

        foreach ($blocks as $block) {
            $roomsPerFloor = 10;
            $roomsPerBlock = $block->floors * $roomsPerFloor;

            for ($i = 1; $i <= $roomsPerBlock; $i++) {
                $floor      = (int) ceil($i / $roomsPerFloor);
                $roomSuffix = str_pad($i % $roomsPerFloor ?: $roomsPerFloor, 2, '0', STR_PAD_LEFT);
                $roomNumber = $block->name . '-' . $floor . $roomSuffix;
                $type       = $types[array_rand($types)];

                // Capacity based on type
                $capacity = match($type) {
                    'single' => 1,
                    'double' => 2,
                    'triple' => 3,
                };

                Room::create([
                    'block_id'              => $block->id,
                    'room_number'           => $roomNumber,
                    'floor'                 => $floor,                     // ✅ added
                    'type'                  => $type,                      // ✅ added
                    'capacity'              => $capacity,
                    'occupied'              => 0,
                    'status'                => 'available',
                    'rent_per_month'        => rand(300, 600),
                    'description'           => "Room in {$block->name}, Floor {$floor}",
                    'has_ac'                => (bool) rand(0, 1),
                    'has_wifi'              => true,
                    'has_attached_bathroom' => (bool) rand(0, 1),          // ✅ was 'has_bathroom'
                    'has_wardrobe'          => (bool) rand(0, 1),          // ✅ added
                    'has_study_table'       => (bool) rand(0, 1),          // ✅ added
                    // ❌ removed: has_bathroom, has_kitchen
                ]);
            }
        }
    }
}
