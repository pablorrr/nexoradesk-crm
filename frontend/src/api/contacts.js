import apiClient from './client';

export default {
  index(params = {}) {
    return apiClient.get('/contacts', { params });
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
};
