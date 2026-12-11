import { barbers, services, timeSlots } from '@/data/mock';
import type { Barber, BookingSelection, CustomerDetails, Service } from '@/types/booking';
import { computed, reactive } from 'vue';

const state = reactive<BookingSelection>({
    service: services[0] ?? null,
    barber: null,
    date: null,
    time: null,
    customer: {
        name: '',
        phone: '',
        style: null,
        note: '',
    },
});

export function useBookingFlow() {
    const selectedService = computed(() => state.service);
    const selectedBarber = computed(() => state.barber);
    const selectedDate = computed(() => state.date);
    const selectedTime = computed(() => state.time);
    const customer = computed(() => state.customer);

    function setService(service: Service) {
        state.service = service;
    }

    function setBarber(barber: Barber | null) {
        state.barber = barber;
    }

    function setDate(date: string) {
        state.date = date;
        // If current barber becomes unavailable, reset barber selection
        if (state.barber && !state.barber.isAnyone) {
            const offDays = state.barber.offDays;
            if (offDays.includes(date)) {
                state.barber = null;
                state.time = null;
            }
        }
    }

    function setTime(time: string) {
        state.time = time;
    }

    function setCustomer(details: Partial<CustomerDetails>) {
        Object.assign(state.customer, details);
    }

    function reset() {
        state.service = services[0] ?? null;
        state.barber = null;
        state.date = null;
        state.time = null;
        state.customer = {
            name: '',
            phone: '',
            style: null,
            note: '',
        };
    }

    function isBarberAvailableOn(barber: Barber, date: string): boolean {
        if (barber.isAnyone) return true;
        return !barber.offDays.includes(date);
    }

    function getAvailableSlots(date: string, barberId: string | null): typeof timeSlots {
        if (!date) return [];
        if (barberId && barberId !== 'any') {
            return timeSlots.filter((s) => s.barberId === barberId && s.date === date);
        }
        // Siapa saja: combine all available barbers
        const availableBarberIds = barbers.filter((b) => !b.isAnyone && isBarberAvailableOn(b, date)).map((b) => b.id);
        const slots = timeSlots.filter((s) => s.date === date && availableBarberIds.includes(s.barberId));
        // Deduplicate by time, keeping available ones
        const byTime = new Map<string, { time: string; available: boolean }>();
        for (const s of slots) {
            const existing = byTime.get(s.time);
            if (!existing || (s.available && !existing.available)) {
                byTime.set(s.time, { time: s.time, available: s.available });
            }
        }
        return Array.from(byTime.values()).map((v) => ({
            barberId: 'any',
            date,
            time: v.time,
            available: v.available,
        }));
    }

    function allBarbersUnavailable(date: string): boolean {
        const realBarbers = barbers.filter((b) => !b.isAnyone);
        return realBarbers.length > 0 && realBarbers.every((b) => !isBarberAvailableOn(b, date));
    }

    return {
        state,
        selectedService,
        selectedBarber,
        selectedDate,
        selectedTime,
        customer,
        setService,
        setBarber,
        setDate,
        setTime,
        setCustomer,
        reset,
        isBarberAvailableOn,
        getAvailableSlots,
        allBarbersUnavailable,
    };
}
