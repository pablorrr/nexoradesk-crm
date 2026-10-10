<template>
    <div class="min-h-screen bg-gray-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                        Calendar
                    </h1>

                    <p class="mt-2 text-sm text-gray-500">
                        Manage your tasks and deadlines.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="goToToday"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50"
                    >
                        Today
                    </button>

                    <button
                        type="button"
                        @click="goToTasks"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700"
                    >
                        View tasks
                    </button>
                </div>
            </div>

            <!-- Calendar -->
            <section class="crm-calendar">
                <!-- Calendar header -->
                <header class="crm-calendar__header">
                    <div class="crm-calendar__navigation">
                        <h2 class="crm-calendar__month">
                            {{ monthLabel }}
                        </h2>

                        <div class="crm-calendar__arrows">
                            <button
                                type="button"
                                class="crm-calendar__arrow"
                                aria-label="Previous month"
                                @click="changeMonth(-1)"
                            >
                                <svg
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M12.5 4.5L7 10l5.5 5.5"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </button>

                            <button
                                type="button"
                                class="crm-calendar__arrow"
                                aria-label="Next month"
                                @click="changeMonth(1)"
                            >
                                <svg
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M7.5 4.5L13 10l-5.5 5.5"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="crm-calendar__legend">
                        <span class="crm-calendar__legend-item">
                            <span class="crm-calendar__dot crm-calendar__dot--progress"></span>
                            In progress
                        </span>

                        <span class="crm-calendar__legend-item">
                            <span class="crm-calendar__dot crm-calendar__dot--pending"></span>
                            Pending
                        </span>

                        <span class="crm-calendar__legend-item">
                            <span class="crm-calendar__dot crm-calendar__dot--completed"></span>
                            Completed
                        </span>

                        <span class="crm-calendar__legend-item">
                            <span class="crm-calendar__dot crm-calendar__dot--cancelled"></span>
                            Cancelled
                        </span>
                    </div>
                </header>

                <!-- Loading -->
                <div
                    v-if="loading"
                    class="crm-calendar__message"
                >
                    <div class="crm-calendar__spinner"></div>
                    <p>Loading calendar...</p>
                </div>

                <!-- Error -->
                <div
                    v-else-if="error"
                    class="crm-calendar__error"
                >
                    <p>{{ error }}</p>

                    <button
                        type="button"
                        @click="loadTasks"
                    >
                        Try again
                    </button>
                </div>

                <!-- Month grid -->
                <div v-else class="crm-calendar__body">
                    <!-- Weekday headings -->
                    <div class="crm-calendar__weekdays">
                        <div
                            v-for="day in weekdays"
                            :key="day"
                            class="crm-calendar__weekday"
                        >
                            {{ day }}
                        </div>
                    </div>

                    <!-- Day cells -->
                    <div class="crm-calendar__grid">
                        <div
                            v-for="day in calendarDays"
                            :key="day.key"
                            class="crm-calendar__day"
                            :class="{
                                'crm-calendar__day--outside': !day.currentMonth,
                                'crm-calendar__day--today': day.isToday,
                            }"
                        >
                            <!-- Day heading -->
                            <div class="crm-calendar__day-header">
                                <span
                                    v-if="day.tasks.length"
                                    class="crm-calendar__task-count"
                                >
                                    {{ day.tasks.length }}
                                    {{ day.tasks.length === 1 ? 'task' : 'tasks' }}
                                </span>

                                <span
                                    class="crm-calendar__date"
                                    :class="{
                                        'crm-calendar__date--today': day.isToday,
                                    }"
                                >
                                    {{ day.date.getDate() }}
                                </span>
                            </div>

                            <!-- Task cards -->
                            <div class="crm-calendar__events">
                                <button
                                    v-for="task in day.tasks.slice(0, 3)"
                                    :key="task.id"
                                    type="button"
                                    class="crm-calendar__event"
                                    :class="eventClasses(task.status)"
                                    :title="`${task.title} — ${formatStatus(task.status)}`"
                                    @click="openTask(task)"
                                >
                                    <span class="crm-calendar__event-title">
                                        {{ task.title }}
                                    </span>
                                </button>

                                <button
                                    v-if="day.tasks.length > 3"
                                    type="button"
                                    class="crm-calendar__more"
                                    @click="openDayTasks(day)"
                                >
                                    +{{ day.tasks.length - 3 }} more
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Selected task details -->
            <section
                v-if="selectedTask"
                class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
            >
                <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-5 py-4">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Task details
                        </p>

                        <h2 class="mt-1 break-words text-xl font-semibold text-gray-900">
                            {{ selectedTask.title }}
                        </h2>
                    </div>

                    <button
                        type="button"
                        aria-label="Close task details"
                        class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700"
                        @click="selectedTask = null"
                    >
                        ✕
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-6 px-5 py-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <p class="crm-detail-label">Status</p>

                        <span
                            class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                            :class="taskBadgeClasses(selectedTask.status)"
                        >
                            {{ formatStatus(selectedTask.status) }}
                        </span>
                    </div>

                    <div>
                        <p class="crm-detail-label">Due date</p>
                        <p class="mt-2 text-sm text-gray-800">
                            {{ formatDate(selectedTask.due_date) }}
                        </p>
                    </div>

                    <div v-if="selectedTask.priority">
                        <p class="crm-detail-label">Priority</p>
                        <p class="mt-2 text-sm capitalize text-gray-800">
                            {{ selectedTask.priority }}
                        </p>
                    </div>

                    <div v-if="selectedTask.company?.name">
                        <p class="crm-detail-label">Company</p>
                        <p class="mt-2 text-sm text-gray-800">
                            {{ selectedTask.company.name }}
                        </p>
                    </div>

                    <div v-if="selectedTask.contact">
                        <p class="crm-detail-label">Contact</p>
                        <p class="mt-2 text-sm text-gray-800">
                            {{
                                selectedTask.contact.first_name
                                || selectedTask.contact.name
                                || ''
                            }}
                            {{ selectedTask.contact.last_name || '' }}
                        </p>
                    </div>

                    <div v-if="selectedTask.deal?.name">
                        <p class="crm-detail-label">Deal</p>
                        <p class="mt-2 text-sm text-gray-800">
                            {{ selectedTask.deal.name }}
                        </p>
                    </div>

                    <div
                        v-if="selectedTask.description"
                        class="sm:col-span-2 lg:col-span-3"
                    >
                        <p class="crm-detail-label">Description</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-gray-700">
                            {{ selectedTask.description }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-gray-100 bg-gray-50 px-5 py-4">
                    <button
                        type="button"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        @click="goToTask(selectedTask.id)"
                    >
                        View task
                    </button>

                    <button
                        type="button"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700"
                        @click="editTask(selectedTask.id)"
                    >
                        Edit task
                    </button>
                </div>
            </section>

            <!-- Tasks for selected day -->
            <div
                v-if="selectedDay"
                class="fixed inset-0 z-40 flex items-center justify-center bg-gray-900/40 p-4"
                @click.self="selectedDay = null"
            >
                <section class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-xl">
                    <header class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Tasks for
                            </p>

                            <h2 class="mt-1 text-lg font-semibold text-gray-900">
                                {{ formatDate(selectedDay.date) }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            aria-label="Close"
                            class="rounded-lg p-2 text-gray-400 hover:bg-gray-100"
                            @click="selectedDay = null"
                        >
                            ✕
                        </button>
                    </header>

                    <div class="max-h-96 space-y-2 overflow-y-auto p-5">
                        <button
                            v-for="task in selectedDay.tasks"
                            :key="task.id"
                            type="button"
                            class="block w-full rounded-lg border px-3 py-3 text-left transition hover:brightness-95"
                            :class="eventClasses(task.status)"
                            @click="selectTaskFromDay(task)"
                        >
                            <span class="block break-words text-sm font-semibold">
                                {{ task.title }}
                            </span>

                            <span class="mt-1 block text-xs opacity-80">
                                {{ formatStatus(task.status) }}
                            </span>
                        </button>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

import Navigation from '../../components/Navigation.vue';
import taskService from '../../api/tasks';

const router = useRouter();

const loading = ref(true);
const error = ref('');
const tasks = ref([]);

const selectedTask = ref(null);
const selectedDay = ref(null);

const displayedMonth = ref(
    new Date(new Date().getFullYear(), new Date().getMonth(), 1)
);

const weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

const monthLabel = computed(() => {
    return displayedMonth.value.toLocaleDateString('en-US', {
        month: 'long',
        year: 'numeric',
    });
});

function dateKey(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    return [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');
}

function taskDateKey(task) {
    return dateKey(task.due_date);
}

const tasksByDate = computed(() => {
    const grouped = {};

    for (const task of tasks.value) {
        const key = taskDateKey(task);

        if (!key) {
            continue;
        }

        if (!grouped[key]) {
            grouped[key] = [];
        }

        grouped[key].push(task);
    }

    return grouped;
});

const calendarDays = computed(() => {
    const year = displayedMonth.value.getFullYear();
    const month = displayedMonth.value.getMonth();

    const firstDay = new Date(year, month, 1);
    const offset = (firstDay.getDay() + 6) % 7;

    const startDate = new Date(year, month, 1 - offset);
    const lastDay = new Date(year, month + 1, 0).getDate();
    const totalDays = Math.ceil((offset + lastDay) / 7) * 7;
    const todayKey = dateKey(new Date());

    return Array.from({ length: totalDays }, (_, index) => {
        const date = new Date(startDate);
        date.setDate(startDate.getDate() + index);

        const key = dateKey(date);

        return {
            key,
            date,
            currentMonth: date.getMonth() === month,
            isToday: key === todayKey,
            tasks: tasksByDate.value[key] || [],
        };
    });
});

async function loadTasks() {
    loading.value = true;
    error.value = '';

    try {
        const response = await taskService.index();
        const data = response.data;

        if (Array.isArray(data)) {
            tasks.value = data;
        } else if (Array.isArray(data?.data)) {
            tasks.value = data.data;
        } else {
            tasks.value = [];
        }
    } catch (err) {
        console.error('Failed to load calendar tasks:', err);

        error.value =
            err.response?.data?.message
            || 'Unable to load tasks. Please try again.';
    } finally {
        loading.value = false;
    }
}

function changeMonth(amount) {
    displayedMonth.value = new Date(
        displayedMonth.value.getFullYear(),
        displayedMonth.value.getMonth() + amount,
        1
    );

    selectedTask.value = null;
    selectedDay.value = null;
}

function goToToday() {
    const today = new Date();

    displayedMonth.value = new Date(
        today.getFullYear(),
        today.getMonth(),
        1
    );

    selectedTask.value = null;
    selectedDay.value = null;
}

function eventClasses(status) {
    const classes = {
        pending: 'crm-calendar__event--pending',
        in_progress: 'crm-calendar__event--progress',
        completed: 'crm-calendar__event--completed',
        cancelled: 'crm-calendar__event--cancelled',
    };

    return classes[status] || 'crm-calendar__event--default';
}

function taskBadgeClasses(status) {
    const classes = {
        pending: 'bg-amber-100 text-amber-800',
        in_progress: 'bg-blue-100 text-blue-800',
        completed: 'bg-emerald-100 text-emerald-800',
        cancelled: 'bg-gray-100 text-gray-600',
    };

    return classes[status] || 'bg-indigo-100 text-indigo-800';
}

function formatStatus(status) {
    const labels = {
        pending: 'Pending',
        in_progress: 'In progress',
        completed: 'Completed',
        cancelled: 'Cancelled',
    };

    return labels[status] || status || 'Unknown';
}

function formatDate(value) {
    if (!value) {
        return 'No due date';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return 'No due date';
    }

    return date.toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
}

function openTask(task) {
    selectedDay.value = null;
    selectedTask.value = task;
}

function openDayTasks(day) {
    selectedTask.value = null;
    selectedDay.value = day;
}

function selectTaskFromDay(task) {
    selectedDay.value = null;
    selectedTask.value = task;
}

function goToTasks() {
    router.push({ name: 'Tasks' });
}

function goToTask(id) {
    router.push({
        name: 'TaskShow',
        params: { id },
    });
}

function editTask(id) {
    router.push({
        name: 'TaskEdit',
        params: { id },
    });
}

onMounted(loadTasks);
</script>

<style scoped>
.crm-calendar {
    --calendar-border: #e5e7eb;
    --calendar-muted: #6b7280;
    --calendar-text: #111827;
    --calendar-indigo: #4f46e5;

    width: 100%;
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--calendar-border);
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 1px 3px rgb(15 23 42 / 5%);
    color: var(--calendar-text);
}

/* Toolbar */

.crm-calendar__header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 22px 24px;
    border-bottom: 1px solid var(--calendar-border);
}

.crm-calendar__navigation {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 18px;
    min-width: 0;
}

.crm-calendar__month {
    margin: 0;
    color: #111827;
    font-size: 23px;
    font-weight: 650;
    line-height: 1.3;
    letter-spacing: -0.035em;
}

.crm-calendar__arrows {
    display: flex;
    gap: 6px;
}

.crm-calendar__arrow {
    display: inline-flex;
    width: 36px;
    height: 36px;
    align-items: center;
    justify-content: center;
    padding: 8px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    color: #4b5563;
    cursor: pointer;
    transition: background 150ms ease, color 150ms ease;
}

.crm-calendar__arrow:hover {
    background: #f9fafb;
    color: #111827;
}

.crm-calendar__arrow:focus-visible {
    outline: 2px solid var(--calendar-indigo);
    outline-offset: 2px;
}

.crm-calendar__arrow svg {
    display: block;
    width: 18px;
    height: 18px;
}

.crm-calendar__legend {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px 18px;
}

.crm-calendar__legend-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #6b7280;
    font-size: 12px;
    line-height: 1.4;
    white-space: nowrap;
}

