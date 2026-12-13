<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\BarberUnavailability;
use Illuminate\Database\Seeder;

class BarberUnavailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $bima = Barber::where('name', 'Bima')->first();

        if ($bima === null) {
            return;
        }

        BarberUnavailability::create([
            'barber_id' => $bima->id,
            'start_at' => '2026-12-11 00:00:00',
            'end_at' => '2026-12-11 23:59:59',
            'type' => 'off',
            'reason' => 'Libur',
        ]);
    }
}
