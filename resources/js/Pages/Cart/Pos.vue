<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {Head, router, usePage} from '@inertiajs/vue3';
import {useForm} from '@inertiajs/vue3';
import {ref, watch} from 'vue';
import AsyncVueSelect from "@/Components/AsyncVueSelect.vue";
import {getCurrency, numberFormat, showToast, truncateString} from "@/Utils/Helper.js";
import InputError from "@/Components/InputError.vue";
import SubmitButton from "@/Components/SubmitButton.vue";
import axios from 'axios';

const props = defineProps({
    products: Object,
    carts: Object,
    cartSubtotal: Number,
    discountType: String,
    discount: Number,
    totalDiscount: Number,
    tax: Number,
    totalTax: Number,
    total: Number,
    orderPaidByTypes: Object,
});

const form = useForm({
    customer_id: null,
    total: null,
    paid: null,
    paid_through: "cash",
    custom_discount: {
        discount: 0,
        discount_type: "fixed"
    },
    shipping_address: "",
});

const activeReceipt = ref(null);
const page = usePage();

watch(() => page.props.flash.order_id, async (orderId) => {
    if (orderId) {
        try {
            const response = await axios.get(route('orders.show', orderId));
            activeReceipt.value = response.data;
        } catch (e) {
            console.error("Failed to load order receipt", e);
        }
    }
});

