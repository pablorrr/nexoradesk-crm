import { defineStore } from 'pinia';
import { ref } from 'vue';
import companiesApi from '../api/companies';

export const useCompaniesStore = defineStore('companies', () => {
    const companies = ref([]);
    const company = ref(null);
    const loading = ref(false);
    const error = ref(null);

    async function fetchCompanies(params = {}) {
        loading.value = true;
        error.value = null;

        try {
            const response = await companiesApi.index(params);

            companies.value = response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchCompany(id) {
        loading.value = true;
        error.value = null;
        company.value = null;

        try {
            const response = await companiesApi.show(id);

            company.value = response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function createCompany(data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await companiesApi.store(data);

            companies.value.push(response.data.data);

            return response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function updateCompany(id, data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await companiesApi.update(id, data);

            const index = companies.value.findIndex(
                company => company.id === id
            );

            if (index !== -1) {
                companies.value[index] = response.data.data;
            }

            return response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function deleteCompany(id) {
        loading.value = true;
        error.value = null;

        try {
            await companiesApi.destroy(id);

            companies.value = companies.value.filter(
                company => company.id !== id
            );
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    return {
        companies,
        company,
        loading,
        error,
        fetchCompanies,
        fetchCompany,
        createCompany,
        updateCompany,
        deleteCompany,
    };
});
