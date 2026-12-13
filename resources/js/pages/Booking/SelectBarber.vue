<script setup lang="ts">
import BarberCard from '@/components/Booking/BarberCard.vue';
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import SocialLinks from '@/components/Booking/SocialLinks.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { barbers } from '@/data/mock';
import type { Barber } from '@/types/booking';
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';

const { selectedBarber, selectedService, setBarber, isBarberAvailableOn, allBarbersUnavailable, selectedDate } = useBookingFlow();

function localDateISO(offset = 0) {
    const d = new Date();
    d.setDate(d.getDate() + offset);
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

const today = localDateISO(0);
const date = computed(() => selectedDate.value ?? today);

onMounted(() => {
    if (allBarbersUnavailable(today)) {
        setBarber(null);
    }
});

const priceLabel = computed(() => {
    if (!selectedService.value) return 'Rp0';
    return `Rp${selectedService.value.price.toLocaleString('id-ID')}`;
});

function handleSelect(barber: Barber) {
    if (isBarberAvailableOn(barber, date.value ?? '')) {
        setBarber(barber);
    }
}

function goBack() {
    router.visit('/booking/service');
}
</script>

<template>
    <Head title="Pilih barber" />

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
            <StepHeader :step="2" title="Mau potong sama siapa?" :show-back="true" @back="goBack" />

            <div v-if="allBarbersUnavailable(date ?? '')" class="rounded-card border border-sand bg-paper p-6 text-center">
                <p class="text-body text-espresso">Belum ada barber yang buka di tanggal ini. Coba tanggal lain ya.</p>
            </div>

            <div v-else class="flex flex-col gap-3">
                <BarberCard
                    v-for="barber in barbers"
                    :key="barber.id"
                    :barber="barber"
                    :selected="selectedBarber?.id === barber.id"
                    :disabled="barber.id === 'any' ? allBarbersUnavailable(date ?? '') : !isBarberAvailableOn(barber, date ?? '')"
                    @select="handleSelect"
                />
            </div>

            <p v-if="selectedBarber && !isBarberAvailableOn(selectedBarber, date ?? '')" class="mt-4 text-caption text-error">
                {{ selectedBarber.name }} tidak masuk di tanggal ini. Pilih barber lain atau ganti tanggal ya.
            </p>
        </main>

        <BottomActionBar
            :price-label="priceLabel"
            primary-label="Pilih jam"
            :primary-disabled="!selectedBarber"
            @primary="router.visit('/booking/datetime')"
        />
    </div>
</template>
