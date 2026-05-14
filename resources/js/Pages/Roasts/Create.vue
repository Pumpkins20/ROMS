<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

// UI Components
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormSelect from '@/Components/UI/FormSelect.vue';
import FormTextarea from '@/Components/UI/FormTextarea.vue';

// Heroicons
import {
    FireIcon,
    ArrowLeftIcon,
    InformationCircleIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    beans: Array,
});

const form = useForm({
    bean_id: '',
    roast_date: new Date().toISOString().split('T')[0],
    weight_in: '',
    status: 'pending',
    notes: '',
});

const submit = () => {
    form.post(route('roasts.store'));
};

const beanOptions = computed(() => {
    return [
        { value: '', label: 'Choose a bean...' },
        ...props.beans.map(bean => ({
            value: bean.id,
            label: `${bean.name} (${bean.origin}) - Stock: ${bean.stock} kg`
        }))
    ];
});

const statusOptions = [
    { value: 'pending', label: 'Pending' },
    { value: 'roasting', label: 'Start Roasting Now' },
];
</script>

<template>
    <Head title="Create Roast Batch" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                    <FireIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Create New Roast Batch</h1>
                    <p class="text-sm text-slate-500">Start a new roasting operation</p>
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
                            placeholder="e.g., 5.5"
                            :error="form.errors.weight_in"
                            required
                        >
                            <template #hint>
                                The amount of green beans to roast. Stock will be deducted when roasting starts.
                            </template>
                        </FormInput>

                        <FormSelect
                            v-model="form.status"
                            label="Initial Status"
                            :options="statusOptions"
                            :error="form.errors.status"
                        >
                            <template #hint>
                                Choose "Start Roasting Now" to immediately deduct stock.
                            </template>
                        </FormSelect>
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
                        placeholder="Any additional notes about this roast batch..."
                        :error="form.errors.notes"
                    />
                </Card>

                <!-- Workflow Info -->
                <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <InformationCircleIcon class="w-6 h-6 text-blue-500 flex-shrink-0 mt-0.5" />
                        <div>
                            <h4 class="font-semibold text-blue-900 mb-2">Roasting Workflow</h4>
                            <ul class="text-sm text-blue-800 space-y-1.5">
                                <li class="flex items-start">
                                    <span class="font-semibold mr-2">•</span>
                                    <div>
                                        <span class="font-semibold">Pending:</span> 
                                        <span class="text-blue-700">Roast is scheduled but not started yet.</span>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <span class="font-semibold mr-2">•</span>
                                    <div>
                                        <span class="font-semibold">Roasting:</span> 
                                        <span class="text-blue-700">Roast is in progress. Bean stock is deducted.</span>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <span class="font-semibold mr-2">•</span>
                                    <div>
                                        <span class="font-semibold">Done:</span> 
                                        <span class="text-blue-700">Roast is completed. Weight loss is calculated.</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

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
                        Create Roast Batch
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
