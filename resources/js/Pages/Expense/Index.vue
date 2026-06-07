<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head} from '@inertiajs/vue3';
import CardTable from "@/Components/Cards/CardTable.vue";
import TableData from "@/Components/TableData.vue";
import Button from "@/Components/Button.vue";
import InputError from "@/Components/InputError.vue";
import Modal from "@/Components/Modal.vue";

defineProps({
    filters: {
        type: Object
    },
    expenses: {
        type: Object
    },
    branches: {
        type: Array,
        default: () => []
    }
});

import {useForm, usePage} from '@inertiajs/vue3';
import {nextTick, ref} from 'vue';
import DashboardInputGroup from "@/Components/DashboardInputGroup.vue";
import {showToast} from "@/Utils/Helper.js";

const page = usePage();
const selectedExpense = ref(null);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const nameInput = ref(null);
const tableHeads = ref(
    page.props.auth.user?.role === 'pusat'
        ? ['#', "Name", "Branch", "Amount", "Expense Date", "Action"]
        : ['#', "Name", "Amount", "Expense Date", "Action"]
);

const form = useForm({
    name: "",
    description: "",
    amount: "",
    expense_date: "",
    branch_id: "",
});

const editExpenseModal = (expense) => {
    selectedExpense.value = expense;

    form.name = expense.name;
    form.description = expense.description;
    form.amount = expense.amount;
    form.expense_date = expense.expense_date;
    form.branch_id = expense.branch_id || "";

    showEditModal.value = true;
    nextTick(() => nameInput.value.focus());
};

const deleteExpenseModal = (expense) => {
    selectedExpense.value = expense;
    showDeleteModal.value = true;
};

const createExpense = () => {
    form.post(route('expenses.store'), {
        preserveScroll: true,
        onSuccess: (e) => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value.focus(),
    });
};

const updateExpense = () => {
    form.put(route('expenses.update', selectedExpense.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal();
            showToast();
        },
        onError: () => nameInput.value.focus(),
    });
};