.crm-calendar__dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    flex: 0 0 9px;
    border-radius: 50%;
}

.crm-calendar__dot--progress {
    background: #3b82f6;
}

.crm-calendar__dot--pending {
    background: #f59e0b;
}

.crm-calendar__dot--completed {
    background: #10b981;
}

.crm-calendar__dot--cancelled {
    background: #9ca3af;
}

/* Loading and error */

.crm-calendar__message {
    display: flex;
    min-height: 280px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 14px;
    color: #6b7280;
    font-size: 14px;
}

.crm-calendar__spinner {
    width: 30px;
    height: 30px;
    border: 3px solid #e5e7eb;
    border-top-color: var(--calendar-indigo);
    border-radius: 50%;
    animation: crm-calendar-spin 700ms linear infinite;
}

@keyframes crm-calendar-spin {
    to {
        transform: rotate(360deg);
    }
}

.crm-calendar__error {
    margin: 24px;
    padding: 16px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 14px;
}

.crm-calendar__error button {
    margin-top: 10px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #991b1b;
    font-weight: 600;
    text-decoration: underline;
    cursor: pointer;
}

/* Calendar grid */

.crm-calendar__body {
    width: 100%;
    min-width: 0;
}

.crm-calendar__weekdays,
.crm-calendar__grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    width: 100%;
}

