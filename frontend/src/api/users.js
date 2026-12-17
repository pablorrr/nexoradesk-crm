import apiClient from './client';

export default {
    storeManager(data) {
        return apiClient.post('/users/managers', data);
    },

    storeEmployee(data) {
        return apiClient.post('/users/employees', data);
    },
};
