<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import axios from 'axios';
import { 
    FireIcon, 
    ArrowLeftIcon, 
    PencilIcon,
    CheckCircleIcon,
    ClockIcon,
    ScaleIcon,
    BeakerIcon,
    DocumentTextIcon,
    ChartBarIcon,
    SparklesIcon,
    ArrowDownTrayIcon,
} from '@heroicons/vue/24/outline';
import Button from '@/Components/UI/Button.vue';
import Card from '@/Components/UI/Card.vue';
import Badge from '@/Components/UI/Badge.vue';
import Modal from '@/Components/UI/Modal.vue';
import StatCard from '@/Components/UI/StatCard.vue';
import ChartCard from '@/Components/UI/ChartCard.vue';
import FormInput from '@/Components/UI/FormInput.vue';
import FormTextarea from '@/Components/UI/FormTextarea.vue';

const props = defineProps({
    roastBatch: Object,
});

const showFinishModal = ref(false);
const showAIExportModal = ref(false);
const aiExportData = ref(null);
const isExporting = ref(false);
const exportError = ref(null);
const isGeneratingPDF = ref(false);
const pdfReportData = ref(null);

const finishForm = useForm({
    weight_out: '',
    duration: props.roastBatch.duration || '',
    first_crack_time: props.roastBatch.first_crack_time || '',
    second_crack_time: props.roastBatch.second_crack_time || '',
    notes: props.roastBatch.notes || '',
});

const finishRoast = () => {
    finishForm.post(route('roasts.finish', props.roastBatch.id), {
        onSuccess: () => {
            showFinishModal.value = false;
        },
    });
};

// AI Export Functions
const exportForAI = async () => {
    console.log('🚀 Exporting for AI...');
    isExporting.value = true;
    exportError.value = null;

    try {
        const response = await axios.post(route('roasts.export-ai', props.roastBatch.id));
        console.log('✅ AI Export response:', response.data);
        
        if (response.data.success) {
            aiExportData.value = response.data.data;
            showAIExportModal.value = true;
        } else {
            exportError.value = response.data.message || 'Export failed';
            alert('❌ Export failed: ' + exportError.value);
        }
    } catch (error) {
        console.error('❌ AI Export error:', error);
        exportError.value = error.response?.data?.message || error.message || 'Failed to generate AI export';
        alert('❌ Failed to export: ' + exportError.value);
    } finally {
        isExporting.value = false;
    }
};

const downloadAIExport = () => {
    console.log('📥 Downloading AI Export...');
    if (aiExportData.value?.download_url) {
        console.log('Download URL:', aiExportData.value.download_url);
        window.location.href = aiExportData.value.download_url;
    } else {
        console.error('❌ No download URL available');
        alert('❌ Download URL not available');
    }
};

const copyToClipboard = async () => {
    console.log('📋 Copying to clipboard...');
    if (aiExportData.value?.preview) {
        try {
            const jsonText = JSON.stringify(aiExportData.value.preview, null, 2);
            await navigator.clipboard.writeText(jsonText);
            alert('✅ Data copied to clipboard! You can now paste it into ChatGPT.');
            console.log('✅ Copied successfully');
        } catch (err) {
            console.error('❌ Failed to copy:', err);
            alert('❌ Failed to copy to clipboard');
        }
    } else {
        console.error('❌ No preview data available');
        alert('❌ No data to copy');
    }
};

// PDF Report Generation
const generatePDFReport = async () => {
    console.log('📄 Generating PDF Report...');
    isGeneratingPDF.value = true;
    
    try {
        const response = await axios.post(route('roasts.report', props.roastBatch.id));
        
        if (response.data.success) {
            console.log('✅ PDF Generated successfully:', response.data);
            pdfReportData.value = response.data.data;
            
            // Update props with new report path (so UI updates)
            props.roastBatch.report_path = response.data.data.report_path;
            
            // Automatically trigger download
            window.location.href = response.data.data.download_url;
            
            alert('✅ PDF Report generated! Download should start automatically.');
        }
    } catch (error) {
        console.error('❌ PDF Generation failed:', error);
        const errorMsg = error.response?.data?.message || error.message || 'Unknown error';
        alert('❌ Failed to generate PDF: ' + errorMsg);
    } finally {
        isGeneratingPDF.value = false;
    }
};

