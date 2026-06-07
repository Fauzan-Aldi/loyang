<template>
    <div class="relative">
        <button
            class="text-gray-700 block focus:outline-none"
            ref="btnDropdownRef"
            @click="toggleDropdown"
        >
            <div class="items-center flex space-x-3 text-left">
                <!-- Avatar circle -->
                <div class="w-10 h-10 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold relative shadow-sm overflow-hidden flex-shrink-0">
                    <img
                        v-if="$page.props.auth.user.photo"
                        alt="..."
                        class="w-full h-full object-cover"
                        :src="$page.props.auth.user.photo"
                    />
                    <span v-else>{{ $page.props.auth.user.name.charAt(0).toUpperCase() }}</span>
                </div>
                <!-- Branch & Name Text -->
                <div class="hidden md:flex flex-col justify-center leading-tight">
                    <span class="text-sm font-bold text-gray-800 tracking-tight">{{ $page.props.auth.user.branch?.name || 'Pusat' }}</span>
                    <span class="text-xs text-gray-500 font-semibold">{{ $page.props.auth.user.name }}</span>
                </div>
                <!-- Vertical Dots Icon -->
                <i class="fas fa-ellipsis-v text-gray-400 text-sm pl-1"></i>
            </div>
        </button>
        
        <div
            ref="popoverDropdownRef"
            class="bg-white text-base z-50 float-left py-2 list-none text-left rounded-lg shadow-xl border border-gray-100 min-w-48 absolute right-0 mt-2"
            v-bind:class="{
                hidden: !dropdownPopoverShow,
                block: dropdownPopoverShow,
            }"
        >
            <Link
                :href="route('profile.edit')"
                @click="dropdownPopoverShow = false"
                class="text-sm py-2.5 px-4 font-semibold block w-full whitespace-nowrap bg-transparent text-gray-700 hover:bg-gray-50 transition-colors"
            >
                <i class="fas fa-user-cog mr-2 text-gray-400"></i> Profile
            </Link>
            <hr class="border-gray-100 my-1"/>
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                @click="dropdownPopoverShow = false"
                class="text-sm py-2.5 px-4 font-semibold block w-full text-left whitespace-nowrap bg-transparent text-red-600 hover:bg-red-50 transition-colors"
            >
                <i class="fas fa-sign-out-alt mr-2 text-red-400"></i> Logout
            </Link>
        </div>
    </div>
</template>

<script setup>
import {ref} from "vue";
import {Link} from "@inertiajs/vue3";

const dropdownPopoverShow = ref(false);
const btnDropdownRef = ref(null);
const popoverDropdownRef = ref(null);

const toggleDropdown = (event) => {
    event.preventDefault();
    dropdownPopoverShow.value = !dropdownPopoverShow.value;
};
</script>
