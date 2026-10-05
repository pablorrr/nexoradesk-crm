<template>
    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Create Task
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Add a new task to your CRM.
                        </p>

                    </div>

                    <router-link
                        to="/tasks"
                        class="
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

            <!-- Form -->

            <form
                @submit.prevent="handleSubmit"
                class="space-y-8"
            >

                <div
                    class="
                        bg-white
                        rounded-2xl
                        border
                        border-slate-200
                        shadow-sm
                        p-8
                        transition
                        hover:shadow-lg
                    "
                >

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                        <!-- Description -->

                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">
                                Task Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Basic information about this task.
                            </p>

                        </div>

                        <!-- Inputs -->

                        <div class="lg:col-span-2 space-y-6">

                            <!-- Title -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Task Title
                                </label>

                                <input
                                    v-model="form.title"
                                    type="text"
                                    required
                                    maxlength="255"
                                    placeholder="e.g. Call client"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                        transition
                                    "
                                />

                            </div>

                            <!-- Status / Priority -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- Status -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Status
                                    </label>

                                    <select
                                        v-model="form.status"
                                        required
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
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

                                </div>

                                <!-- Priority -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Priority
                                    </label>

                                    <select
                                        v-model="form.priority"
                                        required
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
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

                                </div>

                            </div>

                            <!-- Due Date -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Due Date
                                </label>

                                <input
                                    v-model="form.due_date"
                                    type="datetime-local"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                    "
                                />

                            </div>

                            <!-- Company / Contact / Deal -->

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                                <!-- Company -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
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
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>

                                <!-- Contact -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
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
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>

                                <!-- Deal -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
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
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>

                            </div>

                            <!-- Description -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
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
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                        transition
                                    "
                                ></textarea>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Save Button -->

                <div class="flex justify-end">

                    <button
                        type="submit"
                        :disabled="loading"
                        class="
                            rounded-xl
                            bg-indigo-600
                            px-6
                            py-3
                            text-white
                            font-medium
                            shadow-lg
                            shadow-indigo-200
                            hover:bg-indigo-700
                            hover:-translate-y-0.5
                            transition
                            disabled:opacity-50
                        "
                    >
                        {{ loading ? 'Saving...' : 'Save Task' }}
                    </button>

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
