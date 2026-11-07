import apiClient from './client';

// Pobranie ciasteczka CSRF z Laravel Sanctum.
async function ensureCsrfCookie() {
    const backendUrl = new URL(
        '/sanctum/csrf-cookie',
        apiClient.defaults.baseURL
    ).toString();

    await apiClient.get(backendUrl);
}

export default {
    async register(data) {
        await ensureCsrfCookie();
        return apiClient.post('/register', data);
    },

    async login(data) {
        await ensureCsrfCookie();
        return apiClient.post('/login', data);
    },

    logout() {
        return apiClient.post('/logout');
    },

    user() {
        return apiClient.get('/user');
    },
};
