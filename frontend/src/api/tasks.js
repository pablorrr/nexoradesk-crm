import apiClient from './client';

export default {
    index(params = {}) {
        return apiClient.get('/tasks', { params });
    },

    deleted() {
        return apiClient.get('/tasks/deleted');
    },

    show(id) {
        return apiClient.get(`/tasks/${id}`);
    },

    store(data) {
        return apiClient.post('/tasks', data);
    },

    update(id, data) {
        return apiClient.put(`/tasks/${id}`, data);
    },

    destroy(id) {
        return apiClient.delete(`/tasks/${id}`);
    },

    bulkDelete(ids) {
        return apiClient.post('/tasks/bulk-delete', {
            ids,
        });
    },

    restore(id) {
        return apiClient.patch(`/tasks/${id}/restore`);
    },

    complete(id) {
        return apiClient.patch(`/tasks/${id}/complete`);
    },

    activities(id) {
        return apiClient.get(`/tasks/${id}/activities`);
    },
};
