<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\BarberUnavailability;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Services\SlotAvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(private SlotAvailabilityService $slotService)
    {
    }

    public function getSlots(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'barber_id' => ['nullable', 'integer', 'exists:barbers,id'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $barber = isset($validated['barber_id']) && $validated['barber_id'] !== null
            ? Barber::find($validated['barber_id'])
            : null;

        $slots = $this->slotService->getAvailableSlots(
            $validated['date'],
            $service,
            $barber
        );

        return response()->json($slots);
    }

    public function getServices()
    {
        $services = Service::where('is_active', true)->orderBy('id')->get();

        return response()->json($services);
    }

    public function getBarbers()
    {
        $barbers = Barber::where('is_active', true)->orderBy('id')->get();

        $result = $barbers->map(function (Barber $barber) {
            return [
                'id' => $barber->id,
                'name' => $barber->name,
                'specialty' => $barber->specialty,
                'is_active' => $barber->is_active,
                'offDays' => $this->offDaysFor($barber),
            ];
        });

        return response()->json($result);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'barber_id' => ['nullable', 'integer', 'exists:barbers,id'],
            'time' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],
        ]);

        $service = Service::find($validated['service_id']);

        if (! $service || ! $service->is_active) {
            throw ValidationException::withMessages([
                'service_id' => 'Layanan ini sudah tidak tersedia. Pilih layanan lain ya.',
            ]);
        }

        $barber = isset($validated['barber_id']) && $validated['barber_id'] !== null
            ? Barber::find($validated['barber_id'])
            : null;

        $slots = $this->slotService->getAvailableSlots($validated['date'], $service, $barber);
        $slot = collect($slots)->firstWhere('time', $validated['time']);

        if (! $slot) {
            throw ValidationException::withMessages([
                'time' => 'Jam yang dipilih sudah terisi. Pilih jam lain ya.',
            ]);
        }

        $startAt = $slot['start_at'];
        $endAt = $slot['end_at'];
        $assignedBarberId = $slot['barber_id'];

        $customer = Customer::firstOrCreate(
            ['phone' => $validated['phone']],
            ['name' => $validated['name']]
        );

        if ($customer->name !== $validated['name']) {
            $customer->name = $validated['name'];
            $customer->save();
        }

        $booking = DB::transaction(function () use ($service, $customer, $assignedBarberId, $startAt, $endAt) {
            Barber::where('id', $assignedBarberId)->lockForUpdate()->first();

            $overlap = Booking::where('barber_id', $assignedBarberId)
                ->where('start_at', '<', $endAt)
                ->where('end_at', '>', $startAt)
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'time' => 'Jam yang dipilih sudah terisi. Pilih jam lain ya.',
                ]);
            }

            return Booking::create([
                'code' => $this->generateCode(),
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'barber_id' => $assignedBarberId,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'price' => $service->price,
                'duration' => $service->duration,
                'status' => 'booked',
            ]);
        });

        $booking->load(['service', 'barber', 'customer']);

        return redirect()->route('booking.confirmation')->with('booking', [
            'code' => $booking->code,
            'service' => [
                'name' => $booking->service->name,
                'price' => $booking->service->price,
                'duration' => $booking->service->duration,
            ],
            'barber' => [
                'name' => $booking->barber->name,
            ],
            'date' => Carbon::parse($booking->start_at)->format('Y-m-d'),
            'time' => Carbon::parse($booking->start_at)->format('H.i'),
            'start_at' => $booking->start_at->format('Y-m-d H:i:s'),
            'end_at' => $booking->end_at->format('Y-m-d H:i:s'),
            'price' => $booking->price,
            'duration' => $booking->duration,
            'customer' => [
                'name' => $booking->customer->name,
                'phone' => $booking->customer->phone,
            ],
        ]);
    }

    private function offDaysFor(Barber $barber): array
    {
        return BarberUnavailability::where('barber_id', $barber->id)
            ->get()
            ->flatMap(function (BarberUnavailability $unavailability) {
                $start = Carbon::parse($unavailability->start_at)->startOfDay();
                $end = Carbon::parse($unavailability->end_at)->startOfDay();
                $dates = [];
                $cursor = $start->copy();

                while ($cursor->lte($end)) {
                    $dates[] = $cursor->format('Y-m-d');
                    $cursor->addDay();
                }

                return $dates;
            })
            ->unique()
            ->values()
            ->all();
    }

    private function generateCode(): string
    {
        do {
            $code = 'HF-' . random_int(1000, 9999);
        } while (Booking::where('code', $code)->exists());

        return $code;
    }
}
