import apiClient from './client';

export default {
    index(params = {}) {
        return apiClient.get('/companies', { params });
    },

    deleted() {
        return apiClient.get('/companies/deleted');
    },

    show(id) {
        return apiClient.get(`/companies/${id}`);
    },

    activities(id) {
        return apiClient.get(`/companies/${id}/activities`);
    },

    store(data) {
        return apiClient.post('/companies', data);
    },

    update(id, data) {
        return apiClient.put(`/companies/${id}`, data);
    },

    destroy(id) {
        return apiClient.delete(`/companies/${id}`);
    },

    bulkDelete(ids) {
        return apiClient.post('/companies/bulk-delete', {
            ids,
        });
    },

    restore(id) {
        return apiClient.patch(`/companies/${id}/restore`);
    },
};
