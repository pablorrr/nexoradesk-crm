import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import './assets/main.css';

import authApi from './api/auth';
import { useAuthStore } from './stores/auth';

const app = createApp(App);

const pinia = createPinia();

app.use(pinia);
app.use(router);

const authStore = useAuthStore();

async function restoreUser() {
    const token = sessionStorage.getItem('auth_token');

    if (!token) {
        return;
    }

    try {
        const response = await authApi.user();

        authStore.setUser(response.data.data.user);
    } catch (error) {
        console.error('User restore error:', error);
        authStore.logout();
    }
}

restoreUser().finally(() => {
    app.mount('#app');
});
