<script setup lang="ts">
defineProps<{
    label: string;
    modelValue: string;
    type?: string;
    placeholder?: string;
    required?: boolean;
    error?: string;
    inputmode?: string;
    autocomplete?: string;
    maxlength?: number;
}>();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();
</script>

<template>
    <div class="flex flex-col gap-1.5">
        <label class="text-label text-espresso">
            {{ label }}
            <span v-if="required" class="text-error">*</span>
        </label>
        <input
            :type="type || 'text'"
            :value="modelValue"
            :placeholder="placeholder"
            :inputmode="inputmode"
            :autocomplete="autocomplete"
            :maxlength="maxlength"
            class="h-12 rounded-card border border-sand bg-paper px-4 text-body text-espresso placeholder:text-muted-foreground focus:border-brass focus:outline-none focus:ring-2 focus:ring-brass/40"
            @input="emit('update:modelValue', ($event.target as HTMLInputElement).value)"
        />
        <p v-if="error" class="text-caption text-error">{{ error }}</p>
    </div>
</template>
