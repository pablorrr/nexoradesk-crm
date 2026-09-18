import apiClient from './client';

export default {
    search(query) {
        return apiClient.get('/search', {
            params: {
                q: query,
            },
        });
    },
};
