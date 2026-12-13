<script setup lang="ts">
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import ServiceOption from '@/components/Booking/ServiceOption.vue';
import SocialLinks from '@/components/Booking/SocialLinks.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { services } from '@/data/mock';
import type { Service } from '@/types/booking';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const { setService, selectedService } = useBookingFlow();

const priceLabel = computed(() => {
    if (!selectedService.value) return 'Rp0';
    return `Rp${selectedService.value.price.toLocaleString('id-ID')}`;
});

function handleSelect(service: Service) {
    setService(service);
}
</script>

<template>
    <Head title="Pilih layanan" />

    <div class="min-h-screen bg-linen">
        <!-- Header -->
        <header class="bg-espresso px-5 py-4 text-paper">
            <div class="mx-auto flex max-w-content items-start justify-between gap-3">
                <h2 class="text-section-title">hairflystudio</h2>
                <SocialLinks />
            </div>
            <div class="mx-auto mt-1 max-w-content text-caption text-paper/80">
                <p>Sen–Kam &amp; Min: 07.00–22.00</p>
                <p>Jumat: 13.00–22.00 · Sabtu: 07.00–18.00</p>
            </div>
        </header>

        <main class="mx-auto max-w-content px-5 pb-32 pt-6">
            <StepHeader :step="1" title="Pilih layanan" :show-back="false" />

            <div class="flex flex-col gap-3">
                <ServiceOption
                    v-for="service in services"
                    :key="service.id"
                    :service="service"
                    :selected="selectedService?.id === service.id"
                    @select="handleSelect"
                />
            </div>
        </main>

        <BottomActionBar
            :price-label="priceLabel"
            primary-label="Pilih barber"
            :primary-disabled="!selectedService"
            @primary="router.visit('/booking/barber')"
        />
    </div>
</template>
