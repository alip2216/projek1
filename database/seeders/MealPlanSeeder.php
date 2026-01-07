<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MealPlan;

class MealPlanSeeder extends Seeder
{
    public function run(): void
    {
        MealPlan::insert([
            [
                'bmi_category' => 'underweight',
                'day' => 'Monday',
                'breakfast' => 'Oatmeal + Banana',
                'lunch' => 'Chicken Rice Bowl',
                'dinner' => 'Beef & Mashed Potato',
            ],
            [
                'bmi_category' => 'normal',
                'day' => 'Monday',
                'breakfast' => 'Smoothie Bowl',
                'lunch' => 'Grilled Fish & Salad',
                'dinner' => 'Soup + Fruit',
            ],
        ]);
    }
}
