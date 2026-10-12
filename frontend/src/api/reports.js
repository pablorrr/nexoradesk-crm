import apiClient from './client';

export default {
    index() {
        return apiClient.get('/reports');
    },
};
