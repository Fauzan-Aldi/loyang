<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import TableData from "@/Components/TableData.vue";
import Button from "@/Components/Button.vue";
import {ref} from 'vue';
import {getCurrency, numberFormat} from "@/Utils/Helper.js";

const props = defineProps({
    movements: Object,
});

const tableHeads = ref([
    '#',
    'Produk',
    'Toko / Cabang',
    'Tipe Pergerakan',
    'Perubahan Stok',
    'Keterangan',
    'Waktu / Tanggal'
]);

const getBadgeClass = (type) => {
    switch (type) {
        case 'sale':
            return 'bg-amber-100 border border-amber-300 text-amber-800';
        case 'transfer_in':
            return 'bg-emerald-100 border border-emerald-300 text-emerald-800';
        case 'transfer_out':
            return 'bg-red-100 border border-red-300 text-red-800';
        case 'purchase':
            return 'bg-blue-100 border border-blue-300 text-blue-800';
        case 'adjustment':
            return 'bg-stone-100 border border-stone-300 text-stone-800';
        default:
            return 'bg-stone-50 border border-stone-200 text-stone-600';
    }
};

const getTypeName = (type) => {
    switch (type) {
        case 'sale':
            return 'PENJUALAN (POS)';
        case 'transfer_in':
            return 'TRANSFER MASUK';
        case 'transfer_out':
            return 'TRANSFER KELUAR';
        case 'purchase':
            return 'PEMBELIAN SUPPLIER';
        case 'adjustment':
            return 'PENYESUAIAN STOK';
        default:
            return type.toUpperCase();
    }
};
</script>

<template>
    <Head title="Riwayat Pergerakan Stok"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            Riwayat Stok
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold text-stone-800">Riwayat Mutasi & Pergerakan Stok</h4>
                    </div>

                    <div class="block w-full overflow-x-auto">
                        <table class="items-center w-full bg-transparent border-collapse">
                            <thead>
                                <tr class="text-xs text-stone-500 uppercase font-semibold border-b border-stone-200 bg-stone-50 text-left">
                                    <th v-for="head in tableHeads" :key="head" class="px-6 py-3">
                                        {{ head }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(movement, index) in movements.data" :key="movement.id" class="border-b border-stone-100 hover:bg-stone-50/50">
                                    <TableData class="px-6 py-4 text-xs">
                                        {{ (movements.current_page * movements.per_page) - (movements.per_page - (index + 1)) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-bold text-amber-800">
                                        {{ movement.product?.name }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-semibold text-stone-700">
                                        {{ movement.branch?.name || '-' }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs rounded-full font-bold uppercase tracking-wider" :class="getBadgeClass(movement.type)">
                                            {{ getTypeName(movement.type) }}
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 font-bold text-sm">
                                        <span v-if="parseFloat(movement.quantity) > 0" class="text-emerald-600">
                                            +{{ movement.quantity }} Pcs
                                        </span>
                                        <span v-else class="text-red-500">
                                            {{ movement.quantity }} Pcs
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 text-xs italic text-stone-500 max-w-xs truncate" :title="movement.notes">
                                        {{ movement.notes || '-' }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-xs text-stone-500">
                                        {{ new Date(movement.created_at).toLocaleString() }}
                                    </TableData>
                                </tr>
                                <tr v-if="movements.data.length === 0">
                                    <td colspan="7" class="text-center py-6 text-stone-400">Belum ada catatan mutasi stok.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
