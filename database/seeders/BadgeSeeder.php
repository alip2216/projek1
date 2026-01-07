<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        Badge::insert([
            [
                'title' => 'Hydration Hero',
                'description' => 'Minum air 8 kali sehari.',
                'icon' => 'hydration.png'
            ],
            [
                'title' => 'Workout Warrior',
                'description' => 'Olahraga 5 kali seminggu.',
                'icon' => 'workout.png'
            ]
        ]);
    }
}
