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
        default: 'Bar Chart',
    },
    height: {
        type: Number,
        default: 350,
    },
    horizontal: {
        type: Boolean,
        default: false,
    },
    colors: {
        type: Array,
        default: () => ['#f59e0b', '#fb923c', '#fdba74'],
    },
});

const chartOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: props.height,
        toolbar: {
            show: false,
        },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800,
        },
    },
    plotOptions: {
        bar: {
            horizontal: props.horizontal,
            borderRadius: 6,
            dataLabels: {
                position: 'top',
            },
        },
    },
    colors: props.colors,
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val.toFixed(2) + '%';
        },
        offsetY: props.horizontal ? 0 : -20,
        style: {
            fontSize: '12px',
            colors: ['#334155'],
        },
    },
    xaxis: {
        categories: props.data.map(item => item.bean_name),
        labels: {
            style: {
                colors: '#64748b',
                fontSize: '11px',
            },
            rotate: props.horizontal ? 0 : -45,
            rotateAlways: !props.horizontal,
        },
    },
    yaxis: {
        labels: {
            style: {
                colors: '#64748b',
                fontSize: '12px',
            },
            formatter: function (val) {
                return val.toFixed(1) + '%';
            },
        },
    },
    grid: {
        borderColor: '#e2e8f0',
        strokeDashArray: 4,
    },
    tooltip: {
        theme: 'light',
        y: {
            formatter: function (val) {
                return val.toFixed(2) + '% avg loss';
            },
        },
    },
}));

const series = computed(() => [
    {
        name: 'Avg Weight Loss',
        data: props.data.map(item => item.avg_loss),
    },
]);
</script>

<template>
    <div class="w-full">
        <VueApexCharts
            type="bar"
            :height="height"
            :options="chartOptions"
            :series="series"
        />
    </div>
</template>
