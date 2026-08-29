import { defineStore } from 'pinia';

import { ref } from 'vue';

import dealStagesApi from '../api/dealStages';


export const useDealStagesStore = defineStore('dealStages', () => {

    const dealStages = ref([]);

    const dealStage = ref(null);

    const loading = ref(false);

    const error = ref(null);


    async function fetchDealStages() {

        loading.value = true;

        error.value = null;


        try {

            const response = await dealStagesApi.index();

            dealStages.value = response.data.data;

        } catch (err) {

            error.value = err.message;

            throw err;

        } finally {

            loading.value = false;

        }

    }


    async function fetchDealStage(id) {

        loading.value = true;

        error.value = null;


        try {

            const response = await dealStagesApi.show(id);

            dealStage.value = response.data.data;

        } catch (err) {

            error.value = err.message;

            throw err;

        } finally {

            loading.value = false;

        }

    }


    async function createDealStage(data) {

        loading.value = true;

        error.value = null;


        try {

            const response = await dealStagesApi.store(data);

            dealStages.value.push(response.data.data);

            return response.data.data;

        } catch (err) {

            error.value = err.message;

            throw err;

        } finally {

            loading.value = false;

        }

    }


    async function updateDealStage(id, data) {

        loading.value = true;

        error.value = null;


        try {

            const response = await dealStagesApi.update(id, data);

            const index = dealStages.value.findIndex(
                stage => stage.id === id
            );


            if (index !== -1) {

                dealStages.value[index] = response.data.data;

            }


            return response.data.data;

        } catch (err) {

            error.value = err.message;

            throw err;

        } finally {

            loading.value = false;

        }

    }


    async function deleteDealStage(id) {

        loading.value = true;

        error.value = null;


        try {

            await dealStagesApi.destroy(id);

            dealStages.value = dealStages.value.filter(
                stage => stage.id !== id
            );

        } catch (err) {

            error.value = err.message;

            throw err;

        } finally {

            loading.value = false;

        }

    }


    return {

        dealStages,

        dealStage,

        loading,

        error,

        fetchDealStages,

        fetchDealStage,

        createDealStage,

        updateDealStage,

        deleteDealStage,

    };

});
