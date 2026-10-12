import { defineStore } from 'pinia';
import { ref } from 'vue';
import dealsApi from '../api/deals';

export const useDealsStore = defineStore('deals', () => {
    const deals = ref([]);
    const deletedDeals = ref([]);
    const deal = ref(null);
    const loading = ref(false);
    const error = ref(null);

    async function fetchDeals(params = {}) {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.index(params);

            deals.value = response.data.data;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchDeletedDeals() {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.deleted();

            deletedDeals.value = response.data.data;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchDeal(id) {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.show(id);

            deal.value = response.data.data;

            return deal.value;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function createDeal(data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.store(data);

            deals.value.push(response.data.data);

            return response.data.data;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function updateDeal(id, data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.update(id, data);

            const updatedDeal = response.data.data;

            const index = deals.value.findIndex(
                item => Number(item.id) === Number(id)
            );

            if (index !== -1) {
                deals.value[index] = updatedDeal;
            }

            if (
                deal.value &&
                Number(deal.value.id) === Number(id)
            ) {
                deal.value = updatedDeal;
            }

            return updatedDeal;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function updateDealStage(id, stageId) {
        error.value = null;

        try {
            const response = await dealsApi.updateStage(id, stageId);

            const updatedDeal = response.data.data;

            const index = deals.value.findIndex(
                item => Number(item.id) === Number(id)
            );

            if (index !== -1) {
                deals.value[index] = {
                    ...deals.value[index],
                    ...updatedDeal,
                };
            }

            if (
                deal.value &&
                Number(deal.value.id) === Number(id)
            ) {
                deal.value = {
                    ...deal.value,
                    ...updatedDeal,
                };
            }

            return updatedDeal;
        } catch (err) {
            error.value = err.message;
            throw err;
        }
    }

    async function deleteDeal(id) {
        loading.value = true;
        error.value = null;

        try {
            await dealsApi.destroy(id);

            deals.value = deals.value.filter(
                item => Number(item.id) !== Number(id)
            );

            if (
                deal.value &&
                Number(deal.value.id) === Number(id)
            ) {
                deal.value = null;
            }
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function bulkDeleteDeals(ids) {
        loading.value = true;
        error.value = null;

        try {
            await dealsApi.bulkDelete(ids);

            deals.value = deals.value.filter(
                item => !ids.some(id => Number(id) === Number(item.id))
            );

            if (
                deal.value &&
                ids.some(id => Number(id) === Number(deal.value.id))
            ) {
                deal.value = null;
            }
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function restoreDeal(id) {
        loading.value = true;
        error.value = null;

        try {
            const response = await dealsApi.restore(id);

            const restoredDeal = response.data.data;

            deletedDeals.value = deletedDeals.value.filter(
                item => Number(item.id) !== Number(id)
            );

            deals.value.push(restoredDeal);

            return restoredDeal;
        } catch (err) {
            error.value = err.message;
            throw err;
        } finally {
            loading.value = false;
        }
    }

    return {
        deals,
        deletedDeals,
        deal,
        loading,
        error,
        fetchDeals,
        fetchDeletedDeals,
        fetchDeal,
        createDeal,
        updateDeal,
        updateDealStage,
        deleteDeal,
        bulkDeleteDeals,
        restoreDeal,
    };
});
