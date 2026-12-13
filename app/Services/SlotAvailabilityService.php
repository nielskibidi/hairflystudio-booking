<?php

namespace App\Services;

use App\Models\Barber;
use App\Models\BarberUnavailability;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SlotAvailabilityService
{
    public const SLOT_INTERVAL_MINUTES = 30;

    public function getAvailableSlots($date, $service = null, $barber = null): array
    {
        $dateStr = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : (string) $date;

        try {
            $day = Carbon::parse($dateStr);
        } catch (\Throwable $e) {
            return [];
        }

        if (! $service instanceof Service) {
            if (is_numeric($service)) {
                $service = Service::find((int) $service);
            } else {
                return [];
            }
        }

        if (! $service || ! $service->is_active) {
            return [];
        }

        $businessHour = BusinessHour::where('day_of_week', $day->dayOfWeek)->first();
        if (! $businessHour) {
            return [];
        }

        $open = Carbon::parse($dateStr . ' ' . $businessHour->open_time);
        $close = Carbon::parse($dateStr . ' ' . $businessHour->close_time);

        $duration = (int) $service->duration;
        if ($duration <= 0 || $open->gte($close)) {
            return [];
        }

        $siapaSaja = false;
        $specificBarber = null;

        if ($barber === null) {
            $siapaSaja = true;
        } elseif ($barber instanceof Barber) {
            $specificBarber = $barber;
        } elseif (is_numeric($barber)) {
            $specificBarber = Barber::find((int) $barber);
        } elseif (is_string($barber)) {
            $normalized = strtolower(trim($barber));
            if (in_array($normalized, ['any', 'siapa saja', 'siapa_saja', ''], true)) {
                $siapaSaja = true;
            } else {
                return [];
            }
        } else {
            return [];
        }

        if ($specificBarber !== null && ! $specificBarber->is_active) {
            return [];
        }

        /** @var Collection $activeBarbers */
        $activeBarbers = $siapaSaja
            ? Barber::where('is_active', true)->orderBy('id')->get()
            : ($specificBarber ? collect([$specificBarber]) : collect());

        if ($activeBarbers->isEmpty()) {
            return [];
        }

        $dayStart = Carbon::parse($dateStr . ' 00:00:00');
        $dayEnd = Carbon::parse($dateStr . ' 23:59:59');

        $unavailByBarber = [];
        $bookingsByBarber = [];
        foreach ($activeBarbers as $b) {
            $unavailByBarber[$b->id] = BarberUnavailability::where('barber_id', $b->id)
                ->where('start_at', '<', $dayEnd)
                ->where('end_at', '>', $dayStart)
                ->get();

            $bookingsByBarber[$b->id] = Booking::where('barber_id', $b->id)
                ->where('start_at', '<', $dayEnd)
                ->where('end_at', '>', $dayStart)
                ->get();
        }

        $slots = [];
        $cursor = $open->copy();
        while ($cursor->copy()->addMinutes($duration)->lte($close)) {
            $slotStart = $cursor->copy();
            $slotEnd = $cursor->copy()->addMinutes($duration);

            if ($siapaSaja) {
                $assigned = null;
                foreach ($activeBarbers as $b) {
                    if ($this->barberFree($b->id, $slotStart, $slotEnd, $unavailByBarber, $bookingsByBarber)) {
                        $assigned = $b;
                        break;
                    }
                }
                if ($assigned !== null) {
                    $slots[] = $this->formatSlot($slotStart, $slotEnd, $assigned);
                }
            } else {
                $b = $activeBarbers->first();
                if ($this->barberFree($b->id, $slotStart, $slotEnd, $unavailByBarber, $bookingsByBarber)) {
                    $slots[] = $this->formatSlot($slotStart, $slotEnd, $b);
                }
            }

            $cursor->addMinutes(self::SLOT_INTERVAL_MINUTES);
        }

        return $slots;
    }

    public function availableSlots(...$args): array
    {
        return $this->getAvailableSlots(...$args);
    }

    public function calculateSlots(...$args): array
    {
        return $this->getAvailableSlots(...$args);
    }

    public function getSlots(...$args): array
    {
        return $this->getAvailableSlots(...$args);
    }

    public function slots(...$args): array
    {
        return $this->getAvailableSlots(...$args);
    }

    private function barberFree(int $barberId, Carbon $start, Carbon $end, array $unavail, array $bookings): bool
    {
        foreach ($unavail[$barberId] as $u) {
            if ($u->start_at->lt($end) && $u->end_at->gt($start)) {
                return false;
            }
        }
        foreach ($bookings[$barberId] as $bk) {
            if ($bk->start_at->lt($end) && $bk->end_at->gt($start)) {
                return false;
            }
        }
        return true;
    }

    private function formatSlot(Carbon $start, Carbon $end, Barber $barber): array
    {
        return [
            'time' => $start->format('H.i'),
            'start_at' => $start->format('Y-m-d H:i:s'),
            'end_at' => $end->format('Y-m-d H:i:s'),
            'barber_id' => $barber->id,
            'barber_name' => $barber->name,
            'available' => true,
        ];
    }
}
