<template>
    <!-- Navbar -->
    <nav class="w-full z-10 bg-white/90 backdrop-blur-md border-b border-slate-150 py-3.5 px-6 md:px-10 flex items-center justify-between sticky top-0 transition-all duration-300">
        <!-- Left Side: Breadcrumb Page Title -->
        <div class="flex items-center space-x-2.5">
            <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs shadow-sm shadow-emerald-500/5">
                <i class="fas fa-home"></i>
            </div>
            <span class="text-slate-600 text-xs font-bold uppercase tracking-wider hidden sm:inline-block">
                <slot name="breadcrumb"/>
            </span>
        </div>

        <!-- Right Side: Notification Bell & Profile Dropdown -->
        <div class="flex items-center space-x-5 ml-auto">
            <!-- Notification Bell -->
            <button class="relative w-9 h-9 rounded-xl bg-slate-50 border border-slate-100 text-[#42b992] hover:text-[#36a682] hover:bg-emerald-50 hover:border-emerald-100 transition-all duration-200 focus:outline-none flex items-center justify-center shadow-sm">
                <i class="fas fa-bell text-lg"></i>
                <span class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
            </button>

            <!-- Vertical Separator -->
            <div class="h-6 w-[1px] bg-slate-200"></div>

            <!-- User Dropdown (matches Majoo style) -->
            <UserDropdown />
        </div>
    </nav>
    <!-- End Navbar -->
</template>

<script setup>
import UserDropdown from "@/Components/Dropdowns/UserDropdown.vue";
</script>
