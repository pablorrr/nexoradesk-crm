<script setup>
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useTasksStore } from '../../stores/tasks';

const router = useRouter();
const tasksStore = useTasksStore();

onMounted(() => {
    tasksStore.fetchTasks();
});

function goToCreate() {
    router.push('/tasks/create');
}

function goToShow(id) {
    router.push(`/tasks/${id}`);
}

function goToEdit(id) {
    router.push(`/tasks/${id}/edit`);
}

async function completeTask(id) {
    await tasksStore.completeTask(id);
}

async function deleteTask(id) {
    if (!confirm('Czy na pewno chcesz usunąć ten task?')) {
        return;
    }

    await tasksStore.deleteTask(id);
}

function formatDate(date) {
    if (!date) {
        return '-';
    }

    return new Date(date).toLocaleString('pl-PL');
}

function statusLabel(status) {
    const labels = {
        pending: 'Oczekuje',
        in_progress: 'W trakcie',
        completed: 'Wykonany',
        cancelled: 'Anulowany',
    };

    return labels[status] ?? status;
}

function priorityLabel(priority) {
    const labels = {
        low: 'Niski',
        medium: 'Średni',
        high: 'Wysoki',
    };

    return labels[priority] ?? priority;
}
</script>

<template>
    <div class="space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Tasks
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Lista Twoich zadań
                </p>
            </div>

            <button
                type="button"
                @click="goToCreate"
                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
            >
                + Dodaj task
            </button>
        </div>

        <!-- Loading -->
        <div
            v-if="tasksStore.loading"
            class="rounded-xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500"
        >
            Ładowanie tasków...
        </div>

        <!-- Error -->
        <div
            v-else-if="tasksStore.error"
            class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
            Nie udało się pobrać tasków.
        </div>

        <!-- Empty -->
        <div
            v-else-if="tasksStore.tasks.length === 0"
            class="rounded-xl border border-gray-200 bg-white p-10 text-center"
        >
            <h2 class="text-lg font-medium text-gray-900">
                Brak tasków
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Nie masz jeszcze żadnych zadań.
            </p>

            <button
                type="button"
                @click="goToCreate"
                class="mt-5 rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800"
            >
                Dodaj pierwszy task
            </button>
        </div>

        <!-- Tasks table -->
        <div
            v-else
            class="overflow-hidden rounded-xl border border-gray-200 bg-white"
        >
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Task
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Firma
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Kontakt
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Status
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Priorytet
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Termin
                        </th>

                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                            Akcje
                        </th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                    <tr
                        v-for="task in tasksStore.tasks"
                        :key="task.id"
                        class="transition hover:bg-gray-50"
                    >
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">
                                {{ task.title }}
                            </div>

                            <div
                                v-if="task.description"
                                class="mt-1 max-w-xs truncate text-sm text-gray-500"
                            >
                                {{ task.description }}
                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ task.company?.name ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ task.contact?.name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                                <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                    {{ statusLabel(task.status) }}
                                </span>
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ priorityLabel(task.priority) }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ formatDate(task.due_date) }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-2">

                                <button
                                    type="button"
                                    @click="goToShow(task.id)"
                                    class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Podgląd
                                </button>

                                <button
                                    type="button"
                                    @click="goToEdit(task.id)"
                                    class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Edytuj
                                </button>

                                <button
                                    v-if="task.status !== 'completed'"
                                    type="button"
                                    @click="completeTask(task.id)"
                                    class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Wykonaj
                                </button>

                                <button
                                    type="button"
                                    @click="deleteTask(task.id)"
                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                >
                                    Usuń
                                </button>

                            </div>
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</template>
