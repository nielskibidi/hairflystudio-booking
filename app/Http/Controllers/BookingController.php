<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Service;
use App\Services\SlotAvailabilityService;
use Illuminate\Http\Request;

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

        return response()->json($barbers);
    }
}
