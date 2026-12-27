<script setup lang="ts">
import { fetchSlots } from '@/api/booking';
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import DateSelector from '@/components/Booking/DateSelector.vue';
import SocialLinks from '@/components/Booking/SocialLinks.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import TimeSlot from '@/components/Booking/TimeSlot.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import type { Barber, Slot } from '@/types/booking';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const flow = useBookingFlow();
const { selectedService, selectedBarber, selectedDate, selectedTime, setBarber, setDate, setTime } = flow;

function localDateISO(offset = 0) {
    const d = new Date();
    d.setDate(d.getDate() + offset);
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

// Build 7-day date list starting today (local date)
const dates = Array.from({ length: 7 }, (_, i) => {
    const iso = localDateISO(i);
    const d = new Date(iso);
    const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    const day = dayNames[d.getDay()];
    const label = `${d.getDate()}/${d.getMonth() + 1}`;
    return { value: iso, label, day };
});

const unavailableMessage = ref<string | null>(null);

const slots = ref<Slot[]>([]);
const slotsLoading = ref(false);
const slotsError = ref<string | null>(null);

async function loadSlots() {
    if (!selectedDate.value || !selectedService.value) {
        slots.value = [];
        return;
    }
    slotsLoading.value = true;
    slotsError.value = null;
    try {
        const barberId = selectedBarber.value && !selectedBarber.value.isAnyone ? (selectedBarber.value.id as number) : null;
        slots.value = await fetchSlots(selectedDate.value, selectedService.value.id, barberId);
    } catch (e: any) {
        slots.value = [];
        slotsError.value = e?.message ?? 'Gagal memuat jam.';
    } finally {
        slotsLoading.value = false;
    }
}

watch([selectedDate, selectedService, selectedBarber], loadSlots, { immediate: true });

function isBarberAvailableOn(barber: Barber, date: string): boolean {
    if (barber.isAnyone) return true;
    return !barber.offDays.includes(date);
}

watch(
    selectedDate,
    (newDate) => {
        if (!newDate) return;
        unavailableMessage.value = null;
        if (selectedBarber.value && !selectedBarber.value.isAnyone) {
            if (!isBarberAvailableOn(selectedBarber.value, newDate)) {
                unavailableMessage.value = `${selectedBarber.value.name} tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya.`;
                setBarber(null);
                setTime('');
            }
        }
    },
    { immediate: true },
);

// Default to first date if none selected
if (!selectedDate.value) {
    setDate(dates[0].value);
}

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
            <div class="mx-auto flex max-w-content items-start justify-between gap-3">
                <h2 class="text-section-title">hairflystudio</h2>
                <SocialLinks />
            </div>
            <div class="mx-auto mt-1 max-w-content text-caption text-paper/80">
                <p>Sen–Kam &amp; Min: 07.00–22.00</p>
                <p>Jumat: 13.00–22.00 – Sabtu: 07.00–18.00</p>
            </div>
        </header>

        <main class="mx-auto max-w-content px-5 pb-32 pt-6">
            <StepHeader :step="3" title="Pilih jam yang masih kosong" :show-back="true" @back="goBack" />

            <DateSelector :dates="dates" :selected="selectedDate" @select="(d: string) => setDate(d)" />

            <p v-if="unavailableMessage" class="mt-4 rounded-card border border-error/30 bg-error/5 px-4 py-3 text-caption text-error">
                {{ unavailableMessage }}
            </p>

            <p v-if="slotsLoading" class="mt-6 text-body text-mutedText">Memuat jam...</p>
            <p v-else-if="slotsError" class="mt-6 text-body text-error">{{ slotsError }}</p>
            <p v-else-if="slots.length === 0" class="mt-6 rounded-card border border-sand bg-paper p-6 text-center text-body text-espresso">
                Belum ada jam yang tersedia. Coba tanggal lain ya.
            </p>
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
