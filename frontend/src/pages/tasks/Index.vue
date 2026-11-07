<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between animate-fade-up">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                        CRM / Directory
                    </p>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        Tasks
                    </h1>

                    <p class="mt-2 text-sm text-slate-500 sm:text-base">
                        {{ currentTasks.length }}
                        {{ currentTasks.length === 1 ? 'task' : 'tasks' }}
                        in your directory
                    </p>
                </div>

                <router-link
                    v-if="!showDeleted"
                    to="/tasks/create"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>

                    Add Task
                </router-link>
            </div>


            <!-- View Switcher -->
            <!-- todo: sprawdzic  napisy co do countera item pozycji  napisy m,ja wygladac wszedzoe w  iondeksach taks samo -->
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div class="inline-flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
                    <button
                        type="button"
                        @click="switchToActive"
                        :class="!showDeleted
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium transition"
                    >
                        <span
                            class="h-2 w-2 rounded-full"
                            :class="!showDeleted ? 'bg-emerald-400' : 'bg-slate-300'"
                        ></span>

                        Active Tasks

                        <span
                            class="rounded-md px-1.5 py-0.5 text-xs"
                            :class="!showDeleted ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500'"
                        >
                            {{ tasks.length }}
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="switchToDeleted"
                        :class="showDeleted
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-medium transition"
                    >
                        <span
                            class="h-2 w-2 rounded-full"
                            :class="showDeleted ? 'bg-amber-400' : 'bg-slate-300'"
                        ></span>

                        Deleted Tasks

                        <span
                            class="rounded-md px-1.5 py-0.5 text-xs"
                            :class="showDeleted ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500'"
                        >
                            {{ deletedTasks.length }}
                        </span>
                    </button>
                </div>
            </div>


            <!-- Bulk Actions -->
            <div
                v-if="!showDeleted && selectedTaskIds.length > 0"
                class="mb-5 flex flex-col gap-3 rounded-xl border border-indigo-100 bg-indigo-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="text-sm font-semibold text-slate-900">
                        {{ selectedTaskIds.length }}
                        {{ selectedTaskIds.length === 1 ? 'task selected' : 'tasks selected' }}
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        You can delete all selected tasks at once.
                    </p>
                </div>

                <button
                    type="button"
                    @click="bulkDeleteTasks"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-600 hover:text-white"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3m-9 0h12" />
                    </svg>

                    Delete selected
                </button>
            </div>


            <!-- Tasks Table -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm animate-fade-up">

                <!-- Table Header -->
                <div class="border-b border-slate-200 px-6 py-5">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                {{ showDeleted ? 'Deleted Tasks' : 'All Tasks' }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ showDeleted
                                ? 'Tasks that have been deleted.'
                                : 'An overview of your tasks and their current status.' }}
                            </p>
                        </div>

                        <span class="text-sm text-slate-400">
                            {{ currentTasks.length }}
                            {{ currentTasks.length === 1 ? 'task' : 'tasks' }}
                        </span>
                    </div>
                </div>


                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] table-fixed">

                        <thead class="bg-slate-50/80">
                        <tr class="border-b border-slate-200">

                            <!-- Select -->
                            <th
                                v-if="!showDeleted"
                                class="w-[4%] px-3 py-4 text-center"
                            >
                                <input
                                    type="checkbox"
                                    :checked="allTasksSelected"
                                    :indeterminate="someTasksSelected"
                                    :disabled="currentTasks.length === 0"
                                    @change="toggleSelectAll"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                    aria-label="Select all tasks"
                                >
                            </th>

                            <th
                                :class="showDeleted ? 'w-[28%]' : 'w-[24%]'"
                                class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500"
                            >
                                Task
                            </th>

                            <th class="w-[15%] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Company
                            </th>

                            <th class="w-[12%] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status
                            </th>

                            <th class="w-[12%] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Priority
                            </th>

                            <th class="w-[13%] px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                {{ showDeleted ? 'Deleted At' : 'Due Date' }}
                            </th>

                            <th class="w-[20%] px-4 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                        </thead>


                        <tbody class="divide-y divide-slate-100">

                        <!-- Loading -->
                        <tr v-if="loading">
                            <td
                                :colspan="showDeleted ? 6 : 7"
                                class="px-6 py-16 text-center"
                            >
                                <div class="flex flex-col items-center justify-center">
                                    <div class="h-8 w-8 animate-spin rounded-full border-2 border-slate-200 border-t-indigo-600"></div>

                                    <p class="mt-4 text-sm font-medium text-slate-600">
                                        Loading tasks...
                                    </p>
                                </div>
                            </td>
                        </tr>


                        <!-- Empty -->
                        <tr v-else-if="currentTasks.length === 0">
                            <td
                                :colspan="showDeleted ? 6 : 7"
                                class="px-6 py-16 text-center"
                            >
                                <div class="mx-auto flex max-w-md flex-col items-center">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-7 w-7"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-base font-semibold text-slate-900">
                                        {{ showDeleted ? 'No deleted tasks found' : 'No tasks found' }}
                                    </h3>

                                    <p class="mt-2 text-sm text-slate-500">
                                        {{ showDeleted
                                        ? 'Deleted tasks will appear here.'
                                        : 'Get started by creating your first task.' }}
                                    </p>

                                    <router-link
                                        v-if="!showDeleted"
                                        to="/tasks/create"
                                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
                                    >
                                        <span class="text-lg leading-none">+</span>
                                        Add Task
                                    </router-link>
                                </div>
                            </td>
                        </tr>


                        <!-- Data -->
                        <tr
                            v-for="task in currentTasks"
                            :key="task.id"
                            class="group transition hover:bg-slate-50/80"
                        >

                            <!-- Select -->
                            <td
                                v-if="!showDeleted"
                                class="px-3 py-5 text-center"
                            >
                                <input
                                    type="checkbox"
                                    :value="task.id"
                                    v-model="selectedTaskIds"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                    :aria-label="`Select task ${task.title}`"
                                >
                            </td>


                            <!-- Task -->
                            <td class="px-4 py-5">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-sm font-bold text-indigo-600">
                                        {{ task.title?.charAt(0)?.toUpperCase() || '?' }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">
                                            {{ task.title }}
                                        </p>

                                        <p
                                            v-if="task.description"
                                            class="mt-1 truncate text-xs text-slate-500"
                                        >
                                            {{ task.description }}
                                        </p>
                                    </div>
                                </div>
                            </td>


                            <!-- Company -->
                            <td class="px-4 py-5 text-sm text-slate-600">
                                    <span
                                        v-if="task.company"
                                        class="block truncate"
                                    >
                                        {{ task.company.name }}
                                    </span>

                                <span v-else class="text-slate-400">
                                        -
                                    </span>
                            </td>


                            <!-- Status -->
                            <td class="px-4 py-5">
                                    <span
                                        :class="statusClasses(task.status)"
                                        class="inline-flex max-w-full items-center rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ statusLabel(task.status) }}
                                    </span>
                            </td>


                            <!-- Priority -->
                            <td class="px-4 py-5">
                                    <span
                                        :class="priorityClasses(task.priority)"
                                        class="inline-flex max-w-full items-center rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ priorityLabel(task.priority) }}
                                    </span>
                            </td>


                            <!-- Date -->
                            <td class="px-4 py-5 text-sm text-slate-500">
                                    <span class="block truncate">
                                        {{
                                            showDeleted
                                                ? formatDate(task.deleted_at)
                                                : formatDate(task.due_date)
                                        }}
                                    </span>
                            </td>


                            <!-- Actions -->
                            <td class="px-4 py-5">
                                <div class="flex items-center justify-end gap-1.5">

                                    <!-- Active actions -->
                                    <template v-if="!showDeleted">

                                        <router-link
                                            :to="`/tasks/${task.id}`"
                                            class="inline-flex shrink-0 items-center rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-600 hover:text-white"
                                        >
                                            View
                                        </router-link>

                                        <router-link
                                            :to="`/tasks/${task.id}/edit`"
                                            class="inline-flex shrink-0 items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-200"
                                        >
                                            Edit
                                        </router-link>

                                        <button
                                            v-if="task.status !== 'completed'"
                                            type="button"
                                            @click="completeTask(task.id)"
                                            class="inline-flex shrink-0 items-center rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-600 transition hover:bg-emerald-600 hover:text-white"
                                        >
                                            Complete
                                        </button>

                                        <button
                                            type="button"
                                            @click="deleteTask(task.id)"
                                            class="inline-flex shrink-0 items-center rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white"
                                        >
                                            Delete
                                        </button>
                                    </template>


                                    <!-- Deleted actions -->
                                    <template v-else>
                                        <button
                                            type="button"
                                            @click="restoreTask(task.id)"
                                            class="inline-flex shrink-0 items-center rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-600 transition hover:bg-emerald-600 hover:text-white"
                                        >
                                            Restore
                                        </button>
                                    </template>

                                </div>
                            </td>

                        </tr>

                        </tbody>
                    </table>
                </div>


                <!-- Footer -->
                <div
                    v-if="!loading && currentTasks.length > 0"
                    class="flex flex-col gap-2 border-t border-slate-200 bg-slate-50/50 px-6 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <p class="text-sm text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700">{{ currentTasks.length }}</span>
                        {{ currentTasks.length === 1 ? 'task' : 'tasks' }}
                    </p>

                    <p class="text-xs text-slate-400">
                        {{ showDeleted ? 'Deleted tasks' : 'Active tasks' }}
                    </p>
                </div>

            </div>

        </main>


        <!-- Delete Modal -->
        <ConfirmModal
            v-model="showDeleteModal"
            title="Delete task?"
            :message="deleteModalMessage"
            confirm-text="Delete"
            cancel-text="Cancel"
            type="danger"
            @confirm="confirmDelete"
        />


        <!-- Bulk Delete Modal -->
        <ConfirmModal
            v-model="showBulkDeleteModal"
            title="Delete selected tasks?"
            :message="bulkDeleteModalMessage"
            confirm-text="Delete"
            cancel-text="Cancel"
            type="danger"
            @confirm="confirmBulkDelete"
        />


        <!-- Restore Modal -->
        <ConfirmModal
            v-model="showRestoreModal"
            title="Restore task?"
            :message="restoreModalMessage"
            confirm-text="Restore"
            cancel-text="Cancel"
            type="restore"
            @confirm="confirmRestore"
        />

    </div>
</template>


<script setup>

import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import ConfirmModal from '../../components/ConfirmModal.vue';

import { useTasksStore } from '../../stores/tasks';
import { useToastStore } from '../../stores/toast';


const tasksStore = useTasksStore();

const toast = useToastStore();


const {
    tasks,
    deletedTasks,
    loading,
} = storeToRefs(tasksStore);


const showDeleted = ref(false);

const selectedTaskIds = ref([]);


/*
|--------------------------------------------------------------------------
| Confirmation modal state
|--------------------------------------------------------------------------
*/

const showDeleteModal = ref(false);
const showBulkDeleteModal = ref(false);
const showRestoreModal = ref(false);

const taskIdToDelete = ref(null);
const taskIdToRestore = ref(null);

const deleteModalMessage = ref('');
const bulkDeleteModalMessage = ref('');
const restoreModalMessage = ref('');


const currentTasks = computed(() => {

    return showDeleted.value
        ? deletedTasks.value
        : tasks.value;

});


const allTasksSelected = computed(() => {

    return (
        currentTasks.value.length > 0 &&
        selectedTaskIds.value.length === currentTasks.value.length
    );

});


const someTasksSelected = computed(() => {

    return (
        selectedTaskIds.value.length > 0 &&
        selectedTaskIds.value.length < currentTasks.value.length
    );

});


onMounted(async () => {

    try {

        await tasksStore.fetchTasks();

    } catch (error) {

        console.error(
            'Error loading tasks:',
            error
        );

        toast.error('Failed to load tasks.');

    }

});


async function loadDeletedTasks() {

    try {

        await tasksStore.fetchDeletedTasks();

    } catch (error) {

        console.error(
            'Error loading deleted tasks:',
            error
        );

        toast.error('Failed to load deleted tasks.');

    }

}


async function switchToDeleted() {

    selectedTaskIds.value = [];

    showDeleted.value = true;

    await loadDeletedTasks();

}


function switchToActive() {

    selectedTaskIds.value = [];

    showDeleted.value = false;

}


function toggleSelectAll() {

    if (allTasksSelected.value) {

        selectedTaskIds.value = [];

        return;

    }

    selectedTaskIds.value = currentTasks.value.map(
        task => task.id
    );

}


function formatDate(date) {

    if (!date) {
        return '-';
    }

    const value = new Date(date);

    if (Number.isNaN(value.getTime())) {
        return '-';
    }

    return value.toLocaleString('pl-PL');

}


function statusLabel(status) {

    const labels = {
        pending: 'Pending',
        in_progress: 'In Progress',
        completed: 'Completed',
        cancelled: 'Cancelled',
    };

    return labels[status] ?? status;

}


function statusClasses(status) {

    const classes = {

        pending:
            'bg-amber-100 text-amber-700',

        in_progress:
            'bg-indigo-100 text-indigo-700',

        completed:
            'bg-emerald-100 text-emerald-700',

        cancelled:
            'bg-slate-100 text-slate-600',

    };

    return classes[status]
        ?? 'bg-slate-100 text-slate-600';

}


function priorityLabel(priority) {

    const labels = {

        low: 'Low',

        medium: 'Medium',

        high: 'High',

    };

    return labels[priority] ?? priority;

}


function priorityClasses(priority) {

    const classes = {

        low:
            'bg-slate-100 text-slate-600',

        medium:
            'bg-amber-100 text-amber-700',

        high:
            'bg-red-100 text-red-700',

    };

    return classes[priority]
        ?? 'bg-slate-100 text-slate-600';

}


async function completeTask(id) {

    try {

        await tasksStore.completeTask(id);

        toast.success('Task completed successfully.');

    } catch (error) {

        console.error(
            'Error completing task:',
            error
        );

        toast.error('Failed to complete task.');

    }

}


/*
|--------------------------------------------------------------------------
| Delete
|--------------------------------------------------------------------------
*/

function deleteTask(id) {

    taskIdToDelete.value = id;

    const task = currentTasks.value.find(
        task => task.id === id
    );

    const taskTitle = task?.title || 'this task';

    deleteModalMessage.value =
        `Are you sure you want to delete ${taskTitle}?`;

    showDeleteModal.value = true;

}


async function confirmDelete() {

    if (!taskIdToDelete.value) {
        return;
    }

    const id = taskIdToDelete.value;

    try {

        await tasksStore.deleteTask(id);

        selectedTaskIds.value =
            selectedTaskIds.value.filter(
                taskId => taskId !== id
            );

        taskIdToDelete.value = null;

        toast.success('Task deleted successfully.');

    } catch (error) {

        console.error(
            'Error deleting task:',
            error
        );

        toast.error('Failed to delete task.');

    }

}


/*
|--------------------------------------------------------------------------
| Bulk Delete
|--------------------------------------------------------------------------
*/

function bulkDeleteTasks() {

    if (selectedTaskIds.value.length === 0) {
        return;
    }

    const count = selectedTaskIds.value.length;

    bulkDeleteModalMessage.value =
        `Are you sure you want to delete ${count} selected task${count === 1 ? '' : 's'}?`;

    showBulkDeleteModal.value = true;

}


async function confirmBulkDelete() {

    const ids = [...selectedTaskIds.value];

    if (ids.length === 0) {
        return;
    }

    try {

        await tasksStore.bulkDeleteTasks(ids);

        selectedTaskIds.value = [];

        toast.success(
            `${ids.length} ${ids.length === 1 ? 'task' : 'tasks'} deleted successfully.`
        );

    } catch (error) {

        console.error(
            'Error bulk deleting tasks:',
            error
        );

        toast.error('Failed to delete selected tasks.');

    }

}


/*
|--------------------------------------------------------------------------
| Restore
|--------------------------------------------------------------------------
*/

function restoreTask(id) {

    taskIdToRestore.value = id;

    const task = currentTasks.value.find(
        task => task.id === id
    );

    const taskTitle = task?.title || 'this task';

    restoreModalMessage.value =
        `Are you sure you want to restore ${taskTitle}?`;

    showRestoreModal.value = true;

}


async function confirmRestore() {

    if (!taskIdToRestore.value) {
        return;
    }

    const id = taskIdToRestore.value;

    try {

        await tasksStore.restoreTask(id);

        taskIdToRestore.value = null;

        toast.success('Task restored successfully.');

    } catch (error) {

        console.error(
            'Error restoring task:',
            error
        );

        toast.error('Failed to restore task.');

    }

}

</script>
