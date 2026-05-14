<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    bean: Object,
});

const form = useForm({
    name: props.bean.name,
    origin: props.bean.origin,
    varietas: props.bean.varietas,
    process: props.bean.process,
    density: props.bean.density,
    moisture: props.bean.moisture,
    stock: props.bean.stock,
    supplier: props.bean.supplier,
    notes: props.bean.notes,
    status: props.bean.status,
});

const submit = () => {
    form.put(route('beans.update', props.bean.id));
};
</script>

<template>
    <Head title="Edit Bean" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Bean: {{ bean.name }}</h2>
                <Link
                    :href="route('beans.index')"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                >
                    Back to Beans
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name -->
                                <div>
                                    <InputLabel for="name" value="Bean Name *" />
                                    <TextInput
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                    />
                                    <InputError class="mt-2" :message="form.errors.name" />
                                </div>

                                <!-- Origin -->
                                <div>
                                    <InputLabel for="origin" value="Origin Country *" />
                                    <TextInput
                                        id="origin"
                                        v-model="form.origin"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                    />
                                    <InputError class="mt-2" :message="form.errors.origin" />
                                </div>

                                <!-- Varietas -->
                                <div>
                                    <InputLabel for="varietas" value="Varietas" />
                                    <TextInput
                                        id="varietas"
                                        v-model="form.varietas"
                                        type="text"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError class="mt-2" :message="form.errors.varietas" />
                                </div>

                                <!-- Process -->
                                <div>
                                    <InputLabel for="process" value="Processing Method" />
                                    <select
                                        id="process"
                                        v-model="form.process"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    >
                                        <option value="">Select Process</option>
                                        <option value="Natural">Natural</option>
                                        <option value="Washed">Washed</option>
                                        <option value="Honey">Honey</option>
                                        <option value="Semi-Washed">Semi-Washed</option>
                                        <option value="Anaerobic">Anaerobic</option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.process" />
                                </div>

                                <!-- Density -->
                                <div>
                                    <InputLabel for="density" value="Density (g/mL)" />
                                    <TextInput
                                        id="density"
                                        v-model="form.density"
                                        type="number"
                                        step="0.01"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError class="mt-2" :message="form.errors.density" />
                                </div>

                                <!-- Moisture -->
                                <div>
                                    <InputLabel for="moisture" value="Moisture (%)" />
                                    <TextInput
                                        id="moisture"
                                        v-model="form.moisture"
                                        type="number"
                                        step="0.01"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError class="mt-2" :message="form.errors.moisture" />
                                </div>

                                <!-- Stock -->
                                <div>
                                    <InputLabel for="stock" value="Stock (kg) *" />
                                    <TextInput
                                        id="stock"
                                        v-model="form.stock"
                                        type="number"
                                        step="0.01"
                                        class="mt-1 block w-full"
                                        required
                                    />
                                    <InputError class="mt-2" :message="form.errors.stock" />
                                </div>

                                <!-- Supplier -->
                                <div>
                                    <InputLabel for="supplier" value="Supplier" />
                                    <TextInput
                                        id="supplier"
                                        v-model="form.supplier"
                                        type="text"
                                        class="mt-1 block w-full"
                                    />
                                    <InputError class="mt-2" :message="form.errors.supplier" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <InputLabel for="status" value="Status" />
                                    <select
                                        id="status"
                                        v-model="form.status"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    >
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.status" />
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <InputLabel for="notes" value="Notes" />
                                <textarea
                                    id="notes"
                                    v-model="form.notes"
                                    rows="4"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                ></textarea>
                                <InputError class="mt-2" :message="form.errors.notes" />
                            </div>

                            <!-- Submit Button -->
                            <div class="flex items-center justify-end">
                                <PrimaryButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update Bean
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
