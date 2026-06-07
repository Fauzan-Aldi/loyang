<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import CardTable from "@/Components/Cards/CardTable.vue";
import TableData from "@/Components/TableData.vue";
import Button from "@/Components/Button.vue";
import InputError from "@/Components/InputError.vue";
import Modal from "@/Components/Modal.vue";
import {useForm} from '@inertiajs/vue3';
import {nextTick, ref} from 'vue';
import {showToast} from "@/Utils/Helper.js";

defineProps({
    branches: {
        type: Array
    },
});

const selectedBranch = ref(null);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const nameInput = ref(null);
const tableHeads = ref(['#', "Branch Name", "Address", "Phone", "Associated Users", "Action"]);

const form = useForm({
    name: null,
    address: null,
    phone: null,
});

const createBranchModal = () => {
    showCreateModal.value = true;
    nextTick(() => nameInput.value.focus());
};

const editBranchModal = (branch) => {
    selectedBranch.value = branch;
    form.name = branch.name;
    form.address = branch.address;
    form.phone = branch.phone;
    showEditModal.value = true;
    nextTick(() => nameInput.value.focus());
};

const deleteBranchModal = (branch) => {
    selectedBranch.value = branch;
    showDeleteModal.value = true;
};

const createBranch = () => {
    form.post(route('branches.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value.focus(),
    });
};

const updateBranch = () => {
    form.put(route('branches.update', selectedBranch.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value.focus(),
    });
};

const deleteBranch = () => {
    form.delete(route('branches.destroy', selectedBranch.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
    });
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    showDeleteModal.value = false;
    form.reset();
};
</script>

<template>
    <Head title="Manajemen Cabang"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            Cabang Toko
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold text-stone-800">Manajemen Cabang Toko</h4>
                        <Button @click="createBranchModal" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold">
                            Tambah Cabang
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
                                <tr v-for="(branch, index) in branches" :key="branch.id" class="border-b border-stone-100 hover:bg-stone-50/50">
                                    <TableData class="px-6 py-4">{{ index + 1 }}</TableData>
                                    <TableData class="px-6 py-4 font-bold text-amber-800">{{ branch.name }}</TableData>
                                    <TableData class="px-6 py-4">{{ branch.address || '-' }}</TableData>
                                    <TableData class="px-6 py-4">{{ branch.phone || '-' }}</TableData>
                                    <TableData class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs rounded-full font-bold bg-amber-50 border border-amber-200 text-amber-700">
                                            {{ branch.users_count || 0 }} User
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 flex gap-2">
                                        <Button @click="editBranchModal(branch)" class="bg-stone-100 hover:bg-stone-200 text-stone-700">
                                            <i class="fa fa-edit"></i>
                                        </Button>
                                        <Button @click="deleteBranchModal(branch)" type="red" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200">
                                            <i class="fa fa-trash-alt"></i>
                                        </Button>
                                    </TableData>
                                </tr>
                                <tr v-if="branches.length === 0">
                                    <td colspan="6" class="text-center py-6 text-stone-400">Belum ada data cabang toko.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--Create Modal-->
        <Modal
            title="Tambah Cabang Baru"
            :show="showCreateModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="createBranch"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                <div class="flex flex-col col-span-2">
                    <label for="name" class="text-stone-600 text-sm font-medium">Nama Cabang</label>
                    <input
                        id="name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        placeholder="Nama cabang (misal: Cabang Jakarta)"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.name"/>
                </div>
                <div class="flex flex-col">
                    <label for="phone" class="text-stone-600 text-sm font-medium">Nomor Telepon</label>
                    <input
                        id="phone"
                        v-model="form.phone"
                        type="text"
                        placeholder="Nomor telepon cabang"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.phone"/>
                </div>
                <div class="flex flex-col col-span-2">
                    <label for="address" class="text-stone-600 text-sm font-medium">Alamat Lengkap</label>
                    <textarea
                        id="address"
                        v-model="form.address"
                        rows="3"
                        placeholder="Alamat lengkap cabang toko"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    ></textarea>
                    <InputError :message="form.errors.address"/>
                </div>
            </div>
        </Modal>

        <!--Edit Modal-->
        <Modal
            title="Edit Detail Cabang"
            :show="showEditModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="updateBranch"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                <div class="flex flex-col col-span-2">
                    <label for="name" class="text-stone-600 text-sm font-medium">Nama Cabang</label>
                    <input
                        id="name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        placeholder="Nama cabang"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.name"/>
                </div>
                <div class="flex flex-col">
                    <label for="phone" class="text-stone-600 text-sm font-medium">Nomor Telepon</label>
                    <input
                        id="phone"
                        v-model="form.phone"
                        type="text"
                        placeholder="Nomor telepon"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.phone"/>
                </div>
                <div class="flex flex-col col-span-2">
                    <label for="address" class="text-stone-600 text-sm font-medium">Alamat Lengkap</label>
                    <textarea
                        id="address"
                        v-model="form.address"
                        rows="3"
                        placeholder="Alamat lengkap"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    ></textarea>
                    <InputError :message="form.errors.address"/>
                </div>
            </div>
        </Modal>

        <!--Delete Modal-->
        <Modal
            title="Hapus Cabang"
            :show="showDeleteModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="deleteBranch"
            maxWidth="sm"
            submitButtonText="Ya, Hapus!"
        >
            <p class="text-sm text-stone-600">Apakah Anda yakin ingin menghapus cabang <b>{{ selectedBranch?.name }}</b>? Aksi ini tidak dapat dibatalkan.</p>
        </Modal>
    </AuthenticatedLayout>
</template>
