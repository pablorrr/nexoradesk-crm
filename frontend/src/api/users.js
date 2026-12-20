import apiClient from './client';

export default {
    index() {
        return apiClient.get('/users');
    },

    storeManager(data) {
        return apiClient.post('/users/managers', data);
    },

    storeEmployee(data) {
        return apiClient.post('/users/employees', data);
    },
};
