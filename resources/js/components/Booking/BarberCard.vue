<script setup lang="ts">
import type { Barber } from '@/types/booking';
import { computed } from 'vue';

const props = defineProps<{
    barber: Barber;
    selected: boolean;
    disabled: boolean;
}>();

const emit = defineEmits<{
    select: [barber: Barber];
}>();

const initials = computed(() => {
    if (props.barber.isAnyone) return '★';
    return props.barber.name.charAt(0).toUpperCase();
});
</script>

<template>
    <button
        type="button"
        class="flex min-h-[72px] w-full items-center gap-3 rounded-card border px-4 py-3 text-left transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass disabled:cursor-not-allowed"
        :class="[
            disabled
                ? 'border-sand bg-sand text-muted-foreground'
                : selected
                  ? 'border-brass bg-paper ring-1 ring-inset ring-brass'
                  : 'border-sand bg-paper',
        ]"
        :disabled="disabled"
        :aria-disabled="disabled"
        @click="!disabled && emit('select', barber)"
    >
        <span
            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-label font-semibold"
            :class="disabled ? 'border border-leather/30 bg-leather/10 text-muted-foreground' : 'bg-leather text-paper'"
        >
            {{ initials }}
        </span>
        <div class="flex min-w-0 flex-1 flex-col justify-center gap-0.5">
            <span class="text-label font-semibold" :class="disabled ? 'text-muted-foreground' : 'text-espresso'">{{ barber.name }}</span>
            <span class="text-caption" :class="disabled ? 'text-muted-foreground' : 'text-mutedText'">
                {{ disabled ? 'Tidak masuk hari ini' : barber.isAnyone ? 'Jadwal paling cepat' : barber.specialty }}
            </span>
        </div>
        <span v-if="selected && !disabled" class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brass">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.5 6L5 8.5L9.5 3.5" stroke="#FFFBF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
    </button>
</template>
