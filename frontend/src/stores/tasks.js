import { defineStore } from 'pinia';
import { ref } from 'vue';
import tasksApi from '../api/tasks';

export const useTasksStore = defineStore('tasks', () => {
    const tasks = ref([]);
    const deletedTasks = ref([]);
    const task = ref(null);
    const loading = ref(false);
    const error = ref(null);

    async function fetchTasks(params = {}) {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.index(params);

            tasks.value = response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchDeletedTasks() {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.deleted();

            deletedTasks.value = response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function fetchTask(id) {
        loading.value = true;
        error.value = null;
        task.value = null;

        try {
            const response = await tasksApi.show(id);

            task.value = response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function createTask(data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.store(data);

            tasks.value.push(response.data.data);

            return response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function updateTask(id, data) {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.update(id, data);

            const index = tasks.value.findIndex(
                task => task.id === id
            );

            if (index !== -1) {
                tasks.value[index] = response.data.data;
            }

            return response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function deleteTask(id) {
        loading.value = true;
        error.value = null;

        try {
            await tasksApi.destroy(id);

            tasks.value = tasks.value.filter(
                task => task.id !== id
            );
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function bulkDeleteTasks(ids) {
        loading.value = true;
        error.value = null;

        try {
            await tasksApi.bulkDelete(ids);

            tasks.value = tasks.value.filter(
                task => !ids.includes(task.id)
            );
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function restoreTask(id) {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.restore(id);

            const restoredTask = response.data.data;

            deletedTasks.value = deletedTasks.value.filter(
                task => task.id !== id
            );

            tasks.value.push(restoredTask);

            return restoredTask;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    async function completeTask(id) {
        loading.value = true;
        error.value = null;

        try {
            const response = await tasksApi.complete(id);

            const index = tasks.value.findIndex(
                task => task.id === id
            );

            if (index !== -1) {
                tasks.value[index] = response.data.data;
            }

            return response.data.data;
        } catch (err) {
            error.value = err.message;

            throw err;
        } finally {
            loading.value = false;
        }
    }

    return {
        tasks,
        deletedTasks,
        task,
        loading,
        error,
        fetchTasks,
        fetchDeletedTasks,
        fetchTask,
        createTask,
        updateTask,
        deleteTask,
        bulkDeleteTasks,
        restoreTask,
        completeTask,
    };
});
