<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-[1600px] px-4 py-8 sm:px-6 lg:px-8">
            <!-- Page header -->
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                            Workspace
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                        Calendar
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage your tasks, schedule and deadlines.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="button"
                        @click="goToToday"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-100"
                    >
                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <rect
                                x="3.5"
                                y="5"
                                width="17"
                                height="15"
                                rx="2"
                                stroke="currentColor"
                                stroke-width="1.7"
                            />
                            <path
                                d="M7.5 3.5V7M16.5 3.5V7M3.5 9.5H20.5"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>
                        Today
                    </button>

                    <button
                        type="button"
                        @click="goToTasks"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-slate-200"
                    >
                        View tasks

                        <svg
                            class="h-4 w-4"
                            viewBox="0 0 20 20"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="M4.5 10H15.5M10.5 5L15.5 10L10.5 15"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Calendar -->
            <section class="crm-calendar">
                <!-- Calendar toolbar -->
                <header class="crm-calendar__header">
                    <div class="crm-calendar__toolbar">
                        <div class="crm-calendar__month-group">
                            <div class="crm-calendar__month-icon">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="3.5"
                                        y="5"
                                        width="17"
                                        height="15"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />
                                    <path
                                        d="M7.5 3.5V7M16.5 3.5V7M3.5 9.5H20.5"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="crm-calendar__month">
                                    {{ monthLabel }}
                                </h2>

                                <p class="crm-calendar__subtitle">
                                    Monthly overview
                                </p>
                            </div>
                        </div>

                        <div class="crm-calendar__arrows">
                            <button
                                type="button"
                                class="crm-calendar__arrow"
                                aria-label="Previous month"
                                title="Previous month"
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
                                title="Next month"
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

                    <p class="font-medium text-slate-600">
                        Loading calendar...
                    </p>

                    <p class="text-xs text-slate-400">
                        Fetching your scheduled tasks
                    </p>
                </div>

                <!-- Error -->
                <div
                    v-else-if="error"
                    class="crm-calendar__error"
                >
                    <div class="crm-calendar__error-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="M12 8V12M12 16H12.01M10.3 4.9L2.8 18A1.8 1.8 0 004.4 20.7H19.6A1.8 1.8 0 0021.2 18L13.7 4.9A1.9 1.9 0 0010.3 4.9Z"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-red-800">
                            Unable to load calendar
                        </p>

                        <p class="mt-1 text-sm text-red-700">
                            {{ error }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="loadTasks"
                        class="rounded-lg border border-red-200 bg-white px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50"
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
                                    :title="`${day.tasks.length} ${day.tasks.length === 1 ? 'task' : 'tasks'}`"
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

                <!-- Calendar footer -->
                <footer
                    v-if="!loading && !error"
                    class="crm-calendar__footer"
                >
                    <div class="flex items-center gap-2">
                        <span class="crm-calendar__footer-dot"></span>

                        <span>
                            {{ monthTaskCount }}
                            {{ monthTaskCount === 1 ? 'task' : 'tasks' }}
                            this month
                        </span>
                    </div>

                    <span class="text-slate-400">
                        Click a task to view details
                    </span>
                </footer>
            </section>

            <!-- Selected task details -->
            <section
                v-if="selectedTask"
                class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
            >
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="crm-details-icon">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="M8 6H20M8 12H20M8 18H20M4 6H4.01M4 12H4.01M4 18H4.01"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">
                                Task details
                            </p>

                            <h2 class="mt-1 break-words text-xl font-bold tracking-tight text-slate-900">
                                {{ selectedTask.title }}
                            </h2>
                        </div>
                    </div>

                    <button
                        type="button"
                        aria-label="Close task details"
                        class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        @click="selectedTask = null"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 20 20"
                            fill="none"
                            aria-hidden="true"
                        >
                            <path
                                d="M5 5L15 15M15 5L5 15"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-x-8 gap-y-6 px-5 py-6 sm:grid-cols-2 sm:px-6 lg:grid-cols-3">
                    <div>
                        <p class="crm-detail-label">Status</p>

                        <span
                            class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold"
                            :class="taskBadgeClasses(selectedTask.status)"
                        >
                            {{ formatStatus(selectedTask.status) }}
                        </span>
                    </div>

                    <div>
                        <p class="crm-detail-label">Due date</p>

                        <p class="mt-2 text-sm font-medium text-slate-800">
                            {{ formatDate(selectedTask.due_date) }}
                        </p>
                    </div>

                    <div v-if="selectedTask.priority">
                        <p class="crm-detail-label">Priority</p>

                        <p class="mt-2 text-sm font-medium capitalize text-slate-800">
                            {{ selectedTask.priority }}
                        </p>
                    </div>

                    <div v-if="selectedTask.company?.name">
                        <p class="crm-detail-label">Company</p>

                        <p class="mt-2 text-sm font-medium text-slate-800">
                            {{ selectedTask.company.name }}
                        </p>
                    </div>

                    <div v-if="selectedTask.contact">
                        <p class="crm-detail-label">Contact</p>

                        <p class="mt-2 text-sm font-medium text-slate-800">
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

                        <p class="mt-2 text-sm font-medium text-slate-800">
                            {{ selectedTask.deal.name }}
                        </p>
                    </div>

                    <div
                        v-if="selectedTask.description"
                        class="sm:col-span-2 lg:col-span-3"
                    >
                        <p class="crm-detail-label">Description</p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">
                            {{ selectedTask.description }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:px-6">
                    <button
                        type="button"
                        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50"
                        @click="goToTask(selectedTask.id)"
                    >
                        View task
                    </button>

                    <button
                        type="button"
                        class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
                        @click="editTask(selectedTask.id)"
                    >
                        Edit task
                    </button>
                </div>
            </section>

            <!-- Tasks for selected day -->
            <div
                v-if="selectedDay"
                class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/40 p-4 backdrop-blur-sm"
                @click.self="selectedDay = null"
            >
                <section class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-2xl">
                    <header class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">
                                Daily schedule
                            </p>

                            <h2 class="mt-1 text-lg font-bold tracking-tight text-slate-900">
                                {{ formatDate(selectedDay.date) }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            aria-label="Close"
                            class="rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                            @click="selectedDay = null"
                        >
                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 20 20"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="M5 5L15 15M15 5L5 15"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </button>
                    </header>

                    <div class="max-h-96 space-y-2 overflow-y-auto p-5">
                        <button
                            v-for="task in selectedDay.tasks"
                            :key="task.id"
                            type="button"
                            class="crm-calendar__modal-task"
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

const monthTaskCount = computed(() => {
    const year = displayedMonth.value.getFullYear();
    const month = displayedMonth.value.getMonth();

    return tasks.value.filter((task) => {
        if (!task.due_date) {
            return false;
        }

        const date = new Date(task.due_date);

        return (
            !Number.isNaN(date.getTime())
            && date.getFullYear() === year
            && date.getMonth() === month
        );
    }).length;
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
        pending: 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
        in_progress: 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200',
        completed: 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
        cancelled: 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
    };

    return classes[status] || 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-200';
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
    --calendar-border: #e8edf4;
    --calendar-muted: #64748b;
    --calendar-text: #0f172a;
    --calendar-indigo: #4f46e5;

    width: 100%;
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--calendar-border);
    border-radius: 18px;
    background: #fff;
    box-shadow:
        0 1px 2px rgb(15 23 42 / 3%),
        0 8px 24px rgb(15 23 42 / 3%);
    color: var(--calendar-text);
}

/* Toolbar */

.crm-calendar__header {
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--calendar-border);
    background: linear-gradient(to bottom, #fff, #fcfdff);
}

.crm-calendar__toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.crm-calendar__month-group {
    display: flex;
    min-width: 0;
    align-items: center;
    gap: 14px;
}

.crm-calendar__month-icon {
    display: flex;
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    align-items: center;
    justify-content: center;
    border: 1px solid #e0e7ff;
    border-radius: 13px;
    background: #eef2ff;
    color: #4f46e5;
}

.crm-calendar__month-icon svg {
    width: 22px;
    height: 22px;
}

.crm-calendar__month {
    margin: 0;
    color: #0f172a;
    font-size: 22px;
    font-weight: 750;
    line-height: 1.3;
    letter-spacing: -0.045em;
}

.crm-calendar__subtitle {
    margin: 4px 0 0;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
}

.crm-calendar__arrows {
    display: flex;
    gap: 7px;
}

.crm-calendar__arrow {
    display: inline-flex;
    width: 38px;
    height: 38px;
    align-items: center;
    justify-content: center;
    padding: 8px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    color: #475569;
    cursor: pointer;
    box-shadow: 0 1px 2px rgb(15 23 42 / 3%);
    transition:
        background 150ms ease,
        color 150ms ease,
        border-color 150ms ease;
}

.crm-calendar__arrow:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
    color: #0f172a;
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
    gap: 12px 20px;
    margin-top: 22px;
}

.crm-calendar__legend-item {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 12px;
    font-weight: 500;
    line-height: 1.4;
    white-space: nowrap;
}

.crm-calendar__dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    flex: 0 0 8px;
    border-radius: 50%;
}

