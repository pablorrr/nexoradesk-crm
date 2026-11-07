<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Contacts
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Create Contact
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Add a new contact to your CRM and connect them with a company.
                        </p>
                    </div>

                    <router-link
                        to="/contacts"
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

                        Back to Contacts
                    </router-link>
                </div>
            </header>

            <!-- Form -->
            <form
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >

                <!-- Contact Information -->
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
                                <circle
                                    cx="12"
                                    cy="8"
                                    r="4"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 21a7 7 0 0 1 14 0"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Contact Information
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Enter the contact's personal and business details.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">

                        <!-- Basic Details -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Basic Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Enter the contact's name and professional information.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <!-- First Name -->
                                <div>
                                    <label
                                        for="contact-first-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        First Name
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="contact-first-name"
                                        v-model="form.first_name"
                                        type="text"
                                        required
                                        placeholder="Enter first name"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <label
                                        for="contact-last-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Last Name
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="contact-last-name"
                                        v-model="form.last_name"
                                        type="text"
                                        required
                                        placeholder="Enter last name"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Job Title -->
                                <div class="md:col-span-2">
                                    <label
                                        for="contact-job-title"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Job Title
                                    </label>

                                    <input
                                        id="contact-job-title"
                                        v-model="form.job_title"
                                        type="text"
                                        placeholder="e.g. Sales Manager, CEO, Developer"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Contact Details -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Contact Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    How can you reach this contact?
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <!-- Email -->
                                <div>
                                    <label
                                        for="contact-email"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Email Address
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                            <svg
                                                class="h-4 w-4"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <rect
                                                    x="3"
                                                    y="5"
                                                    width="18"
                                                    height="14"
                                                    rx="2"
                                                />
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="m3 7 9 6 9-6"
                                                />
                                            </svg>
                                        </div>

                                        <input
                                            id="contact-email"
                                            v-model="form.email"
                                            type="email"
                                            required
                                            placeholder="contact@example.com"
                                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        />
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label
                                        for="contact-phone"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Phone
                                    </label>

                                    <div class="relative">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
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

                                        <input
                                            id="contact-phone"
                                            v-model="form.phone"
                                            type="tel"
                                            placeholder="+48 123 456 789"
                                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        />
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Company Association -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Company Association
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Connect this contact with an existing company in your CRM.
                                </p>
                            </div>

                            <div>
                                <label
                                    for="contact-company"
                                    class="mb-2 block text-sm font-medium text-slate-700"
                                >
                                    Company
                                </label>

                                <div class="flex flex-col gap-3 sm:flex-row">

                                    <select
                                        id="contact-company"
                                        v-model="form.company_id"
                                        class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    >
                                        <option value="">
                                            Select company
                                        </option>

                                        <option
                                            v-for="company in companies"
                                            :key="company.id"
                                            :value="company.id"
                                        >
                                            {{ company.name }}
                                        </option>
                                    </select>

                                    <router-link
                                        to="/companies/create"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-5 py-3 text-sm font-semibold text-indigo-600 shadow-sm transition hover:border-indigo-600 hover:bg-indigo-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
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
                                                d="M12 5v14m-7-7h14"
                                            />
                                        </svg>

                                        New Company
                                    </router-link>

                                </div>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-5 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-xs leading-5 text-slate-500">
                        <span class="text-red-500">*</span>
                        Required field
                    </p>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">

                        <router-link
                            to="/contacts"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Cancel
                        </router-link>

                        <button
                            type="submit"
                            :disabled="loading"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                        >
                            <svg
                                v-if="loading"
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

                            {{ loading ? 'Saving...' : 'Save Contact' }}
                        </button>

                    </div>
                </div>

            </form>
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

import { useContactsStore } from '../../stores/contacts';
import { useCompaniesStore } from '../../stores/companies';
import { useToastStore } from '../../stores/toast';

import Navigation from '../../components/Navigation.vue';

const router = useRouter();

const contactsStore = useContactsStore();
const companiesStore = useCompaniesStore();
const toast = useToastStore();

const form = ref({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    company_id: null,
    job_title: '',
});

const loading = ref(false);

const companies = ref([]);

onMounted(async () => {
    try {
        await companiesStore.fetchCompanies();

        companies.value = companiesStore.companies;

    } catch (error) {
        console.error(
            'Error loading companies:',
            error
        );

        toast.error('Failed to load companies.');
    }
});

async function handleSubmit() {
    try {
        loading.value = true;

        console.log('Sending contact:', form.value);

        await contactsStore.createContact(form.value);

        toast.success('Contact created successfully.');

        router.push('/contacts');

    } catch (error) {
        console.error(
            'Error creating contact:',
            error.response?.data || error
        );

        toast.error('Failed to create contact.');

    } finally {
        loading.value = false;
    }
}
</script>
