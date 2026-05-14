<script setup>
defineProps({
    modelValue: [String, Number],
    label: String,
    error: String,
    placeholder: String,
    required: Boolean,
    type: {
        type: String,
        default: 'text',
    },
    step: String,
});

defineEmits(['update:modelValue']);
</script>

<template>
    <div>
        <label v-if="label" class="block text-sm font-medium text-slate-700 mb-2">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>
        <input
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
            :type="type"
            :step="step"
            :required="required"
            :placeholder="placeholder"
            :class="[
                'w-full px-4 py-2.5 border rounded-lg transition-colors',
                error
                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500'
                    : 'border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500',
            ]"
        />
        <p v-if="error" class="mt-1.5 text-sm text-red-600">{{ error }}</p>
    </div>
</template>
