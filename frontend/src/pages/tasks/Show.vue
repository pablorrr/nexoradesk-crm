<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div class="min-w-0">

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">

                            {{ task?.title || 'Task' }}

                        </h1>

                        <p class="mt-3 text-lg text-slate-500">

                            Task details and information.

                        </p>

                    </div>


                    <!-- Actions -->

                    <div class="flex items-center gap-3 shrink-0">

                        <!-- Edit -->

                        <router-link
                            v-if="task"
                            :to="`/tasks/${task.id}/edit`"
                            class="
                            inline-flex
                            items-center
                            gap-2
                            rounded-xl
                            bg-white
                            px-5
                            py-3
                            text-sm
                            font-semibold
                            text-slate-700
                            border
                            border-slate-200
                            shadow-sm
                            hover:bg-slate-50
                            hover:border-indigo-200
                            hover:text-indigo-600
                            hover:-translate-y-0.5
                            transition
                            duration-200
                            "
                        >

                            <span class="text-base">
                                ✎
                            </span>

                            Edit

                        </router-link>


                        <!-- Back -->

                        <router-link
                            to="/tasks"
                            class="
                            inline-flex
                            items-center
                            gap-2
                            rounded-xl
                            bg-indigo-600
                            px-5
                            py-3
                            text-sm
                            font-semibold
                            text-white
                            shadow-lg
                            shadow-indigo-200
                            hover:bg-indigo-700
                            hover:-translate-y-0.5
                            transition
                            duration-200
                            "
                        >

                            <span class="text-lg leading-none">
                                ←
                            </span>

                            Back to Tasks

                        </router-link>

                    </div>

                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="loading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">

                    Loading task...

                </div>

            </div>


            <!-- Error -->

            <div
                v-else-if="error"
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
                    px-5
                    py-3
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


            <!-- Task -->

            <div
                v-else-if="task"
                class="space-y-6 animate-fade-up"
            >

                <div class="crm-card p-8">

                    <!-- Task heading -->

                    <div class="flex items-center gap-5 mb-8">

                        <div
                            class="
                            h-16
                            w-16
                            rounded-2xl
                            bg-indigo-100
                            flex
                            items-center
                            justify-center
                            text-indigo-600
                            text-2xl
                            font-bold
                            "
                        >

                            ✓

                        </div>

                        <div class="min-w-0">

                            <h2 class="text-2xl font-bold text-slate-900">

                                {{ task.title }}

                            </h2>

                            <p class="text-slate-500 mt-1">

                                Task information

                            </p>

                        </div>

                    </div>


                    <!-- Information -->

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Status -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Status

                            </p>

                            <span
                                class="
                                inline-flex
                                rounded-full
                                bg-indigo-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-indigo-700
                                "
                            >

                                {{ statusLabel(task.status) }}

                            </span>

                        </div>


                        <!-- Priority -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Priority

                            </p>

                            <span
                                :class="priorityClasses(task.priority)"
                                class="
                                inline-flex
                                rounded-full
                                px-3
                                py-1
                                text-xs
                                font-medium
                                "
                            >

                                {{ priorityLabel(task.priority) }}

                            </span>

                        </div>


                        <!-- Due Date -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Due date

                            </p>

                            <p class="text-slate-900">

                                {{ formatDate(task.due_date) }}

                            </p>

                        </div>


                        <!-- Completed -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Completed

                            </p>

                            <p class="text-slate-900">

                                {{ formatDate(task.completed_at) }}

                            </p>

                        </div>


                        <!-- Company -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Company

                            </p>

                            <p class="text-slate-900">

                                {{ task.company?.name || '-' }}

                            </p>

                        </div>


                        <!-- Contact -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Contact

                            </p>

                            <p class="text-slate-900">

                                {{ task.contact?.name || '-' }}

                            </p>

                        </div>


                        <!-- Deal -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Deal

                            </p>

                            <p class="text-slate-900">

                                {{ task.deal?.name || '-' }}

                            </p>

                        </div>


                        <!-- Description -->

                        <div
                            v-if="task.description"
                            class="md:col-span-2"
                        >

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Description

                            </p>

                            <p class="text-slate-700 whitespace-pre-line leading-relaxed">

                                {{ task.description }}

                            </p>

                        </div>

                    </div>

                </div>


                <!-- Metadata -->

                <div class="crm-card p-8">

                    <h3 class="text-lg font-semibold text-slate-900 mb-6">

                        Task Metadata

                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Created

                            </p>

                            <p class="text-slate-900">

                                {{ formatDate(task.created_at) }}

                            </p>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Last updated

                            </p>

                            <p class="text-slate-900">

                                {{ formatDate(task.updated_at) }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Not found -->

            <div
                v-else
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-slate-500 mb-6">

                    Task not found.

                </div>

                <router-link
                    to="/tasks"
                    class="
                    inline-flex
                    items-center
                    gap-2
                    rounded-xl
                    bg-indigo-600
                    px-5
                    py-3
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

        </main>

    </div>

</template>


<script setup>

import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import { useTasksStore } from '../../stores/tasks';


const route = useRoute();

const tasksStore = useTasksStore();


const {
    task,
    loading,
    error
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

        console.error(
            'Failed to load task:',
            err
        );

    }

});

</script>
