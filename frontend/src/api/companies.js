import apiClient from './client';

export default {
  index(params = {}) {
    return apiClient.get('/companies', { params });
  },
  show(id) {
    return apiClient.get(`/companies/${id}`);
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
};
