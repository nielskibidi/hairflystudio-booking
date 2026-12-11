<script setup lang="ts">
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import InputField from '@/components/Booking/InputField.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import StyleChips from '@/components/Booking/StyleChips.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { styleOptions } from '@/data/mock';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const flow = useBookingFlow();
const { selectedService, selectedBarber, selectedDate, selectedTime, customer, setCustomer } = flow;

const name = ref(customer.value.name);
const phone = ref(customer.value.phone);
const style = ref(customer.value.style);
const note = ref(customer.value.note);

const errors = ref<{ name?: string; phone?: string }>({});

const priceLabel = computed(() => {
    if (!selectedService.value) return 'Rp0';
    return `Rp${selectedService.value.price.toLocaleString('id-ID')}`;
});

function formatDate(iso: string | null): string {
    if (!iso) return '-';
    const d = new Date(iso);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
}

function validate(): boolean {
    errors.value = {};
    if (!name.value.trim()) {
        errors.value.name = 'Nama wajib diisi ya.';
    }
    if (!phone.value.trim()) {
        errors.value.phone = 'Nomor WhatsApp wajib diisi ya.';
    } else if (!/^08[0-9]{8,11}$/.test(phone.value.trim())) {
        errors.value.phone = 'Nomor WhatsApp belum benar. Cek lagi ya.';
    }
    return Object.keys(errors.value).length === 0;
}

function goBack() {
    router.visit('/booking/datetime');
}

function handleConfirm() {
    if (!validate()) return;
    setCustomer({ name: name.value.trim(), phone: phone.value.trim(), style: style.value, note: note.value.trim() });
    router.visit('/booking/confirmation');
}
</script>

<template>
    <Head title="Isi data diri" />

    <div class="min-h-screen bg-linen">
        <header class="bg-espresso px-5 py-4 text-paper">
            <div class="mx-auto max-w-content">
                <h2 class="font-serif text-section-title">hairflystudio</h2>
                <p class="text-caption text-paper/80">Buka 07.00–22.00</p>
            </div>
        </header>

        <main class="mx-auto max-w-content px-5 pb-32 pt-6">
            <StepHeader :step="4" title="Isi data diri" :show-back="true" @back="goBack" />

            <div class="flex flex-col gap-4">
                <InputField label="Nama" v-model="name" placeholder="Nama kamu" required :error="errors.name" />
                <InputField label="Nomor WhatsApp" v-model="phone" type="tel" placeholder="08xxxxxxxxxx" required :error="errors.phone" />

                <div class="flex flex-col gap-1.5">
                    <label class="text-label text-espresso">Model potongan (boleh dilewati)</label>
                    <StyleChips :options="styleOptions" :selected="style" @select="(v: string | null) => (style = v)" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-label text-espresso">Catatan tambahan (boleh dilewati)</label>
                    <textarea
                        v-model="note"
                        rows="3"
                        placeholder="Misal: fade tipis, jangan terlalu pendek"
                        class="rounded-card border border-sand bg-paper px-4 py-3 text-body text-espresso placeholder:text-muted focus:border-brass focus:outline-none focus:ring-2 focus:ring-brass/40"
                    />
                </div>
            </div>

            <!-- Summary -->
            <div class="mt-6 rounded-card border border-sand bg-paper p-4">
                <h3 class="mb-3 text-label font-semibold text-espresso">Ringkasan booking</h3>
                <div class="flex flex-col gap-2 text-body">
                    <div class="flex justify-between">
                        <span class="text-muted">Layanan</span>
                        <span class="text-espresso">{{ selectedService?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">Barber</span>
                        <span class="text-espresso">{{ selectedBarber?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">Tanggal</span>
                        <span class="text-espresso">{{ formatDate(selectedDate) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-muted">Jam</span>
                        <span class="text-espresso">{{ selectedTime }}</span>
                    </div>
                    <div class="flex justify-between border-t border-sand pt-2">
                        <span class="font-semibold text-espresso">Total</span>
                        <span class="font-semibold text-espresso">{{ priceLabel }}</span>
                    </div>
                </div>
            </div>
        </main>

        <BottomActionBar :price-label="priceLabel" primary-label="Konfirmasi booking" :primary-disabled="false" @primary="handleConfirm" />
    </div>
</template>
