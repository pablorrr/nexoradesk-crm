import apiClient from './client';

const activitiesApi = {
    index(params = {}) {
        return apiClient.get('/activities', { params });
    },

    show(id) {
        return apiClient.get(`/activities/${id}`);
    },
};

export default activitiesApi;
