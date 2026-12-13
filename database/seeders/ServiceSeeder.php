<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Regular', 'description' => 'Potong, cuci, hair tonic, styling', 'price' => 60000, 'duration' => 30],
            ['name' => 'Executive', 'description' => 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C', 'price' => 110000, 'duration' => 60],
            ['name' => 'Executive Masker', 'description' => 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker', 'price' => 150000, 'duration' => 75],
            ['name' => 'Shaving Head', 'description' => 'Foam, shaving, handuk H/C', 'price' => 100000, 'duration' => 30],
            ['name' => 'Shaving', 'description' => 'Foam, shaving, handuk H/C, scrub', 'price' => 60000, 'duration' => 20],
            ['name' => 'Full service', 'description' => 'Potong, cuci, hair tonic, styling, shaving, scrub, handuk H/C, masker, masker rambut', 'price' => 170000, 'duration' => 90],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
