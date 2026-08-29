import apiClient from './client';

export default {

    index() {
        return apiClient.get('/deal-stages');
    },

    show(id) {
        return apiClient.get(`/deal-stages/${id}`);
    },

    store(data) {
        return apiClient.post('/deal-stages', data);
    },

    update(id, data) {
        return apiClient.put(`/deal-stages/${id}`, data);
    },

    destroy(id) {
        return apiClient.delete(`/deal-stages/${id}`);
    },

};
