<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foods = [
            [
                'name' => 'Apple',
                'unit_number' => 1,
                'unit_type' => 'medium',
                'kilojoules' => 250,
                'carbs' => 15,
                'sugars' => 12,
                'protein' => 0.3,
            ],
            [
                'name' => 'Banana',
                'unit_number' => 1,
                'unit_type' => 'medium',
                'kilojoules' => 370,
                'carbs' => 22,
                'sugars' => 17,
                'protein' => 1.1,
            ],
            [
                'name' => 'Coca-Cola',
                'unit_number' => 1,
                'unit_type' => 'can (330ml)',
                'kilojoules' => 560,
                'carbs' => 35,
                'sugars' => 35,
                'protein' => 0,
            ],
            [
                'name' => 'White Bread',
                'unit_number' => 1,
                'unit_type' => 'slice',
                'kilojoules' => 250,
                'carbs' => 15,
                'sugars' => 1.5,
                'protein' => 3,
            ],
            [
                'name' => 'Chicken Breast',
                'unit_number' => 100,
                'unit_type' => 'grams',
                'kilojoules' => 650,
                'carbs' => 0,
                'sugars' => 0,
                'protein' => 31,
            ],
            [
                'name' => 'French Fries',
                'unit_number' => 100,
                'unit_type' => 'grams',
                'kilojoules' => 1200,
                'carbs' => 41,
                'sugars' => 0.3,
                'protein' => 3.4,
            ],
            [
                'name' => 'Milk',
                'unit_number' => 250,
                'unit_type' => 'ml',
                'kilojoules' => 520,
                'carbs' => 12,
                'sugars' => 12,
                'protein' => 8,
            ],
            [
                'name' => 'Potato',
                'unit_number' => 1,
                'unit_type' => 'medium',
                'kilojoules' => 320,
                'carbs' => 19,
                'sugars' => 1.2,
                'protein' => 2.5,
            ],
        ];

        foreach ($foods as $food) {
            \App\Models\Food::create($food);
        }
    }
}
