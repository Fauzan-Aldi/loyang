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
import {showToast, truncateString} from "@/Utils/Helper.js";

const props = defineProps({
    filters: {
        type: Object
    },
    users: {
        type: Object
    },
    branches: {
        type: Array,
        default: () => []
    },
});

const selectedUser = ref(null);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const nameInput = ref(null);
const tableHeads = ref(['#', "Nama", "Email", "Role", "Cabang", "Aksi"]);

const roleOptions = [
    { value: 'pusat', label: 'Admin Pusat' },
    { value: 'cabang', label: 'Admin Cabang' },
    { value: 'kasir', label: 'Kasir' },
];

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'cabang',
    branch_id: null,
});

const createUserModal = () => {
    form.reset();
    form.role = 'cabang';
    showCreateModal.value = true;
    nextTick(() => nameInput.value?.focus());
};

const editUserModal = (user) => {
    selectedUser.value = user;
    form.name = user.name;
    form.email = user.email;
    form.role = user.role || 'cabang';
    form.branch_id = user.branch_id;
    form.password = '';
    form.password_confirmation = '';
    showEditModal.value = true;
    nextTick(() => nameInput.value?.focus());
};

const deleteUserModal = (user) => {
    selectedUser.value = user;
    showDeleteModal.value = true;
};

const createUser = () => {
    form.post(route('users.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value?.focus(),
    });
};

const updateUser = () => {
    form.put(route('users.update', selectedUser.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value?.focus(),
    });
};

