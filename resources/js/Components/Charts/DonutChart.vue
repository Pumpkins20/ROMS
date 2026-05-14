<script setup>
import { computed } from 'vue';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
        default: 'Distribution',
    },
    height: {
        type: Number,
        default: 350,
    },
    colors: {
        type: Array,
        default: () => ['#fbbf24', '#f59e0b', '#d97706'], // amber shades
    },
});

const chartOptions = computed(() => ({
    chart: {
        type: 'donut',
        height: props.height,
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800,
        },
    },
    labels: props.data.map(item => item.level),
    colors: props.colors,
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val.toFixed(1) + '%';
        },
        style: {
            fontSize: '14px',
            fontWeight: 600,
        },
        dropShadow: {
            enabled: false,
        },
    },
    legend: {
        position: 'bottom',
        fontSize: '14px',
        labels: {
            colors: '#64748b',
        },
        markers: {
            width: 12,
            height: 12,
            radius: 3,
        },
    },
    plotOptions: {
        pie: {
            donut: {
                size: '70%',
                labels: {
                    show: true,
                    name: {
                        show: true,
                        fontSize: '18px',
                        fontWeight: 600,
                        color: '#1e293b',
                    },
                    value: {
                        show: true,
                        fontSize: '24px',
                        fontWeight: 700,
                        color: '#f59e0b',
                        formatter: function (val) {
                            return val;
                        },
                    },
                    total: {
                        show: true,
                        label: 'Total Roasts',
                        fontSize: '14px',
                        color: '#64748b',
                        formatter: function (w) {
                            return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                        },
                    },
                },
            },
        },
    },
    stroke: {
        width: 2,
        colors: ['#fff'],
    },
    tooltip: {
        theme: 'light',
        y: {
            formatter: function (val) {
                return val + ' batches';
            },
        },
    },
}));

const series = computed(() => props.data.map(item => item.count));
</script>

<template>
    <div class="w-full">
        <VueApexCharts
            type="donut"
            :height="height"
            :options="chartOptions"
            :series="series"
        />
    </div>
</template>
