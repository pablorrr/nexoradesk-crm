<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Deals
                        </p>

                        <h1 class="break-words text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            {{ deal?.name || 'Deal' }}
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                            Deal details and information.
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <router-link
                            v-if="deal"
                            :to="`/deals/${deal.id}/edit`"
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

                            Edit Deal
                        </router-link>

                        <router-link
                            to="/deals"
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

                            Back to Deals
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
                        Loading deal
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Please wait while we retrieve the deal details.
                    </p>
                </div>
            </section>

            <!-- Deal -->
            <div
                v-else-if="deal"
                class="space-y-6 animate-fade-up"
            >
                <!-- Deal Overview -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <!-- Deal Identity -->
                    <div class="border-b border-slate-100 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-600 ring-1 ring-indigo-100">
                                {{ deal.name?.charAt(0)?.toUpperCase() || '?' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900">
                                        {{ deal.name }}
                                    </h2>

                                    <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/10">
                                        Deal
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-slate-500">
                                    Deal information and sales opportunity details.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Deal Information -->
                    <div class="px-5 py-7 sm:px-8 sm:py-8">
                        <div class="mb-6">
                            <h3 class="text-base font-semibold text-slate-900">
                                Deal Information
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Sales pipeline, financial details, and related records.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            <!-- Deal Name -->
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
                                        <rect x="3" y="4" width="18" height="16" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8 9h8M8 13h5"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Deal Name
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ deal.name }}
                                </p>
                            </div>

                            <!-- Value -->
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
                                            d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Value
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    ${{ deal.value ?? 0 }}
                                </p>
                            </div>

                            <!-- Probability -->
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
                                            d="M4 19V5m0 14h16M7 15l4-4 3 2 5-6"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Probability
                                </p>

                                <p class="mt-2 text-sm font-semibold text-slate-900">
                                    {{ deal.probability ?? 0 }}%
                                </p>
                            </div>

                            <!-- Stage -->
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
                                            d="M4 6h16M4 12h10M4 18h6"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Stage
                                </p>

                                <div class="mt-2">
                                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700 ring-1 ring-inset ring-purple-600/10">
                                        {{ deal.stage?.name || 'No stage' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Contact -->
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
                                        <circle cx="12" cy="8" r="4" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M4 21v-2a8 8 0 0 1 16 0v2"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Contact
                                </p>

                                <router-link
                                    v-if="deal.contact"
                                    :to="`/contacts/${deal.contact.id}`"
                                    class="mt-2 block break-words text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ deal.contact.first_name }}
                                    {{ deal.contact.last_name }}
                                </router-link>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Company -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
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
                                            d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Company
                                </p>

                                <router-link
                                    v-if="deal.company"
                                    :to="`/companies/${deal.company.id}`"
                                    class="mt-2 block break-words text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ deal.company.name }}
                                </router-link>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Expected Close Date -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                    <svg
                                        class="h-4 w-4"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16 3v4M8 3v4M3 10h18"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Expected Close Date
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ deal.expected_close_date || '-' }}
                                </p>
                            </div>

                            <!-- Status -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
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
                                            d="m5 12 4 4L19 6"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Status
                                </p>

                                <div class="mt-2">
                                    <span
                                        v-if="deal.is_won"
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10"
                                    >
                                        Won
                                    </span>

                                    <span
                                        v-else-if="deal.is_lost"
                                        class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/10"
                                    >
                                        Lost
                                    </span>

                                    <span
                                        v-else
                                        class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/10"
                                    >
                                        Active
                                    </span>
                                </div>
                            </div>

                            <!-- Created -->
                            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-5">
                                <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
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
                                            d="M12 7v5l3 2"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Created At
                                </p>

                                <p class="mt-2 text-sm font-semibold text-slate-900">
                                    {{
                                        deal.created_at
                                            ? new Date(deal.created_at).toLocaleDateString()
                                            : '-'
                                    }}
                                </p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6 rounded-xl border border-slate-100 bg-white p-5 sm:p-6">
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
                                {{ deal.description || '-' }}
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
                                    History of changes and activities related to this deal.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8">
                        <ActivityTimeline :deal-id="deal.id" />
                    </div>
                </section>
            </div>

            <!-- Deal Not Found -->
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
                        Deal not found
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        The requested deal is not available.
                    </p>

                    <router-link
                        to="/deals"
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

                        Back to Deals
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
import { useDealsStore } from '../../stores/deals';

const route = useRoute();
const dealsStore = useDealsStore();

const {
    deal,
    loading,
} = storeToRefs(dealsStore);

onMounted(async () => {
    try {
        await dealsStore.fetchDeal(route.params.id);
    } catch (err) {
        console.error('Failed to load deal:', err);
    }
});
</script>