.crm-calendar__weekdays {
    border-bottom: 1px solid var(--calendar-border);
    background: #f9fafb;
}

.crm-calendar__weekday {
    min-width: 0;
    padding: 13px 4px;
    border-right: 1px solid var(--calendar-border);
    color: #6b7280;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.07em;
    line-height: 1.3;
    text-align: center;
    text-transform: uppercase;
}

.crm-calendar__weekday:last-child {
    border-right: 0;
}

.crm-calendar__grid {
    grid-auto-rows: minmax(140px, auto);
}

.crm-calendar__day {
    position: relative;
    min-width: 0;
    min-height: 140px;
    overflow: hidden;
    padding: 10px;
    border-right: 1px solid #edf0f3;
    border-bottom: 1px solid #edf0f3;
    background: #fff;
    transition: background 120ms ease;
}

.crm-calendar__day:nth-child(7n) {
    border-right: 0;
}

.crm-calendar__day--outside {
    background: #f9fafb;
}

.crm-calendar__day--today {
    background: #fafaff;
}

.crm-calendar__day-header {
    display: flex;
    min-width: 0;
    min-height: 28px;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    margin-bottom: 8px;
}

.crm-calendar__task-count {
    overflow: hidden;
    color: #9ca3af;
    font-size: 10px;
    line-height: 1.3;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-calendar__date {
    display: inline-flex;
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
    line-height: 1;
}

.crm-calendar__day--outside .crm-calendar__date {
    color: #9ca3af;
}

.crm-calendar__date--today {
    background: #4f46e5;
    color: #fff !important;
    box-shadow: 0 2px 4px rgb(79 70 229 / 20%);
}

/* Task cards */

.crm-calendar__events {
    display: flex;
    min-width: 0;
    flex-direction: column;
    align-items: stretch;
    gap: 5px;
}

.crm-calendar__event {
    display: block;
    width: 100%;
    min-width: 0;
    margin: 0;
    padding: 5px 7px;
    overflow: hidden;
    border: 0;
    border-left: 3px solid transparent;
    border-radius: 4px;
    background: #eef2ff;
    color: #3730a3;
    font-family: inherit;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.45;
    text-align: left;
    cursor: pointer;
    transition: filter 120ms ease, transform 120ms ease;
}

.crm-calendar__event:hover {
    filter: brightness(0.97);
}

.crm-calendar__event:focus-visible {
    outline: 2px solid var(--calendar-indigo);
    outline-offset: 1px;
}

.crm-calendar__event-title {
    display: block;
    width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-calendar__event--pending {
    border-left-color: #f59e0b;
    background: #fffbeb;
    color: #92400e;
}

.crm-calendar__event--progress {
    border-left-color: #3b82f6;
    background: #eff6ff;
    color: #1d4ed8;
}

.crm-calendar__event--completed {
    border-left-color: #10b981;
    background: #ecfdf5;
    color: #065f46;
}

.crm-calendar__event--cancelled {
    border-left-color: #9ca3af;
    background: #f3f4f6;
    color: #4b5563;
}

.crm-calendar__event--default {
    border-left-color: #818cf8;
    background: #eef2ff;
    color: #3730a3;
}

.crm-calendar__more {
    display: block;
    max-width: 100%;
    padding: 3px 5px;
    overflow: hidden;
    border: 0;
    background: transparent;
    color: #6366f1;
    font-family: inherit;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.5;
    text-align: left;
    text-overflow: ellipsis;
    white-space: nowrap;
    cursor: pointer;
}

.crm-calendar__more:hover {
    color: #4338ca;
    text-decoration: underline;
}

.crm-detail-label {
    color: #9ca3af;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.07em;
    text-transform: uppercase;
}

/* Responsive layout */

@media (min-width: 1024px) {
    .crm-calendar__grid {
        grid-auto-rows: minmax(150px, auto);
    }

    .crm-calendar__day {
        padding: 11px;
    }

    .crm-calendar__event {
        padding: 6px 8px;
        font-size: 12px;
    }
}

@media (max-width: 767px) {
    .crm-calendar {
        border-radius: 10px;
    }

    .crm-calendar__header {
        align-items: flex-start;
        padding: 16px;
    }

    .crm-calendar__navigation {
        width: 100%;
        justify-content: space-between;
        gap: 12px;
    }

    .crm-calendar__month {
        font-size: 20px;
    }

    .crm-calendar__legend {
        gap: 10px 14px;
    }

    .crm-calendar__weekday {
        padding: 11px 1px;
        font-size: 9px;
        letter-spacing: 0;
    }

    .crm-calendar__grid {
        grid-auto-rows: minmax(100px, auto);
    }

    .crm-calendar__day {
        min-height: 100px;
        padding: 4px;
    }

    .crm-calendar__day-header {
        min-height: 24px;
        margin-bottom: 5px;
    }

    .crm-calendar__date {
        width: 24px;
        height: 24px;
        flex-basis: 24px;
        font-size: 11px;
    }

    .crm-calendar__task-count {
        display: none;
    }

    .crm-calendar__events {
        gap: 3px;
    }

    .crm-calendar__event {
        padding: 4px 3px;
        border-left-width: 2px;
        border-radius: 3px;
        font-size: 9px;
        line-height: 1.35;
    }

    .crm-calendar__more {
        padding: 2px;
        font-size: 9px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .crm-calendar *,
    .crm-calendar *::before,
    .crm-calendar *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
    }
}
</style>
