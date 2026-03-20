<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Block;

class BlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            [
                'name' => 'Block A',
                'description' => 'Male students block with 4 floors',
                'floors' => 4,
                'gender' => 'male',
                'is_active' => true,
            ],
            [
                'name' => 'Block B',
                'description' => 'Female students block with 3 floors',
                'floors' => 3,
                'gender' => 'female',
                'is_active' => true,
            ],
            [
                'name' => 'Block C',
                'description' => 'Mixed gender block with 2 floors',
                'floors' => 2,
                'gender' => 'mixed',
                'is_active' => true,
            ],
        ];

        foreach ($blocks as $block) {
            Block::create($block);
        }
    }
}
