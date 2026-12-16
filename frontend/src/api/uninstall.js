import apiClient from './client';

export default {
    uninstall(data) {
        return apiClient.post('/uninstall', data);
    },
};
