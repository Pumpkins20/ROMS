<script setup>
import { ref, computed, watch } from 'vue';
import VueApexCharts from 'vue3-apexcharts';

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
        default: 'Trend Chart',
    },
    height: {
        type: Number,
        default: 350,
    },
    color: {
        type: String,
        default: '#f59e0b', // amber-500
    },
});

const chartOptions = computed(() => ({
    chart: {
        type: 'line',
        height: props.height,
        toolbar: {
            show: false,
        },
        zoom: {
            enabled: false,
        },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800,
        },
    },
    stroke: {
        curve: 'smooth',
        width: 3,
    },
    colors: [props.color],
    dataLabels: {
        enabled: false,
    },
    markers: {
        size: 4,
        colors: [props.color],
        strokeColors: '#fff',
        strokeWidth: 2,
        hover: {
            size: 6,
        },
    },
    xaxis: {
        categories: props.data.map(item => item.date),
        labels: {
            style: {
                colors: '#64748b',
                fontSize: '12px',
            },
        },
    },
    yaxis: {
        labels: {
            style: {
                colors: '#64748b',
                fontSize: '12px',
            },
        },
    },
    grid: {
        borderColor: '#e2e8f0',
        strokeDashArray: 4,
    },
    tooltip: {
        theme: 'light',
        x: {
            format: 'dd MMM yyyy',
        },
    },
    fill: {
        type: 'gradient',
        gradient: {
            shade: 'light',
            type: 'vertical',
            shadeIntensity: 0.5,
            gradientToColors: [props.color],
            inverseColors: false,
            opacityFrom: 0.8,
            opacityTo: 0.2,
            stops: [0, 100],
        },
    },
}));

const series = computed(() => [
    {
        name: 'Roast Batches',
        data: props.data.map(item => item.count),
    },
]);
</script>

<template>
    <div class="w-full">
        <VueApexCharts
            type="line"
            :height="height"
            :options="chartOptions"
            :series="series"
        />
    </div>
</template>
