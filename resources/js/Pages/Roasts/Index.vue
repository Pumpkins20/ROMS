<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

// UI Components
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import EmptyState from '@/Components/UI/EmptyState.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormSelect from '@/Components/UI/FormSelect.vue';

// Heroicons
import {
    FireIcon,
    PlusIcon,
    EyeIcon,
    PencilIcon,
    TrashIcon,
    PlayIcon,
    CheckCircleIcon,
    ClockIcon,
    ScaleIcon,
    BeakerIcon,
    ChartBarIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    roastBatches: Object,
    beans: Array,
    filters: Object,
    statistics: Object,
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const beanFilter = ref(props.filters.bean_id || '');

const filterRoasts = () => {
    router.get('/roasts', {
        search: search.value,
        status: statusFilter.value,
        bean_id: beanFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const deleteRoast = (id) => {
    if (confirm('Are you sure you want to delete this roast batch? This will return the beans to stock.')) {
        router.delete(`/roasts/${id}`);
    }
};

const getStatusBadgeVariant = (status) => {
    const variants = {
        'pending': 'amber',
        'roasting': 'blue',
        'done': 'green',
    };
    return variants[status] || 'default';
};

const startRoasting = (id) => {
    if (confirm('Start roasting this batch? Bean stock will be deducted.')) {
        router.post(`/roasts/${id}/start`);
    }
};

const beanOptions = computed(() => {
    return [
        { value: '', label: 'All Beans' },
        ...props.beans.map(bean => ({
            value: bean.id,
            label: bean.name
        }))
    ];
});

const statusOptions = [
    { value: '', label: 'All Status' },
    { value: 'pending', label: 'Pending' },
    { value: 'roasting', label: 'Roasting' },
    { value: 'done', label: 'Done' },
];
</script>

<template>
    <Head title="Roast Batches" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                    <FireIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Roast Batches</h1>
                    <p class="text-sm text-slate-500">Manage and monitor roasting operations</p>
                </div>
            </div>
        </template>

        <template #actions>
            <Link :href="route('roasts.create')">
                <Button>
                    <PlusIcon class="w-4 h-4 mr-2" />
                    New Roast Batch
                </Button>
            </Link>
        </template>

        <div class="max-w-7xl">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <StatCard
                    label="Total Roasts"
                    :value="statistics.total_roasts.toString()"
                    subtitle="All time batches"
                    :icon="FireIcon"
                    color="default"
                />
                <StatCard
                    label="Completed"
                    :value="statistics.completed_roasts.toString()"
                    subtitle="Successfully finished"
                    :icon="CheckCircleIcon"
                    color="green"
                />
                <StatCard
                    label="Active Roasts"
                    :value="statistics.active_roasts.toString()"
                    subtitle="Currently roasting"
                    :icon="ClockIcon"
                    color="blue"
                />
                <StatCard
                    label="Avg Weight Loss"
                    :value="`${statistics.avg_weight_loss}%`"
                    subtitle="Average reduction"
                    :icon="ChartBarIcon"
                    color="amber"
                />
            </div>

            <!-- Filters Card -->
            <Card class="mb-8">
                <template #header>
                    <h3 class="text-lg font-semibold text-slate-900">Filter & Search</h3>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <FormInput
                        v-model="search"
                        @keyup.enter="filterRoasts"
                        label="Search"
                        placeholder="Search by batch code..."
                    />

                    <FormSelect
                        v-model="statusFilter"
                        @change="filterRoasts"
                        label="Status"
                        :options="statusOptions"
                    />

                    <FormSelect
                        v-model="beanFilter"
                        @change="filterRoasts"
                        label="Bean"
                        :options="beanOptions"
                    />

                    <div class="flex items-end">
                        <Button
                            @click="filterRoasts"
                            variant="secondary"
                            class="w-full"
                        >
                            Apply Filters
                        </Button>
                    </div>
                </div>
            </Card>

            <!-- Roasts Table/List -->
            <Card v-if="roastBatches.data.length > 0">
                <template #header>
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">Roast Batches</h3>
                        <span class="text-sm text-slate-500">
                            {{ roastBatches.total }} total batches
                        </span>
                    </div>
                </template>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Batch Code
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Bean
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Weight In
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Weight Out
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Loss %
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            <tr v-for="roast in roastBatches.data" :key="roast.id" class="hover:bg-slate-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 w-8 h-8 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center">
                                            <FireIcon class="w-4 h-4 text-white" />
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-sm font-semibold text-slate-900">{{ roast.batch_code }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900">{{ roast.bean.name }}</div>
                                    <div class="text-xs text-slate-500">{{ roast.bean.origin }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">
                                    {{ new Date(roast.roast_date).toLocaleDateString('en-US', { 
                                        month: 'short', 
                                        day: 'numeric', 
                                        year: 'numeric' 
                                    }) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center text-sm text-slate-900">
                                        <ScaleIcon class="w-4 h-4 text-blue-400 mr-1" />
                                        {{ roast.weight_in }} kg
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div v-if="roast.weight_out" class="flex items-center text-sm text-slate-900">
                                        <ScaleIcon class="w-4 h-4 text-green-400 mr-1" />
                                        {{ roast.weight_out }} kg
                                    </div>
                                    <span v-else class="text-sm text-slate-400">-</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div v-if="roast.weight_loss_percent" class="flex items-center">
                                        <BeakerIcon class="w-4 h-4 text-amber-400 mr-1" />
                                        <span
                                            class="text-sm font-semibold"
                                            :class="{
                                                'text-green-600': parseFloat(roast.weight_loss_percent) < 15,
                                                'text-amber-600': parseFloat(roast.weight_loss_percent) >= 15 && parseFloat(roast.weight_loss_percent) < 20,
                                                'text-red-600': parseFloat(roast.weight_loss_percent) >= 20
                                            }"
                                        >
                                            {{ roast.weight_loss_percent }}%
                                        </span>
                                    </div>
                                    <span v-else class="text-sm text-slate-400">-</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <Badge :variant="getStatusBadgeVariant(roast.status)" dot>
                                        {{ roast.status }}
                                    </Badge>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <Link :href="route('roasts.show', roast.id)">
                                            <Button variant="ghost" size="sm" title="View Details">
                                                <EyeIcon class="w-4 h-4" />
                                            </Button>
                                        </Link>
                                        
                                        <Link
                                            v-if="roast.status === 'pending'"
                                            :href="route('roasts.edit', roast.id)"
                                        >
                                            <Button variant="ghost" size="sm" title="Edit">
                                                <PencilIcon class="w-4 h-4" />
                                            </Button>
                                        </Link>

                                        <Button
                                            v-if="roast.status === 'pending'"
                                            @click="startRoasting(roast.id)"
                                            variant="ghost"
                                            size="sm"
                                            title="Start Roasting"
                                        >
                                            <PlayIcon class="w-4 h-4 text-blue-600" />
                                        </Button>

                                        <Button
                                            @click="deleteRoast(roast.id)"
                                            variant="ghost"
                                            size="sm"
                                            title="Delete"
                                        >
                                            <TrashIcon class="w-4 h-4 text-red-600" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="roastBatches.links.length > 3" class="mt-6 flex items-center justify-between px-4">
                    <div class="text-sm text-slate-600">
                        Showing <span class="font-semibold text-slate-900">{{ roastBatches.from }}</span> 
                        to <span class="font-semibold text-slate-900">{{ roastBatches.to }}</span> 
                        of <span class="font-semibold text-slate-900">{{ roastBatches.total }}</span> results
                    </div>
                    <div class="flex space-x-1">
                        <Link
                            v-for="link in roastBatches.links"
                            :key="link.label"
                            :href="link.url"
                            :class="[
                                'px-3 py-1.5 text-sm font-medium rounded-md transition-colors duration-150',
                                link.active 
                                    ? 'bg-amber-500 text-white' 
                                    : link.url 
                                        ? 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' 
                                        : 'bg-slate-100 text-slate-400 cursor-not-allowed'
                            ]"
                            :disabled="!link.url"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </Card>

            <!-- Empty State -->
            <EmptyState
                v-else
                title="No Roast Batches Found"
                description="Get started by creating your first roast batch to begin tracking roasting operations."
            >
                <Link :href="route('roasts.create')">
                    <Button>
                        <PlusIcon class="w-4 h-4 mr-2" />
                        Create First Roast Batch
                    </Button>
                </Link>
            </EmptyState>
        </div>
    </AppLayout>
</template>
