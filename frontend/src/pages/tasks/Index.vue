<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Tasks
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Manage your tasks and activities in your CRM.
                        </p>

                    </div>

                    <router-link
                        v-if="!showDeleted"
                        to="/tasks/create"
                        class="
                        hidden md:flex
                        items-center gap-2
                        rounded-xl
                        bg-indigo-600
                        px-5 py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        "
                    >
                        <span class="text-xl">
                            +
                        </span>

                        Add Task

                    </router-link>

                </div>

            </div>


            <!-- View Switcher -->

            <div class="mb-6 flex items-center gap-2">

                <button
                    type="button"
                    @click="switchToActive"
                    :class="
                        !showDeleted
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-50'
                    "
                    class="
                    rounded-lg
                    px-4
                    py-2
                    text-sm
                    font-medium
                    transition
                    "
                >
                    Active Tasks
                </button>

                <button
                    type="button"
                    @click="switchToDeleted"
                    :class="
                        showDeleted
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-50'
                    "
                    class="
                    rounded-lg
                    px-4
                    py-2
                    text-sm
                    font-medium
                    transition
                    "
                >
                    Deleted Tasks
                </button>

            </div>


            <!-- Bulk Actions -->

            <div
                v-if="!showDeleted && selectedTaskIds.length > 0"
                class="
                mb-4
                flex
                items-center
                justify-between
                gap-4
                rounded-xl
                border
                border-slate-200
                bg-white
                px-5
                py-3
                "
            >

                <div class="text-sm text-slate-600">

                    <span class="font-semibold text-slate-900">
                        {{ selectedTaskIds.length }}
                    </span>

                    task{{ selectedTaskIds.length === 1 ? '' : 's' }}
                    selected

                </div>

                <button
                    type="button"
                    @click="bulkDeleteTasks"
                    class="
                    inline-flex
                    items-center
                    rounded-lg
                    bg-red-50
                    px-4
                    py-2
                    text-sm
                    font-medium
                    text-red-600
                    hover:bg-red-600
                    hover:text-white
                    transition
                    "
                >
                    Delete selected
                </button>

            </div>


            <!-- Tasks Table -->

            <div class="crm-card p-6 animate-fade-up">

                <div class="overflow-hidden">

                    <table class="w-full table-fixed">

                        <thead>

                        <tr class="border-b border-slate-200">

                            <!-- Select -->

                            <th
                                v-if="!showDeleted"
                                class="w-[4%] px-2 py-4 text-center"
                            >

                                <input
                                    type="checkbox"
                                    :checked="allTasksSelected"
                                    :indeterminate="someTasksSelected"
                                    :disabled="currentTasks.length === 0"
                                    @change="toggleSelectAll"
                                    class="
                                    h-4
                                    w-4
                                    rounded
                                    border-slate-300
                                    text-indigo-600
                                    focus:ring-indigo-500
                                    "
                                    aria-label="Select all tasks"
                                >

                            </th>

                            <th
                                :class="showDeleted ? 'w-[28%]' : 'w-[24%]'"
                                class="px-4 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Task
                            </th>

                            <th
                                class="w-[15%] px-4 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Company
                            </th>

                            <th
                                class="w-[12%] px-4 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Status
                            </th>

                            <th
                                class="w-[12%] px-4 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Priority
                            </th>

                            <th
                                class="w-[13%] px-4 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                {{ showDeleted ? 'Deleted At' : 'Due Date' }}
                            </th>

                            <th
                                class="w-[20%] px-4 py-4 text-right text-sm font-semibold text-slate-500"
                            >
                                Actions
                            </th>

                        </tr>

                        </thead>


                        <tbody>

                        <!-- Loading -->

                        <tr v-if="loading">

                            <td
                                :colspan="showDeleted ? 6 : 7"
                                class="py-10 text-center text-slate-500"
                            >

                                <div class="animate-pulse">
                                    Loading tasks...
                                </div>

                            </td>

                        </tr>


                        <!-- Empty -->

                        <tr
                            v-else-if="currentTasks.length === 0"
                        >

                            <td
                                :colspan="showDeleted ? 6 : 7"
                                class="py-10 text-center text-slate-500"
                            >

                                {{
                                    showDeleted
                                        ? 'No deleted tasks found'
                                        : 'No tasks found'
                                }}

                            </td>

                        </tr>


                        <!-- Data -->

                        <tr
                            v-for="task in currentTasks"
                            :key="task.id"
                            class="
                            border-b
                            border-slate-100
                            hover:bg-slate-50
                            transition
                            group
                            "
                        >

                            <!-- Select -->

                            <td
                                v-if="!showDeleted"
                                class="px-2 py-5 text-center"
                            >

                                <input
                                    type="checkbox"
                                    :value="task.id"
                                    v-model="selectedTaskIds"
                                    class="
                                    h-4
                                    w-4
                                    rounded
                                    border-slate-300
                                    text-indigo-600
                                    focus:ring-indigo-500
                                    "
                                    :aria-label="`Select task ${task.title}`"
                                >

                            </td>


                            <!-- Task -->

                            <td class="px-4 py-5">

                                <div class="flex items-center gap-3 min-w-0">

                                    <div
                                        class="
                                        h-10
                                        w-10
                                        shrink-0
                                        rounded-xl
                                        bg-indigo-100
                                        flex
                                        items-center
                                        justify-center
                                        text-indigo-600
                                        font-bold
                                        "
                                    >

                                        {{ task.title?.charAt(0)?.toUpperCase() || '?' }}

                                    </div>


                                    <div class="min-w-0">

                                        <p
                                            class="
                                            text-sm
                                            font-semibold
                                            text-slate-900
                                            truncate
                                            "
                                        >
                                            {{ task.title }}
                                        </p>

                                        <p
                                            v-if="task.description"
                                            class="
                                            mt-1
                                            truncate
                                            text-xs
                                            text-slate-500
                                            "
                                        >
                                            {{ task.description }}
                                        </p>

                                    </div>

                                </div>

                            </td>


                            <!-- Company -->

                            <td
                                class="
                                px-4
                                py-5
                                text-sm
                                text-slate-500
                                "
                            >

                                <span
                                    v-if="task.company"
                                    class="block truncate"
                                >
                                    {{ task.company.name }}
                                </span>

                                <span v-else>
                                    -
                                </span>

                            </td>


                            <!-- Status -->

                            <td class="px-4 py-5">

                                <span
                                    :class="statusClasses(task.status)"
                                    class="
                                    inline-flex
                                    max-w-full
                                    rounded-full
                                    px-3
                                    py-1
                                    text-xs
                                    font-medium
                                    truncate
                                    "
                                >
                                    {{ statusLabel(task.status) }}
                                </span>

                            </td>


                            <!-- Priority -->

                            <td class="px-4 py-5">

                                <span
                                    :class="priorityClasses(task.priority)"
                                    class="
                                    inline-flex
                                    max-w-full
                                    rounded-full
                                    px-3
                                    py-1
                                    text-xs
                                    font-medium
                                    truncate
                                    "
                                >
                                    {{ priorityLabel(task.priority) }}
                                </span>

                            </td>


                            <!-- Date -->

                            <td
                                class="
                                px-4
                                py-5
                                text-sm
                                text-slate-500
                                "
                            >

                                <span class="block truncate">

                                    {{
                                        showDeleted
                                            ? formatDate(task.deleted_at)
                                            : formatDate(task.due_date)
                                    }}

                                </span>

                            </td>


                            <!-- Actions -->

                            <td
                                class="
                                px-4
                                py-5
                                text-right
                                "
                            >

                                <div class="flex items-center justify-end gap-1.5">

                                    <!-- Active actions -->

                                    <template v-if="!showDeleted">

                                        <!-- View -->

                                        <router-link
                                            :to="`/tasks/${task.id}`"
                                            class="
                                            inline-flex
                                            shrink-0
                                            rounded-lg
                                            bg-indigo-50
                                            px-3
                                            py-2
                                            text-xs
                                            font-medium
                                            text-indigo-600
                                            hover:bg-indigo-600
                                            hover:text-white
                                            transition
                                            "
                                        >
                                            View
                                        </router-link>


                                        <!-- Edit -->

                                        <router-link
                                            :to="`/tasks/${task.id}/edit`"
                                            class="
                                            inline-flex
                                            shrink-0
                                            rounded-lg
                                            bg-slate-100
                                            px-3
                                            py-2
                                            text-xs
                                            font-medium
                                            text-slate-600
                                            hover:bg-slate-200
                                            transition
                                            "
                                        >
                                            Edit
                                        </router-link>


                                        <!-- Complete -->

                                        <button
                                            v-if="task.status !== 'completed'"
                                            type="button"
                                            @click="completeTask(task.id)"
                                            class="
                                            inline-flex
                                            shrink-0
                                            rounded-lg
                                            bg-emerald-50
                                            px-3
                                            py-2
                                            text-xs
                                            font-medium
                                            text-emerald-600
                                            hover:bg-emerald-600
                                            hover:text-white
                                            transition
                                            "
                                        >
                                            Complete
                                        </button>


                                        <!-- Delete -->

                                        <button
                                            type="button"
                                            @click="deleteTask(task.id)"
                                            class="
                                            inline-flex
                                            shrink-0
                                            rounded-lg
                                            bg-red-50
                                            px-3
                                            py-2
                                            text-xs
                                            font-medium
                                            text-red-600
                                            hover:bg-red-600
                                            hover:text-white
                                            transition
                                            "
                                        >
                                            Delete
                                        </button>

                                    </template>


                                    <!-- Deleted actions -->

                                    <template v-else>

                                        <button
                                            type="button"
                                            @click="restoreTask(task.id)"
                                            class="
                                            inline-flex
                                            shrink-0
                                            rounded-lg
                                            bg-emerald-50
                                            px-3
                                            py-2
                                            text-xs
                                            font-medium
                                            text-emerald-600
                                            hover:bg-emerald-600
                                            hover:text-white
                                            transition
                                            "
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
