import apiClient from './client';

export default {
  index(params = {}) {
    return apiClient.get('/deals', { params });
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
  updateStage(id, stageId) {
    return apiClient.patch(`/deals/${id}/stage`, { stage_id: stageId });
  },
};