.crm-calendar__dot--progress {
    background: #3b82f6;
    box-shadow: 0 0 0 3px #eff6ff;
}

.crm-calendar__dot--pending {
    background: #f59e0b;
    box-shadow: 0 0 0 3px #fffbeb;
}

.crm-calendar__dot--completed {
    background: #10b981;
    box-shadow: 0 0 0 3px #ecfdf5;
}

.crm-calendar__dot--cancelled {
    background: #94a3b8;
    box-shadow: 0 0 0 3px #f1f5f9;
}

/* Loading */

.crm-calendar__message {
    display: flex;
    min-height: 320px;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    color: #64748b;
    font-size: 14px;
}

.crm-calendar__spinner {
    width: 32px;
    height: 32px;
    border: 3px solid #e2e8f0;
    border-top-color: var(--calendar-indigo);
    border-radius: 50%;
    animation: crm-calendar-spin 700ms linear infinite;
}

@keyframes crm-calendar-spin {
    to {
        transform: rotate(360deg);
    }
}

/* Error */

.crm-calendar__error {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin: 24px;
    padding: 18px;
    border: 1px solid #fecaca;
    border-radius: 14px;
    background: #fff7f7;
    color: #b91c1c;
    font-size: 14px;
}

.crm-calendar__error-icon {
    display: flex;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    border: 1px solid #fee2e2;
    border-radius: 10px;
    background: #fff;
}

