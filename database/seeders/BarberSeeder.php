<?php

namespace Database\Seeders;

use App\Models\Barber;
use Illuminate\Database\Seeder;

class BarberSeeder extends Seeder
{
    public function run(): void
    {
        $barbers = [
            ['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true],
            ['name' => 'Yoga', 'specialty' => 'Classic', 'is_active' => true],
            ['name' => 'Rian', 'specialty' => 'Kids', 'is_active' => true],
            ['name' => 'Doni', 'specialty' => 'Undercut', 'is_active' => true],
        ];

        foreach ($barbers as $barber) {
            Barber::create($barber);
        }
    }
}
