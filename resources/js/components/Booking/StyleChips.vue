<script setup lang="ts">
defineProps<{
    options: string[];
    selected: string | null;
}>();

const emit = defineEmits<{
    select: [value: string | null];
}>();
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <button
            v-for="opt in options"
            :key="opt"
            type="button"
            class="rounded-pill border px-4 py-2 text-label transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass"
            :class="selected === opt ? 'border-walnut bg-walnut text-paper' : 'border-sand bg-paper text-espresso'"
            @click="emit('select', selected === opt ? null : opt)"
        >
            {{ opt }}
        </button>
    </div>
</template>
