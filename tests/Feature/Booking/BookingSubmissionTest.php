<?php

namespace Tests\Feature\Booking;

use App\Models\Barber;
use App\Models\BusinessHour;
use App\Models\Service;
use App\Services\SlotAvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function makeService(int $duration = 30, int $price = 60000): Service
    {
        return Service::create([
            'name' => 'Regular',
            'description' => 'desc',
            'price' => $price,
            'duration' => $duration,
            'is_active' => true,
        ]);
    }

    private function makeBarber(string $name = 'Bima'): Barber
    {
        return Barber::create(['name' => $name, 'specialty' => null, 'is_active' => true]);
    }

    private function makeBusinessHour(int $dayOfWeek, string $open = '07:00', string $close = '22:00'): void
    {
        BusinessHour::create([
            'day_of_week' => $dayOfWeek,
            'open_time' => $open,
            'close_time' => $close,
        ]);
    }

    private function dateForDow(int $dow): string
    {
        $monday = Carbon::parse('2026-12-14');
        // shift to the requested dow (0=Sun..6=Sat) within the same week
        $days = (int) $dow - (int) $monday->dayOfWeek;
        return $monday->copy()->addDays($days)->format('Y-m-d');
    }

    private function firstAvailableTime(string $date, Service $service, ?Barber $barber): string
    {
        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, $barber);
        $this->assertNotEmpty($slots, 'expected at least one available slot');

        return $slots[0]['time'];
    }

    public function test_store_creates_booking_with_server_values(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30, 60000);
        $barber = $this->makeBarber('Bima');
        $time = $this->firstAvailableTime($date, $service, $barber);

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $time,
            'name' => 'Andi',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('booking.confirmation', absolute: false));

        $flash = session('booking');
        $this->assertNotNull($flash);
        $this->assertMatchesRegularExpression('/^HF-\d{4}$/', $flash['code']);
        $this->assertSame($service->name, $flash['service']['name']);
        $this->assertSame($barber->name, $flash['barber']['name']);

        $booking = \App\Models\Booking::query()->first();
        $this->assertNotNull($booking);
        $this->assertMatchesRegularExpression('/^HF-\d{4}$/', $booking->code);
        $this->assertSame($service->id, $booking->service_id);
        $this->assertSame($barber->id, $booking->barber_id);
        $this->assertSame($service->price, $booking->price);
        $this->assertSame($service->duration, $booking->duration);
        $this->assertSame('booked', $booking->status);
        $this->assertSame($time, $booking->start_at->format('H.i'));
    }

    public function test_store_ignores_client_price_and_duration(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30, 60000);
        $barber = $this->makeBarber('Bima');
        $time = $this->firstAvailableTime($date, $service, $barber);

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $time,
            'name' => 'Andi',
            'phone' => '081234567890',
            'price' => 999,
            'duration' => 999,
        ]);

        $response->assertRedirect(route('booking.confirmation', absolute: false));

        $booking = \App\Models\Booking::query()->first();
        $this->assertNotNull($booking);
        $this->assertSame(60000, $booking->price);
        $this->assertSame(30, $booking->duration);
    }

    public function test_store_rejects_slot_that_already_has_booking(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');
        $time = $this->firstAvailableTime($date, $service, $barber);

        $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $time,
            'name' => 'Andi',
            'phone' => '081234567890',
        ]);

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $time,
            'name' => 'Budi',
            'phone' => '081234567891',
        ]);

        $response->assertSessionHasErrors(['time']);
        $this->assertSame(1, \App\Models\Booking::count());
    }

    public function test_store_rejects_time_outside_available_slots(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => '23.00',
            'name' => 'Andi',
            'phone' => '081234567890',
        ]);

        $response->assertSessionHasErrors(['time']);
    }

    public function test_store_rejects_slot_blocked_by_barber_unavailability(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');

        $allSlots = app(SlotAvailabilityService::class)
            ->getAvailableSlots($date, $service, $barber);
        $this->assertNotEmpty($allSlots);
        $first = $allSlots[0];

        // block the first slot for this barber
        \App\Models\BarberUnavailability::create([
            'barber_id' => $barber->id,
            'start_at' => $first['start_at'],
            'end_at' => $first['end_at'],
            'type' => 'off',
        ]);

        $slotsAfter = app(SlotAvailabilityService::class)
            ->getAvailableSlots($date, $service, $barber);
        $this->assertNotContains($first['time'], array_column($slotsAfter, 'time'));

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $first['time'],
            'name' => 'Andi',
            'phone' => '081234567890',
        ]);

        $response->assertSessionHasErrors(['time']);
    }

    public function test_store_with_siapa_saja_assigns_an_available_barber(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');
        $time = $this->firstAvailableTime($date, $service, $barber);

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'time' => $time,
            'name' => 'Andi',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('booking.confirmation', absolute: false));

        $booking = \App\Models\Booking::query()->first();
        $this->assertNotNull($booking);
        $this->assertNotNull($booking->barber_id);
        $this->assertEquals($barber->id, $booking->barber_id);
    }

    public function test_store_rejects_invalid_phone(): void
    {
        $date = $this->dateForDow(1);
        $this->makeBusinessHour(1, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');
        $time = $this->firstAvailableTime($date, $service, $barber);

        $response = $this->post('/booking', [
            'date' => $date,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'time' => $time,
            'name' => 'Andi',
            'phone' => '123',
        ]);

        $response->assertSessionHasErrors(['phone']);
    }

    public function test_get_barbers_returns_off_days(): void
    {
        $barber = $this->makeBarber('Bima');
        $date = $this->dateForDow(3);

        \App\Models\BarberUnavailability::create([
            'barber_id' => $barber->id,
            'start_at' => $date . ' 00:00:00',
            'end_at' => $date . ' 23:59:59',
            'type' => 'off',
        ]);

        $response = $this->get('/booking/barbers');

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertEquals([$date], $data[0]['offDays']);
    }
}