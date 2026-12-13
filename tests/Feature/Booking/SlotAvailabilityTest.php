<?php

namespace Tests\Feature\Booking;

use App\Models\Barber;
use App\Models\BarberUnavailability;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Customer;
use App\Models\Service;
use App\Services\SlotAvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    private function makeService(int $duration = 30): Service
    {
        return Service::create([
            'name' => 'Regular',
            'description' => 'desc',
            'price' => 60000,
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

    public function test_normal_slots_within_business_hours(): void
    {
        $date = '2026-12-14'; // Monday
        $dow = Carbon::parse($date)->dayOfWeek;
        $this->makeBusinessHour($dow, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');

        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, $barber);

        $this->assertNotEmpty($slots);
        $this->assertSame('07.00', $slots[0]['time']);
        foreach ($slots as $slot) {
            $this->assertSame($barber->id, $slot['barber_id']);
            $this->assertTrue($slot['available']);
        }
    }

    public function test_slot_cut_by_barber_unavailability(): void
    {
        $date = '2026-12-14';
        $dow = Carbon::parse($date)->dayOfWeek;
        $this->makeBusinessHour($dow, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');

        BarberUnavailability::create([
            'barber_id' => $barber->id,
            'start_at' => $date . ' 10:00:00',
            'end_at' => $date . ' 11:00:00',
            'type' => 'off',
        ]);

        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, $barber);

        $times = array_column($slots, 'time');
        $this->assertNotContains('10.00', $times);
        $this->assertNotContains('10.30', $times);
        $this->assertContains('09.30', $times);
        $this->assertContains('11.00', $times);
    }

    public function test_overlap_with_existing_booking_rejected(): void
    {
        $date = '2026-12-14';
        $dow = Carbon::parse($date)->dayOfWeek;
        $this->makeBusinessHour($dow, '07:00', '22:00');

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');
        $customer = Customer::create(['name' => 'Cust', 'phone' => '081234567890']);

        Booking::create([
            'code' => 'BK001',
            'customer_id' => $customer->id,
            'service_id' => $service->id,
            'barber_id' => $barber->id,
            'start_at' => $date . ' 10:00:00',
            'end_at' => $date . ' 10:30:00',
            'price' => 60000,
            'duration' => 30,
            'status' => 'booked',
        ]);

        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, $barber);

        $times = array_column($slots, 'time');
        $this->assertNotContains('10.00', $times);
    }

    public function test_siapa_saja_returns_fastest_slot_from_any_barber(): void
    {
        $date = '2026-12-14';
        $dow = Carbon::parse($date)->dayOfWeek;
        $this->makeBusinessHour($dow, '07:00', '22:00');

        $service = $this->makeService(30);
        $bima = $this->makeBarber('Bima');
        $yoga = $this->makeBarber('Yoga');

        // Bima unavailable until 09:00
        BarberUnavailability::create([
            'barber_id' => $bima->id,
            'start_at' => $date . ' 07:00:00',
            'end_at' => $date . ' 09:00:00',
            'type' => 'off',
        ]);

        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, null);

        $this->assertNotEmpty($slots);
        // earliest slot should come from Yoga at 07:00
        $this->assertSame('07.00', $slots[0]['time']);
        $this->assertSame($yoga->id, $slots[0]['barber_id']);
    }

    public function test_date_outside_business_hours_returns_empty(): void
    {
        $date = '2026-12-14';
        $dow = Carbon::parse($date)->dayOfWeek;
        // no business hour for this day

        $service = $this->makeService(30);
        $barber = $this->makeBarber('Bima');

        $svc = app(SlotAvailabilityService::class);
        $slots = $svc->getAvailableSlots($date, $service, $barber);

        $this->assertSame([], $slots);
    }
}
