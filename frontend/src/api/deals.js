import apiClient from './client';

export default {
    index(params = {}) {
        return apiClient.get('/deals', { params });
    },

    deleted() {
        return apiClient.get('/deals/deleted');
    },

    show(id) {
        return apiClient.get(`/deals/${id}`);
    },

    store(data) {
        return apiClient.post('/deals', data);
    },

    update(id, data) {
        return apiClient.put(`/deals/${id}`, data);
    },

    destroy(id) {
        return apiClient.delete(`/deals/${id}`);
    },

    bulkDelete(ids) {
        return apiClient.post('/deals/bulk-delete', {
            ids,
        });
    },

    restore(id) {
        return apiClient.patch(`/deals/${id}/restore`);
    },

    updateStage(id, stageId) {
        return apiClient.patch(`/deals/${id}/stage`, {
            stage_id: stageId,
        });
    },

    activities(id) {
        return apiClient.get(`/deals/${id}/activities`);
    },
};
