<script setup lang="ts">
import type { Service } from '@/types/booking';

defineProps<{
    service: Service;
    selected: boolean;
}>();

const emit = defineEmits<{
    select: [service: Service];
}>();
</script>

<template>
    <button
        type="button"
        class="flex min-h-[108px] w-full items-center justify-between gap-3 rounded-card border px-4 py-4 text-left transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass"
        :class="selected ? 'border-brass bg-paper ring-1 ring-inset ring-brass' : 'border-sand bg-paper'"
        @click="emit('select', service)"
    >
        <div class="flex min-w-0 flex-1 flex-col justify-center gap-1">
            <div class="flex items-center gap-2">
                <span class="text-label font-semibold text-espresso">{{ service.name }}</span>
                <span v-if="service.badge" class="rounded-chip bg-sand px-2 py-0.5 text-caption text-espresso">
                    {{ service.badge }}
                </span>
            </div>
            <span class="text-caption text-mutedText">{{ service.description }}</span>
        </div>
        <div class="flex shrink-0 flex-col items-end justify-center gap-0.5">
            <span class="text-label font-semibold text-espresso">Rp{{ service.price.toLocaleString('id-ID') }}</span>
            <span class="text-caption text-mutedText">{{ service.duration }} mnt</span>
        </div>
        <span
            class="ml-2 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2"
            :class="selected ? 'border-brass bg-brass' : 'border-sand'"
        >
            <svg v-if="selected" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.5 6L5 8.5L9.5 3.5" stroke="#FFFBF5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </span>
    </button>
</template>
