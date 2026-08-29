<template>
    <div
        v-if="message"
        class="rounded-2xl bg-red-50 border border-red-100 p-4 text-red-700 animate-fade-up"
    >
        <p class="font-semibold">
            {{ title }}
        </p>

        <p class="text-sm mt-1">
            {{ message }}
        </p>
    </div>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        default: 'Please fix the following errors',
    },
    message: {
        type: String,
        default: null,
    },
});
</script>
