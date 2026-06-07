<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head, useForm, usePage} from '@inertiajs/vue3';
import CardLineChart from "@/Components/Cards/CardLineChart.vue";
import CardBarChart from "@/Components/Cards/CardBarChart.vue";
import {numberFormat} from "@/Utils/Helper.js";
import {watch, computed} from "vue";

const props = defineProps({
    date: String,
    total_orders: Object,
    total_profit: Object,
    total_loss: Object,
    total_expense: Object,
    total_sales: Object,
    total_paid: Object,
    total_items_sold: Object,
    profit_line_chart: Object,
    orders_bar_chart: Object,
    branches: Array,
    selectedBranchId: Number,
});

const form = useForm({
    date: props.date,
    branch_id: props.selectedBranchId || '',
});

watch(() => [form.date, form.branch_id], async () => {
    form.get(route('dashboard'), {
        preserveScroll: true,
    });
});

const formattedMonthLabel = computed(() => {
    if (!form.date) return "";
    const [year, month] = form.date.split("-");
    const dateObj = new Date(year, parseInt(month) - 1, 1);
    return dateObj.toLocaleDateString("id-ID", { month: "long", year: "numeric" });
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #breadcrumb>
            Dashboard
        </template>



        <!-- Title & Toolbar Selector Row -->
        <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between select-none">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight flex items-center">
                    Penjualan
                </h1>
                <div class="flex items-center space-x-2 mt-1 text-gray-500 text-xs font-semibold">
                    <i class="far fa-calendar-alt text-gray-400"></i>
                    <span>{{ formattedMonthLabel }} (% dibandingkan bulan kemarin)</span>
                </div>
            </div>
            
            <!-- Date & Branch Filters -->
            <div class="mt-4 md:mt-0 flex items-center gap-3">
                <!-- Branch Selector for Pusat -->
                <div v-if="$page.props.auth.user.role === 'pusat'" class="relative inline-block text-left bg-white border border-gray-200 rounded-lg shadow-sm">
                    <select
                        v-model="form.branch_id"
                        class="bg-transparent border-0 text-gray-700 focus:ring-0 focus:outline-none text-xs px-4 py-2 pr-8 cursor-pointer font-bold appearance-none rounded-lg"
                    >
                        <option value="">Semua Cabang (Pusat)</option>
                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                            {{ branch.name }}
                        </option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                        <i class="fas fa-chevron-down text-[10px]"></i>
                    </div>
                </div>

                <!-- Month Selector styled like Dropdown "Bulan" -->
                <div class="relative inline-block text-left bg-white border border-gray-200 rounded-lg shadow-sm">
                    <input
                        type="month"
                        v-model="form.date"
                        class="bg-transparent border-0 text-gray-700 focus:ring-0 focus:outline-none text-xs px-4 py-2 cursor-pointer font-bold rounded-lg uppercase"
                    />
                </div>
            </div>
        </div>

        <!-- Split Metrics Container Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col lg:flex-row overflow-hidden mb-6">
            <!-- Left side (1/3 width): Total Penjualan -->
            <div class="w-full lg:w-1/3 p-6 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gray-200 bg-gray-50/10 select-none">
                <div class="flex-grow">
                    <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider block">Total Penjualan</span>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tight my-4">
                        {{ $page.props.currency }} {{ numberFormat(total_sales.selected) }}
                    </h2>
                </div>
                <div class="mt-2">
                    <span 
                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold"
                        :class="total_sales.stateArray === 'up' ? 'bg-[#e6fcf5] text-[#0ca678]' : 'bg-[#fff5f5] text-[#f03e3e]'"
                    >
                        <i 
                            class="fas mr-1 text-[9px]"
                            :class="total_sales.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                        ></i>
                        {{ total_sales.percentage_change }}%
                    </span>
                </div>
            </div>

            <!-- Right side (2/3 width): Grid of 6 metrics -->
            <div class="w-full lg:w-2/3 grid grid-cols-1 md:grid-cols-3 select-none">
                <!-- Metric 1: Laba Kotor -->
                <div class="p-6 border-b border-gray-200 md:border-r flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold tracking-wider block mb-1">Laba Kotor</span>
                        <span class="text-base font-extrabold text-gray-800">
                            {{ $page.props.currency }} {{ numberFormat(total_profit.selected) }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <span 
                            class="inline-flex items-center text-xs font-bold"
                            :class="total_profit.stateArray === 'up' ? 'text-emerald-500' : 'text-red-500'"
                        >
                            <i 
                                class="fas mr-1 text-[9px]"
                                :class="total_profit.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                            {{ total_profit.percentage_change }}%
                        </span>
                    </div>
                </div>

                <!-- Metric 2: Penerimaan -->
                <div class="p-6 border-b border-gray-200 md:border-r flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold tracking-wider block mb-1">Penerimaan</span>
                        <span class="text-base font-extrabold text-gray-800">
                            {{ $page.props.currency }} {{ numberFormat(total_paid.selected) }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <span 
                            class="inline-flex items-center text-xs font-bold"
                            :class="total_paid.stateArray === 'up' ? 'text-emerald-500' : 'text-red-500'"
                        >
                            <i 
                                class="fas mr-1 text-[9px]"
                                :class="total_paid.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                            {{ total_paid.percentage_change }}%
                        </span>
                    </div>
                </div>



                <!-- Metric 4: Transaksi -->
                <div class="p-6 md:border-r flex flex-col justify-between border-b md:border-b-0 border-gray-200">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold tracking-wider block mb-1">Transaksi</span>
                        <span class="text-base font-extrabold text-gray-800">
                            {{ numberFormat(total_orders.selected) }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <span 
                            class="inline-flex items-center text-xs font-bold"
                            :class="total_orders.stateArray === 'up' ? 'text-emerald-500' : 'text-red-500'"
                        >
                            <i 
                                class="fas mr-1 text-[9px]"
                                :class="total_orders.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                            {{ total_orders.percentage_change }}%
                        </span>
                    </div>
                </div>

                <!-- Metric 5: Produk Terjual -->
                <div class="p-6 md:border-r flex flex-col justify-between border-b md:border-b-0 border-gray-200">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold tracking-wider block mb-1">Produk Terjual</span>
                        <span class="text-base font-extrabold text-gray-800">
                            {{ numberFormat(total_items_sold.selected) }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <span 
                            class="inline-flex items-center text-xs font-bold"
                            :class="total_items_sold.stateArray === 'up' ? 'text-emerald-500' : 'text-red-500'"
                        >
                            <i 
                                class="fas mr-1 text-[9px]"
                                :class="total_items_sold.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                            {{ total_items_sold.percentage_change }}%
                        </span>
                    </div>
                </div>

                <!-- Metric 6: Kerugian (Loss) -->
                <div class="p-6 flex flex-col justify-between">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold tracking-wider block mb-1">Kerugian (Loss)</span>
                        <span class="text-base font-extrabold text-gray-800">
                            {{ $page.props.currency }} {{ numberFormat(total_loss.selected) }}
                        </span>
                    </div>
                    <div class="mt-2">
                        <span 
                            class="inline-flex items-center text-xs font-bold"
                            :class="total_loss.stateArray === 'up' ? 'text-emerald-500' : 'text-red-500'"
                        >
                            <i 
                                class="fas mr-1 text-[9px]"
                                :class="total_loss.stateArray === 'up' ? 'fa-chevron-up' : 'fa-chevron-down'"
                            ></i>
                            {{ total_loss.percentage_change }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Line Chart (Profit) -->
            <div class="xl:col-span-2">
                <CardLineChart
                    :profit_line_chart="profit_line_chart"
                />
            </div>
            <!-- Bar Chart (Orders) -->
            <div>
                <CardBarChart
                    :orders_bar_chart="orders_bar_chart"
                />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
