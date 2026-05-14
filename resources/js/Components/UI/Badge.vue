<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'default', // default, success, warning, danger, info, amber
    },
    size: {
        type: String,
        default: 'md', // sm, md, lg
    },
    dot: {
        type: Boolean,
        default: false,
    },
});

const badgeClasses = computed(() => {
    const base = 'inline-flex items-center font-medium rounded-full';
    
    const variants = {
        default: 'bg-slate-100 text-slate-700',
        success: 'bg-green-100 text-green-700',
        warning: 'bg-orange-100 text-orange-700',
        danger: 'bg-red-100 text-red-700',
        info: 'bg-blue-100 text-blue-700',
        amber: 'bg-amber-100 text-amber-700',
    };
    
    const sizes = {
        sm: 'px-2 py-0.5 text-xs',
        md: 'px-2.5 py-1 text-xs',
        lg: 'px-3 py-1.5 text-sm',
    };
    
    return `${base} ${variants[props.variant]} ${sizes[props.size]}`;
});
</script>

<template>
    <span :class="badgeClasses">
        <span
            v-if="dot"
            :class="[
                'mr-1.5 h-2 w-2 rounded-full',
                variant === 'success' && 'bg-green-500',
                variant === 'warning' && 'bg-orange-500',
                variant === 'danger' && 'bg-red-500',
                variant === 'info' && 'bg-blue-500',
                variant === 'amber' && 'bg-amber-500',
                variant === 'default' && 'bg-slate-500',
            ]"
        />
        <slot />
    </span>
</template>