.crm-calendar__error-icon svg {
    width: 20px;
    height: 20px;
}

.crm-calendar__error button {
    flex: 0 0 auto;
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
    background: #f8fafc;
}

.crm-calendar__weekday {
    min-width: 0;
    padding: 14px 4px;
    border-right: 1px solid var(--calendar-border);
    color: #94a3b8;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 0.1em;
    line-height: 1.3;
    text-align: center;
    text-transform: uppercase;
}

.crm-calendar__weekday:last-child {
    border-right: 0;
}

.crm-calendar__grid {
    grid-auto-rows: minmax(145px, auto);
}

.crm-calendar__day {
    position: relative;
    min-width: 0;
    min-height: 145px;
    overflow: hidden;
    padding: 10px;
    border-right: 1px solid #edf1f6;
    border-bottom: 1px solid #edf1f6;
    background: #fff;
    transition: background 120ms ease;
}

.crm-calendar__day:nth-child(7n) {
    border-right: 0;
}

.crm-calendar__day--outside {
    background: #fafbfd;
}

.crm-calendar__day--today {
    background: #f8f9ff;
}

.crm-calendar__day-header {
    display: flex;
    min-width: 0;
    min-height: 30px;
    align-items: center;
    justify-content: space-between;
    gap: 4px;
    margin-bottom: 9px;
}

