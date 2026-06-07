<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import TableData from "@/Components/TableData.vue";
import Button from "@/Components/Button.vue";
import InputError from "@/Components/InputError.vue";
import Modal from "@/Components/Modal.vue";
import {useForm} from '@inertiajs/vue3';
import {ref, computed} from 'vue';
import {showToast, getCurrency, numberFormat} from "@/Utils/Helper.js";

const props = defineProps({
    purchases: Object,
    suppliers: Array,
    branches: Array,
    products: Array,
});

const showCreateModal = ref(false);
const showPaymentModal = ref(false);
const selectedPurchase = ref(null);

const tableHeads = ref([
    '#',
    'Purchase No',
    'Supplier',
    'Branch (Target)',
    'Total',
    'Paid',
    'Due',
    'Status',
    'Date',
    'Action'
]);

// Purchase Create Form
const form = useForm({
    supplier_id: '',
    branch_id: '',
    purchase_date: new Date().toISOString().split('T')[0],
    items: [
        { product_id: '', quantity: 1, unit_price: 0 }
    ],
    paid_amount: 0,
    payment_method: 'cash',
    note: '',
});

// Supplier Payment Form
const paymentForm = useForm({
    amount: 0,
    payment_date: new Date().toISOString().split('T')[0],
    payment_method: 'cash',
    note: 'Sisa pembayaran tagihan supplier',
});

const addItem = () => {
    form.items.push({ product_id: '', quantity: 1, unit_price: 0 });
};

const removeItem = (index) => {
    form.items.splice(index, 1);
};

const calculateItemSubtotal = (item) => {
    return numberFormat(item.quantity * item.unit_price);
};

const purchaseTotal = computed(() => {
    return form.items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
});

const createPurchaseModal = () => {
    form.reset();
    form.purchase_date = new Date().toISOString().split('T')[0],
    form.items = [{ product_id: '', quantity: 1, unit_price: 0 }];
    showCreateModal.value = true;
};

const makePaymentModal = (purchase) => {
    selectedPurchase.value = purchase;
    paymentForm.reset();
    paymentForm.amount = purchase.due_amount;
    paymentForm.payment_date = new Date().toISOString().split('T')[0],
    showPaymentModal.value = true;
};

const submitPurchase = () => {
    form.post(route('purchases.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        }
    });
};

const submitPayment = () => {
    paymentForm.post(route('purchases.payments.store', selectedPurchase.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        }
    });
};

const closeModal = () => {
    showCreateModal.value = false;
    showPaymentModal.value = false;
    form.reset();
    paymentForm.reset();
};
</script>

