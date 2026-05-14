<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CubeIcon, ArrowLeftIcon } from '@heroicons/vue/24/outline';
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormSelect from '@/Components/UI/FormSelect.vue';
import FormTextarea from '@/Components/UI/FormTextarea.vue';

const form = useForm({
    name: '',
    origin: '',
    varietas: '',
    process: '',
    density: '',
    moisture: '',
    stock: 0,
    supplier: '',
    notes: '',
    status: 'active',
});

const processOptions = [
    { value: '', label: 'Select Process' },
    { value: 'Natural', label: 'Natural' },
    { value: 'Washed', label: 'Washed' },
    { value: 'Honey', label: 'Honey' },
    { value: 'Semi-Washed', label: 'Semi-Washed' },
    { value: 'Anaerobic', label: 'Anaerobic' },
];

const statusOptions = [
    { value: 'active', label: 'Active' },
    { value: 'inactive', label: 'Inactive' },
];

const submit = () => {
    form.post(route('beans.store'));
};
</script>

<template>
    <Head title="Create Bean" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <CubeIcon class="w-6 h-6 text-amber-600" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Add New Bean</h1>
                    <p class="text-sm text-slate-500">Create a new coffee bean entry</p>
                </div>
            </div>
        </template>

        <template #actions>
            <Link :href="route('beans.index')">
                <Button variant="secondary">
                    <ArrowLeftIcon class="w-4 h-4 mr-2" />
                    Back to Beans
                </Button>
            </Link>
        </template>

        <div class="max-w-4xl">
            <Card>
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Basic Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <FormInput
                                v-model="form.name"
                                label="Bean Name"
                                placeholder="e.g., Ethiopia Yirgacheffe"
                                :error="form.errors.name"
                                required
                            />

                            <FormInput
                                v-model="form.origin"
                                label="Origin Country"
                                placeholder="e.g., Ethiopia"
                                :error="form.errors.origin"
                                required
                            />

                            <FormInput
                                v-model="form.varietas"
                                label="Varietas"
                                placeholder="e.g., Heirloom, Typica"
                                :error="form.errors.varietas"
                            />

                            <FormSelect
                                v-model="form.process"
                                label="Processing Method"
                                :options="processOptions"
                                :error="form.errors.process"
                            />
                        </div>
                    </div>

                    <!-- Technical Details -->
                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Technical Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <FormInput
                                v-model="form.density"
                                label="Density (g/mL)"
                                type="number"
                                step="0.01"
                                placeholder="e.g., 0.68"
                                :error="form.errors.density"
                            />

                            <FormInput
                                v-model="form.moisture"
                                label="Moisture (%)"
                                type="number"
                                step="0.01"
                                placeholder="e.g., 11.5"
                                :error="form.errors.moisture"
                            />

                            <FormInput
                                v-model="form.stock"
                                label="Initial Stock (kg)"
                                type="number"
                                step="0.01"
                                placeholder="e.g., 50"
                                :error="form.errors.stock"
                                required
                            />
                        </div>
                    </div>

                    <!-- Supplier & Status -->
                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Supplier & Status</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <FormInput
                                v-model="form.supplier"
                                label="Supplier"
                                placeholder="e.g., ABC Coffee Importers"
                                :error="form.errors.supplier"
                            />

                            <FormSelect
                                v-model="form.status"
                                label="Status"
                                :options="statusOptions"
                                :error="form.errors.status"
                            />
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="pt-6 border-t border-slate-200">
                        <h3 class="text-lg font-semibold text-slate-900 mb-4">Additional Notes</h3>
                        <FormTextarea
                            v-model="form.notes"
                            label="Notes"
                            placeholder="Additional notes about this bean..."
                            :rows="4"
                            :error="form.errors.notes"
                        />
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-6 border-t border-slate-200 flex items-center justify-end space-x-3">
                        <Link :href="route('beans.index')">
                            <Button variant="ghost" type="button">
                                Cancel
                            </Button>
                        </Link>
                        <Button
                            type="submit"
                            :loading="form.processing"
                            :disabled="form.processing"
                        >
                            Create Bean
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    </AppLayout>
</template>

