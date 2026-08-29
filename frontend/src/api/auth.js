import apiClient from './client';

export default {
  register(data) {
    return apiClient.post('/register', data);
  },
  login(data) {
    return apiClient.post('/login', data);
  },
  logout() {
    return apiClient.post('/logout');
  },
  user() {
    return apiClient.get('/user');
  },
};
