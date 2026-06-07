<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import TableData from "@/Components/TableData.vue";
import Button from "@/Components/Button.vue";
import InputError from "@/Components/InputError.vue";
import Modal from "@/Components/Modal.vue";
import {useForm} from '@inertiajs/vue3';
import {nextTick, ref} from 'vue';
import {showToast, getCurrency} from "@/Utils/Helper.js";

const props = defineProps({
    transfers: Object,
    branches: Array,
    products: Array,
});

const showCreateModal = ref(false);
const showApproveModal = ref(false);
const showRejectModal = ref(false);
const selectedTransfer = ref(null);

const tableHeads = ref([
    '#',
    'Product',
    'From (Sender)',
    'To (Receiver)',
    'Qty',
    'Requested By',
    'Status',
    'Date',
    'Action'
]);

const form = useForm({
    from_branch_id: '',
    to_branch_id: '',
    product_id: '',
    quantity: '',
    notes: '',
});

const createTransferModal = () => {
    form.reset();
    showCreateModal.value = true;
};

const approveTransferModal = (transfer) => {
    selectedTransfer.value = transfer;
    showApproveModal.value = true;
};

const rejectTransferModal = (transfer) => {
    selectedTransfer.value = transfer;
    showRejectModal.value = true;
};

const requestTransfer = () => {
    form.post(route('transfers.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        }
    });
};

const approveTransfer = () => {
    form.put(route('transfers.approve', selectedTransfer.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        }
    });
};

const rejectTransfer = () => {
    form.put(route('transfers.reject', selectedTransfer.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        }
    });
};

const closeModal = () => {
    showCreateModal.value = false;
    showApproveModal.value = false;
    showRejectModal.value = false;
    form.reset();
};
</script>

<template>
    <Head title="Transfer Stok Antar Cabang"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            Transfer Stok
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold text-stone-800">Transfer Stok Antar Cabang</h4>
                        <Button @click="createTransferModal" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold">
                            Minta Transfer Stok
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
                                <tr v-for="(transfer, index) in transfers.data" :key="transfer.id" class="border-b border-stone-100 hover:bg-stone-50/50">
                                    <TableData class="px-6 py-4">
                                        {{ (transfers.current_page * transfers.per_page) - (transfers.per_page - (index + 1)) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-bold text-stone-800">
                                        {{ transfer.product?.name }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-red-600 font-medium">
                                        {{ transfer.from_branch?.name }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-emerald-600 font-medium">
                                        {{ transfer.to_branch?.name }}
                                    </TableData>
                                    <TableData class="px-6 py-4 font-semibold">
                                        {{ transfer.quantity }} Pcs
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        {{ transfer.user?.name || '-' }}
                                    </TableData>
                                    <TableData class="px-6 py-4">
                                        <span v-if="transfer.status === 'pending'" class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-100 border border-amber-300 text-amber-800">
                                            PENDING
                                        </span>
                                        <span v-else-if="transfer.status === 'approved'" class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-100 border border-emerald-300 text-emerald-800">
                                            APPROVED
                                        </span>
                                        <span v-else class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-100 border border-red-300 text-red-800">
                                            REJECTED
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 text-xs text-stone-500">
                                        {{ new Date(transfer.created_at).toLocaleDateString() }}
                                    </TableData>
                                    <TableData class="px-6 py-4 flex gap-1.5">
                                        <!-- Actions only if pending -->
                                        <template v-if="transfer.status === 'pending'">
                                            <!-- Approve if pusat, or if destination branch admin -->
                                            <Button
                                                v-if="$page.props.auth.user.role === 'pusat' || $page.props.auth.user.branch_id === transfer.to_branch_id"
                                                @click="approveTransferModal(transfer)"
                                                class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs py-1 px-2.5"
                                            >
                                                Approve
                                            </Button>
                                            <Button
                                                v-if="$page.props.auth.user.role === 'pusat' || $page.props.auth.user.branch_id === transfer.to_branch_id"
                                                @click="rejectTransferModal(transfer)"
                                                type="red"
                                                class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-2.5"
                                            >
                                                Reject
                                            </Button>
                                        </template>
                                        <span v-else class="text-stone-400 text-xs">-</span>
                                    </TableData>
                                </tr>
                                <tr v-if="transfers.data.length === 0">
                                    <td colspan="9" class="text-center py-6 text-stone-400">Belum ada riwayat transfer stok.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Request Transfer Modal -->
        <Modal
            title="Minta Transfer Stok Baru"
            :show="showCreateModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="requestTransfer"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Cabang Pengirim (Sumber)</label>
                    <select
                        v-model="form.from_branch_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="">Pilih Cabang Pengirim</option>
                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                            {{ branch.name }}
                        </option>
                    </select>
                    <InputError :message="form.errors.from_branch_id"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Cabang Penerima (Tujuan)</label>
                    <select
                        v-model="form.to_branch_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="">Pilih Cabang Penerima</option>
                        <!-- Default to user's branch if user is branch admin/cashier -->
                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                            {{ branch.name }}
                        </option>
                    </select>
                    <InputError :message="form.errors.to_branch_id"/>
                </div>

                <div class="flex flex-col col-span-2">
                    <label class="text-stone-600 text-sm font-medium">Pilih Produk</label>
                    <select
                        v-model="form.product_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option value="">Pilih Produk</option>
                        <option v-for="p in products" :key="p.id" :value="p.id">
                            {{ p.name }} (Stok: {{ p.quantity }})
                        </option>
                    </select>
                    <InputError :message="form.errors.product_id"/>
                </div>

                <div class="flex flex-col">
                    <label class="text-stone-600 text-sm font-medium">Jumlah Transfer (Quantity)</label>
                    <input
                        v-model="form.quantity"
                        type="number"
                        step="0.01"
                        placeholder="Masukkan jumlah stok"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.quantity"/>
                </div>

                <div class="flex flex-col col-span-2">
                    <label class="text-stone-600 text-sm font-medium">Catatan / Keterangan</label>
                    <textarea
                        v-model="form.notes"
                        rows="2"
                        placeholder="Tulis alasan transfer stok"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    ></textarea>
                    <InputError :message="form.errors.notes"/>
                </div>
            </div>
        </Modal>

        <!-- Approve Modal -->
        <Modal
            title="Approve Transfer Stok"
            :show="showApproveModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="approveTransfer"
            maxWidth="sm"
            submitButtonText="Setujui & Transfer"
        >
            <p class="text-sm text-stone-600">
                Apakah Anda yakin ingin menyetujui transfer stok sebanyak <b>{{ selectedTransfer?.quantity }}</b> produk <b>{{ selectedTransfer?.product?.name }}</b> dari <b>{{ selectedTransfer?.from_branch?.name }}</b> ke <b>{{ selectedTransfer?.to_branch?.name }}</b>?
            </p>
        </Modal>

        <!-- Reject Modal -->
        <Modal
            title="Reject Transfer Stok"
            :show="showRejectModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="rejectTransfer"
            maxWidth="sm"
            submitButtonText="Ya, Tolak"
        >
            <p class="text-sm text-stone-600">
                Apakah Anda yakin ingin menolak transfer stok produk ini?
            </p>
        </Modal>
    </AuthenticatedLayout>
</template>