<template>
    <Head title="Pembelian Supplier & Stok Masuk"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            Pembelian Stok
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold text-stone-800">Pembelian Stok dari Supplier</h4>
                        <Button @click="createPurchaseModal" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold">
                            Tambah Pembelian Stok
                        </Button>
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
                                <tr v-for="(purchase, index) in purchases.data" :key="purchase.id" class="border-b border-stone-100 hover:bg-stone-50/50">
                                    <TableData class="px-6 py-4">
                                        {{ (purchases.current_page * purchases.per_page) - (purchases.per_page - (index + 1)) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-bold text-amber-800">
                                        {{ purchase.purchase_number }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        {{ purchase.supplier?.name || '-' }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-medium text-stone-700">
                                        {{ purchase.branch?.name || '-' }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        {{ getCurrency() }}{{ numberFormat(purchase.total_amount) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-emerald-600 font-semibold">
                                        {{ getCurrency() }}{{ numberFormat(purchase.paid_amount) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-red-600 font-semibold">
                                        {{ getCurrency() }}{{ numberFormat(purchase.due_amount) }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        <span v-if="purchase.status === 'paid'" class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800">
                                            LUNAS
                                        </span>
                                        <span v-else-if="purchase.status === 'partial'" class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-100 border border-amber-300 text-amber-800">
                                            SEBAGIAN
                                        </span>
                                        <span v-else class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-100 border border-red-300 text-red-800">
                                            BELUM BAYAR
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 text-xs text-stone-500">
                                        {{ new Date(purchase.purchase_date).toLocaleDateString() }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        <Button
                                            v-if="purchase.due_amount > 0"
                                            @click="makePaymentModal(purchase)"
                                            class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs py-1 px-2.5 font-semibold"
                                        >
                                            Bayar Hutang
                                        </Button>
                                        <span v-else class="text-stone-400 text-xs">Lunas</span>
                                    </TableData>
                                </tr>
                                <tr v-if="purchases.data.length === 0">
                                    <td colspan="10" class="text-center py-6 text-stone-400">Belum ada riwayat pembelian supplier.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Purchase Modal -->
        <Modal
            title="Catat Pembelian Stok Baru"
            :show="showCreateModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="submitPurchase"
            maxWidth="3xl"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-3 mb-4">
                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Pilih Supplier</label>
                    <select
                        v-model="form.supplier_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="">Pilih Supplier</option>
                        <option v-for="s in suppliers" :key="s.id" :value="s.id">
                            {{ s.name }}
                        </option>
                    </select>
                    <InputError :message="form.errors.supplier_id"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Toko Tujuan (Stok Masuk)</label>
                    <select
                        v-model="form.branch_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="">Pilih Cabang</option>
                        <option v-for="b in branches" :key="b.id" :value="b.id">
                            {{ b.name }}
                        </option>
                    </select>
                    <InputError :message="form.errors.branch_id"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Tanggal Pembelian</label>
                    <input
                        v-model="form.purchase_date"
                        type="date"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.purchase_date"/>
                </div>
            </div>

            <!-- Itemized List Table -->
            <div class="border-t border-stone-100 pt-4">
                <div class="flex justify-between items-center mb-2">
                    <h5 class="font-bold text-stone-700 text-sm">Item Produk Pembelian</h5>
                    <button type="button" @click="addItem" class="text-xs bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-800 px-2 py-1 rounded font-bold">
                        + Tambah Baris
                    </button>
                </div>

                <div class="space-y-3 max-h-48 overflow-y-auto pr-1">
                    <div v-for="(item, index) in form.items" :key="index" class="flex gap-2 items-center bg-stone-50 p-2.5 rounded-lg border border-stone-200">
                        <div class="w-1/2">
                            <select
                                v-model="item.product_id"
                                class="w-full rounded border-stone-200 px-2.5 py-1.5 text-xs outline-none"
                            >
                                <option value="">Pilih Produk</option>
                                <option v-for="p in products" :key="p.id" :value="p.id">
                                    {{ p.name }}
                                </option>
                            </select>
                        </div>
                        <div class="w-20">
                            <input
                                v-model="item.quantity"
                                type="number"
                                step="0.01"
                                placeholder="Qty"
                                class="w-full text-center rounded border-stone-200 px-1 py-1.5 text-xs outline-none"
                            />
                        </div>
                        <div class="w-32">
                            <input
                                v-model="item.unit_price"
                                type="number"
                                placeholder="Harga Satuan"
                                class="w-full text-right rounded border-stone-200 px-2 py-1.5 text-xs outline-none"
                            />
                        </div>
                        <div class="w-24 text-right text-xs font-bold text-stone-700">
                            {{ getCurrency() }}{{ calculateItemSubtotal(item) }}
                        </div>
                        <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700 px-2">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Totals & Payments -->
            <div class="border-t border-stone-100 mt-4 pt-4 grid gap-4 grid-cols-1 md:grid-cols-3">
                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Metode Pembayaran</label>
                    <select
                        v-model="form.payment_method"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="cash">Cash (Tunai)</option>
                        <option value="bank_transfer">Transfer Bank</option>
                        <option value="card">Kartu Kredit/Debit</option>
                    </select>
                    <InputError :message="form.errors.payment_method"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Jumlah yang Dibayar</label>
                    <input
                        v-model="form.paid_amount"
                        type="number"
                        placeholder="Jumlah nominal bayar"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none text-right font-bold text-emerald-600"
                    />
                    <InputError :message="form.errors.paid_amount"/>
                </div>

                <div class="flex flex-col bg-stone-50 border border-stone-200 p-3 rounded-xl justify-center text-right">
                    <span class="text-xs text-stone-500 uppercase font-semibold">Total Tagihan:</span>
                    <span class="text-xl font-extrabold text-amber-700 mt-1">
                        {{ getCurrency() }}{{ numberFormat(purchaseTotal) }}
                    </span>
                    <span class="text-[10px] text-stone-400 mt-1">
                        Sisa Hutang: {{ getCurrency() }}{{ numberFormat(Math.max(purchaseTotal - form.paid_amount, 0)) }}
                    </span>
                </div>

                <div class="flex flex-col col-span-3">
                    <label class="text-stone-600 text-sm font-medium">Catatan / Keterangan Pembelian</label>
                    <textarea
                        v-model="form.note"
                        rows="2"
                        placeholder="Keterangan tambahan nota pembelian"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    ></textarea>
                    <InputError :message="form.errors.note"/>
                </div>
            </div>
        </Modal>

        <!-- Payment Add Modal -->
        <Modal
            title="Bayar Sisa Tagihan Supplier"
            :show="showPaymentModal"
            :formProcessing="paymentForm.processing"
            @close="closeModal"
            @submitAction="submitPayment"
            maxWidth="sm"
        >
            <div class="flex flex-col gap-3">
                <div>
                    <span class="text-xs text-stone-500 block">Nomor Invoice:</span>
                    <span class="font-bold text-amber-800 text-sm">{{ selectedPurchase?.purchase_number }}</span>
                </div>
                <div>
                    <span class="text-xs text-stone-500 block">Sisa Hutang:</span>
                    <span class="font-bold text-red-600 text-lg">{{ getCurrency() }}{{ numberFormat(selectedPurchase?.due_amount) }}</span>
                </div>

                <div class="flex flex-col border-t border-stone-100 pt-3">
                    <label class="text-stone-600 text-sm font-medium">Jumlah yang Dibayarkan</label>
                    <input
                        v-model="paymentForm.amount"
                        type="number"
                        step="0.01"
                        class="mt-1.5 block w-full rounded border-stone-200 px-3 py-2 text-sm font-bold text-emerald-600 outline-none"
                    />
                    <InputError :message="paymentForm.errors.amount"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Metode Pembayaran</label>
                    <select
                        v-model="paymentForm.payment_method"
                        class="mt-1.5 block w-full rounded border-stone-200 px-3 py-2 text-sm outline-none"
                    >
                        <option value="cash">Tunai (Cash)</option>
                        <option value="bank_transfer">Transfer Bank</option>
                    </select>
                    <InputError :message="paymentForm.errors.payment_method"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Tanggal Bayar</label>
                    <input
                        v-model="paymentForm.payment_date"
                        type="date"
                        class="mt-1.5 block w-full rounded border-stone-200 px-3 py-2 text-sm outline-none"
                    />
                    <InputError :message="paymentForm.errors.payment_date"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Keterangan / Memo</label>
                    <input
                        v-model="paymentForm.note"
                        type="text"
                        placeholder="Keterangan transfer"
                        class="mt-1.5 block w-full rounded border-stone-200 px-3 py-2 text-sm outline-none"
                    />
                    <InputError :message="paymentForm.errors.note"/>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