const toggleCartItemSize = (cart) => {
    router.put(route('carts.toggle-size', cart.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const getCartItemPrice = (cart) => {
    return (cart.size === 'half' && cart.product.selling_price_half)
        ? cart.product.selling_price_half
        : cart.product.selling_price;
};

const closeReceiptModal = () => {
    activeReceipt.value = null;
};

const printReceipt = () => {
    window.print();
};

const roundNumeric = (val) => {
    return parseFloat(parseFloat(val).toFixed(usePage().props.decimal_point || 0));
};

// Watch props and update the form fields reactively
watch(props, (newProps) => {
    form.total = newProps.cartSubtotal;
    form.paid = newProps.cartSubtotal;
}, { immediate: true });

const addToCart = (product) => {
    router.post(route('carts.store', product.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const incrementCartQuantity = (cart) => {
    router.put(route('carts.increment', cart.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const decrementCartQuantity = (cart) => {
    router.put(route('carts.decrement', cart.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const insertCartQuantity = (cart, quantity) => {
    if (cart.quantity == quantity) {
        return;
    }
    router.put(route('carts.update', cart.id), {
        quantity: quantity,
    }, {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const deleteCart = (cart) => {
    router.delete(route('carts.delete', cart.id), {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
        }
    });
};

const deleteCartAllItems = () => {
    router.delete(route('carts.delete.all'), {
        onSuccess: () => {
            showToast();
        }
    });
};

const createOrder = () => {
    if (!props.carts.total) {
        return;
    }
    form.post(route('orders.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showToast();
            form.reset()
        },
    });
};
</script>
<template>
    <Head title="Product"/>
    <AuthenticatedLayout>
        <template #breadcrumb>
            POS
        </template>
        <div class="flex flex-wrap">
            <div class="w-full px-4">
                <div class="relative mt-2 flex flex-col min-w-0 break-words w-full mb-6 shadow-lg rounded bg-white">
                    <div class="flex lg:flex-row flex-col-reverse shadow-lg">
                        <!-- left section -->
                        <div class="lg:w-4/5 min-h-screen shadow-lg overflow-auto max-h-screen">
                            <!-- header -->
                            <div class="flex flex-row justify-between items-center px-5 mt-5">
                                <div class="text-gray-800">
                                    <div class="font-bold text-xl">Products</div>
<!--                                    <span class="text-xs">Location ID#SIMON123</span>-->
                                </div>
<!--                                <div class="flex items-center">-->
<!--                                    <div class="text-sm text-center mr-4">-->
<!--                                        <div class="font-light text-gray-500">last synced</div>-->
<!--                                        <span class="font-semibold">3 mins ago</span>-->
<!--                                    </div>-->
<!--                                    <div>-->
<!--                                        <span-->
<!--                                            class="px-4 py-2 bg-gray-200 text-gray-800 font-semibold rounded">Help</span>-->
<!--                                    </div>-->
<!--                                </div>-->
                            </div>
                            <!-- end header -->

                            <!-- products -->
                            <div class="grid grid-cols-3 gap-4 px-5 mt-5 overflow-y-auto h-4/6">

                                <div
                                    v-for="(product, index) in products.data" :key="product.id"
                                    role="button"
                                    class="select-none cursor-pointer transition-shadow rounded-md bg-white shadow hover:shadow-lg border border-gray-200 flex flex-col justify-between max-h-56"
                                    :title="product.name"
                                    @click="addToCart(product)"
                                >
                                    <div class="flex justify-center items-center md:p-3">
                                        <img :src="product.photo" class="max-h-40 object-cover rounded-md" :alt="product.name">
                                    </div>
                                    <div class="flex pb-3 px-3 text-sm">
                                        <p class="flex-grow truncate mr-1">
                                            <span v-if="product.quantity > 0" class="text-xs font-semibold inline-block py-1 px-2 rounded text-emerald-600 bg-emerald-200">{{ product.quantity }}{{ product.unit_type?.symbol }}</span>
                                            <span v-if="product.quantity < 1" class="text-xs font-semibold inline-block py-1 px-2 rounded text-red-600 bg-red-200">0</span>
                                            {{ truncateString(product.name, 11) }}
                                        </p>
                                        <p class="nowrap font-semibold">
                                            {{ getCurrency() }}{{ product.selling_price }}
                                        </p>
                                    </div>
                                </div>

                            </div>
                            <!-- end products -->
                        </div>
                        <!-- end left section -->

                        <!-- right section -->
                        <div class="lg:w-2/5">
                            <!-- header -->
                            <div class="flex flex-row items-center justify-between px-5 mt-5">
                                <div class="font-bold text-xl">Cart</div>
                                <div class="font-semibold">
                                    <span
                                        @click="carts.total > 0 ? deleteCartAllItems() : null"
                                        :role="carts.total > 0 ? 'button' : null"
                                        class="px-4 py-2 rounded-md bg-red-100 text-red-500"
                                    >Clear({{ carts.total }})</span>
                                </div>
                            </div>
                            <!-- end header -->
                            <!-- order list -->
                            <div class="px-5 py-2 overflow-y-auto h-64">

                                <div
                                    v-for="cart in carts.data"
                                    :key="cart.id"
                                    class="flex flex-row justify-between items-center mb-4"
                                    :class="cart.quantity > cart.product.quantity ? 'bg-red-200' : ''"
                                >
                                    <div class="flex flex-row items-center w-2/5" :title="cart.product.name">
                                        <img :src="cart.product.photo"
                                             class="w-10 h-10 object-cover rounded-md" :alt="cart.product.name">
                                        <span class="ml-1 font-semibold text-sm flex flex-col">
                                            <span>{{ truncateString(cart.product.name) }}</span>
                                            <span class="text-xs text-gray-500">Q: {{ numberFormat(cart.product.quantity) }} {{ cart.product.unit_type?.symbol }}</span>
                                            <span v-if="cart.product.selling_price_half"
                                                  @click="toggleCartItemSize(cart)"
                                                  role="button"
                                                  class="mt-1 inline-block text-center text-[10px] px-1.5 py-0.5 rounded cursor-pointer border font-bold w-fit transition-colors"
                                                  :class="cart.size === 'half' ? 'bg-amber-100 border-amber-400 text-amber-800 hover:bg-amber-200' : 'bg-gray-100 border-gray-300 text-gray-700 hover:bg-gray-200'"
                                            >
                                                {{ cart.size === 'half' ? '1/2 Loyang' : '1 Loyang' }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span
                                            role="button"
                                            @click="decrementCartQuantity(cart)"
                                            class="px-3 py-1 rounded-l-md bg-gray-300 "
                                        >-</span>
                                        <input
                                            @keyup.enter="insertCartQuantity(cart, $event.target.value)"
                                            type="number"
                                            class="font-semibold border-gray-300 px-0.5 py-1 w-10 text-center"
                                            :value="cart.quantity"
                                        >
                                        <span
                                            @click="incrementCartQuantity(cart)"
                                            role="button"
                                            class="px-3 py-1 rounded-r-md bg-gray-300 "
                                        >+</span>
                                    </div>
                                    <div class="font-semibold text-lg w-16 text-center">
                                        {{ getCurrency() }}{{ numberFormat(cart.quantity * getCartItemPrice(cart)) }}
                                    </div>
                                    <i
                                        @click="deleteCart(cart)"
                                        role="button"
                                        class="fa fa-trash-alt text-red-500"
                                    ></i>
                                </div>

                            </div>
                            <!-- end order list -->
                            <!-- totalItems -->
                            <div class="px-5 mt-2">
                                <div class="pt-2 rounded-md shadow-lg p-4 bg-slate-50/50 border border-slate-100/50">
                                    <div class="flex justify-between py-1">
                                        <span class="font-semibold text-slate-500 uppercase tracking-wider text-xs">Subtotal</span>
                                        <span class="font-bold text-slate-700">{{ getCurrency() }}{{ cartSubtotal }}</span>
                                    </div>
                                    <div class="border-t border-slate-200 mt-2 pt-2 flex items-center justify-between">
                                        <span class="font-bold text-lg text-slate-800">Total</span>
                                        <span class="font-black text-xl text-emerald-600">{{ getCurrency() }}{{ cartSubtotal }}</span>
                                    </div>
                                </div>
                            </div>
                            <!-- end total -->
                            <!-- cash -->
                            <div class="px-5 mt-1">
                                <div class="rounded-md shadow-lg px-4 py-4 border border-slate-100/50 bg-white">
                                    <div>
                                        <label for="paid" class="text-stone-600 text-sm font-medium block mb-1">Bayar</label>
                                        <div class="flex">
                                            <select
                                                id="paid_through"
                                                v-model="form.paid_through"
                                                class="w-1/2 rounded-l-xl bg-gray-150 border-none px-2 py-2 outline-none focus:outline-none"
                                            >
                                                <option
                                                    v-for="(orderPaidByType, index) in orderPaidByTypes"
                                                    :key="index"
                                                    :value="orderPaidByType.value"
                                                >
                                                    {{ orderPaidByType.label }}
                                                </option>
                                            </select>
                                            <input
                                                id="paid"
                                                placeholder="Jumlah bayar"
                                                v-model="form.paid"
                                                type="text"
                                                class="w-full rounded-r-xl border border-gray-200 px-2 py-2 shadow-sm outline-none focus:outline-none focus:shadow-outline"
                                            />
                                        </div>
                                        <InputError :message="form.errors.paid"/>
                                    </div>

                                    <!-- Quick Cash / Uang Pas Presets -->
                                    <div class="mt-3 flex gap-2">
                                        <button 
                                            type="button" 
                                            @click="form.paid = cartSubtotal" 
                                            class="flex-1 py-2 px-3 text-xs rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold border border-emerald-200/50 transition-all active:scale-95 text-center"
                                        >
                                            Uang Pas
                                        </button>
                                        <button 
                                            type="button" 
                                            @click="form.paid = 50000" 
                                            class="flex-1 py-2 px-3 text-xs rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold border border-slate-200/50 transition-all active:scale-95 text-center"
                                        >
                                            50K
                                        </button>
                                        <button 
                                            type="button" 
                                            @click="form.paid = 100000" 
                                            class="flex-1 py-2 px-3 text-xs rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold border border-slate-200/50 transition-all active:scale-95 text-center"
                                        >
                                            100K
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- end cash -->
                            <!-- button pay-->
                            <div class="px-5 mt-3 mb-4">
                                <SubmitButton
                                    @click="createOrder"
                                    :processing="form.processing"
                                    class="w-full px-4 py-4 rounded-md shadow-lg text-center bg-emerald-500 text-white font-semibold focus:outline-none"
                                    :class="!carts.total ? 'cursor-not-allowed' : ''"
                                >Pay & Print</SubmitButton>
                            </div>
                            <!-- end button pay -->
                        </div>
                        <!-- end right section -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt Printing Modal (Nota Order) -->
        <div v-if="activeReceipt" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-sm print:p-0 print:bg-transparent print:static">
            <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-stone-100 flex flex-col print:shadow-none print:border-none print:p-0">
                
                <!-- Close Button (hidden in print) -->
                <button @click="closeReceiptModal" class="absolute top-4 right-4 text-stone-400 hover:text-stone-600 print:hidden transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>

                <!-- Receipt Printable Area -->
                <div id="receipt-print-area" class="text-stone-800 text-sm font-mono flex-grow">
                    <!-- Store Brand Header -->
                    <div class="text-center border-b border-dashed border-stone-200 pb-4 mb-4">
                        <h2 class="text-xl font-extrabold tracking-tight text-amber-600 uppercase">Toko Loyang</h2>
                        <p class="text-xs text-stone-500 mt-1">
                            {{ activeReceipt.branch ? activeReceipt.branch.name : 'Pusat' }}
                        </p>
                        <p v-if="activeReceipt.branch?.address" class="text-[10px] text-stone-400">
                            {{ activeReceipt.branch.address }}
                        </p>
                    </div>

                    <!-- Receipt Metadata -->
                    <div class="flex justify-between text-xs text-stone-500 mb-2">
                        <span>Invoice: {{ activeReceipt.order_number }}</span>
                        <span>Date: {{ new Date(activeReceipt.created_at).toLocaleDateString() }}</span>
                    </div>

                    <!-- Customer Details (Shipping Address) -->
                    <div class="border-b border-dashed border-stone-200 pb-3 mb-3 text-xs">
                        <div class="font-bold text-stone-700">Customer Info:</div>
                        <div>Name: {{ activeReceipt.customer ? activeReceipt.customer.name : 'Cash Customer' }}</div>
                        <div v-if="activeReceipt.customer?.phone">Phone: {{ activeReceipt.customer.phone }}</div>
                        <div v-if="activeReceipt.shipping_address || activeReceipt.customer?.address" class="mt-1">
                            <span class="font-bold text-stone-700">Alamat Kirim:</span>
                            <p class="whitespace-pre-line text-stone-600 italic">
                                {{ activeReceipt.shipping_address || activeReceipt.customer.address }}
                            </p>
                        </div>
                    </div>

                    <!-- Itemized List -->
                    <div class="border-b border-dashed border-stone-200 pb-3 mb-3">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="border-b border-dashed border-stone-200 text-left text-stone-500">
                                    <th class="pb-1 font-semibold">Item</th>
                                    <th class="pb-1 text-center font-semibold">Qty</th>
                                    <th class="pb-1 text-right font-semibold">Price</th>
                                    <th class="pb-1 text-right font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in activeReceipt.order_items" :key="item.id" class="align-top">
                                    <td class="py-1">
                                        {{ JSON.parse(item.product_json).name }}
                                        <span v-if="item.size === 'half'" class="block text-[10px] text-amber-600 font-bold">
                                            (1/2 Loyang)
                                        </span>
                                        <span v-else class="block text-[10px] text-stone-400">
                                            (1 Loyang)
                                        </span>
                                    </td>
                                    <td class="py-1 text-center">{{ item.quantity }}</td>
                                    <td class="py-1 text-right">
                                        {{ getCurrency() }}{{ numberFormat(item.size === 'half' ? JSON.parse(item.product_json).selling_price_half : JSON.parse(item.product_json).selling_price) }}
                                    </td>
                                    <td class="py-1 text-right">
                                        {{ getCurrency() }}{{ numberFormat(item.quantity * (item.size === 'half' ? JSON.parse(item.product_json).selling_price_half : JSON.parse(item.product_json).selling_price)) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Calculations Summary -->
                    <div class="space-y-1 text-xs border-b border-dashed border-stone-200 pb-3 mb-3">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span>{{ getCurrency() }}{{ numberFormat(activeReceipt.sub_total) }}</span>
                        </div>
                        <div class="flex justify-between" v-if="activeReceipt.tax_total > 0">
                            <span>Tax:</span>
                            <span>{{ getCurrency() }}{{ numberFormat(activeReceipt.tax_total) }}</span>
                        </div>
                        <div class="flex justify-between" v-if="activeReceipt.discount_total > 0">
                            <span>Discount:</span>
                            <span>-{{ getCurrency() }}{{ numberFormat(activeReceipt.discount_total) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-sm text-stone-900">
                            <span>Total:</span>
                            <span>{{ getCurrency() }}{{ numberFormat(activeReceipt.total) }}</span>
                        </div>
                    </div>

                    <!-- Payment Status -->
                    <div class="text-center text-xs space-y-1">
                        <div class="flex justify-between font-semibold">
                            <span>Paid:</span>
                            <span>{{ getCurrency() }}{{ numberFormat(activeReceipt.paid) }}</span>
                        </div>
                        <div class="flex justify-between text-red-600 font-semibold" v-if="activeReceipt.due > 0">
                            <span>Due:</span>
                            <span>{{ getCurrency() }}{{ numberFormat(activeReceipt.due) }}</span>
                        </div>
                        <div class="mt-4 text-center font-bold tracking-wider text-[10px] text-stone-500 uppercase border border-dashed border-stone-300 py-1.5 rounded-lg bg-stone-50">
                            Status: {{ activeReceipt.status }}
                        </div>
                    </div>
                </div>

                <!-- Print Dialog Footer (hidden in print) -->
                <div class="mt-6 flex gap-3 print:hidden">
                    <button @click="closeReceiptModal" class="w-1/2 py-2 px-4 border border-stone-200 text-stone-600 rounded-xl hover:bg-stone-50 font-medium transition-colors">
                        Close
                    </button>
                    <button @click="printReceipt" class="w-1/2 py-2 px-4 bg-amber-500 text-white rounded-xl hover:bg-amber-600 font-semibold shadow-md shadow-amber-500/10 flex items-center justify-center gap-2 transition-colors">
                        <i class="fas fa-print"></i> Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Custom CSS to hide the spinner */
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
}

input[type="number"] {
    -moz-appearance: textfield;
}

@media print {
    body * {
        visibility: hidden;
    }
    #receipt-print-area, #receipt-print-area * {
        visibility: visible;
    }
    #receipt-print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 20px;
        background: white;
    }
}
</style>
