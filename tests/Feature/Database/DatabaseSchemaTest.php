<?php

namespace Tests\Feature\Database;

use App\Models\Barber;
use App\Models\BarberUnavailability;
use App\Models\BusinessHour;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_tables_exist(): void
    {
        foreach ([
            'services',
            'barbers',
            'business_hours',
            'barber_unavailabilities',
            'customers',
            'bookings',
            'booking_status_histories',
            'audit_logs',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Missing table: {$table}");
        }
    }

    public function test_service_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('services', ['name', 'description', 'price', 'duration', 'is_active']));
    }

    public function test_barber_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('barbers', ['name', 'specialty', 'photo_path', 'is_active']));
        $this->assertFalse(Schema::hasColumn('barbers', 'is_available'));
    }

    public function test_business_hour_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('business_hours', ['day_of_week', 'open_time', 'close_time']));
    }

    public function test_barber_unavailability_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('barber_unavailabilities', ['barber_id', 'start_at', 'end_at', 'type', 'reason', 'created_by', 'deleted_at']));
    }

    public function test_booking_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('bookings', ['code', 'customer_id', 'service_id', 'barber_id', 'start_at', 'end_at', 'price', 'duration', 'status']));
    }

    public function test_seeders_populate_development_data(): void
    {
        $this->seed();

        $this->assertSame(6, Service::count());
        $this->assertSame(4, Barber::count());
        $this->assertSame(7, BusinessHour::count());
        $this->assertSame(1, BarberUnavailability::count());
    }

    public function test_barber_unavailability_example_belongs_to_bima(): void
    {
        $this->seed();

        $bima = Barber::where('name', 'Bima')->firstOrFail();
        $unavailability = BarberUnavailability::firstOrFail();

        $this->assertSame($bima->id, $unavailability->barber_id);
        $this->assertSame('off', $unavailability->type);
    }
}
