<script setup>
import Card from './Card.vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    loading: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <Card padding="none">
        <div class="p-6 pb-2">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        {{ title }}
                    </h3>
                    <p v-if="subtitle" class="mt-1 text-sm text-slate-500">
                        {{ subtitle }}
                    </p>
                </div>
                <slot name="actions" />
            </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="p-6 flex items-center justify-center h-64">
            <div class="text-center">
                <svg
                    class="animate-spin h-8 w-8 text-amber-500 mx-auto"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle
                        class="opacity-25"
                        cx="12"
                        cy="12"
                        r="10"
                        stroke="currentColor"
                        stroke-width="4"
                    ></circle>
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    ></path>
                </svg>
                <p class="mt-2 text-sm text-slate-500">Loading chart...</p>
            </div>
        </div>

        <!-- Chart Content -->
        <div v-else class="p-6 pt-2">
            <slot />
        </div>
    </Card>
</template>
