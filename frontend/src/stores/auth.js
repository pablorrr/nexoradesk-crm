import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useAuthStore = defineStore('auth', () => {
    const user = ref(null);
    const token = ref(sessionStorage.getItem('auth_token') || null);

    const isAuthenticated = computed(() => !!token.value);

    function setToken(newToken) {
        token.value = newToken;

        if (newToken) {
            sessionStorage.setItem('auth_token', newToken);
        } else {
            sessionStorage.removeItem('auth_token');
        }
    }

    function setUser(userData) {
        user.value = userData;
    }

    function logout() {
        user.value = null;
        setToken(null);
    }

    return {
        user,
        token,
        isAuthenticated,
        setToken,
        setUser,
        logout,
    };
});
