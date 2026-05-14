<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import { useIntervalFn } from '@vueuse/core';
import { router } from '@inertiajs/vue3';

// UI Components
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import ChartCard from '@/Components/UI/ChartCard.vue';

// Chart Components
import LineChart from '@/Components/Charts/LineChart.vue';
import BarChart from '@/Components/Charts/BarChart.vue';
import DonutChart from '@/Components/Charts/DonutChart.vue';

// Heroicons
import {
    ChartBarIcon,
    CubeIcon,
    FireIcon,
    CheckCircleIcon,
    ClockIcon,
    BeakerIcon,
    PlusIcon,
    ArrowTrendingUpIcon,
    ArrowTrendingDownIcon,
    ExclamationCircleIcon,
    ArrowPathIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    // New DashboardService data
    summary: Object,
    charts: Object,
    recentActivity: Array,
    
    // Legacy data (keep for backward compatibility)
    statistics: Object,
    monthlyTrends: Array,
    beanUsage: Array,
    weightLossDistribution: Object,
    legacyRecentActivity: Array,
});

// Auto-refresh every 60 seconds
const { pause, resume, isActive } = useIntervalFn(() => {
    router.reload({ only: ['summary', 'charts', 'recentActivity'] });
}, 60000, { immediate: false });

onMounted(() => {
    resume();
});

// New computed properties for DashboardService data
const roastTrendData = computed(() => {
    if (!props.charts?.roast_trend) return [];
    return props.charts.roast_trend;
});

const lossDistributionData = computed(() => {
    if (!props.charts?.loss_distribution) return [];
    return props.charts.loss_distribution;
});

const roastLevelData = computed(() => {
    if (!props.charts?.roast_level_ratio) return [];
    return props.charts.roast_level_ratio;
});

// Use new summary data if available, fallback to legacy statistics
const displayStats = computed(() => {
    if (props.summary) {
        return {
            total_beans: props.summary.total_beans || 0,
            total_roasts: props.summary.total_batches || 0,
            completed_roasts: props.summary.total_batches || 0, // Adjust based on actual field
            active_roasts: props.statistics?.active_roasts || 0,
            total_stock: props.statistics?.total_stock || 0,
            low_stock_count: props.statistics?.low_stock_count || 0,
            avg_weight_loss: props.summary.avg_loss || 0,
        };
    }
    return props.statistics || {};
});

// Monthly Trends Chart Configuration (legacy)
const monthlyTrendsSeries = computed(() => {
    return [
        {
            name: 'Total Roasts',
            data: props.monthlyTrends.map(item => item.total)
        },
        {
            name: 'Completed',
            data: props.monthlyTrends.map(item => item.completed)
        },
        {
            name: 'Pending',
            data: props.monthlyTrends.map(item => item.pending)
        }
    ];
});

const monthlyTrendsOptions = computed(() => ({
    chart: {
        type: 'line',
        height: 350,
        toolbar: { show: false },
        zoom: { enabled: false }
    },
    colors: ['#F59E0B', '#10B981', '#EAB308'],
    stroke: {
        width: 3,
        curve: 'smooth'
    },
    markers: {
        size: 5,
        hover: { size: 7 }
    },
    xaxis: {
        categories: props.monthlyTrends.map(item => {
            const [year, month] = item.month.split('-');
            return new Date(year, month - 1).toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
        }),
        labels: {
            style: {
                colors: '#64748B',
                fontSize: '12px'
            }
        }
    },
    yaxis: {
        title: {
            text: 'Number of Roasts',
            style: {
                color: '#64748B',
                fontSize: '12px',
                fontWeight: 500
            }
        },
        labels: {
            style: {
                colors: '#64748B'
            }
        }
    },
    grid: {
        borderColor: '#E2E8F0',
        strokeDashArray: 4
    },
    legend: {
        position: 'top',
        horizontalAlign: 'right',
        fontSize: '12px',
        fontWeight: 500,
        labels: {
            colors: '#475569'
        },
        markers: {
            width: 10,
            height: 10,
            radius: 10
        }
    },
    tooltip: {
        y: {
            formatter: (val) => `${val} roast${val !== 1 ? 's' : ''}`
        }
    }
}));

