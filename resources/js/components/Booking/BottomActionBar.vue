<script setup lang="ts">
defineProps<{
    priceLabel?: string;
    primaryLabel: string;
    secondaryLabel?: string;
    primaryDisabled?: boolean;
}>();

const emit = defineEmits<{
    primary: [];
    secondary: [];
}>();
</script>

<template>
    <div class="fixed bottom-0 left-0 right-0 z-10 border-t border-sand bg-linen/95 pb-[env(safe-area-inset-bottom)] backdrop-blur-sm">
        <div class="mx-auto flex max-w-content flex-col gap-3 px-5 py-4">
            <div v-if="priceLabel" class="flex items-center justify-between text-label text-espresso">
                <span class="text-mutedText">Total</span>
                <span class="font-semibold">{{ priceLabel }}</span>
            </div>
            <button
                type="button"
                class="flex h-[52px] w-full items-center justify-center rounded-pill bg-walnut text-body font-semibold text-paper transition-colors hover:bg-espresso focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass disabled:cursor-not-allowed disabled:bg-sand disabled:text-muted-foreground"
                :disabled="primaryDisabled"
                @click="emit('primary')"
            >
                {{ primaryLabel }}
            </button>
            <button
                v-if="secondaryLabel"
                type="button"
                class="flex h-[52px] w-full items-center justify-center rounded-pill border border-walnut bg-paper text-body font-semibold text-walnut transition-colors hover:bg-sand/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brass"
                @click="emit('secondary')"
            >
                {{ secondaryLabel }}
            </button>
        </div>
    </div>
</template>
