import apiClient, { appUrl } from './client';

// Pobranie ciasteczka CSRF z Laravel Sanctum.
async function ensureCsrfCookie() {
    const csrfUrl = `${appUrl}/sanctum/csrf-cookie`;

    await apiClient.get(csrfUrl);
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