const deleteExpense = () => {
    form.delete(route('expenses.destroy', selectedExpense.value.id), {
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
    <Head title="Expense"/>

    <AuthenticatedLayout>
        <template #breadcrumb>
            Expenses
        </template>

        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <CardTable
                    indexRoute="expenses.index"
                    :paginatedData="expenses"
                    :filters="filters"
                    :tableHeads="tableHeads"
                >
                    <template #cardHeader>
                        <div class="flex justify-between items-center">
                            <h4 class="text-2xl">Apply filters({{expenses.total}})</h4>
                            <Button @click=" showCreateModal = true">Create Expense</Button>
                        </div>
                    </template>

                    <tr v-for="(expense, index) in expenses.data" :key="expense.id">
                        <TableData>
                            {{ (expenses.current_page * expenses.per_page) - (expenses.per_page - (index + 1)) }}
                        </TableData>
                        <TableData>{{ expense.name }}</TableData>
                        <TableData v-if="page.props.auth.user?.role === 'pusat'">
                            {{ expense.branch?.name || 'Pusat' }}
                        </TableData>
                        <TableData>{{ expense.amount }}</TableData>
                        <TableData>{{ expense.expense_date }}</TableData>
                        <TableData>
                            <Button @click="editExpenseModal(expense)">
                                <i class="fa fa-edit"></i>
                            </Button>
                            <Button
                                @click="deleteExpenseModal(expense)"
                                type="red"
                            >
                                <i class="fa fa-trash-alt"></i>
                            </Button>
                        </TableData>
                    </tr>
                </CardTable>
            </div>
        </div>

        <!--Create data-->
        <Modal
            title="Create"
            :show="showCreateModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="createExpense"
        >
            <div>
                <DashboardInputGroup
                    label="Name"
                    name="name"
                    v-model="form.name"
                    placeholder="Enter name"
                    :errorMessage="form.errors.name"
                    @keyupEnter="createExpense"
                />
            </div>
            <div class="mt-2 grid gap-4 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
                <div class="flex flex-col overflow-auto">
                    <DashboardInputGroup
                        label="Amount"
                        name="amount"
                        v-model="form.amount"
                        placeholder="Enter amount"
                        :errorMessage="form.errors.amount"
                        @keyupEnter="createExpense"
                        type="number"
                    />
                </div>
                <div class="flex flex-col overflow-auto">
                    <DashboardInputGroup
                        label="Expense Date"
                        name="expense_date"
                        v-model="form.expense_date"
                        placeholder="Enter expense date"
                        :errorMessage="form.errors.expense_date"
                        @keyupEnter="createExpense"
                        type="date"
                    />
                </div>
            </div>
            <div v-if="page.props.auth.user?.role === 'pusat'" class="mt-2">
                <label for="branch_id" class="text-stone-600 text-sm font-medium">Branch</label>
                <select
                    id="branch_id"
                    v-model="form.branch_id"
                    class="mt-2 block w-full rounded-md border border-gray-200 px-2 py-2 shadow-sm outline-none focus:outline-none focus:shadow-outline bg-white text-sm"
                >
                    <option value="">Select Branch</option>
                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                        {{ branch.name }}
                    </option>
                </select>
                <InputError :message="form.errors.branch_id"/>
            </div>

            <div class="mt-2">
                <label for="description" class="text-stone-600 text-sm font-medium">Description</label>
                <textarea
                    id="description"
                    v-model="form.description"
                    type="text"
                    rows="3"
                    placeholder="Enter description"
                    class="mt-2 block w-full rounded-md border border-gray-200 px-2 py-2 shadow-sm outline-none focus:outline-none focus:shadow-outline"
                ></textarea>
                <InputError :message="form.errors.description"/>
            </div>
        </Modal>

        <!--Edit data-->
        <Modal
            title="Edit"
            :show="showEditModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="updateExpense"
        >
            <div>
                <DashboardInputGroup
                    label="Name"
                    name="name"
                    v-model="form.name"
                    placeholder="Enter name"
                    :errorMessage="form.errors.name"
                    @keyupEnter="createExpense"
                />
            </div>
            <div class="mt-2 grid gap-4 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3">
                <div class="flex flex-col overflow-auto">
                    <DashboardInputGroup
                        label="Amount"
                        name="amount"
                        v-model="form.amount"
                        placeholder="Enter amount"
                        :errorMessage="form.errors.amount"
                        @keyupEnter="createExpense"
                        type="number"
                    />
                </div>
                <div class="flex flex-col overflow-auto">
                    <DashboardInputGroup
                        label="Expense Date"
                        name="expense_date"
                        v-model="form.expense_date"
                        placeholder="Enter expense date"
                        :errorMessage="form.errors.expense_date"
                        @keyupEnter="createExpense"
                        type="date"
                    />
                </div>
            </div>
            <div v-if="page.props.auth.user?.role === 'pusat'" class="mt-2">
                <label for="branch_id_edit" class="text-stone-600 text-sm font-medium">Branch</label>
                <select
                    id="branch_id_edit"
                    v-model="form.branch_id"
                    class="mt-2 block w-full rounded-md border border-gray-200 px-2 py-2 shadow-sm outline-none focus:outline-none focus:shadow-outline bg-white text-sm"
                >
                    <option value="">Select Branch</option>
                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">
                        {{ branch.name }}
                    </option>
                </select>
                <InputError :message="form.errors.branch_id"/>
            </div>

            <div class="mt-2">
                <label for="description" class="text-stone-600 text-sm font-medium">Description</label>
                <textarea
                    id="description"
                    v-model="form.description"
                    type="text"
                    rows="3"
                    placeholder="Enter description"
                    class="mt-2 block w-full rounded-md border border-gray-200 px-2 py-2 shadow-sm outline-none focus:outline-none focus:shadow-outline"
                ></textarea>
                <InputError :message="form.errors.description"/>
            </div>
        </Modal>

        <!--Delete data-->
        <Modal
            title="Delete"
            :show="showDeleteModal"
            :formProcessing="form.processing"
            @close="closeModal"
            @submitAction="deleteExpense"
            maxWidth="sm"
            submitButtonText="Yes, delete it!"
        >
            Are you sure you want to delete this expense?
        </Modal>
    </AuthenticatedLayout>
</template>
