<script setup>
import Sidebar from "@/Components/Sidebar/Sidebar.vue";
import AdminNavbar from "@/Components/Navbars/AdminNavbar.vue";
import {Notification, Notivue, pastelTheme} from "notivue";
</script>

<template>
    <Notivue v-slot="item">
        <Notification
            :item="item"
            :theme="pastelTheme"
        />
    </Notivue>

    <div class="min-h-screen bg-[#f4f5f7] font-sans flex flex-col md:flex-row">
        <!-- Sidebar -->
        <Sidebar/>

        <!-- Main Wrapper -->
        <div class="relative md:ml-64 flex-1 min-h-screen flex flex-col justify-between bg-[#f4f5f7]">
            <div class="flex-grow flex flex-col">
                <!-- Top Header / Navbar -->
                <AdminNavbar>
                    <template #breadcrumb>
                        <slot name="breadcrumb"/>
                    </template>
                </AdminNavbar>

                <!-- Optional Header State -->
                <div v-if="$slots.headerState" class="px-4 md:px-10 mx-auto w-full pt-6">
                    <slot name="headerState" />
                </div>

                <!-- Page Content -->
                <div class="px-4 md:px-10 mx-auto w-full py-6 flex-grow">
                    <slot/>
                </div>
            </div>
        </div>
    </div>
</template>
