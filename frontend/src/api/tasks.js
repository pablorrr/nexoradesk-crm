import apiClient from './client';

export default {
    index(params = {}) {
        return apiClient.get('/tasks', { params });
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

    complete(id) {
        return apiClient.patch(`/tasks/${id}/complete`);
    },
};
