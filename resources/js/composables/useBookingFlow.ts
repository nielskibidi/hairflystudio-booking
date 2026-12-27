import type { Barber, BookingSelection, CustomerDetails, Service } from '@/types/booking';
import { computed, reactive } from 'vue';

const state = reactive<BookingSelection>({
    service: null,
    barber: null,
    date: null,
    time: null,
    customer: {
        name: '',
        phone: '',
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
    }

    function setTime(time: string) {
        state.time = time;
    }

    function setCustomer(details: Partial<CustomerDetails>) {
        Object.assign(state.customer, details);
    }

    function reset() {
        state.service = null;
        state.barber = null;
        state.date = null;
        state.time = null;
        state.customer = {
            name: '',
            phone: '',
        };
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
    };
}
