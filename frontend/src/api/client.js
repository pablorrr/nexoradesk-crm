import axios from 'axios';

const appUrl = document
    .querySelector('meta[name="app-url"]')
    ?.getAttribute('content')
    ?.replace(/\/+$/, '') || window.location.origin;

const apiClient = axios.create({
    baseURL: `${appUrl}/api/v1`,

    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },

    withCredentials: true,
    withXSRFToken: true,
});

export { appUrl };

export default apiClient;
