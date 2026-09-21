<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Edit Task
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Update task information in your CRM.
                        </p>

                    </div>

                    <router-link
                        :to="`/tasks/${route.params.id}`"
                        class="
                        shrink-0
                        rounded-xl
                        bg-white
                        px-5 py-3
                        text-sm
                        font-medium
                        text-slate-700
                        border
                        border-slate-200
                        shadow-sm
                        hover:bg-slate-100
                        transition
                        "
                    >
                        Cancel
                    </router-link>

                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="initialLoading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">
                    Loading task...
                </div>

            </div>


            <!-- Error -->

            <div
                v-else-if="loadError"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-red-500 font-medium mb-4">
                    Unable to load task.
                </div>

                <p class="text-sm text-slate-500 mb-6">
                    The task could not be found or an error occurred while loading it.
                </p>

                <router-link
                    to="/tasks"
                    class="
                    inline-flex
                    items-center
                    gap-2
                    rounded-xl
                    bg-indigo-600
                    px-5 py-3
                    text-white
                    font-semibold
                    shadow-lg
                    shadow-indigo-200
                    hover:bg-indigo-700
                    transition
                    "
                >

                    <span>
                        ←
                    </span>

                    Back to Tasks

                </router-link>

            </div>


            <!-- Form -->

            <form
                v-else-if="task"
                @submit.prevent="handleSubmit"
                class="space-y-8 animate-fade-up"
            >

                <!-- Task Information -->

                <div
                    class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-200
                    shadow-sm
                    p-8
                    hover:shadow-lg
                    transition
                    "
                >

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                        <!-- Info -->

                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">
                                Task Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Update task details and scheduling information.
                            </p>

                        </div>


                        <!-- Fields -->

                        <div class="lg:col-span-2 space-y-6">

                            <!-- Title -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Task title
                                </label>

                                <input
                                    v-model="form.title"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />

                                <p
                                    v-if="validationErrors.title"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.title[0] }}
                                </p>

                            </div>


                            <!-- Status / Priority -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- Status -->

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Status
                                    </label>

                                    <select
                                        v-model="form.status"
                                        required
                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
                                    >

                                        <option value="pending">
                                            Pending
                                        </option>

                                        <option value="in_progress">
                                            In Progress
                                        </option>

                                        <option value="completed">
                                            Completed
                                        </option>

                                        <option value="cancelled">
                                            Cancelled
                                        </option>

                                    </select>

                                    <p
                                        v-if="validationErrors.status"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.status[0] }}
                                    </p>

                                </div>


                                <!-- Priority -->

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Priority
                                    </label>

                                    <select
                                        v-model="form.priority"
                                        required
                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
                                    >

                                        <option value="low">
                                            Low
                                        </option>

                                        <option value="medium">
                                            Medium
                                        </option>

                                        <option value="high">
                                            High
                                        </option>

                                    </select>

                                    <p
                                        v-if="validationErrors.priority"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.priority[0] }}
                                    </p>

                                </div>

                            </div>


                            <!-- Due Date -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Due date
                                </label>

                                <input
                                    v-model="form.due_date"
                                    type="datetime-local"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />

                                <p
                                    v-if="validationErrors.due_date"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.due_date[0] }}
                                </p>

                            </div>


                            <!-- Company / Contact / Deal -->

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                                <!-- Company -->

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Company ID
                                    </label>

                                    <input
                                        v-model="form.company_id"
                                        type="number"
                                        min="1"
                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
                                    />

                                    <p
                                        v-if="validationErrors.company_id"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.company_id[0] }}
                                    </p>

                                </div>


                                <!-- Contact -->

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Contact ID
                                    </label>

                                    <input
                                        v-model="form.contact_id"
                                        type="number"
                                        min="1"
                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
                                    />

                                    <p
                                        v-if="validationErrors.contact_id"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.contact_id[0] }}
                                    </p>

                                </div>


                                <!-- Deal -->

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Deal ID
                                    </label>

                                    <input
                                        v-model="form.deal_id"
                                        type="number"
                                        min="1"
                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
                                    />

                                    <p
                                        v-if="validationErrors.deal_id"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.deal_id[0] }}
                                    </p>

                                </div>

                            </div>


                            <!-- Description -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Description
                                </label>

                                <textarea
                                    v-model="form.description"
                                    rows="5"
                                    maxlength="65535"
                                    placeholder="Describe the task..."
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                ></textarea>

                                <p
                                    v-if="validationErrors.description"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.description[0] }}
                                </p>

                            </div>


                            <!-- General error -->

                            <div
                                v-if="submitError"
                                class="
                                rounded-xl
                                bg-red-50
                                border
                                border-red-200
                                px-4 py-3
                                text-sm
                                text-red-600
                                "
                            >

                                {{ submitError }}

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Save -->

                <div class="flex justify-end gap-3">

                    <router-link
                        :to="`/tasks/${route.params.id}`"
                        class="
                        rounded-xl
                        bg-white
                        px-6 py-3
                        text-slate-700
                        font-medium
                        border
                        border-slate-200
                        shadow-sm
                        hover:bg-slate-100
                        transition
                        "
                    >
                        Cancel
                    </router-link>


                    <button
                        type="submit"
                        :disabled="saving"
                        class="
                        rounded-xl
                        bg-indigo-600
                        px-6 py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        disabled:opacity-50
                        disabled:cursor-not-allowed
                        "
                    >

                        {{ saving ? 'Saving...' : 'Save Changes' }}

                    </button>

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
