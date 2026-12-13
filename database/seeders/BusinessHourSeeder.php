<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use Illuminate\Database\Seeder;

class BusinessHourSeeder extends Seeder
{
    public function run(): void
    {
        // day_of_week: 0 = Sunday, 6 = Saturday
        $hours = [
            ['day_of_week' => 0, 'open_time' => '07:00', 'close_time' => '22:00'], // Sunday
            ['day_of_week' => 1, 'open_time' => '07:00', 'close_time' => '22:00'], // Monday
            ['day_of_week' => 2, 'open_time' => '07:00', 'close_time' => '22:00'], // Tuesday
            ['day_of_week' => 3, 'open_time' => '07:00', 'close_time' => '22:00'], // Wednesday
            ['day_of_week' => 4, 'open_time' => '07:00', 'close_time' => '22:00'], // Thursday
            ['day_of_week' => 5, 'open_time' => '13:00', 'close_time' => '22:00'], // Friday
            ['day_of_week' => 6, 'open_time' => '07:00', 'close_time' => '18:00'], // Saturday
        ];

        foreach ($hours as $hour) {
            BusinessHour::create($hour);
        }
    }
}
