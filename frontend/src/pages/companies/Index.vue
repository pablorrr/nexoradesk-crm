<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Companies
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Manage all companies connected with your CRM.
                        </p>

                    </div>

                    <router-link
                        to="/companies/create"
                        class="
                        hidden md:flex
                        items-center gap-2
                        rounded-xl
                        bg-indigo-600
                        px-5 py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        "
                    >

                        <span class="text-xl">
                            +
                        </span>

                        Add Company

                    </router-link>

                </div>

            </div>

            <!-- Companies Table -->

            <div class="crm-card p-6 animate-fade-up">

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead>

                        <tr class="border-b border-slate-200">

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Name
                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Website
                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Industry
                            </th>

                            <th
                                class="px-6 py-4 text-right text-sm font-semibold text-slate-500"
                            >
                                Actions
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        <!-- Loading -->

                        <tr v-if="loading">

                            <td
                                colspan="4"
                                class="py-10 text-center text-slate-500"
                            >

                                <div class="animate-pulse">
                                    Loading companies...
                                </div>

                            </td>

                        </tr>

                        <!-- Empty -->

                        <tr v-else-if="companies.length === 0">

                            <td
                                colspan="4"
                                class="py-10 text-center text-slate-500"
                            >

                                No companies found

                            </td>

                        </tr>

                        <!-- Data -->

                        <tr
                            v-for="company in companies"
                            :key="company.id"
                            class="
                            border-b
                            border-slate-100
                            hover:bg-slate-50
                            transition
                            group
                            "
                        >

                            <!-- Name -->

                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="
                                        h-10
                                        w-10
                                        rounded-xl
                                        bg-indigo-100
                                        flex
                                        items-center
                                        justify-center
                                        text-indigo-600
                                        font-bold
                                        "
                                    >

                                        {{ company.name?.charAt(0)?.toUpperCase() || '?' }}

                                    </div>

                                    <div>

                                        <p
                                            class="
                                            text-sm
                                            font-semibold
                                            text-slate-900
                                            "
                                        >

                                            {{ company.name }}

                                        </p>

                                    </div>

                                </div>

                            </td>

                            <!-- Website -->

                            <td
                                class="
                                px-6
                                py-5
                                text-sm
                                text-slate-500
                                "
                            >

                                <span v-if="company.website">

                                    {{ company.website }}

                                </span>

                                <span v-else>
                                    -
                                </span>

                            </td>

                            <!-- Industry -->

                            <td class="px-6 py-5">

                                <span
                                    class="
                                    inline-flex
                                    rounded-full
                                    bg-purple-100
                                    px-3
                                    py-1
                                    text-xs
                                    font-medium
                                    text-purple-700
                                    "
                                >

                                    {{ company.industry || 'Other' }}

                                </span>

                            </td>

                            <!-- Actions -->

                            <td
                                class="
                                px-6
                                py-5
                                text-right
                                "
                            >

                                <router-link
                                    :to="`/companies/${company.id}`"
                                    class="
                                    inline-flex
                                    rounded-xl
                                    bg-indigo-50
                                    px-4
                                    py-2
                                    text-sm
                                    font-medium
                                    text-indigo-600
                                    hover:bg-indigo-600
                                    hover:text-white
                                    transition
                                    "
                                >

                                    View

                                </router-link>

                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>

</template>

<script setup>

import { ref, onMounted } from 'vue';
import { useCompaniesStore } from '../../stores/companies';
import { storeToRefs } from 'pinia';
import Navigation from '../../components/Navigation.vue';

const companiesStore = useCompaniesStore();

const {
    companies,
    loading
} = storeToRefs(companiesStore);

onMounted(() => {

    companiesStore.fetchCompanies();

});

</script>
