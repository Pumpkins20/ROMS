<script setup>
defineProps({
    label: {
        type: String,
        required: true,
    },
    value: {
        type: [String, Number],
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    icon: {
        type: Object,
        default: null,
    },
    trend: {
        type: String,
        default: '', // 'up', 'down', or ''
    },
    trendValue: {
        type: String,
        default: '',
    },
    color: {
        type: String,
        default: 'amber', // amber, green, blue, red
    },
});
</script>

<template>
    <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all duration-200 hover:scale-[1.02]">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <p class="text-sm font-medium text-slate-600">{{ label }}</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ value }}</p>
                <p v-if="subtitle" class="mt-1 text-sm text-slate-500">
                    {{ subtitle }}
                </p>
                
                <!-- Trend Indicator -->
                <div v-if="trend" class="mt-2 flex items-center space-x-1">
                    <svg
                        v-if="trend === 'up'"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor"
                        class="w-4 h-4 text-green-500"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" />
                    </svg>
                    <svg
                        v-else-if="trend === 'down'"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor"
                        class="w-4 h-4 text-red-500"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                    </svg>
                    <span
                        :class="[
                            'text-xs font-medium',
                            trend === 'up' ? 'text-green-600' : 'text-red-600',
                        ]"
                    >
                        {{ trendValue }}
                    </span>
                </div>
            </div>

            <!-- Icon -->
            <div
                v-if="icon"
                :class="[
                    'w-12 h-12 rounded-lg flex items-center justify-center',
                    color === 'amber' && 'bg-amber-100',
                    color === 'green' && 'bg-green-100',
                    color === 'blue' && 'bg-blue-100',
                    color === 'red' && 'bg-red-100',
                ]"
            >
                <component
                    :is="icon"
                    :class="[
                        'w-6 h-6',
                        color === 'amber' && 'text-amber-600',
                        color === 'green' && 'text-green-600',
                        color === 'blue' && 'text-blue-600',
                        color === 'red' && 'text-red-600',
                    ]"
                />
            </div>
        </div>
    </div>
</template>
