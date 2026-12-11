<script setup lang="ts">
defineProps<{
    dates: { value: string; label: string; day: string }[];
    selected: string | null;
}>();

const emit = defineEmits<{
    select: [date: string];
}>();
</script>

<template>
    <div class="flex gap-2 overflow-x-auto pb-2 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <button
            v-for="d in dates"
            :key="d.value"
            type="button"
            class="flex min-w-[64px] shrink-0 flex-col items-center gap-1 rounded-card border px-3 py-3 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass"
            :class="selected === d.value ? 'border-walnut bg-walnut text-paper' : 'border-sand bg-paper text-espresso'"
            @click="emit('select', d.value)"
        >
            <span class="text-caption font-semibold">{{ d.day }}</span>
            <span class="text-label">{{ d.label }}</span>
        </button>
    </div>
</template>
