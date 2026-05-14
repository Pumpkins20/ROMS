<script setup>
defineProps({
    padding: {
        type: String,
        default: 'default', // none, sm, default, lg
    },
    hover: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div
        :class="[
            'bg-white rounded-xl border border-slate-200 shadow-sm',
            hover && 'transition-all duration-200 hover:shadow-md hover:scale-[1.01]',
            {
                'p-0': padding === 'none',
                'p-4': padding === 'sm',
                'p-6': padding === 'default',
                'p-8': padding === 'lg',
            },
        ]"
    >
        <div v-if="$slots.header" class="mb-4 pb-4 border-b border-slate-100">
            <slot name="header" />
        </div>
        
        <slot />
        
        <div v-if="$slots.footer" class="mt-4 pt-4 border-t border-slate-100">
            <slot name="footer" />
        </div>
    </div>
</template>
