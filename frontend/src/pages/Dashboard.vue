<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Dashboard
                        </h1>

                        <p class="mt-3 text-slate-500 text-lg">
                            Welcome back. Here is your CRM overview.
                        </p>

                    </div>

                    <div class="hidden md:block glass rounded-2xl px-5 py-3">

                        <p class="text-sm text-slate-500">
                            CRM Status
                        </p>

                        <p class="font-semibold text-indigo-600">
                            System Online
                        </p>

                    </div>

                </div>

            </div>


            <!-- KPI Cards -->

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Contacts -->

                <div class="crm-card p-6 group animate-fade-up">

                    <p class="text-sm font-medium text-slate-500">
                        Total Contacts
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.contacts }}
                    </p>

                </div>


                <!-- Companies -->

                <div class="crm-card p-6 group animate-fade-up">

                    <p class="text-sm text-slate-500">
                        Companies
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.companies }}
                    </p>

                </div>


                <!-- Deals -->

                <div class="crm-card p-6 group animate-fade-up">

                    <p class="text-sm text-slate-500">
                        Active Deals
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.deals }}
                    </p>

                </div>


                <!-- Tasks -->

                <div class="crm-card p-6 group animate-fade-up">

                    <p class="text-sm text-slate-500">
                        Tasks
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.tasks }}
                    </p>

                </div>

            </div>


            <!-- Premium Banner -->

            <div
                class="
                mt-10
                rounded-3xl
                p-8
                bg-gradient-to-r
                from-indigo-600
                to-purple-600
                text-white
                shadow-xl
                animate-fade-up
                "
            >

                <h2 class="text-2xl font-bold">
                    Upgrade to Premium CRM
                </h2>

                <p class="mt-3 text-indigo-100 max-w-xl">
                    Unlock employee chat, advanced analytics,
                    automation and collaboration tools.
                </p>

            </div>


            <!-- Recent Activity -->

            <section class="mt-10 animate-fade-up">

                <div class="mb-5">

                    <h2 class="text-2xl font-bold text-slate-900">
                        Recent Activity
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Latest activity across your CRM.
                    </p>

                </div>

                <div class="crm-card p-6">

                    <ActivityTimeline />

                </div>

            </section>


        </main>

    </div>

</template>


<script setup>

import { ref, onMounted } from 'vue';

import Navigation from '../components/Navigation.vue';

import ActivityTimeline from '../components/ActivityTimeline.vue';

import { useContactsStore } from '../stores/contacts';
import { useCompaniesStore } from '../stores/companies';
import { useDealsStore } from '../stores/deals';
import { useTasksStore } from '../stores/tasks';


const contactsStore = useContactsStore();

const companiesStore = useCompaniesStore();

const dealsStore = useDealsStore();

const tasksStore = useTasksStore();


const stats = ref({

    contacts: 0,

    companies: 0,

    deals: 0,

    tasks: 0,

});


onMounted(async () => {

    try {

        await companiesStore.fetchCompanies();

        stats.value.companies =
            companiesStore.companies.length;

    } catch (error) {

        console.error(
            'Companies loading error:',
            error
        );

    }


    try {

        await contactsStore.fetchContacts();

        stats.value.contacts =
            contactsStore.contacts.length;

    } catch (error) {

        console.error(
            'Contacts loading error:',
            error
        );

    }


    try {

        await dealsStore.fetchDeals();

        stats.value.deals =
            dealsStore.deals.length;

    } catch (error) {

        console.error(
            'Deals loading error:',
            error
        );

    }


    try {

        await tasksStore.fetchTasks();

        stats.value.tasks =
            tasksStore.tasks.length;

    } catch (error) {

        console.error(
            'Tasks loading error:',
            error
        );

    }

});

</script>
