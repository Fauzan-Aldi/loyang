<template>
    <div v-if="type === 'full'" class="flex items-center space-x-2">
        <!-- Modern Icon Badge -->
        <span 
            class="flex items-center justify-center w-8 h-8 rounded-lg font-black text-lg shadow-sm"
            :class="color === 'white' ? 'bg-white text-amber-500' : 'bg-amber-500 text-white'"
        >
            L
        </span>
        <!-- Brand Name -->
        <span 
            class="text-xl font-extrabold tracking-wide uppercase" 
            :class="color === 'white' ? 'text-white' : 'text-blueGray-800'"
        >
            Loyang
        </span>
    </div>
    
    <!-- Short Logo (Favicon style) -->
    <div v-else class="flex items-center justify-center w-10 h-10 rounded-xl font-black text-xl shadow-md"
        :class="color === 'white' ? 'bg-white text-amber-500' : 'bg-amber-500 text-white'"
    >
        L
    </div>
</template>

<script setup>
defineProps({
    type: {
        type: String,
        default: "full"
    },
    color: {
        type: String,
        default: "white"
    },
})
</script>