// Bean Usage Donut Chart Configuration
const beanUsageSeries = computed(() => {
    return props.beanUsage.map(bean => bean.stock);
});

const beanUsageOptions = computed(() => ({
    chart: {
        type: 'donut',
        height: 350
    },
    labels: props.beanUsage.map(bean => bean.origin),
    colors: ['#F59E0B', '#F97316', '#FB923C', '#FDBA74', '#FED7AA', '#FFEDD5', '#10B981', '#34D399'],
    plotOptions: {
        pie: {
            donut: {
                size: '65%',
                labels: {
                    show: true,
                    name: {
                        show: true,
                        fontSize: '14px',
                        fontWeight: 600,
                        color: '#1E293B'
                    },
                    value: {
                        show: true,
                        fontSize: '24px',
                        fontWeight: 700,
                        color: '#F59E0B',
                        formatter: (val) => `${val} kg`
                    },
                    total: {
                        show: true,
                        label: 'Total Stock',
                        fontSize: '14px',
                        fontWeight: 600,
                        color: '#64748B',
                        formatter: () => `${props.statistics.total_stock} kg`
                    }
                }
            }
        }
    },
    legend: {
        position: 'bottom',
        fontSize: '12px',
        fontWeight: 500,
        labels: {
            colors: '#475569'
        }
    },
    dataLabels: {
        enabled: true,
        formatter: (val) => `${val.toFixed(1)}%`,
        style: {
            fontSize: '12px',
            fontWeight: 600
        }
    },
    tooltip: {
        y: {
            formatter: (val) => `${val} kg`
        }
    }
}));

// Weight Loss Distribution Bar Chart Configuration
const weightLossSeries = computed(() => {
    const categories = ['0-10%', '10-15%', '15-20%', '20-25%', '25%+'];
    return [{
        name: 'Roast Batches',
        data: categories.map(cat => props.weightLossDistribution[cat] || 0)
    }];
});

const weightLossOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: 350,
        toolbar: { show: false }
    },
    colors: ['#F59E0B'],
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '60%',
            borderRadius: 8,
            dataLabels: {
                position: 'top'
            }
        }
    },
    dataLabels: {
        enabled: true,
        offsetY: -20,
        style: {
            fontSize: '12px',
            fontWeight: 600,
            colors: ['#64748B']
        }
    },
    xaxis: {
        categories: ['0-10%', '10-15%', '15-20%', '20-25%', '25%+'],
        labels: {
            style: {
                colors: '#64748B',
                fontSize: '12px'
            }
        }
    },
    yaxis: {
        title: {
            text: 'Number of Batches',
            style: {
                color: '#64748B',
                fontSize: '12px',
                fontWeight: 500
            }
        },
        labels: {
            style: {
                colors: '#64748B'
            }
        }
    },
    grid: {
        borderColor: '#E2E8F0',
        strokeDashArray: 4
    },
    tooltip: {
        y: {
            formatter: (val) => `${val} batch${val !== 1 ? 'es' : ''}`
        }
    }
}));

// Helper functions
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getActivityIcon = (type) => {
    return type === 'bean' ? CubeIcon : FireIcon;
};

const getActivityColor = (type) => {
    return type === 'bean' ? 'text-blue-500' : 'text-amber-500';
};

const getActivityBgColor = (type) => {
    return type === 'bean' ? 'bg-blue-50' : 'bg-amber-50';
};
</script>