const deleteUser = () => {
    form.delete(route('users.destroy', selectedUser.value.id), {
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

const getRoleBadge = (role) => {
    const map = {
        pusat: 'bg-amber-100 text-amber-700 border-amber-200',
        cabang: 'bg-emerald-100 text-emerald-700 border-emerald-200',
        kasir: 'bg-blue-100 text-blue-700 border-blue-200',
    };
    return map[role] || 'bg-gray-100 text-gray-700 border-gray-200';
};

const getRoleLabel = (role) => {
    const map = { pusat: 'Admin Pusat', cabang: 'Admin Cabang', kasir: 'Kasir' };
    return map[role] || role;
};
</script>

<template>
    <Head title="User Management"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            User Management
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xl font-bold text-stone-800">Manajemen User ({{ users.total }})</h4>
                        <Button @click="createUserModal" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold">
                            <i class="fa fa-plus mr-1"></i> Tambah User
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
                                <tr v-for="(user, index) in users.data" :key="user.id" class="border-b border-stone-100 hover:bg-stone-50/50">
                                    <TableData class="px-6 py-4">
                                        {{ (users.current_page * users.per_page) - (users.per_page - (index + 1)) }}
                                    </TableData>
                                    <TableData class="px-6 py-4 text-left flex items-center" :title="user.name">
                                        <img
                                            :src="user.photo"
                                            class="h-10 w-10 bg-white rounded-full border"
                                            alt="User photo"
                                        />
                                        <span class="ml-3 font-bold text-stone-700">{{ truncateString(user.name, 25) }}</span>
                                    </TableData>
                                    <TableData class="px-6 py-4 text-stone-600">{{ user.email }}</TableData>
                                    <TableData class="px-6 py-4">
                                        <span :class="getRoleBadge(user.role)" class="px-2.5 py-1 text-xs rounded-full font-bold border">
                                            {{ getRoleLabel(user.role) }}
                                        </span>
                                    </TableData>
                                    <TableData class="px-6 py-4 text-stone-600">
                                        {{ user.branch?.name || 'Pusat (Semua Cabang)' }}
                                    </TableData>
                                    <TableData class="px-6 py-4 flex gap-2">
                                        <Button @click="editUserModal(user)" class="bg-stone-100 hover:bg-stone-200 text-stone-700">
                                            <i class="fa fa-edit"></i>
                                        </Button>
                                        <Button @click="deleteUserModal(user)" class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200">
                                            <i class="fa fa-trash-alt"></i>
                                        </Button>
                                    </TableData>
                                </tr>
                                <tr v-if="users.data?.length === 0">
                                    <td colspan="6" class="text-center py-6 text-stone-400">Belum ada data user.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--Create Modal-->
        <Modal
            title="Tambah User Baru"
            :show="showCreateModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="createUser"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                <div class="flex flex-col col-span-2">
                    <label for="create-name" class="text-stone-600 text-sm font-medium">Nama Lengkap</label>
                    <input
                        id="create-name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        placeholder="Nama lengkap user"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.name"/>
                </div>
                <div class="flex flex-col col-span-2">
                    <label for="create-email" class="text-stone-600 text-sm font-medium">Email</label>
                    <input
                        id="create-email"
                        v-model="form.email"
                        type="email"
                        placeholder="user@contoh.com"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.email"/>
                </div>
                <div class="flex flex-col">
                    <label for="create-password" class="text-stone-600 text-sm font-medium">Password</label>
                    <input
                        id="create-password"
                        v-model="form.password"
                        type="password"
                        placeholder="Min. 8 karakter"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.password"/>
                </div>
                <div class="flex flex-col">
                    <label for="create-password-confirm" class="text-stone-600 text-sm font-medium">Konfirmasi Password</label>
                    <input
                        id="create-password-confirm"
                        v-model="form.password_confirmation"
                        type="password"
                        placeholder="Ulangi password"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                </div>
                <div class="flex flex-col">
                    <label for="create-role" class="text-stone-600 text-sm font-medium">Role</label>
                    <select
                        id="create-role"
                        v-model="form.role"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option v-for="opt in roleOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                    <InputError :message="form.errors.role"/>
                </div>
                <div class="flex flex-col">
                    <label for="create-branch" class="text-stone-600 text-sm font-medium">Cabang</label>
                    <select
                        id="create-branch"
                        v-model="form.branch_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option :value="null">— Pusat (Semua Cabang) —</option>
                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                    </select>
                    <InputError :message="form.errors.branch_id"/>
                </div>
            </div>
        </Modal>

        <!--Edit Modal-->
        <Modal
            title="Edit User"
            :show="showEditModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="updateUser"
        >
            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                <div class="flex flex-col col-span-2">
                    <label for="edit-name" class="text-stone-600 text-sm font-medium">Nama Lengkap</label>
                    <input
                        id="edit-name"
                        ref="nameInput"
                        v-model="form.name"
                        type="text"
                        placeholder="Nama lengkap"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.name"/>
                </div>
                <div class="flex flex-col col-span-2">
                    <label for="edit-email" class="text-stone-600 text-sm font-medium">Email</label>
                    <input
                        id="edit-email"
                        v-model="form.email"
                        type="email"
                        placeholder="user@contoh.com"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.email"/>
                </div>
                <div class="flex flex-col">
                    <label for="edit-role" class="text-stone-600 text-sm font-medium">Role</label>
                    <select
                        id="edit-role"
                        v-model="form.role"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option v-for="opt in roleOptions" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
                    </select>
                    <InputError :message="form.errors.role"/>
                </div>
                <div class="flex flex-col">
                    <label for="edit-branch" class="text-stone-600 text-sm font-medium">Cabang</label>
                    <select
                        id="edit-branch"
                        v-model="form.branch_id"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    >
                        <option :value="null">— Pusat (Semua Cabang) —</option>
                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                    </select>
                    <InputError :message="form.errors.branch_id"/>
                </div>
                <div class="flex flex-col">
                    <label for="edit-password" class="text-stone-600 text-sm font-medium">Password Baru <span class="text-stone-400">(opsional)</span></label>
                    <input
                        id="edit-password"
                        v-model="form.password"
                        type="password"
                        placeholder="Kosongkan jika tidak ingin ubah"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                    <InputError :message="form.errors.password"/>
                </div>
                <div class="flex flex-col">
                    <label for="edit-password-confirm" class="text-stone-600 text-sm font-medium">Konfirmasi Password</label>
                    <input
                        id="edit-password-confirm"
                        v-model="form.password_confirmation"
                        type="password"
                        placeholder="Ulangi password baru"
                        class="mt-2 block w-full rounded border-stone-200 px-3 py-2 text-sm shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none"
                    />
                </div>
            </div>
        </Modal>

        <!--Delete Modal-->
        <Modal
            title="Hapus User"
            :show="showDeleteModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="deleteUser"
            maxWidth="sm"
            submitButtonText="Ya, Hapus!"
        >
            <p class="text-sm text-stone-600">Apakah Anda yakin ingin menghapus user <b>{{ selectedUser?.name }}</b> ({{ selectedUser?.email }})? Aksi ini tidak dapat dibatalkan.</p>
        </Modal>
    </AuthenticatedLayout>
</template>
