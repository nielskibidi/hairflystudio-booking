<script setup lang="ts">
import BottomActionBar from '@/components/Booking/BottomActionBar.vue';
import InputField from '@/components/Booking/InputField.vue';
import SocialLinks from '@/components/Booking/SocialLinks.vue';
import StepHeader from '@/components/Booking/StepHeader.vue';
import { useBookingFlow } from '@/composables/useBookingFlow';
import { formatPhone } from '@/utils/format';
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const flow = useBookingFlow();
const { selectedService, selectedBarber, selectedDate, selectedTime } = flow;

const name = ref('');
const phoneDigits = ref('');
const phoneBlurred = ref(false);

const form = useForm({
    date: (selectedDate.value ?? '') as string,
    service_id: (selectedService.value?.id ?? 0) as number,
    barber_id: selectedBarber.value && !selectedBarber.value.isAnyone ? (selectedBarber.value.id as number) : null,
    time: (selectedTime.value ?? '') as string,
    name: '',
    phone: '',
});

function normalizeDigits(raw: string): string {
    let digits = raw.replace(/\D/g, '');
    if (digits.startsWith('62') && digits.length > 2) {
        digits = '0' + digits.slice(2);
    }
    return digits;
}

function handlePhoneInput(event: Event) {
    const input = event.target as HTMLInputElement;
    const inputType = (event as InputEvent).inputType || '';
    const raw = input.value;

    const digits = normalizeDigits(raw);

    // Typing: ignore characters beyond 13 digits
    if (inputType === 'insertText' || inputType === 'insertCompositionText' || inputType === 'insertFromDrop') {
        if (phoneDigits.value.length >= 13 && digits.length > phoneDigits.value.length) {
            input.value = formatPhone(phoneDigits.value);
            return;
        }
    }

    // Paste or normal input: accept all digits (no truncation)
    phoneDigits.value = digits;

    // Update display
    input.value = formatPhone(phoneDigits.value);
}

const phoneError = computed(() => {
    const digits = phoneDigits.value;
    if (!digits) return '';
    if (digits.length < 10) return 'Nomor terlalu pendek. Minimal 10 angka ya.';
    if (digits.length > 13) return 'Nomor terlalu panjang. Maksimal 13 angka ya.';
    if (!/^08[0-9]{8,11}$/.test(digits)) return 'Nomor WhatsApp belum benar. Cek lagi ya.';
    return '';
});

const errors = ref<{ name?: string }>({});

const hasServerErrors = computed(() => Object.keys(form.errors).length > 0);
const serverErrorMessage = computed(() => Object.values(form.errors).join(' '));

const canConfirm = computed(() => {
    return !!name.value.trim() && !!phoneDigits.value && !phoneError.value;
});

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
    if (!phoneDigits.value) {
        errors.value.phone = 'Nomor WhatsApp wajib diisi ya.';
    } else if (phoneError.value) {
        errors.value.phone = phoneError.value;
    }
    return Object.keys(errors.value).length === 0 && !phoneError.value;
}

function goBack() {
    router.visit('/booking/datetime');
}

function handleConfirm() {
    if (!validate()) return;
    form.fill({
        name: name.value.trim(),
        phone: phoneDigits.value,
    });
    form.post(route('booking.store'));
}
</script>

<template>
    <Head title="Isi data diri" />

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
            <StepHeader :step="4" title="Isi data diri" :show-back="true" @back="goBack" />

            <p v-if="hasServerErrors" class="mt-4 rounded-card border border-error/30 bg-error/5 px-4 py-3 text-caption text-error">
                {{ serverErrorMessage }}
            </p>

            <div class="flex flex-col gap-4">
                <InputField label="Nama" v-model="name" placeholder="Nama kamu" required :error="errors.name" />

                <div class="flex flex-col gap-1.5">
                    <label class="text-label text-espresso">
                        Nomor WhatsApp
                        <span class="text-error">*</span>
                    </label>
                    <input
                        type="text"
                        inputmode="numeric"
                        autocomplete="tel"
                        :value="formatPhone(phoneDigits)"
                        placeholder="08xx xxxx xxxx"
                        class="h-12 rounded-card border border-sand bg-paper px-4 text-body text-espresso placeholder:text-mutedText/60 focus:border-brass focus:outline-none focus:ring-2 focus:ring-brass/40"
                        @input="handlePhoneInput"
                        @blur="phoneBlurred = true"
                    />
                    <p v-if="errors.phone || (phoneError && phoneBlurred)" class="text-caption text-error">
                        {{ errors.phone || phoneError }}
                    </p>
                </div>

                <p class="text-caption text-mutedText">Model potongan bisa kamu sampaikan langsung ke barber ya.</p>
            </div>

            <!-- Summary -->
            <div class="mt-6 rounded-card border border-sand bg-paper p-4">
                <h3 class="mb-3 text-label font-semibold text-espresso">Ringkasan booking</h3>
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
                        <span class="text-espresso">{{ name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-mutedText">WhatsApp</span>
                        <span class="text-espresso">{{ formatPhone(phoneDigits) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-sand pt-2">
                        <span class="font-semibold text-espresso">Total</span>
                        <span class="font-semibold text-espresso">{{ priceLabel }}</span>
                    </div>
                </div>
            </div>
        </main>

        <BottomActionBar :price-label="priceLabel" primary-label="Konfirmasi booking" :primary-disabled="!canConfirm" @primary="handleConfirm" />
    </div>
</template>
