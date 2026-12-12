<script setup lang="ts">
defineProps<{
    time: string;
    available: boolean;
    selected: boolean;
}>();

const emit = defineEmits<{
    select: [time: string];
}>();
</script>

<template>
    <button
        type="button"
        class="flex h-11 items-center justify-center rounded-chip border text-label transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass disabled:cursor-not-allowed"
        :class="[
            selected
                ? 'border-walnut bg-walnut text-paper'
                : available
                  ? 'border-sand bg-paper text-espresso hover:bg-sand/40'
                  : 'border-sand bg-sand text-muted-foreground line-through',
        ]"
        :disabled="!available"
        @click="available && emit('select', time)"
    >
        {{ time }}
    </button>
</template>