const getStatusBadgeVariant = (status) => {
    const variants = {
        'pending': 'warning',
        'roasting': 'info',
        'done': 'success',
    };
    return variants[status] || 'default';
};

// ApexCharts - Temperature Line Chart
const hasTemperatureData = computed(() => {
    return props.roastBatch.temperature_log && 
           props.roastBatch.temperature_log.length > 0;
});

const temperatureSeries = computed(() => {
    if (!hasTemperatureData.value) return [];
    
    return [{
        name: 'Temperature',
        data: props.roastBatch.temperature_log.map(log => ({
            x: log.time / 60, // Convert seconds to minutes
            y: log.temp
        }))
    }];
});

const temperatureOptions = computed(() => {
    const annotations = [];
    
    // Add first crack annotation
    if (props.roastBatch.first_crack_time) {
        annotations.push({
            x: props.roastBatch.first_crack_time / 60,
            borderColor: '#EF4444',
            label: {
                text: '1st Crack',
                style: {
                    color: '#fff',
                    background: '#EF4444',
                    fontSize: '12px',
                    fontWeight: 'bold',
                    padding: {
                        left: 8,
                        right: 8,
                        top: 4,
                        bottom: 4
                    }
                }
            }
        });
    }
    
    // Add second crack annotation
    if (props.roastBatch.second_crack_time) {
        annotations.push({
            x: props.roastBatch.second_crack_time / 60,
            borderColor: '#DC2626',
            label: {
                text: '2nd Crack',
                style: {
                    color: '#fff',
                    background: '#DC2626',
                    fontSize: '12px',
                    fontWeight: 'bold',
                    padding: {
                        left: 8,
                        right: 8,
                        top: 4,
                        bottom: 4
                    }
                }
            }
        });
    }
    
    return {
        chart: {
            type: 'line',
            height: 400,
            toolbar: { show: false },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            },
            zoom: { enabled: false }
        },
        colors: ['#F59E0B'],
        stroke: {
            curve: 'smooth',
            width: 3
        },
        markers: {
            size: 0,
            hover: { size: 7, sizeOffset: 3 }
        },
        xaxis: {
            title: {
                text: 'Time (minutes)',
                style: { fontSize: '14px', fontWeight: 600, color: '#475569' }
            },
            labels: {
                formatter: (val) => val ? val.toFixed(1) : '0'
            }
        },
        yaxis: {
            title: {
                text: 'Temperature (°C)',
                style: { fontSize: '14px', fontWeight: 600, color: '#475569' }
            },
            min: 0,
            max: 260,
            tickAmount: 6,
            labels: {
                formatter: (val) => Math.round(val)
            }
        },
        grid: {
            borderColor: '#E2E8F0',
            strokeDashArray: 4,
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: true } }
        },
        tooltip: {
            theme: 'light',
            x: {
                formatter: (val) => `${val.toFixed(2)} min`
            },
            y: {
                formatter: (val) => `${val}°C`
            }
        },
        annotations: {
            xaxis: annotations
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'light',
                type: 'vertical',
                shadeIntensity: 0.1,
                opacityFrom: 0.7,
                opacityTo: 0.3
            }
        }
    };
});

// ApexCharts - Weight Loss Bar Chart
const weightLossSeries = computed(() => {
    if (!props.roastBatch.weight_loss_percent) return [];
    return [{
        name: 'Weight Loss',
        data: [parseFloat(props.roastBatch.weight_loss_percent)]
    }];
});

const weightLossOptions = computed(() => {
    const value = parseFloat(props.roastBatch.weight_loss_percent || 0);
    let color = '#10B981'; // Green
    if (value >= 20) color = '#EF4444'; // Red
    else if (value >= 15) color = '#F59E0B'; // Amber
    
    return {
        chart: {
            type: 'bar',
            height: 200,
            toolbar: { show: false }
        },
        colors: [color],
        plotOptions: {
            bar: {
                horizontal: true,
                borderRadius: 8,
                dataLabels: { position: 'top' },
                barHeight: '50%'
            }
        },
        dataLabels: {
            enabled: true,
            formatter: (val) => `${val.toFixed(2)}%`,
            offsetX: 40,
            style: {
                fontSize: '16px',
                fontWeight: 'bold',
                colors: ['#1E293B']
            }
        },
        xaxis: {
            max: 25,
            title: {
                text: 'Percentage (%)',
                style: { fontSize: '12px', fontWeight: 600 }
            },
            labels: {
                formatter: (val) => `${val}%`
            }
        },
        yaxis: { show: false },
        grid: { show: false },
        tooltip: {
            enabled: true,
            y: {
                formatter: (val) => `${val.toFixed(2)}%`
            }
        }
    };
});
</script>

