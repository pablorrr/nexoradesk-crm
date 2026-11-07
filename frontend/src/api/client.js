import axios from 'axios';

const apiClient = axios.create({
    baseURL: import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api/v1',

    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },

    // Obsługa ciasteczek sesyjnych.
    withCredentials: true,

    // Automatyczne przesyłanie tokenu CSRF.
    withXSRFToken: true,
});

export default apiClient;
