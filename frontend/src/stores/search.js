import { defineStore } from 'pinia';
import { ref } from 'vue';
import searchApi from '../api/search';

export const useSearchStore = defineStore('search', () => {
    const results = ref({
        companies: [],
        contacts: [],
        deals: [],
        tasks: [],
    });

    const loading = ref(false);
    const error = ref(null);

    async function search(query) {
        loading.value = true;
        error.value = null;

        try {
            const response = await searchApi.search(query);

            results.value = response.data.data;

            return results.value;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    function clearResults() {
        results.value = {
            companies: [],
            contacts: [],
            deals: [],
            tasks: [],
        };

        error.value = null;
    }

    return {
        results,
        loading,
        error,
        search,
        clearResults,
    };
});
