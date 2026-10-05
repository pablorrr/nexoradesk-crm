import { defineStore } from 'pinia';
import { ref } from 'vue';
import activitiesApi from '../api/activities';

export const useActivitiesStore = defineStore('activities', () => {
    const activities = ref([]);
    const activity = ref(null);
    const loading = ref(false);
    const error = ref(null);

    async function fetchActivities(params = {}) {
        loading.value = true;
        error.value = null;

        try {
            const response = await activitiesApi.index(params);

            activities.value = response.data.data;

            return activities.value;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchActivity(id) {
        loading.value = true;
        error.value = null;

        try {
            const response = await activitiesApi.show(id);

            activity.value = response.data.data;

            return activity.value;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    return {
        activities,
        activity,
        loading,
        error,
        fetchActivities,
        fetchActivity,
    };
});