<template>
    <Head :title="`Roast: ${roastBatch.batch_code}`" />

    <AppLayout>
        <template #header>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 via-orange-500 to-red-500 rounded-lg flex items-center justify-center animate-pulse">
                    <FireIcon class="w-6 h-6 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ roastBatch.batch_code }}</h1>
                    <p class="text-sm text-slate-500">{{ roastBatch.bean.name }} • {{ roastBatch.bean.origin }}</p>
                </div>
            </div>
        </template>

        <template #actions>
            <div class="flex items-center space-x-3">
                <!-- AI Export Button -->
                <Button
                    @click="exportForAI"
                    variant="primary"
                    :loading="isExporting"
                    :disabled="isExporting"
                >
                    <SparklesIcon class="w-4 h-4 mr-2" />
                    Export for ChatGPT
                </Button>
                
                <Link
                    v-if="roastBatch.status === 'pending'"
                    :href="route('roasts.edit', roastBatch.id)"
                >
                    <Button variant="secondary">
                        <PencilIcon class="w-4 h-4 mr-2" />
                        Edit
                    </Button>
                </Link>
                <Link :href="route('roasts.index')">
                    <Button variant="ghost">
                        <ArrowLeftIcon class="w-4 h-4 mr-2" />
                        Back
                    </Button>
                </Link>
            </div>
        </template>

        <div class="max-w-7xl">
            <!-- Status Banner (Active Roasting) -->
            <div
                v-if="roastBatch.status === 'roasting'"
                class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-lg p-6 shadow-sm"
            >
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center animate-pulse">
                                <FireIcon class="w-6 h-6 text-white" />
                            </div>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-blue-900">🔥 Roasting in Progress</h3>
                            <p class="text-blue-700 text-sm mt-1">This batch is currently being roasted. Monitor the temperature profile below.</p>
                        </div>
                    </div>
                    <Button @click="showFinishModal = true" variant="success">
                        <CheckCircleIcon class="w-4 h-4 mr-2" />
                        Mark as Done
                    </Button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <StatCard
                    label="Weight In"
                    :value="`${roastBatch.weight_in} kg`"
                    subtitle="Green bean input"
                    :icon="ScaleIcon"
                    color="blue"
                />
                <StatCard
                    label="Weight Out"
                    :value="roastBatch.weight_out ? `${roastBatch.weight_out} kg` : 'Pending'"
                    :subtitle="roastBatch.weight_out ? 'Roasted bean output' : 'Not completed yet'"
                    :icon="ScaleIcon"
                    :color="roastBatch.weight_out ? 'green' : 'default'"
                />
                <StatCard
                    label="Weight Loss"
                    :value="roastBatch.weight_loss_percent ? `${roastBatch.weight_loss_percent}%` : 'N/A'"
                    :subtitle="roastBatch.weight_loss_percent ? 'Total reduction' : 'Complete roast first'"
                    :icon="ChartBarIcon"
                    :color="roastBatch.weight_loss_percent ? 'amber' : 'default'"
                />
                <StatCard
                    label="Status"
                    :value="roastBatch.status.charAt(0).toUpperCase() + roastBatch.status.slice(1)"
                    :subtitle="roastBatch.duration ? `${roastBatch.duration} minutes` : 'Duration pending'"
                    :icon="ClockIcon"
                    :color="roastBatch.status === 'done' ? 'green' : roastBatch.status === 'roasting' ? 'blue' : 'amber'"
                />
            </div>

            <!-- Temperature Chart (Main Feature) -->
            <div v-if="hasTemperatureData" class="mb-8">
                <ChartCard
                    title="Temperature Profile"
                    subtitle="Real-time roasting temperature progression with crack event markers"
                >
                    <apexchart
                        type="line"
                        height="400"
                        :options="temperatureOptions"
                        :series="temperatureSeries"
                    />
                </ChartCard>
            </div>

            <!-- No Temperature Data -->
            <Card v-else class="mb-8">
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <ChartBarIcon class="w-8 h-8 text-slate-400" />
                    </div>
                    <h3 class="text-lg font-medium text-slate-900 mb-2">No Temperature Data Available</h3>
                    <p class="text-sm text-slate-500">Temperature logging will appear here once the roast begins.</p>
                </div>
            </Card>

            <!-- Weight Loss Chart (if completed) -->
            <div v-if="roastBatch.weight_loss_percent" class="mb-8">
                <ChartCard
                    title="Weight Loss Analysis"
                    :subtitle="`${roastBatch.weight_loss_percent}% total weight reduction during roasting`"
                >
                    <apexchart
                        type="bar"
                        height="200"
                        :options="weightLossOptions"
                        :series="weightLossSeries"
                    />
                    <div class="mt-4 p-4 bg-slate-50 rounded-lg">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-600">Ideal Range:</span>
                            <span class="font-semibold text-slate-900">15% - 20%</span>
                        </div>
                        <div class="mt-2 flex items-center space-x-2">
                            <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                                <div
                                    class="h-full transition-all duration-500"
                                    :class="{
                                        'bg-green-500': parseFloat(roastBatch.weight_loss_percent) < 15,
                                        'bg-amber-500': parseFloat(roastBatch.weight_loss_percent) >= 15 && parseFloat(roastBatch.weight_loss_percent) < 20,
                                        'bg-red-500': parseFloat(roastBatch.weight_loss_percent) >= 20
                                    }"
                                    :style="{ width: `${Math.min((parseFloat(roastBatch.weight_loss_percent) / 25) * 100, 100)}%` }"
                                />
                            </div>
                        </div>
                    </div>
                </ChartCard>
            </div>

            <!-- Batch Details Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Batch Information -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Batch Information</h3>
                    </template>

                    <div class="space-y-4">
                        <div class="flex items-start justify-between py-3 border-b border-slate-100">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-slate-500">Batch Code</p>
                                <p class="mt-1 text-base font-semibold text-slate-900">{{ roastBatch.batch_code }}</p>
                            </div>
                            <Badge :variant="getStatusBadgeVariant(roastBatch.status)" dot>
                                {{ roastBatch.status }}
                            </Badge>
                        </div>

                        <div class="py-3 border-b border-slate-100">
                            <p class="text-sm font-medium text-slate-500">Coffee Bean</p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ roastBatch.bean.name }}</p>
                            <p class="text-sm text-slate-600">{{ roastBatch.bean.origin }} • {{ roastBatch.bean.varietas || 'Unknown Varietas' }}</p>
                        </div>

                        <div class="py-3 border-b border-slate-100">
                            <p class="text-sm font-medium text-slate-500">Roast Date</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ new Date(roastBatch.roast_date).toLocaleDateString('en-US', {
                                    weekday: 'long',
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric'
                                }) }}
                            </p>
                        </div>

                        <div class="py-3">
                            <p class="text-sm font-medium text-slate-500">Duration</p>
                            <p class="mt-1 text-base text-slate-900">
                                {{ roastBatch.duration ? `${roastBatch.duration} minutes` : 'Not completed' }}
                            </p>
                        </div>
                    </div>
                </Card>

                <!-- Roast Metrics -->
                <Card>
                    <template #header>
                        <h3 class="text-lg font-semibold text-slate-900">Roast Metrics</h3>
                    </template>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Weight In</p>
                                <p class="mt-1 text-2xl font-bold text-blue-600">{{ roastBatch.weight_in }} kg</p>
                            </div>
                            <ScaleIcon class="w-10 h-10 text-blue-100" />
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Weight Out</p>
                                <p class="mt-1 text-2xl font-bold text-green-600">
                                    {{ roastBatch.weight_out ? `${roastBatch.weight_out} kg` : '-' }}
                                </p>
                            </div>
                            <ScaleIcon class="w-10 h-10 text-green-100" />
                        </div>

                        <div v-if="roastBatch.weight_loss_percent" class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div>
                                <p class="text-sm font-medium text-slate-500">Weight Loss</p>
                                <p class="mt-1 text-2xl font-bold text-amber-600">{{ roastBatch.weight_loss_percent }}%</p>
                            </div>
                            <BeakerIcon class="w-10 h-10 text-amber-100" />
                        </div>

                        <div class="py-3">
                            <p class="text-sm font-medium text-slate-500 mb-3">Crack Events</p>
                            <div class="space-y-2">
                                <div v-if="roastBatch.first_crack_time" class="flex items-center justify-between bg-red-50 px-3 py-2 rounded-lg">
                                    <span class="text-sm font-medium text-red-700">First Crack</span>
                                    <span class="text-sm font-bold text-red-900">{{ roastBatch.first_crack_time }}s</span>
                                </div>
                                <div v-if="roastBatch.second_crack_time" class="flex items-center justify-between bg-red-100 px-3 py-2 rounded-lg">
                                    <span class="text-sm font-medium text-red-800">Second Crack</span>
                                    <span class="text-sm font-bold text-red-950">{{ roastBatch.second_crack_time }}s</span>
                                </div>
                                <p v-if="!roastBatch.first_crack_time && !roastBatch.second_crack_time" class="text-sm text-slate-500 italic">
                                    No crack events recorded
                                </p>
                            </div>
                        </div>
                    </div>
                </Card>
            </div>

            <!-- Notes Section -->
            <Card v-if="roastBatch.notes" class="mb-8">
                <template #header>
                    <div class="flex items-center space-x-2">
                        <DocumentTextIcon class="w-5 h-5 text-slate-600" />
                        <h3 class="text-lg font-semibold text-slate-900">Roast Notes</h3>
                    </div>
                </template>
                <div class="prose prose-slate max-w-none">
                    <p class="text-slate-700 whitespace-pre-line">{{ roastBatch.notes }}</p>
                </div>
            </Card>

            <!-- Report Section -->
            <Card v-if="roastBatch.status === 'done'">
                <template #header>
                    <h3 class="text-lg font-semibold text-slate-900">Roast Report</h3>
                </template>

                <div v-if="roastBatch.report_path" class="flex items-center justify-between p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <CheckCircleIcon class="w-8 h-8 text-green-500" />
                        </div>
                        <div>
                            <p class="font-medium text-green-900">Report Generated</p>
                            <p class="text-sm text-green-700">{{ roastBatch.report_path }}</p>
                        </div>
                    </div>
                    <a
                        :href="route('roasts.download-report', roastBatch.id)"
                        class="inline-flex items-center"
                    >
                        <Button variant="success" size="sm">
                            <DocumentTextIcon class="w-4 h-4 mr-2" />
                            Download PDF
                        </Button>
                    </a>
                </div>

                <div v-else class="text-center py-8">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <DocumentTextIcon class="w-8 h-8 text-slate-400" />
                    </div>
                    <p class="text-slate-600 mb-4">No report generated yet for this completed roast.</p>
                    <Button
                        @click="generatePDFReport"
                        :loading="isGeneratingPDF"
                        :disabled="isGeneratingPDF"
                    >
                        <DocumentTextIcon class="w-4 h-4 mr-2" />
                        {{ isGeneratingPDF ? 'Generating...' : 'Generate Report' }}
                    </Button>
                </div>
            </Card>
        </div>

        <!-- Finish Roasting Modal -->
        <Modal
            :show="showFinishModal"
            @close="showFinishModal = false"
            max-width="2xl"
        >
            <template #title>
                <div class="flex items-center space-x-2">
                    <CheckCircleIcon class="w-6 h-6 text-green-500" />
                    <span>Complete Roast Batch</span>
                </div>
            </template>

            <form @submit.prevent="finishRoast" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <FormInput
                        v-model="finishForm.weight_out"
                        label="Weight Out (kg)"
                        type="number"
                        step="0.01"
                        placeholder="e.g., 8.5"
                        :error="finishForm.errors.weight_out"
                        required
                    />

                    <FormInput
                        v-model="finishForm.duration"
                        label="Duration (minutes)"
                        type="number"
                        placeholder="e.g., 12"
                        :error="finishForm.errors.duration"
                    />

                    <FormInput
                        v-model="finishForm.first_crack_time"
                        label="First Crack Time (seconds)"
                        type="number"
                        placeholder="e.g., 540"
                        :error="finishForm.errors.first_crack_time"
                    />

                    <FormInput
                        v-model="finishForm.second_crack_time"
                        label="Second Crack Time (seconds)"
                        type="number"
                        placeholder="e.g., 620"
                        :error="finishForm.errors.second_crack_time"
                    />
                </div>

                <FormTextarea
                    v-model="finishForm.notes"
                    label="Final Notes"
                    placeholder="Add any final observations about this roast..."
                    :rows="4"
                    :error="finishForm.errors.notes"
                />

                <div class="flex items-center space-x-2 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-amber-800">
                            Weight In: <span class="font-semibold">{{ roastBatch.weight_in }} kg</span> • 
                            Expected Loss: <span class="font-semibold">15-20%</span>
                        </p>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex items-center justify-end space-x-3">
                    <Button
                        @click="showFinishModal = false"
                        variant="ghost"
                        type="button"
                    >
                        Cancel
                    </Button>
                    <Button
                        @click="finishRoast"
                        variant="success"
                        :loading="finishForm.processing"
                        :disabled="finishForm.processing"
                    >
                        <CheckCircleIcon class="w-4 h-4 mr-2" />
                        Complete Roast
                    </Button>
                </div>
            </template>
        </Modal>

        <!-- AI Export Modal -->
        <Modal
            :show="showAIExportModal"
            @close="showAIExportModal = false"
            max-width="2xl"
        >
            <template #title>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <SparklesIcon class="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">AI Consultation Ready</h3>
                        <p class="text-sm text-slate-500">Export data for ChatGPT analysis</p>
                    </div>
                </div>
            </template>

            <div class="space-y-6">
                <!-- Success Message -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <CheckCircleIcon class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" />
                        <div class="flex-1">
                            <h4 class="font-semibold text-green-900 mb-1">Export Generated Successfully!</h4>
                            <p class="text-sm text-green-800">
                                Your roast batch data has been formatted and ready for AI consultation.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border border-indigo-200 rounded-lg p-6">
                    <h4 class="font-semibold text-indigo-900 mb-3 flex items-center">
                        <SparklesIcon class="w-5 h-5 mr-2" />
                        How to Use with ChatGPT
                    </h4>
                    <ol class="space-y-2 text-sm text-indigo-900">
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3">1</span>
                            <span class="flex-1">Download the JSON file using the button below</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3">2</span>
                            <span class="flex-1">Open ChatGPT (GPT-4 recommended) at <a href="https://chat.openai.com" target="_blank" class="font-semibold underline">chat.openai.com</a></span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3">3</span>
                            <span class="flex-1">Upload the JSON file or copy-paste the data</span>
                        </li>
                        <li class="flex items-start">
                            <span class="flex-shrink-0 w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold mr-3">4</span>
                            <span class="flex-1">Ask: <em>"Analyze this coffee roasting data and provide insights on roast quality, suggestions for improvement, and optimal parameters."</em></span>
                        </li>
                    </ol>
                </div>

                <!-- Data Preview -->
                <div v-if="aiExportData">
                    <h4 class="font-semibold text-slate-900 mb-3">Data Preview:</h4>
                    <div class="bg-slate-900 rounded-lg p-4 max-h-96 overflow-y-auto">
                        <pre class="text-xs text-green-400 font-mono">{{ JSON.stringify(aiExportData.preview, null, 2) }}</pre>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        Filename: <span class="font-mono font-semibold">{{ aiExportData.filename }}</span>
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center space-x-3">
                    <Button
                        @click="downloadAIExport"
                        variant="primary"
                        class="flex-1"
                    >
                        <ArrowDownTrayIcon class="w-4 h-4 mr-2" />
                        Download JSON File
                    </Button>
                    <Button
                        @click="copyToClipboard"
                        variant="secondary"
                        class="flex-1"
                    >
                        <DocumentTextIcon class="w-4 h-4 mr-2" />
                        Copy to Clipboard
                    </Button>
                </div>

                <!-- Helpful Tips -->
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                    <h5 class="font-semibold text-amber-900 mb-2 text-sm">💡 Pro Tips:</h5>
                    <ul class="space-y-1 text-xs text-amber-800">
                        <li>• Ask ChatGPT to compare your roast with industry standards</li>
                        <li>• Request specific advice on first crack timing optimization</li>
                        <li>• Get recommendations for different roast levels (light/medium/dark)</li>
                        <li>• Ask for troubleshooting if you experienced issues during roasting</li>
                    </ul>
                </div>
            </div>

            <template #footer>
                <div class="flex items-center justify-end">
                    <Button
                        @click="showAIExportModal = false"
                        variant="ghost"
                    >
                        Close
                    </Button>
                </div>
            </template>
        </Modal>
    </AppLayout>
</template>
