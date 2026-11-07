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

const authStore = useAuthStore(pinia);

async function restoreUser() {
    try {
        const response = await authApi.user();

        authStore.setUser(response.data.data.user);
    } catch (error) {
        authStore.logout();
    }
}

restoreUser().finally(() => {
    app.use(router);
    app.mount('#app');
});
