<template>
    <nav
        class="md:left-0 md:block md:fixed md:top-0 md:bottom-0 md:overflow-y-auto md:flex-row md:flex-nowrap md:overflow-hidden border-r border-[#3fb58e] bg-[#42b992] flex flex-wrap items-center justify-between relative md:w-64 z-10 py-6 px-4 no-scrollbar"
    >
        <div
            class="md:flex-col md:items-stretch md:min-h-full md:flex-nowrap px-2 flex flex-wrap items-center justify-between w-full mx-auto"
        >
            <!-- Toggler -->
            <button
                class="cursor-pointer text-white opacity-90 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent"
                type="button"
                v-on:click="toggleCollapseShow('bg-white m-2 py-3 px-6')"
            >
                <i class="fas fa-bars"></i>
            </button>
            <!-- Brand -->
            <Link
                class="md:block text-left md:pb-2 text-white mr-0 inline-block whitespace-nowrap p-4 px-0"
                href="/"
            >
                <div class="flex items-center space-x-1">
                    <span class="text-2xl font-black lowercase tracking-tight text-white select-none">loyang<span class="text-[#fbc02d]">.</span></span>
                </div>
            </Link>


            <!-- User -->
            <ul class="md:hidden items-center flex flex-wrap list-none">
                <li class="inline-block relative">
                    <notification-dropdown/>
                </li>
                <li class="inline-block relative">
                    <user-dropdown/>
                </li>
            </ul>
            <!-- Collapse -->
            <div
                class="md:flex md:flex-col md:items-stretch md:opacity-100 md:relative md:mt-4 md:shadow-none shadow absolute top-0 left-0 right-0 z-40 overflow-y-auto overflow-x-hidden h-auto items-center flex-1 rounded"
                v-bind:class="collapseShow"
            >
                <!-- Collapse header -->
                <div
                    class="md:min-w-full md:hidden block pb-4 mb-4 border-b border-solid border-blueGray-200"
                >
                    <div class="flex flex-wrap">
                        <div class="w-6/12">
                            <Link
                                class="md:block text-left md:pb-2 text-blueGray-600 mr-0 inline-block whitespace-nowrap text-sm uppercase font-bold p-4 px-0"
                                href="/"
                            >
                                <ApplicationLogo type="short" class="h-10" />
                            </Link>
                        </div>
                        <div class="w-6/12 flex justify-end">
                            <button
                                type="button"
                                class="cursor-pointer text-black opacity-50 md:hidden px-3 py-1 text-xl leading-none bg-transparent rounded border border-solid border-transparent"
                                v-on:click="toggleCollapseShow('hidden')"
                            >
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Form -->
                <form class="mt-6 mb-4 md:hidden" @submit.prevent="searchProduct">
                    <div class="mb-3 pt-0">
                        <input
                            type="text"
                            v-model="form.keyword"
                            placeholder="Search product..."
                            class="border-0 px-3 py-2 h-12 border border-solid border-blueGray-500 placeholder-blueGray-300 text-blueGray-600 bg-white rounded text-base leading-snug shadow-none outline-none focus:outline-none w-full font-normal"
                        />
                    </div>
                </form>

                <!-- Divider -->
                <hr class="mt-2 mb-3 md:min-w-full border-white/20"/>
                <!-- Navigation -->
                <ul class="md:flex-col md:min-w-full flex flex-col list-none">
                    <!-- Utama -->
                    <li class="items-center">
                        <span class="text-[10px] uppercase pt-2 pb-1 font-bold block text-white/60 select-none tracking-wider">Menu Utama</span>
                    </li>
                    <SidebarItem
                        name="Dashboard"
                        routeName="dashboard"
                        icon="fas fa-tv"
                    />
                    <SidebarItem
                        name="POS"
                        routeName="carts.index"
                        icon="fas fa-shopping-cart"
                    />
                    <SidebarItem
                        name="Pesanan"
                        routeName="orders.index"
                        icon="fas fa-database"
                    />
                    <SidebarItem
                        name="Transaksi"
                        routeName="transactions.index"
                        icon="fas fa-dollar-sign"
                    />

                    <!-- Stok & Logistik -->
                    <li v-if="$page.props.auth.user?.role === 'pusat' || $page.props.auth.user?.role === 'cabang'" class="items-center mt-2">
                        <span class="text-[10px] uppercase pt-1.5 pb-1 font-bold block text-white/60 select-none tracking-wider">Stok & Logistik</span>
                    </li>
                    <SidebarItem
                        v-if="$page.props.auth.user?.role === 'pusat' || $page.props.auth.user?.role === 'cabang'"
                        name="Stok Barang"
                        routeName="products.index"
                        icon="fas fa-shopping-bag"
                    />
                    <SidebarItem
                        v-if="$page.props.auth.user?.role === 'pusat' || $page.props.auth.user?.role === 'cabang'"
                        name="Transfer Stok"
                        routeName="transfers.index"
                        icon="fas fa-exchange-alt"
                    />
                    <SidebarItem
                        v-if="$page.props.auth.user?.role === 'pusat' || $page.props.auth.user?.role === 'cabang'"
                        name="Riwayat Stok"
                        routeName="products.stock-movements"
                        icon="fas fa-history"
                    />

                    <!-- Sistem & Pengaturan -->
                    <li class="items-center mt-2">
                        <span class="text-[10px] uppercase pt-1.5 pb-1 font-bold block text-white/60 select-none tracking-wider">Sistem</span>
                    </li>
                    <SidebarItem
                        v-if="$page.props.auth.user?.role === 'pusat'"
                        name="Cabang Toko"
                        routeName="branches.index"
                        icon="fas fa-store"
                    />
                    <SidebarItem
                        v-if="$page.props.auth.user?.role === 'pusat'"
                        name="Manajemen User"
                        routeName="users.index"
                        icon="fas fa-user-shield"
                    />
                    <SidebarItem
                        name="Pengaturan"
                        routeName="profile.edit"
                        icon="fas fa-tools"
                    />
                </ul>

                <!-- Divider -->
                <hr class="my-4 md:min-w-full border-white/20"/>

            </div>

            <!-- Outlet Details (Moved to bottom) -->
            <div class="mt-auto mb-2 px-3 py-2.5 bg-white/10 rounded-xl border border-white/10 flex items-center justify-between text-white select-none hidden md:flex">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center text-sm">
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="text-[9px] uppercase font-bold text-white/60 tracking-wider">Outlet</span>
                        <span class="text-xs font-bold truncate max-w-[120px]">{{ $page.props.auth.user.branch?.name || 'Pusat' }}</span>
                    </div>
                </div>
                <!-- Menu / Caret toggle -->
                <div class="flex items-center space-x-2 text-white/80">
                    <i class="fas fa-chevron-down text-xs"></i>
                </div>
            </div>
        </div>
    </nav>
</template>

<script setup>
import {useForm} from "@inertiajs/vue3";

const form = useForm({
    keyword: null,
});

const searchProduct = () => {
    form.get(route('carts.index'), {
        preserveScroll: true,
    });
};
</script>

<script>
import NotificationDropdown from "@/Components/Dropdowns/NotificationDropdown.vue";
import UserDropdown from "@/Components/Dropdowns/UserDropdown.vue";
import {Link} from "@inertiajs/vue3";
import SidebarItem from "@/Components/Sidebar/SidebarItem.vue";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

export default {
    data() {
        return {
            collapseShow: "hidden",
        };
    },
    methods: {
        toggleCollapseShow: function (classes) {
            this.collapseShow = classes;
        },
    },
    components: {
        ApplicationLogo,
        SidebarItem,
        NotificationDropdown,
        UserDropdown,
        Link,
    },
};
</script>
