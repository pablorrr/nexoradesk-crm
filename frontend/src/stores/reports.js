import { defineStore } from 'pinia';
import { ref } from 'vue';
import reportsApi from '../api/reports';

export const useReportsStore = defineStore('reports', () => {
    const reports = ref(null);
    const loading = ref(false);
    const error = ref(null);

    async function fetchReports() {
        loading.value = true;
        error.value = null;

        try {
            const response = await reportsApi.index();

            reports.value = response.data.data;

            return reports.value;
        } catch (err) {
            error.value =
                err.response?.data?.message ||
                err.message ||
                'Nie udało się pobrać raportów.';

            throw err;
        } finally {
            loading.value = false;
        }
    }

    return {
        reports,
        loading,
        error,
        fetchReports,
    };
});
