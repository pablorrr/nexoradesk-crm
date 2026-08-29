<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div class="min-w-0">

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">

                            {{ company?.name || 'Company' }}

                        </h1>

                        <p class="mt-3 text-lg text-slate-500">

                            Company details and information.

                        </p>

                    </div>


                    <!-- Actions -->

                    <div class="flex items-center gap-3 shrink-0">

                        <!-- Edit button -->

                        <router-link
                            v-if="company"
                            :to="`/companies/${company.id}/edit`"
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


                        <!-- Back button -->

                        <router-link
                            to="/companies"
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

                            Back to Companies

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

                    Loading company...

                </div>

            </div>


            <!-- Error -->

            <div
                v-else-if="error"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-red-500 font-medium mb-4">

                    Unable to load company.

                </div>

                <p class="text-sm text-slate-500 mb-6">

                    The company could not be found or an error occurred while loading it.

                </p>

                <router-link
                    to="/companies"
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

                    Back to Companies

                </router-link>

            </div>


            <!-- Company -->

            <div
                v-else-if="company"
                class="space-y-6 animate-fade-up"
            >

                <div class="crm-card p-8">

                    <!-- Company heading -->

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

                            {{
                                company.name?.charAt(0)?.toUpperCase() || '?'
                            }}

                        </div>

                        <div>

                            <h2 class="text-2xl font-bold text-slate-900">

                                {{ company.name }}

                            </h2>

                            <p class="text-slate-500 mt-1">

                                Company information

                            </p>

                        </div>

                    </div>


                    <!-- Information -->

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        <!-- Website -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Website

                            </p>

                            <p class="text-slate-900">

                                <a
                                    v-if="company.website"
                                    :href="company.website"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="
                                    text-indigo-600
                                    hover:text-indigo-700
                                    transition
                                    "
                                >

                                    {{ company.website }}

                                </a>

                                <span v-else>

                                    -

                                </span>

                            </p>

                        </div>


                        <!-- Industry -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Industry

                            </p>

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

                        </div>


                        <!-- Phone -->

                        <div v-if="company.phone">

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Phone

                            </p>

                            <p class="text-slate-900">

                                {{ company.phone }}

                            </p>

                        </div>


                        <!-- Email -->

                        <div v-if="company.email">

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Email

                            </p>

                            <a
                                :href="`mailto:${company.email}`"
                                class="
                                text-indigo-600
                                hover:text-indigo-700
                                transition
                                "
                            >

                                {{ company.email }}

                            </a>

                        </div>


                        <!-- Address -->

                        <div
                            v-if="company.address"
                            class="md:col-span-2"
                        >

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Address

                            </p>

                            <p class="text-slate-900">

                                {{ company.address }}

                            </p>

                        </div>


                        <!-- Description -->

                        <div
                            v-if="company.description"
                            class="md:col-span-2"
                        >

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Description

                            </p>

                            <p class="text-slate-700 whitespace-pre-line leading-relaxed">

                                {{ company.description }}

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

                    Company not found.

                </div>

                <router-link
                    to="/companies"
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

                    Back to Companies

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
import { useCompaniesStore } from '../../stores/companies';


const route = useRoute();

const companiesStore = useCompaniesStore();


const {
    company,
    loading,
    error
} = storeToRefs(companiesStore);


onMounted(async () => {

    const id = route.params.id;

    try {

        await companiesStore.fetchCompany(id);

    } catch (err) {

        console.error('Failed to load company:', err);

    }

});

</script>
