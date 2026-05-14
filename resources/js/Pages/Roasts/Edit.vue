<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

// UI Components
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormSelect from '@/Components/UI/FormSelect.vue';
import FormTextarea from '@/Components/UI/FormTextarea.vue';

// Heroicons
import {
    FireIcon,
    ArrowLeftIcon,
    ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    roastBatch: Object,
    beans: Array,
});

const form = useForm({
    bean_id: props.roastBatch.bean_id,
    roast_date: props.roastBatch.roast_date,
    weight_in: props.roastBatch.weight_in,
    weight_out: props.roastBatch.weight_out,
    duration: props.roastBatch.duration,
    first_crack_time: props.roastBatch.first_crack_time,
    second_crack_time: props.roastBatch.second_crack_time,
    notes: props.roastBatch.notes,
});

const submit = () => {
    form.put(route('roasts.update', props.roastBatch.id));
};

const beanOptions = computed(() => {
    return props.beans.map(bean => ({
        value: bean.id,
        label: `${bean.name} (${bean.origin})`
    }));
});

const isLocked = computed(() => props.roastBatch.status !== 'pending');
</script>

<template>
    <Head title="Edit Roast Batch" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                    <FireIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h1 class="text-2xl font-bold text-slate-900">Edit: {{ roastBatch.batch_code }}</h1>
                        <Badge :variant="roastBatch.status === 'pending' ? 'amber' : roastBatch.status === 'roasting' ? 'blue' : 'green'" dot>
                            {{ roastBatch.status }}
                        </Badge>
                    </div>
                    <p class="text-sm text-slate-500">Update roast batch details</p>
                </div>
            </div>
        </template>

        <template #actions>
            <Link :href="route('roasts.index')">
                <Button variant="ghost">
                    <ArrowLeftIcon class="w-4 h-4 mr-2" />
                    Back
                </Button>
            </Link>
        </template>

        <div class="max-w-4xl">
            <!-- Warning if not pending -->
            <div v-if="isLocked" class="mb-6 bg-amber-50 border-l-4 border-amber-500 rounded-lg p-6">
                <div class="flex items-start space-x-3">
                    <ExclamationTriangleIcon class="w-6 h-6 text-amber-500 flex-shrink-0 mt-0.5" />
                    <div>
                        <h4 class="font-semibold text-amber-900 mb-1">Limited Editing</h4>
                        <p class="text-sm text-amber-800">
                            Some fields are locked because this roast is no longer in "Pending" status. 
                            Only bean selection and weight input can be changed for pending roasts.
                        </p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Basic Information -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Basic Information</h3>
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <FormSelect
                            v-model="form.bean_id"
                            label="Select Bean"
                            :options="beanOptions"
                            :error="form.errors.bean_id"
                            :disabled="isLocked"
                            required
                        />

                        <FormInput
                            v-model="form.roast_date"
                            label="Roast Date"
                            type="date"
                            :error="form.errors.roast_date"
                            required
                        />

                        <FormInput
                            v-model="form.weight_in"
                            label="Weight In (kg)"
                            type="number"
                            step="0.01"
                            :error="form.errors.weight_in"
                            :disabled="isLocked"
                            required
                        />

                        <FormInput
                            v-model="form.weight_out"
                            label="Weight Out (kg)"
                            type="number"
                            step="0.01"
                            placeholder="e.g., 8.2"
                            :error="form.errors.weight_out"
                        />
                    </div>
                </Card>

                <!-- Roasting Metrics -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Roasting Metrics</h3>
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <FormInput
                            v-model="form.duration"
                            label="Duration (minutes)"
                            type="number"
                            placeholder="e.g., 12"
                            :error="form.errors.duration"
                        />

                        <FormInput
                            v-model="form.first_crack_time"
                            label="First Crack (seconds)"
                            type="number"
                            placeholder="e.g., 540"
                            :error="form.errors.first_crack_time"
                        />

                        <FormInput
                            v-model="form.second_crack_time"
                            label="Second Crack (seconds)"
                            type="number"
                            placeholder="e.g., 620"
                            :error="form.errors.second_crack_time"
                        />
                    </div>
                </Card>

                <!-- Notes -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Additional Notes</h3>
                    </template>

                    <FormTextarea
                        v-model="form.notes"
                        label="Notes"
                        :rows="4"
                        placeholder="Any notes about this roast batch..."
                        :error="form.errors.notes"
                    />
                </Card>

                <!-- Submit Button -->
                <div class="flex items-center justify-end space-x-3">
                    <Link :href="route('roasts.index')">
                        <Button variant="ghost" type="button">
                            Cancel
                        </Button>
                    </Link>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        :disabled="form.processing"
                    >
                        Update Roast Batch
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
