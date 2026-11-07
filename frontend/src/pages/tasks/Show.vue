<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Tasks
                        </p>

                        <h1 class="break-words text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            {{ task?.title || 'Task Details' }}
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                            View task information, scheduling details and activity history.
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <router-link
                            v-if="task"
                            :to="`/tasks/${task.id}/edit`"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m16.862 4.487 2.651 2.651M7.5 16.5l.75-3.75L17.8 3.2a1.875 1.875 0 0 1 2.65 2.65l-9.55 9.55-3.4 1.1ZM5 20h14"
                                />
                            </svg>

                            Edit Task
                        </router-link>

                        <router-link
                            to="/tasks"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19 12H5m7 7-7-7 7-7"
                                />
                            </svg>

                            Back to Tasks
                        </router-link>
                    </div>
                </div>
            </header>

            <!-- Loading -->
            <section
                v-if="loading"
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
                aria-live="polite"
            >
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg
                            class="h-6 w-6 animate-spin"
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            />
                            <path
                                class="opacity-90"
                                fill="currentColor"
                                d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"
                            />
                        </svg>
                    </div>

                    <h2 class="text-base font-semibold text-slate-900">
                        Loading task
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Please wait while we retrieve the task details.
                    </p>
                </div>
            </section>

            <!-- Error -->
            <section
                v-else-if="error"
                class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm"
            >
                <div class="px-6 py-12 text-center sm:px-10">
                    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-500">
                        <svg
                            class="h-7 w-7"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9" />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8v4m0 4h.01"
                            />
                        </svg>
                    </div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Unable to load task
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        The task could not be found or an error occurred while loading its information.
                    </p>

                    <router-link
                        to="/tasks"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 12H5m7 7-7-7 7-7"
                            />
                        </svg>

                        Back to Tasks
                    </router-link>
                </div>
            </section>

            <!-- Task Details -->
            <div
                v-else-if="task"
                class="space-y-6 animate-fade-up"
            >
                <!-- Task Overview -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <!-- Task Identity -->
                    <div class="border-b border-slate-100 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                                <svg
                                    class="h-8 w-8"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900">
                                        {{ task.title }}
                                    </h2>

                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/10">
                                        Task
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-slate-500">
                                    Task information and current status.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Task Information -->
                    <div class="px-5 py-7 sm:px-8 sm:py-8">
                        <div class="mb-6">
                            <h3 class="text-base font-semibold text-slate-900">
                                Task Information
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Status, priority and scheduling information.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                            <!-- Status -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="9" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m8 12 2.5 2.5L16 9"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Status
                                </p>

                                <div class="mt-2">
                                    <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                                        {{ statusLabel(task.status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Priority -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 21V5m0 0c5-4 9 4 14 0v10c-5 4-9-4-14 0"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Priority
                                </p>

                                <div class="mt-2">
                                    <span
                                        :class="priorityClasses(task.priority)"
                                        class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                    >
                                        {{ priorityLabel(task.priority) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Due Date -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16 3v4M8 3v4M3 10h18"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Due Date
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ formatDate(task.due_date) }}
                                </p>
                            </div>

                            <!-- Completed -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="12" r="9" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m8 12 2.5 2.5L16 9"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Completed
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ formatDate(task.completed_at) }}
                                </p>
                            </div>

                            <!-- Company -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Company
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ task.company?.name || '-' }}
                                </p>
                            </div>

                            <!-- Contact -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <circle cx="12" cy="8" r="4" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 21a7 7 0 0 1 14 0"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Contact
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ task.contact?.name || '-' }}
                                </p>
                            </div>

                            <!-- Deal -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M3 7h18l-2 13H5L3 7Z"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8 7a4 4 0 0 1 8 0"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Deal
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ task.deal?.name || '-' }}
                                </p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div
                            v-if="task.description"
                            class="mt-6 rounded-xl border border-slate-100 bg-white p-5 sm:p-6"
                        >
                            <div class="mb-3 flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"
                                        />
                                    </svg>
                                </div>

                                <h3 class="text-sm font-semibold text-slate-900">
                                    Description
                                </h3>
                            </div>

                            <p class="whitespace-pre-line break-words text-sm leading-7 text-slate-600">
                                {{ task.description }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Task Metadata -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 7v5l3 2"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    Task Metadata
                                </h2>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    Information about task creation and recent updates.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-8">
                        <!-- Created -->
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                    />
                                </svg>
                            </div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Created
                            </p>

                            <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                {{ formatDate(task.created_at) }}
                            </p>
                        </div>

                        <!-- Last Updated -->
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <svg
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20 7v5h-5M4 17v-5h5m11-5a8 8 0 0 0-14-2L4 7m16 10-2 2a8 8 0 0 1-14-2"
                                    />
                                </svg>
                            </div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Last Updated
                            </p>

                            <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                {{ formatDate(task.updated_at) }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Activity Timeline -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-5 sm:px-8">
                        <div class="flex items-start gap-4">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="9" />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 7v5l3 2"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    Activity Timeline
                                </h2>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    A history of activities and changes related to this task.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8">
                        <ActivityTimeline :task-id="task.id" />
                    </div>
                </section>
            </div>

            <!-- Not Found -->
            <section
                v-else
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
            >
                <div class="px-6 py-12 text-center">
                    <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <svg
                            class="h-7 w-7"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            aria-hidden="true"
                        >
                            <circle cx="11" cy="11" r="7" />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m16 16 4 4"
                            />
                        </svg>
                    </div>

                    <h2 class="text-lg font-semibold text-slate-900">
                        Task not found
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        The requested task is not available.
                    </p>

                    <router-link
                        to="/tasks"
                        class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19 12H5m7 7-7-7 7-7"
                            />
                        </svg>

                        Back to Tasks
                    </router-link>
                </div>
            </section>
        </main>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import ActivityTimeline from '../../components/ActivityTimeline.vue';
import { useTasksStore } from '../../stores/tasks';

const route = useRoute();
const tasksStore = useTasksStore();

const {
    task,
    loading,
    error,
} = storeToRefs(tasksStore);

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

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
        low: 'bg-slate-100 text-slate-700',
        medium: 'bg-amber-100 text-amber-700',
        high: 'bg-red-100 text-red-700',
    };

    return classes[priority] ?? 'bg-slate-100 text-slate-700';
}

/*
|--------------------------------------------------------------------------
| Load Task
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    const id = route.params.id;

    try {
        await tasksStore.fetchTask(id);
    } catch (err) {
        console.error('Failed to load task:', err);
    }
});
</script>
