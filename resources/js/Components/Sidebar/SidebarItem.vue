<template>
    <li class="my-1 list-none">
        <Link
            :href="route(routeName)"
            class="group flex items-center px-4 py-3 text-sm font-semibold rounded-lg transition-all duration-200"
            :class="[
                  route().current(routeName)
                    ? 'bg-[#34a27e] text-white shadow-inner border-r-4 border-[#fbc02d]'
                    : 'text-white/85 hover:bg-[#3bb08b] hover:text-white',
                ]"
        >
            <i
                class="mr-3 text-base transition-colors duration-200"
                :class="[
                    icon,
                    route().current(routeName)
                        ? 'text-[#fbc02d]'
                        : 'text-white/70 group-hover:text-white'
                ]"
            ></i>
            <span>{{ name }}</span>
        </Link>
    </li>
</template>

<script setup>
import {Link} from "@inertiajs/vue3";

defineProps({
    name: {
        type: String,
    },
    routeName: {
        type: [String, Array],
    },
    icon: {
        type: String,
    },
});
</script>
