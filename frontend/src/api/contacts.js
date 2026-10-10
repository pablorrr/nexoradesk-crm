import apiClient from './client';

export default {
    index(params = {}) {
        return apiClient.get('/contacts', { params });
    },

    deleted() {
        return apiClient.get('/contacts/deleted');
    },

    show(id) {
        return apiClient.get(`/contacts/${id}`);
    },

    store(data) {
        return apiClient.post('/contacts', data);
    },

    update(id, data) {
        return apiClient.put(`/contacts/${id}`, data);
    },

    destroy(id) {
        return apiClient.delete(`/contacts/${id}`);
    },

    bulkDelete(ids) {
        return apiClient.post('/contacts/bulk-delete', {
            ids,
        });
    },

    restore(id) {
        return apiClient.patch(`/contacts/${id}/restore`);
    },

    activities(id) {
        return apiClient.get(`/contacts/${id}/activities`);
    },
};
