<?php

namespace Tests\Feature\Models;

use App\Models\AuditLog;
use App\Models\Barber;
use App\Models\BarberUnavailability;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_belongs_to_customer_service_and_barber(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $this->assertTrue($booking->customer->is($customer));
        $this->assertTrue($booking->service->is($service));
        $this->assertTrue($booking->barber->is($barber));
    }

    public function test_barber_has_many_bookings_and_unavailabilities(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $unavailability = BarberUnavailability::create([
            'barber_id' => $barber->id,
            'start_at' => '2026-12-16 00:00:00',
            'end_at' => '2026-12-16 23:59:59',
            'type' => 'off',
        ]);

        $this->assertSame(1, $barber->bookings()->count());
        $this->assertTrue($barber->bookings->first()->is($booking));
        $this->assertSame(1, $barber->unavailabilities()->count());
        $this->assertTrue($barber->unavailabilities->first()->is($unavailability));
    }

    public function test_customer_has_many_bookings(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $this->assertSame(1, $customer->bookings()->count());
        $this->assertTrue($customer->bookings->first()->is($booking));
    }

    public function test_service_has_many_bookings(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $this->assertSame(1, $service->bookings()->count());
        $this->assertTrue($service->bookings->first()->is($booking));
    }

    public function test_deleting_customer_cascades_to_bookings(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $customer->delete();

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }

    public function test_deleting_service_with_booking_throws_exception(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $this->expectException(QueryException::class);

        $service->delete();
    }

    public function test_barber_unavailability_soft_delete_accessible_via_with_trashed(): void
    {
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);

        $unavailability = BarberUnavailability::create([
            'barber_id' => $barber->id,
            'start_at' => '2026-12-16 00:00:00',
            'end_at' => '2026-12-16 23:59:59',
            'type' => 'off',
        ]);

        $unavailability->delete();

        $this->assertSoftDeleted('barber_unavailabilities', ['id' => $unavailability->id]);
        $this->assertNull(BarberUnavailability::find($unavailability->id));
        $this->assertNotNull(BarberUnavailability::withTrashed()->find($unavailability->id));
    }

    public function test_booking_status_history_belongs_to_booking_and_actor(): void
    {
        $customer = Customer::create(['name' => 'Customer One', 'phone' => '081234567890']);
        $service = Service::create(['name' => 'Regular', 'description' => 'desc', 'price' => 60000, 'duration' => 30]);
        $barber = Barber::create(['name' => 'Bima', 'specialty' => 'Fade', 'is_active' => true]);
        $user = User::factory()->create();

        $booking = Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => '2026-12-15 10:00:00',
            'end_at' => '2026-12-15 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $history = BookingStatusHistory::create([
            'booking_id' => $booking->id,
            'old_status' => null,
            'new_status' => 'booked',
            'actor_id' => $user->id,
            'actor_role' => 'admin',
        ]);

        $this->assertTrue($history->booking->is($booking));
        $this->assertTrue($history->actor->is($user));
    }

    public function test_audit_log_belongs_to_actor_and_casts_json(): void
    {
        $user = User::factory()->create();

        $log = AuditLog::create([
            'actor_id' => $user->id,
            'actor_role' => 'admin',
            'action' => 'create',
            'target' => 'bookings',
            'old_value' => ['status' => 'booked'],
            'new_value' => ['status' => 'done'],
        ]);

        $this->assertTrue($log->actor->is($user));
        $this->assertSame(['status' => 'booked'], $log->old_value);
        $this->assertSame(['status' => 'done'], $log->new_value);
        $this->assertIsArray($log->old_value);
        $this->assertIsArray($log->new_value);
    }
}
