<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Tasks
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Create Task
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Add a new task to your CRM.
                        </p>
                    </div>

                    <router-link
                        to="/tasks"
                        class="inline-flex self-start items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 sm:self-auto"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Tasks
                    </router-link>
                </div>
            </header>

            <!-- Form -->
            <form
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <!-- Section Header -->
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
                        <div class="flex items-center gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    Task Information
                                </h2>
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Basic information about this task.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">

                        <!-- Basic Information -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Basic Information
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Enter the task title, status and priority.
                                </p>
                            </div>

                            <div class="space-y-6">

                                <!-- Title -->
                                <!-- todo: save task ma miec strzalke w prawo -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Task Title
                                    </label>

                                    <input
                                        v-model="form.title"
                                        type="text"
                                        required
                                        maxlength="255"
                                        placeholder="e.g. Call client"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Status / Priority -->
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">
                                            Status
                                        </label>

                                        <select
                                            v-model="form.status"
                                            required
                                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        >
                                            <option value="pending">Pending</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="completed">Completed</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">
                                            Priority
                                        </label>

                                        <select
                                            v-model="form.priority"
                                            required
                                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        >
                                            <option value="low">Low</option>
                                            <option value="medium">Medium</option>
                                            <option value="high">High</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Due Date -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Due Date
                                    </label>

                                    <input
                                        v-model="form.due_date"
                                        type="datetime-local"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Related Records -->
                        <div class="border-t border-slate-100 pt-7">
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Related Records
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Optionally connect this task with existing CRM records.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                                <!-- Company -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Company ID
                                    </label>

                                    <input
                                        v-model="form.company_id"
                                        type="number"
                                        min="1"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Contact -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Contact ID
                                    </label>

                                    <input
                                        v-model="form.contact_id"
                                        type="number"
                                        min="1"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Deal -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Deal ID
                                    </label>

                                    <input
                                        v-model="form.deal_id"
                                        type="number"
                                        min="1"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="border-t border-slate-100 pt-7">
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Description
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    Add additional details about this task.
                                </p>
                            </div>

                            <textarea
                                v-model="form.description"
                                rows="5"
                                maxlength="65535"
                                placeholder="Describe the task..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                            ></textarea>
                        </div>
                    </div>
                </section>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-400">
                        Fields marked as required must be completed.
                    </p>

                    <div class="flex items-center justify-end gap-3">
                        <router-link
                            to="/tasks"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-indigo-500/10"
                        >
                            Cancel
                        </router-link>

                        <button
                            type="submit"
                            :disabled="loading"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-indigo-500/20 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0"
                        >
                            <svg
                                v-if="loading"
                                class="h-4 w-4 animate-spin"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                            </svg>

                            {{ loading ? 'Saving...' : 'Save Task' }}
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup>

import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useTasksStore } from '../../stores/tasks';
import { useToastStore } from '../../stores/toast';
import Navigation from '../../components/Navigation.vue';

const router = useRouter();

const tasksStore = useTasksStore();

const toast = useToastStore();

const form = ref({
    title: '',
    description: '',
    status: 'pending',
    priority: 'medium',
    due_date: '',
    company_id: '',
    contact_id: '',
    deal_id: '',
});

const loading = ref(false);

async function handleSubmit() {

    try {

        loading.value = true;

        const data = {
            ...form.value,

            company_id: form.value.company_id || null,
            contact_id: form.value.contact_id || null,
            deal_id: form.value.deal_id || null,
            due_date: form.value.due_date || null,
        };

        await tasksStore.createTask(data);

        toast.success('Task created successfully.');

        router.push('/tasks');

    } catch (error) {

        console.error(
            'Error creating task:',
            error.response?.data || error
        );

        toast.error('Failed to create task.');

    } finally {

        loading.value = false;

    }

}

</script>
