<template>
    <div id="app">
        <Toast
            v-if="toast.visible"
            :title="toast.title"
            :message="toast.message"
            :type="toast.type"
            :duration="toast.duration"
            @close="toast.hide"
        />

        <router-view />
    </div>
</template>

<script setup>
import Toast from './components/Toast.vue';
import { useToastStore } from './stores/toast';

const toast = useToastStore();
</script>

<style scoped>
#app {
    min-height: 100vh;
}
</style>
