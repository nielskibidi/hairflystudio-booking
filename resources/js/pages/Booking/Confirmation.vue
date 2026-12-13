<script setup lang="ts">
import SocialLinks from '@/components/Booking/SocialLinks.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { formatPhone } from '@/data/mock';
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

const flow = useBookingFlow();
const { selectedService, selectedBarber, selectedDate, selectedTime, customer } = flow;

const code = ref('HF-0000');

onMounted(() => {
    code.value = `HF-${Math.floor(1000 + Math.random() * 9000)}`;
});

function formatDate(iso: string | null): string {
    if (!iso) return '-';
    const d = new Date(iso);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

const priceLabel = computed(() => {
    if (!selectedService.value) return 'Rp0';
    return `Rp${selectedService.value.price.toLocaleString('id-ID')}`;
});

function demoAction() {
    alert('Fitur ini akan tersedia pada fase berikutnya.');
}

function newBooking() {
    flow.reset();
    router.visit('/booking/service');
}
</script>

<template>
    <Head title="Booking dikonfirmasi" />

    <div class="min-h-screen bg-linen">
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
            <div class="mb-6 text-center">
                <p class="text-caption text-mutedText">Booking kamu sudah tercatat</p>
                <div class="mx-auto mt-3 inline-block rounded-card border-2 border-dashed border-leather bg-paper px-8 py-4">
                    <p class="text-booking-code text-espresso">{{ code }}</p>
                </div>
                <p class="mt-3 text-caption text-mutedText">Simpan kode ini ya.</p>
            </div>

            <div class="rounded-card border border-sand bg-paper p-4">
                <div class="flex flex-col gap-2 text-body">
                    <div class="flex justify-between">
                        <span class="text-mutedText">Layanan</span>
                        <span class="text-espresso">{{ selectedService?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">Barber</span>
                        <span class="text-espresso">{{ selectedBarber?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">Tanggal</span>
                        <span class="text-espresso">{{ formatDate(selectedDate) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">Jam</span>
                        <span class="text-espresso">{{ selectedTime }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">Nama</span>
                        <span class="text-espresso">{{ customer.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">WhatsApp</span>
                        <span class="text-espresso">{{ formatPhone(customer.phone) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-sand pt-2">
                        <span class="font-semibold text-espresso">Total</span>
                        <span class="font-semibold text-espresso">{{ priceLabel }}</span>
                    </div>
                </div>
            </div>

            <p class="mt-4 text-center text-caption text-mutedText">Bayar di tempat (tunai atau QRIS).</p>

            <div class="mt-6 flex flex-col gap-3">
                <button
                    type="button"
                    class="flex h-[52px] w-full items-center justify-center rounded-pill border border-walnut bg-paper text-body font-semibold text-walnut transition-colors hover:bg-sand/40"
                    @click="demoAction"
                >
                    Kirim ke WhatsApp
                </button>
                <button
                    type="button"
                    class="flex h-[52px] w-full items-center justify-center rounded-pill border border-walnut bg-paper text-body font-semibold text-walnut transition-colors hover:bg-sand/40"
                    @click="demoAction"
                >
                    Lihat atau ubah booking
                </button>
                <button
                    type="button"
                    class="flex h-[52px] w-full items-center justify-center rounded-pill bg-walnut text-body font-semibold text-paper transition-colors hover:bg-espresso"
                    @click="newBooking"
                >
                    Buat booking baru
                </button>
            </div>

            <p class="mt-4 text-center text-caption text-mutedText">
                Tombol di atas adalah elemen demonstrasi dan belum menjalankan integrasi sungguhan.
            </p>
        </main>
    </div>
</template>
