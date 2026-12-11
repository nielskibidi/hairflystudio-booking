<script setup lang="ts">
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import DateSelector from '@/components/Booking/DateSelector.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import TimeSlot from '@/components/Booking/TimeSlot.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const flow = useBookingFlow();
const {
    selectedService,
    selectedBarber,
    selectedDate,
    selectedTime,
    setBarber,
    setDate,
    setTime,
    getAvailableSlots,
    isBarberAvailableOn,
    allBarbersUnavailable,
} = flow;

// Build 7-day date list starting today
const today = new Date();
const dates = Array.from({ length: 7 }, (_, i) => {
    const d = new Date(today);
    d.setDate(today.getDate() + i);
    const iso = d.toISOString().slice(0, 10);
    const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const day = dayNames[d.getDay()];
    const label = `${d.getDate()}/${d.getMonth() + 1}`;
    return { value: iso, label, day };
});

// Default to first date if none selected
if (!selectedDate.value) {
    setDate(dates[0].value);
}

const slots = computed(() => {
    if (!selectedDate.value) return [];
    const barberId = selectedBarber.value?.id ?? null;
    return getAvailableSlots(selectedDate.value, barberId);
});

const unavailableMessage = ref<string | null>(null);

watch(selectedDate, (newDate) => {
    if (!newDate) return;
    unavailableMessage.value = null;
    if (selectedBarber.value && !selectedBarber.value.isAnyone) {
        if (!isBarberAvailableOn(selectedBarber.value, newDate)) {
            unavailableMessage.value = `${selectedBarber.value.name} tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya.`;
            setBarber(null);
            setTime('');
        }
    }
    if (allBarbersUnavailable(newDate)) {
        unavailableMessage.value = 'Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.';
    }
});

const priceLabel = computed(() => {
    if (!selectedService.value) return 'Rp0';
    return `Rp${selectedService.value.price.toLocaleString('id-ID')}`;
});

function goBack() {
    router.visit('/booking/barber');
}
</script>

<template>
    <Head title="Pilih tanggal dan jam" />

    <div class="min-h-screen bg-linen">
        <header class="bg-espresso px-5 py-4 text-paper">
            <div class="mx-auto max-w-content">
                <h2 class="font-serif text-section-title">hairflystudio</h2>
                <p class="text-caption text-paper/80">Buka 07.00–22.00</p>
            </div>
        </header>

        <main class="mx-auto max-w-content px-5 pb-32 pt-6">
            <StepHeader :step="3" title="Pilih jam yang masih kosong" :show-back="true" @back="goBack" />

            <DateSelector :dates="dates" :selected="selectedDate" @select="(d: string) => setDate(d)" />

            <p v-if="unavailableMessage" class="mt-4 rounded-card border border-error/30 bg-error/5 px-4 py-3 text-caption text-error">
                {{ unavailableMessage }}
            </p>

            <div v-if="allBarbersUnavailable(selectedDate ?? '')" class="mt-6 rounded-card border border-sand bg-paper p-6 text-center">
                <p class="text-body text-espresso">Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.</p>
            </div>

            <div v-else class="mt-6 grid grid-cols-3 gap-2">
                <TimeSlot
                    v-for="slot in slots"
                    :key="slot.time"
                    :time="slot.time"
                    :available="slot.available"
                    :selected="selectedTime === slot.time"
                    @select="(t: string) => setTime(t)"
                />
            </div>
        </main>

        <BottomActionBar
            :price-label="priceLabel"
            primary-label="Isi data diri"
            :primary-disabled="!selectedTime"
            @primary="router.visit('/booking/details')"
        />
    </div>
</template>
