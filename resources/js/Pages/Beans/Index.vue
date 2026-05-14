<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { CubeIcon, PlusIcon, MagnifyingGlassIcon, FunnelIcon } from '@heroicons/vue/24/outline';
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import EmptyState from '@/Components/UI/EmptyState.vue';

const props = defineProps({
    beans: Object,
    filters: Object,
    statistics: Object,
});

const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');
const lowStockFilter = ref(props.filters.low_stock || false);

const filterBeans = () => {
    router.get('/beans', {
        search: search.value,
        status: statusFilter.value,
        low_stock: lowStockFilter.value,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const deleteBean = (id) => {
    if (confirm('Are you sure you want to delete this bean?')) {
        router.delete(`/beans/${id}`);
    }
};

const getStockBadgeVariant = (stock) => {
    if (stock <= 0) return 'danger';
    if (stock < 5) return 'warning';
    return 'success';
};

const getStatusBadgeVariant = (status) => {
    return status === 'active' ? 'success' : 'default';
};
</script>

<template>
    <Head title="Beans Management" />

    <AppLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                        <CubeIcon class="w-6 h-6 text-amber-600" />
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Beans Management</h1>
                        <p class="text-sm text-slate-500">Manage your coffee bean inventory</p>
                    </div>
                </div>
            </div>
        </template>

        <template #actions>
            <Link :href="route('beans.create')">
                <Button>
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Add New Bean
                </Button>
            </Link>
        </template>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <StatCard
                label="Total Beans"
                :value="statistics.total_beans"
                :icon="CubeIcon"
                color="amber"
            />
            <StatCard
                label="Active Beans"
                :value="statistics.active_beans"
                subtitle="Currently in use"
                :icon="CubeIcon"
                color="green"
            />
            <StatCard
                label="Total Stock"
                :value="`${statistics.total_stock} kg`"
                subtitle="Available inventory"
                :icon="CubeIcon"
                color="blue"
            />
            <StatCard
                label="Low Stock Alerts"
                :value="statistics.low_stock_count"
                subtitle="Needs restocking"
                :icon="CubeIcon"
                color="red"
            />
        </div>

        <!-- Filters Card -->
        <Card class="mb-6">
            <template #header>
                <div class="flex items-center space-x-2">
                    <FunnelIcon class="w-5 h-5 text-slate-600" />
                    <h3 class="text-base font-semibold text-slate-900">Filters</h3>
                </div>
            </template>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Search</label>
                    <div class="relative">
                        <MagnifyingGlassIcon class="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="search"
                            @keyup.enter="filterBeans"
                            type="text"
                            placeholder="Search beans..."
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors"
                        />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select
                        v-model="statusFilter"
                        @change="filterBeans"
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition-colors"
                    >
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <label class="flex items-center cursor-pointer">
                        <input
                            v-model="lowStockFilter"
                            @change="filterBeans"
                            type="checkbox"
                            class="w-4 h-4 rounded border-slate-300 text-amber-500 focus:ring-amber-500 cursor-pointer"
                        />
                        <span class="ml-2 text-sm font-medium text-slate-700">Show Low Stock Only</span>
                    </label>
                </div>
                <div class="flex items-end">
                    <Button @click="filterBeans" class="w-full" size="md">
                        Apply Filters
                    </Button>
                </div>
            </div>
        </Card>

        <!-- Beans Table -->
        <Card padding="none">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Bean Details
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Origin
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Varietas
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Process
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Stock
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-slate-700 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        <tr v-if="beans.data.length === 0">
                            <td colspan="7" class="px-6 py-12">
                                <EmptyState
                                    icon="box"
                                    message="No beans found. Start by adding your first coffee bean!"
                                >
                                    <Link :href="route('beans.create')" class="mt-4">
                                        <Button>
                                            <PlusIcon class="w-4 h-4 mr-2" />
                                            Add Your First Bean
                                        </Button>
                                    </Link>
                                </EmptyState>
                            </td>
                        </tr>
                        <tr
                            v-for="bean in beans.data"
                            :key="bean.id"
                            class="hover:bg-slate-50 transition-colors"
                        >
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-lg flex items-center justify-center mr-3">
                                        <CubeIcon class="w-5 h-5 text-white" />
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">{{ bean.name }}</div>
                                        <div class="text-xs text-slate-500">{{ bean.supplier }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-900">{{ bean.origin }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-900">{{ bean.varietas || '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-900">{{ bean.process || '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <Badge :variant="getStockBadgeVariant(bean.stock)" dot>
                                    {{ bean.stock }} kg
                                </Badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <Badge :variant="getStatusBadgeVariant(bean.status)">
                                    {{ bean.status }}
                                </Badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <Link :href="route('beans.show', bean.id)">
                                        <Button variant="ghost" size="sm">
                                            View
                                        </Button>
                                    </Link>
                                    <Link :href="route('beans.edit', bean.id)">
                                        <Button variant="secondary" size="sm">
                                            Edit
                                        </Button>
                                    </Link>
                                    <Button
                                        @click="deleteBean(bean.id)"
                                        variant="danger"
                                        size="sm"
                                    >
                                        Delete
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="beans.data.length > 0" class="bg-slate-50 px-6 py-4 border-t border-slate-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-slate-700">
                        Showing <span class="font-medium">{{ beans.from }}</span> to
                        <span class="font-medium">{{ beans.to }}</span> of
                        <span class="font-medium">{{ beans.total }}</span> results
                    </div>
                    <div class="flex space-x-2">
                        <Link
                            v-for="link in beans.links"
                            :key="link.label"
                            :href="link.url"
                            v-html="link.label"
                            :class="[
                                'px-3 py-2 text-sm font-medium rounded-lg border transition-all',
                                link.active
                                    ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                                    : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50 hover:border-slate-400',
                                !link.url && 'opacity-50 cursor-not-allowed',
                            ]"
                            :disabled="!link.url"
                        />
                    </div>
                </div>
            </div>
        </Card>
    </AppLayout>
</template>