.crm-calendar__task-count {
    overflow: hidden;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.3;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-calendar__date {
    display: inline-flex;
    width: 29px;
    height: 29px;
    flex: 0 0 29px;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    color: #475569;
    font-size: 12px;
    font-weight: 650;
    line-height: 1;
}

.crm-calendar__day--outside .crm-calendar__date {
    color: #b8c1cf;
}

.crm-calendar__date--today {
    border-radius: 9px;
    background: #4f46e5;
    color: #fff !important;
    box-shadow: 0 3px 7px rgb(79 70 229 / 22%);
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
    padding: 6px 7px;
    overflow: hidden;
    border: 1px solid transparent;
    border-left-width: 3px;
    border-radius: 6px;
    background: #eef2ff;
    color: #3730a3;
    font-family: inherit;
    font-size: 11px;
    font-weight: 550;
    line-height: 1.45;
    text-align: left;
    cursor: pointer;
    transition:
        filter 120ms ease,
        transform 120ms ease,
        box-shadow 120ms ease;
}

.crm-calendar__event:hover {
    filter: brightness(0.98);
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgb(15 23 42 / 5%);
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
    border-color: #fde68a;
    border-left-color: #f59e0b;
    background: #fffbeb;
    color: #92400e;
}

.crm-calendar__event--progress {
    border-color: #bfdbfe;
    border-left-color: #3b82f6;
    background: #eff6ff;
    color: #1d4ed8;
}

.crm-calendar__event--completed {
    border-color: #a7f3d0;
    border-left-color: #10b981;
    background: #ecfdf5;
    color: #065f46;
}

.crm-calendar__event--cancelled {
    border-color: #e2e8f0;
    border-left-color: #94a3b8;
    background: #f8fafc;
    color: #475569;
}

.crm-calendar__event--default {
    border-color: #c7d2fe;
    border-left-color: #818cf8;
    background: #eef2ff;
    color: #3730a3;
}

.crm-calendar__more {
    display: block;
    max-width: 100%;
    padding: 4px 5px;
    overflow: hidden;
    border: 0;
    border-radius: 5px;
    background: transparent;
    color: #6366f1;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
    text-align: left;
    text-overflow: ellipsis;
    white-space: nowrap;
    cursor: pointer;
    transition: background 120ms ease;
}

.crm-calendar__more:hover {
    background: #eef2ff;
    color: #4338ca;
}

/* Footer */

.crm-calendar__footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 24px;
    border-top: 1px solid var(--calendar-border);
    background: #fcfdff;
    color: #64748b;
    font-size: 11px;
    font-weight: 500;
}

.crm-calendar__footer-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
    background: #6366f1;
}

/* Task details */

.crm-details-icon {
    display: flex;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    align-items: center;
    justify-content: center;
    border: 1px solid #e0e7ff;
    border-radius: 12px;
    background: #eef2ff;
    color: #4f46e5;
}

.crm-details-icon svg {
    width: 21px;
    height: 21px;
}

.crm-detail-label {
    color: #94a3b8;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

/* Daily tasks modal */

.crm-calendar__modal-task {
    display: block;
    width: 100%;
    padding: 13px 14px;
    border: 1px solid transparent;
    border-left-width: 3px;
    border-radius: 10px;
    text-align: left;
    cursor: pointer;
    transition:
        filter 120ms ease,
        transform 120ms ease;
}

.crm-calendar__modal-task:hover {
    filter: brightness(0.98);
    transform: translateY(-1px);
}

/* Responsive layout */

@media (min-width: 1024px) {
    .crm-calendar__grid {
        grid-auto-rows: minmax(155px, auto);
    }

    .crm-calendar__day {
        padding: 11px;
    }

    .crm-calendar__event {
        padding: 6px 8px;
        font-size: 11px;
    }
}

@media (max-width: 767px) {
    .crm-calendar {
        border-radius: 14px;
    }

    .crm-calendar__header {
        padding: 16px;
    }

    .crm-calendar__toolbar {
        gap: 14px;
    }

    .crm-calendar__month-group {
        gap: 10px;
    }

    .crm-calendar__month-icon {
        width: 40px;
        height: 40px;
        flex-basis: 40px;
        border-radius: 11px;
    }

    .crm-calendar__month {
        font-size: 19px;
    }

    .crm-calendar__legend {
        gap: 12px 15px;
        margin-top: 18px;
    }

    .crm-calendar__legend-item {
        gap: 7px;
        font-size: 11px;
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
        min-height: 25px;
        margin-bottom: 5px;
    }

    .crm-calendar__date {
        width: 24px;
        height: 24px;
        flex-basis: 24px;
        border-radius: 7px;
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
        border-radius: 4px;
        font-size: 9px;
        line-height: 1.35;
    }

    .crm-calendar__more {
        padding: 3px 2px;
        font-size: 9px;
    }

    .crm-calendar__footer {
        padding: 12px 15px;
    }

    .crm-calendar__error {
        flex-wrap: wrap;
        margin: 16px;
        padding: 14px;
    }

    .crm-calendar__error button {
        margin-left: 52px;
    }
}

@media (max-width: 380px) {
    .crm-calendar__month {
        font-size: 17px;
    }

    .crm-calendar__month-icon {
        width: 35px;
        height: 35px;
        flex-basis: 35px;
    }

    .crm-calendar__legend {
        gap: 10px 12px;
    }

    .crm-calendar__legend-item {
        font-size: 10px;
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
