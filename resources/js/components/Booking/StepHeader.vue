<script setup lang="ts">
defineProps<{
    step: number;
    total?: number;
    title: string;
    showBack?: boolean;
}>();

const emit = defineEmits<{
    back: [];
}>();

const totalSteps = 4;
</script>

<template>
    <header class="mb-6">
        <div class="mb-3 flex items-center justify-between">
            <button
                v-if="showBack"
                type="button"
                class="flex h-11 w-11 items-center justify-center rounded-full text-espresso transition-colors hover:bg-sand/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass"
                aria-label="Kembali"
                @click="emit('back')"
            >
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.5 5L7.5 10L12.5 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <span v-else class="h-11 w-11" />
            <span class="text-caption text-mutedText">Langkah {{ step }} dari {{ total ?? totalSteps }}</span>
            <span class="h-11 w-11" />
        </div>
        <div class="mb-4 flex gap-2">
            <span
                v-for="i in total ?? totalSteps"
                :key="i"
                class="h-1.5 flex-1 rounded-full transition-colors"
                :class="i <= step ? 'bg-brass' : 'bg-sand'"
            />
        </div>
        <h1 class="font-serif text-page-title text-espresso">{{ title }}</h1>
    </header>
</template>
