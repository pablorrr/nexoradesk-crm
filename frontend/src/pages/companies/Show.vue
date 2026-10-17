<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Companies
                        </p>

                        <h1 class="break-words text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            {{ company?.name || 'Company Details' }}
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                            View company information and its activity history.
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <router-link
                            v-if="company"
                            :to="`/companies/${company.id}/edit`"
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

                            Edit Company
                        </router-link>

                        <router-link
                            to="/companies"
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

                            Back to Companies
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
                        Loading company
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Please wait while we retrieve the company details.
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
                        Unable to load company
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        The company could not be found or an error occurred while loading its information.
                    </p>

                    <router-link
                        to="/companies"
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

                        Back to Companies
                    </router-link>
                </div>
            </section>

            <!-- Company Details -->
            <div
                v-else-if="company"
                class="space-y-6 animate-fade-up"
            >
                <!-- Company Overview -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <!-- Company identity -->
                    <div class="border-b border-slate-100 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-600 ring-1 ring-indigo-100">
                                {{ company.name?.charAt(0)?.toUpperCase() || '?' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900">
                                        {{ company.name }}
                                    </h2>

                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                        Company
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-slate-500">
                                    <span v-if="company.industry">
                                        {{ company.industry }}
                                    </span>
                                    <span v-else>
                                        Company profile
                                    </span>
                                </p>
                            </div>

                            <div
                                v-if="company.website"
                                class="sm:ml-auto"
                            >
                                <a
                                    :href="company.website"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-indigo-600 transition hover:border-indigo-200 hover:bg-indigo-50/50"
                                >
                                    Visit Website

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
                                            d="M14 5h5v5m0-5-9 9"
                                        />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M18 13v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"
                                        />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Company Information -->
                    <div class="px-5 py-7 sm:px-8 sm:py-8">
                        <div class="mb-6">
                            <h3 class="text-base font-semibold text-slate-900">
                                Company Information
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Contact details and business information.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            <!-- Industry -->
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
                                    Industry
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ company.industry || 'Not specified' }}
                                </p>
                            </div>

                            <!-- Email -->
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
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m3 7 9 6 9-6"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Email
                                </p>

                                <a
                                    v-if="company.email"
                                    :href="`mailto:${company.email}`"
                                    class="mt-2 block break-all text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ company.email }}
                                </a>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Phone -->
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
                                            d="M5 3h4l2 5-2.5 1.5a14 14 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2C10 21 3 14 3 5a2 2 0 0 1 2-2Z"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Phone
                                </p>

                                <a
                                    v-if="company.phone"
                                    :href="`tel:${company.phone}`"
                                    class="mt-2 block break-words text-sm font-semibold text-slate-900 transition hover:text-indigo-600"
                                >
                                    {{ company.phone }}
                                </a>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Website -->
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
                                            d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0-18"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Website
                                </p>

                                <a
                                    v-if="company.website"
                                    :href="company.website"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-2 block break-all text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ company.website }}
                                </a>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Address -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5 sm:col-span-2">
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
                                            d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"
                                        />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Address
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold leading-6 text-slate-900">
                                    {{ company.address || 'Not provided' }}
                                </p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div
                            v-if="company.description"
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
                                {{ company.description }}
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
                                    A history of activities and changes related to this company.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8">
                        <ActivityTimeline :company-id="company.id" />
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
                        Company not found
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        The requested company is not available.
                    </p>

                    <router-link
                        to="/companies"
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

                        Back to Companies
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
import { useCompaniesStore } from '../../stores/companies';

const route = useRoute();
const companiesStore = useCompaniesStore();

const {
    company,
    loading,
    error,
} = storeToRefs(companiesStore);

onMounted(async () => {
    const id = route.params.id;

    try {
        await companiesStore.fetchCompany(id);
    } catch (err) {
        console.error(
            'Failed to load company:',
            err.response?.data || err
        );
    }
});
</script>
