<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    CubeIcon, 
    ArrowLeftIcon, 
    PencilIcon, 
    PlusIcon, 
    MinusIcon,
    CalendarIcon,
    BeakerIcon,
} from '@heroicons/vue/24/outline';
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import Modal from '@/Components/UI/Modal.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormSelect from '@/Components/UI/FormSelect.vue';

const props = defineProps({
    bean: Object,
});

const showStockModal = ref(false);
const stockForm = useForm({
    amount: 0,
    operation: 'increase',
});

const stockOperations = [
    { value: 'increase', label: 'Increase Stock (Add)' },
    { value: 'decrease', label: 'Decrease Stock (Remove)' },
];

const updateStock = () => {
    stockForm.post(route('beans.updateStock', props.bean.id), {
        onSuccess: () => {
            showStockModal.value = false;
            stockForm.reset();
        },
    });
};

const getStockBadgeVariant = (stock) => {
    if (stock <= 0) return 'danger';
    if (stock < 5) return 'warning';
    return 'success';
};
</script>

<template>
    <Head :title="`Bean: ${bean.name}`" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                    <CubeIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ bean.name }}</h1>
                    <p class="text-sm text-slate-500">{{ bean.origin }} • {{ bean.varietas || 'Unknown Varietas' }}</p>
                </div>
            </div>
        </template>

        <template #actions>
            <div class="flex items-center space-x-3">
                <Link :href="route('beans.edit', bean.id)">
                    <Button variant="secondary">
                        <PencilIcon class="w-4 h-4 mr-2" />
                        Edit Bean
                    </Button>
                </Link>
                <Link :href="route('beans.index')">
                    <Button variant="ghost">
                        <ArrowLeftIcon class="w-4 h-4 mr-2" />
                        Back
                    </Button>
                </Link>
            </div>
        </template>

        <div class="max-w-7xl">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <StatCard
                    label="Current Stock"
                    :value="`${bean.stock} kg`"
                    :subtitle="bean.stock < 5 ? 'Low Stock!' : 'Available'"
                    :icon="CubeIcon"
                    :color="bean.stock < 5 ? 'red' : 'green'"
                />
                <StatCard
                    label="Density"
                    :value="bean.density ? `${bean.density} g/mL` : 'N/A'"
                    subtitle="Green bean density"
                    :icon="BeakerIcon"
                    color="blue"
                />
                <StatCard
                    label="Moisture"
                    :value="bean.moisture ? `${bean.moisture}%` : 'N/A'"
                    subtitle="Water content"
                    :icon="BeakerIcon"
                    color="amber"
                />
                <StatCard
                    label="Status"
                    :value="bean.status.charAt(0).toUpperCase() + bean.status.slice(1)"
                    :subtitle="bean.status === 'active' ? 'Ready to roast' : 'Inactive'"
                    :icon="CubeIcon"
                    :color="bean.status === 'active' ? 'green' : 'default'"
                />
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Bean Information Card -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Bean Information</h3>
                    </template>

                    <div class="space-y-4">
                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Bean Name</p>
                                <p class="mt-1 text-base font-semibold text-slate-900">{{ bean.name }}</p>
                            </div>
                        </div>

                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Origin Country</p>
                                <p class="mt-1 text-base text-slate-900">{{ bean.origin }}</p>
                            </div>
                        </div>

                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Varietas</p>
                                <p class="mt-1 text-base text-slate-900">{{ bean.varietas || '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Processing Method</p>
                                <p class="mt-1 text-base text-slate-900">{{ bean.process || '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Supplier</p>
                                <p class="mt-1 text-base text-slate-900">{{ bean.supplier || '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start justify-between py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Status</p>
                                <div class="mt-1">
                                    <Badge :variant="bean.status === 'active' ? 'success' : 'default'">
                                        {{ bean.status }}
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </div>
                </Card>

                <!-- Technical Specifications & Stock Management -->
                <div class="space-y-6">
                    <!-- Technical Specs Card -->
                    <Card>
                        <template #header>
                            <h3 class="text-lg font-semibold text-slate-900">Technical Specifications</h3>
                        </template>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Density</p>
                                    <p class="mt-1 text-base text-slate-900">
                                        {{ bean.density ? `${bean.density} g/mL` : '-' }}
                                    </p>
                                </div>
                                <BeakerIcon class="w-8 h-8 text-slate-300" />
                            </div>

                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Moisture Content</p>
                                    <p class="mt-1 text-base text-slate-900">
                                        {{ bean.moisture ? `${bean.moisture}%` : '-' }}
                                    </p>
                                </div>
                                <BeakerIcon class="w-8 h-8 text-slate-300" />
                            </div>

                            <div class="flex items-center justify-between py-3">
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Current Stock</p>
                                    <div class="mt-1 flex items-center space-x-2">
                                        <p class="text-2xl font-bold text-slate-900">
                                            {{ bean.stock }} kg
                                        </p>
                                        <Badge :variant="getStockBadgeVariant(bean.stock)" dot>
                                            {{ bean.stock < 5 ? 'Low Stock' : 'Available' }}
                                        </Badge>
                                    </div>
                                </div>
                                <Button @click="showStockModal = true" size="sm">
                                    Update
                                </Button>
                            </div>
                        </div>
                    </Card>

                    <!-- Metadata Card -->
                    <Card>
                        <template #header>
                            <h3 class="text-lg font-semibold text-slate-900">Metadata</h3>
                        </template>

                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <CalendarIcon class="w-5 h-5 text-slate-400 mt-0.5" />
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Created At</p>
                                    <p class="mt-1 text-sm text-slate-900">
                                        {{ new Date(bean.created_at).toLocaleString('en-US', {
                                            dateStyle: 'long',
                                            timeStyle: 'short'
                                        }) }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start space-x-3">
                                <CalendarIcon class="w-5 h-5 text-slate-400 mt-0.5" />
                                <div>
                                    <p class="text-sm font-medium text-slate-500">Last Updated</p>
                                    <p class="mt-1 text-sm text-slate-900">
                                        {{ new Date(bean.updated_at).toLocaleString('en-US', {
                                            dateStyle: 'long',
                                            timeStyle: 'short'
                                        }) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </Card>
                </div>
            </div>

            <!-- Notes Section -->
            <Card v-if="bean.notes" class="mt-6">
                <template #header>
                    <h3 class="text-lg font-semibold text-slate-900">Additional Notes</h3>
                </template>
                <div class="prose prose-slate max-w-none">
                    <p class="text-slate-700 whitespace-pre-line">{{ bean.notes }}</p>
                </div>
            </Card>
        </div>

        <!-- Stock Update Modal -->
        <Modal
            :show="showStockModal"
            @close="showStockModal = false"
            max-width="md"
        >
            <template #title>
                Update Stock
            </template>

            <form @submit.prevent="updateStock" class="space-y-6">
                <FormSelect
                    v-model="stockForm.operation"
                    label="Operation"
                    :options="stockOperations"
                    required
                />

                <FormInput
                    v-model="stockForm.amount"
                    label="Amount (kg)"
                    type="number"
                    step="0.01"
                    placeholder="e.g., 10"
                    :error="stockForm.errors.amount"
                    required
                />

                <div class="flex items-center space-x-2 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-amber-800">
                            Current stock: <span class="font-semibold">{{ bean.stock }} kg</span>
                        </p>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex items-center justify-end space-x-3">
                    <Button
                        @click="showStockModal = false"
                        variant="ghost"
                        type="button"
                    >
                        Cancel
                    </Button>
                    <Button
                        @click="updateStock"
                        :loading="stockForm.processing"
                        :disabled="stockForm.processing"
                    >
                        <component
                            :is="stockForm.operation === 'increase' ? PlusIcon : MinusIcon"
                            class="w-4 h-4 mr-2"
                        />
                        Update Stock
                    </Button>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>