<template>
    <Head title="Dashboard Analytics" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                    <ChartBarIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Dashboard Analytics</h1>
                    <p class="text-sm text-slate-500">Overview of your roastery operations</p>
                </div>
            </div>
        </template>

        <div class="max-w-7xl">
            <!-- Overview Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <StatCard
                    label="Total Beans"
                    :value="statistics.total_beans.toString()"
                    :subtitle="`${statistics.total_stock} kg in stock`"
                    :icon="CubeIcon"
                    color="blue"
                />
                <StatCard
                    label="Total Roasts"
                    :value="statistics.total_roasts.toString()"
                    :subtitle="`${statistics.completed_roasts} completed`"
                    :icon="FireIcon"
                    color="amber"
                />
                <StatCard
                    label="Active Roasting"
                    :value="statistics.active_roasts.toString()"
                    :subtitle="statistics.active_roasts > 0 ? 'In progress now' : 'No active roasts'"
                    :icon="ClockIcon"
                    :color="statistics.active_roasts > 0 ? 'blue' : 'default'"
                />
                <StatCard
                    label="Avg Weight Loss"
                    :value="`${statistics.avg_weight_loss}%`"
                    :subtitle="statistics.avg_weight_loss >= 15 && statistics.avg_weight_loss <= 20 ? 'Ideal range' : statistics.avg_weight_loss < 15 ? 'Below ideal' : 'Above ideal'"
                    :icon="BeakerIcon"
                    :color="statistics.avg_weight_loss >= 15 && statistics.avg_weight_loss <= 20 ? 'green' : statistics.avg_weight_loss < 15 ? 'blue' : 'amber'"
                />
            </div>

            <!-- Low Stock Warning -->
            <div v-if="statistics.low_stock_count > 0" class="mb-8 bg-amber-50 border-l-4 border-amber-500 rounded-lg p-6">
                <div class="flex items-start space-x-3">
                    <ExclamationCircleIcon class="w-6 h-6 text-amber-500 flex-shrink-0 mt-0.5" />
                    <div class="flex-1">
                        <h4 class="font-semibold text-amber-900 mb-1">Low Stock Alert</h4>
                        <p class="text-sm text-amber-800">
                            {{ statistics.low_stock_count }} bean{{ statistics.low_stock_count > 1 ? 's' : '' }} 
                            {{ statistics.low_stock_count > 1 ? 'are' : 'is' }} running low on stock (below 5kg).
                        </p>
                    </div>
                    <Link :href="route('beans.index')">
                        <Button variant="secondary" size="sm">
                            View Beans
                        </Button>
                    </Link>
                </div>
            </div>

            <!-- Charts Row 1: Monthly Trends -->
            <div class="mb-8">
                <ChartCard
                    title="Monthly Roast Trends"
                    subtitle="Roasting activity over the last 6 months"
                >
                    <apexchart
                        v-if="monthlyTrends.length > 0"
                        type="line"
                        height="350"
                        :options="monthlyTrendsOptions"
                        :series="monthlyTrendsSeries"
                    />
                    <div v-else class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <ChartBarIcon class="w-8 h-8 text-slate-400" />
                        </div>
                        <p class="text-slate-600 mb-4">No roasting data available yet</p>
                        <Link :href="route('roasts.create')">
                            <Button size="sm">
                                <PlusIcon class="w-4 h-4 mr-2" />
                                Create First Roast
                            </Button>
                        </Link>
                    </div>
                </ChartCard>
            </div>

            <!-- Charts Row 2: Bean Usage & Weight Loss -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Bean Usage Breakdown -->
                <ChartCard
                    title="Bean Stock by Origin"
                    subtitle="Distribution of coffee beans by origin"
                >
                    <apexchart
                        v-if="beanUsage.length > 0"
                        type="donut"
                        height="350"
                        :options="beanUsageOptions"
                        :series="beanUsageSeries"
                    />
                    <div v-else class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <CubeIcon class="w-8 h-8 text-slate-400" />
                        </div>
                        <p class="text-slate-600 mb-4">No beans in inventory</p>
                        <Link :href="route('beans.create')">
                            <Button size="sm">
                                <PlusIcon class="w-4 h-4 mr-2" />
                                Add First Bean
                            </Button>
                        </Link>
                    </div>
                </ChartCard>

                <!-- Weight Loss Distribution -->
                <ChartCard
                    title="Weight Loss Distribution"
                    subtitle="Roast batches grouped by weight loss percentage"
                >
                    <apexchart
                        v-if="Object.keys(weightLossDistribution).length > 0"
                        type="bar"
                        height="350"
                        :options="weightLossOptions"
                        :series="weightLossSeries"
                    />
                    <div v-else class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <BeakerIcon class="w-8 h-8 text-slate-400" />
                        </div>
                        <p class="text-slate-600 mb-4">No completed roasts yet</p>
                        <p class="text-sm text-slate-500">Weight loss data will appear after completing roasts</p>
                    </div>
                </ChartCard>
            </div>

            <!-- Bottom Row: Recent Activity & Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Activity Timeline -->
                <Card class="lg:col-span-2">
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Recent Activity</h3>
                    </template>

                    <div v-if="recentActivity.length > 0" class="space-y-4">
                        <div
                            v-for="(activity, index) in recentActivity"
                            :key="`${activity.type}-${activity.id}`"
                            class="flex items-start space-x-3 pb-4"
                            :class="{ 'border-b border-slate-100': index < recentActivity.length - 1 }"
                        >
                            <div
                                class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center"
                                :class="getActivityBgColor(activity.type)"
                            >
                                <component
                                    :is="getActivityIcon(activity.type)"
                                    class="w-5 h-5"
                                    :class="getActivityColor(activity.type)"
                                />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-900">
                                    <template v-if="activity.type === 'bean'">
                                        New bean added: {{ activity.name }}
                                    </template>
                                    <template v-else>
                                        Roast batch created: {{ activity.batch_code }}
                                        <Badge :variant="activity.status === 'done' ? 'green' : activity.status === 'roasting' ? 'blue' : 'amber'" size="sm" class="ml-2">
                                            {{ activity.status }}
                                        </Badge>
                                    </template>
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ formatDate(activity.created_at) }}
                                </p>
                            </div>
                            <Link
                                :href="activity.type === 'bean' ? route('beans.show', activity.id) : route('roasts.show', activity.id)"
                                class="flex-shrink-0"
                            >
                                <Button variant="ghost" size="sm">
                                    View
                                </Button>
                            </Link>
                        </div>
                    </div>

                    <div v-else class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <ClockIcon class="w-8 h-8 text-slate-400" />
                        </div>
                        <p class="text-slate-600">No recent activity</p>
                        <p class="text-sm text-slate-500 mt-1">Activity will appear here as you work</p>
                    </div>
                </Card>

                <!-- Quick Actions -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Quick Actions</h3>
                    </template>

                    <div class="space-y-3">
                        <Link :href="route('beans.create')">
                            <Button class="w-full justify-start" variant="secondary">
                                <div class="flex items-center w-full">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <CubeIcon class="w-4 h-4 text-blue-600" />
                                    </div>
                                    <div class="text-left flex-1">
                                        <div class="font-semibold text-slate-900">Add Bean</div>
                                        <div class="text-xs text-slate-500">Register new coffee bean</div>
                                    </div>
                                </div>
                            </Button>
                        </Link>

                        <Link :href="route('roasts.create')">
                            <Button class="w-full justify-start" variant="secondary">
                                <div class="flex items-center w-full">
                                    <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                                        <FireIcon class="w-4 h-4 text-amber-600" />
                                    </div>
                                    <div class="text-left flex-1">
                                        <div class="font-semibold text-slate-900">New Roast Batch</div>
                                        <div class="text-xs text-slate-500">Start roasting operation</div>
                                    </div>
                                </div>
                            </Button>
                        </Link>

                        <Link :href="route('beans.index')">
                            <Button class="w-full justify-start" variant="secondary">
                                <div class="flex items-center w-full">
                                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                        <CheckCircleIcon class="w-4 h-4 text-green-600" />
                                    </div>
                                    <div class="text-left flex-1">
                                        <div class="font-semibold text-slate-900">View Inventory</div>
                                        <div class="text-xs text-slate-500">Check bean stock levels</div>
                                    </div>
                                </div>
                            </Button>
                        </Link>

                        <Link :href="route('roasts.index')">
                            <Button class="w-full justify-start" variant="secondary">
                                <div class="flex items-center w-full">
                                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center mr-3">
                                        <ChartBarIcon class="w-4 h-4 text-slate-600" />
                                    </div>
                                    <div class="text-left flex-1">
                                        <div class="font-semibold text-slate-900">Roast History</div>
                                        <div class="text-xs text-slate-500">View all roast batches</div>
                                    </div>
                                </div>
                            </Button>
                        </Link>
                    </div>

                    <!-- System Info -->
                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>ROMS v1.0</span>
                            <span>Kopi Parang</span>
                        </div>
                    </div>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
