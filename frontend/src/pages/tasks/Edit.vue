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
                            Edit Task
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Update task information and keep your CRM records up to date.
                        </p>
                    </div>

                    <router-link
                        :to="`/tasks/${route.params.id}`"
                        class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:self-auto"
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

                        Back to Task
                    </router-link>
                </div>
            </header>

            <!-- Loading -->
            <section
                v-if="initialLoading"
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

            <!-- Load Error -->
            <section
                v-else-if="loadError"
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

            <!-- Edit Form -->
            <form
                v-else-if="task"
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >
                <!-- Task Information -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <!-- Section Header -->
                    <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-5 sm:px-8">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                            <svg
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9 2 2 4-4"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Task Information
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Update the task details and scheduling information.
                            </p>
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">

                        <!-- Basic Details -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Basic Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Update the task title, status and priority.
                                </p>
                            </div>

                            <div class="space-y-6">

                                <!-- Title -->
                                <div>
                                    <label
                                        for="task-title"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Task Title <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="task-title"
                                        v-model="form.title"
                                        type="text"
                                        required
                                        maxlength="255"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.title
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.title)"
                                        aria-describedby="task-title-error"
                                    />

                                    <p
                                        v-if="validationErrors.title"
                                        id="task-title-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.title[0] }}
                                    </p>
                                </div>

                                <!-- Status / Priority -->
                                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                    <!-- Status -->
                                    <div>
                                        <label
                                            for="task-status"
                                            class="mb-2 block text-sm font-medium text-slate-700"
                                        >
                                            Status
                                        </label>

                                        <select
                                            id="task-status"
                                            v-model="form.status"
                                            required
                                            :class="[
                                                'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                                validationErrors.status
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.status)"
                                            aria-describedby="task-status-error"
                                        >
                                            <option value="pending">Pending</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="completed">Completed</option>
                                            <option value="cancelled">Cancelled</option>
                                        </select>

                                        <p
                                            v-if="validationErrors.status"
                                            id="task-status-error"
                                            class="mt-2 text-sm font-medium text-red-600"
                                            role="alert"
                                        >
                                            {{ validationErrors.status[0] }}
                                        </p>
                                    </div>

                                    <!-- Priority -->
                                    <div>
                                        <label
                                            for="task-priority"
                                            class="mb-2 block text-sm font-medium text-slate-700"
                                        >
                                            Priority
                                        </label>

                                        <select
                                            id="task-priority"
                                            v-model="form.priority"
                                            required
                                            :class="[
                                                'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                                validationErrors.priority
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.priority)"
                                            aria-describedby="task-priority-error"
                                        >
                                            <option value="low">Low</option>
                                            <option value="medium">Medium</option>
                                            <option value="high">High</option>
                                        </select>

                                        <p
                                            v-if="validationErrors.priority"
                                            id="task-priority-error"
                                            class="mt-2 text-sm font-medium text-red-600"
                                            role="alert"
                                        >
                                            {{ validationErrors.priority[0] }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Due Date -->
                                <div>
                                    <label
                                        for="task-due-date"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Due Date
                                    </label>

                                    <input
                                        id="task-due-date"
                                        v-model="form.due_date"
                                        type="datetime-local"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                            validationErrors.due_date
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.due_date)"
                                        aria-describedby="task-due-date-error"
                                    />

                                    <p
                                        v-if="validationErrors.due_date"
                                        id="task-due-date-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.due_date[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Related Records -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Related Records
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Manage the company, contact and deal associated with this task.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                                <!-- Company -->
                                <div>
                                    <label
                                        for="task-company"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Company ID
                                    </label>

                                    <input
                                        id="task-company"
                                        v-model="form.company_id"
                                        type="number"
                                        min="1"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                            validationErrors.company_id
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.company_id)"
                                        aria-describedby="task-company-error"
                                    />

                                    <p
                                        v-if="validationErrors.company_id"
                                        id="task-company-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.company_id[0] }}
                                    </p>
                                </div>

                                <!-- Contact -->
                                <div>
                                    <label
                                        for="task-contact"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Contact ID
                                    </label>

                                    <input
                                        id="task-contact"
                                        v-model="form.contact_id"
                                        type="number"
                                        min="1"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                            validationErrors.contact_id
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.contact_id)"
                                        aria-describedby="task-contact-error"
                                    />

                                    <p
                                        v-if="validationErrors.contact_id"
                                        id="task-contact-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.contact_id[0] }}
                                    </p>
                                </div>

                                <!-- Deal -->
                                <div>
                                    <label
                                        for="task-deal"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Deal ID
                                    </label>

                                    <input
                                        id="task-deal"
                                        v-model="form.deal_id"
                                        type="number"
                                        min="1"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                            validationErrors.deal_id
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.deal_id)"
                                        aria-describedby="task-deal-error"
                                    />

                                    <p
                                        v-if="validationErrors.deal_id"
                                        id="task-deal-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.deal_id[0] }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Description -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Description
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Add notes or additional information about this task.
                                </p>
                            </div>

                            <textarea
                                id="task-description"
                                v-model="form.description"
                                rows="5"
                                maxlength="65535"
                                placeholder="Describe the task..."
                                :class="[
                                    'w-full resize-y rounded-xl border bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                    validationErrors.description
                                        ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                        : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                ]"
                                :aria-invalid="Boolean(validationErrors.description)"
                                aria-describedby="task-description-error"
                            ></textarea>

                            <p
                                v-if="validationErrors.description"
                                id="task-description-error"
                                class="mt-2 text-sm font-medium text-red-600"
                                role="alert"
                            >
                                {{ validationErrors.description[0] }}
                            </p>

                            <p v-else class="mt-2 text-right text-xs text-slate-400">
                                Optional
                            </p>
                        </div>

                        <!-- General Error -->
                        <div
                            v-if="submitError"
                            class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700"
                            role="alert"
                        >
                            <svg
                                class="mt-0.5 h-5 w-5 shrink-0"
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
                                    d="M12 8v4m0 4h.01"
                                />
                            </svg>

                            <p>{{ submitError }}</p>
                        </div>
                    </div>
                </section>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-5 text-slate-500">
                        Changes will be saved to this task record.
                    </p>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <router-link
                            :to="`/tasks/${route.params.id}`"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Cancel
                        </router-link>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                        >
                            <svg
                                v-if="saving"
                                class="h-4 w-4 animate-spin"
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

                            <svg
                                v-else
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
                                    d="M5 12h14m-7-7 7 7-7 7"
                                />
                            </svg>

                            {{ saving ? 'Saving Changes...' : 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup>

import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import { useTasksStore } from '../../stores/tasks';


const route = useRoute();
const router = useRouter();

const tasksStore = useTasksStore();


const {
    task,
} = storeToRefs(tasksStore);


const initialLoading = ref(true);
const saving = ref(false);
const loadError = ref(false);
const submitError = ref('');
const validationErrors = ref({});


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


/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function formatDateTimeLocal(date) {

    if (!date) {
        return '';
    }

    const value = new Date(date);

    if (Number.isNaN(value.getTime())) {
        return '';
    }

    const year = value.getFullYear();

    const month = String(
        value.getMonth() + 1
    ).padStart(2, '0');

    const day = String(
        value.getDate()
    ).padStart(2, '0');

    const hours = String(
        value.getHours()
    ).padStart(2, '0');

    const minutes = String(
        value.getMinutes()
    ).padStart(2, '0');

    return `${year}-${month}-${day}T${hours}:${minutes}`;
}


/*
|--------------------------------------------------------------------------
| Load Task
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    try {

        await tasksStore.fetchTask(
            route.params.id
        );


        if (!task.value) {

            loadError.value = true;

            return;

        }


        form.value = {

            title: task.value.title || '',

            description: task.value.description || '',

            status: task.value.status || 'pending',

            priority: task.value.priority || 'medium',

            due_date: formatDateTimeLocal(
                task.value.due_date
            ),

            company_id: task.value.company_id || '',

            contact_id: task.value.contact_id || '',

            deal_id: task.value.deal_id || '',

        };

    } catch (error) {

        console.error(
            'Failed to load task:',
            error.response?.data || error
        );

        loadError.value = true;

    } finally {

        initialLoading.value = false;

    }

});


/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

async function handleSubmit() {

    saving.value = true;

    submitError.value = '';

    validationErrors.value = {};


    const data = {

        title: form.value.title.trim(),

        description: form.value.description.trim(),

        status: form.value.status,

        priority: form.value.priority,

        due_date: form.value.due_date || null,

        company_id: form.value.company_id
            ? Number(form.value.company_id)
            : null,

        contact_id: form.value.contact_id
            ? Number(form.value.contact_id)
            : null,

        deal_id: form.value.deal_id
            ? Number(form.value.deal_id)
            : null,

    };


    try {

        const updatedTask =
            await tasksStore.updateTask(
                route.params.id,
                data
            );


        /*
         * Aktualizujemy aktualnie otwarty task
         * w store, żeby Show od razu otrzymał nowe dane.
         */

        tasksStore.task = updatedTask;


        await router.push(
            `/tasks/${route.params.id}`
        );

    } catch (error) {

        console.error(
            'Error updating task:',
            error.response?.data || error
        );


        if (error.response?.status === 422) {

            validationErrors.value =
                error.response.data.errors || {};


            submitError.value =
                error.response.data.message ||
                'Please correct the highlighted fields.';

        } else {

            submitError.value =
                error.response?.data?.message ||
                'Unable to update task. Please try again.';

        }

    } finally {

        saving.value = false;

    }

}

</script>
