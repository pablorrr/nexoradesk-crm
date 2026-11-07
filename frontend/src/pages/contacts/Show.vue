<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Contacts
                        </p>

                        <h1 class="break-words text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            {{ contact ? `${contact.first_name} ${contact.last_name}` : 'Contact Details' }}
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                            View contact information and its activity history.
                        </p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <router-link
                            v-if="contact"
                            :to="`/contacts/${contact.id}/edit`"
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

                            Edit Contact
                        </router-link>

                        <router-link
                            to="/contacts"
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

                            Back to Contacts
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
                        Loading contact
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Please wait while we retrieve the contact details.
                    </p>
                </div>
            </section>

            <!-- Contact Details -->
            <div
                v-else-if="contact"
                class="space-y-6 animate-fade-up"
            >
                <!-- Contact Overview -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <!-- Contact Identity -->
                    <div class="border-b border-slate-100 px-5 py-6 sm:px-8 sm:py-8">
                        <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-2xl font-bold text-indigo-600 ring-1 ring-indigo-100">
                                {{ contact.first_name?.charAt(0)?.toUpperCase() || '?' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h2 class="break-words text-2xl font-bold tracking-tight text-slate-900">
                                        {{ contact.first_name }}
                                        {{ contact.last_name }}
                                    </h2>

                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                        Contact
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-slate-500">
                                    {{ contact.job_title || 'Contact information' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="px-5 py-7 sm:px-8 sm:py-8">
                        <div class="mb-6">
                            <h3 class="text-base font-semibold text-slate-900">
                                Contact Information
                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Personal details and company association.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                            <!-- Full Name -->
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
                                        <circle cx="12" cy="8" r="4" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M5 21a7 7 0 0 1 14 0"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Full Name
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ contact.first_name }}
                                    {{ contact.last_name }}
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
                                    v-if="contact.email"
                                    :href="`mailto:${contact.email}`"
                                    class="mt-2 block break-all text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ contact.email }}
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
                                    v-if="contact.phone"
                                    :href="`tel:${contact.phone}`"
                                    class="mt-2 block break-words text-sm font-semibold text-slate-900 transition hover:text-indigo-600"
                                >
                                    {{ contact.phone }}
                                </a>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not provided
                                </p>
                            </div>

                            <!-- Job Title -->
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
                                        <rect x="3" y="7" width="18" height="14" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Job Title
                                </p>

                                <p class="mt-2 break-words text-sm font-semibold text-slate-900">
                                    {{ contact.job_title || 'Not specified' }}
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
                                    v-if="contact.company"
                                    :to="`/companies/${contact.company.id}`"
                                    class="mt-2 block break-words text-sm font-semibold text-indigo-600 transition hover:text-indigo-700"
                                >
                                    {{ contact.company.name }}
                                </router-link>

                                <p
                                    v-else
                                    class="mt-2 text-sm font-medium text-slate-400"
                                >
                                    Not assigned
                                </p>
                            </div>

                            <!-- Created At -->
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
                                        <rect x="3" y="4" width="18" height="17" rx="2" />
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16 2v4M8 2v4M3 10h18"
                                        />
                                    </svg>
                                </div>

                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                    Created At
                                </p>

                                <p class="mt-2 text-sm font-semibold text-slate-900">
                                    {{
                                        contact.created_at
                                            ? new Date(contact.created_at).toLocaleDateString()
                                            : 'Not available'
                                    }}
                                </p>
                            </div>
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
                                    A history of activities and changes related to this contact.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8">
                        <ActivityTimeline :contact-id="contact.id" />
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
                        Contact not found
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        The requested contact is not available.
                    </p>

                    <router-link
                        to="/contacts"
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

                        Back to Contacts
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
import { useContactsStore } from '../../stores/contacts';

const route = useRoute();
const contactsStore = useContactsStore();

const {
    contact,
    loading,
} = storeToRefs(contactsStore);

onMounted(async () => {
    try {
        await contactsStore.fetchContact(route.params.id);
    } catch (err) {
        console.error('Failed to load contact:', err);
    }
});
</script>
