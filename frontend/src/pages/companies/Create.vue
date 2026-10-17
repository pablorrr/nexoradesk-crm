<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Companies
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Create Company
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Add a new company and its contact information to your CRM.
                        </p>
                    </div>

                    <router-link
                        to="/companies"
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

                        Back to Companies
                    </router-link>
                </div>
            </header>

            <!-- Form -->
            <form
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >
                <!-- Company Information -->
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
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Company Information
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Enter the company's basic details and contact information.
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
                                    Identify the company in your CRM.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <!-- Company Name -->
                                <div class="md:col-span-2">
                                    <label
                                        for="company-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Company Name
                                        <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="company-name"
                                        v-model="form.name"
                                        type="text"
                                        required
                                        maxlength="255"
                                        autocomplete="organization"
                                        placeholder="Enter company name"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Industry -->
                                <div class="md:col-span-2">
                                    <label
                                        for="company-industry"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Industry
                                    </label>

                                    <input
                                        id="company-industry"
                                        v-model="form.industry"
                                        type="text"
                                        maxlength="255"
                                        placeholder="e.g. Technology, Finance, Healthcare"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Contact Information -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Contact Information
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    How can you reach this company?
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <!-- Email -->
                                <div>
                                    <label
                                        for="company-email"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Email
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
                                            id="company-email"
                                            v-model="form.email"
                                            type="email"
                                            maxlength="255"
                                            autocomplete="email"
                                            placeholder="contact@example.com"
                                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        />
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label
                                        for="company-phone"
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
                                            id="company-phone"
                                            v-model="form.phone"
                                            type="tel"
                                            maxlength="255"
                                            autocomplete="tel"
                                            placeholder="+48 123 456 789"
                                            class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                        />
                                    </div>
                                </div>

                                <!-- Website -->
                                <div class="md:col-span-2">
                                    <label
                                        for="company-website"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Website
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
                                                <circle cx="12" cy="12" r="9" />
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"
                                                />
                                            </svg>
                                        </div>

                                        <input
                                            id="company-website"
                                            v-model="form.website"
                                            type="url"
                                            maxlength="255"
                                            autocomplete="url"
                                            placeholder="https://example.com"
                                            pattern="https?://.+"
                                            :class="[
                                                'w-full rounded-xl border bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                                websiteError
                                                    ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(websiteError)"
                                            aria-describedby="website-help"
                                            @input="validateWebsite"
                                            @blur="validateWebsite"
                                        />
                                    </div>

                                    <p
                                        v-if="websiteError"
                                        id="website-help"
                                        class="mt-2 flex items-center gap-1.5 text-xs font-medium text-red-600"
                                        role="alert"
                                    >
                                        <svg
                                            class="h-4 w-4 shrink-0"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            aria-hidden="true"
                                        >
                                            <circle cx="12" cy="12" r="9" />
                                            <path
                                                stroke-linecap="round"
                                                d="M12 8v4m0 4h.01"
                                            />
                                        </svg>

                                        {{ websiteError }}
                                    </p>

                                    <p
                                        v-else
                                        id="website-help"
                                        class="mt-2 text-xs text-slate-400"
                                    >
                                        Include the full address, starting with http:// or https://.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Address -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Address
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Add the company's location details.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                                <!-- Street Address -->
                                <div class="md:col-span-2">
                                    <label
                                        for="company-address"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Street Address
                                    </label>

                                    <input
                                        id="company-address"
                                        v-model="form.address"
                                        type="text"
                                        maxlength="255"
                                        autocomplete="street-address"
                                        placeholder="Street and building number"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- City -->
                                <div>
                                    <label
                                        for="company-city"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        City
                                    </label>

                                    <input
                                        id="company-city"
                                        v-model="form.city"
                                        type="text"
                                        maxlength="255"
                                        autocomplete="address-level2"
                                        placeholder="City"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- State -->
                                <div>
                                    <label
                                        for="company-state"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        State / Region
                                    </label>

                                    <input
                                        id="company-state"
                                        v-model="form.state"
                                        type="text"
                                        maxlength="255"
                                        autocomplete="address-level1"
                                        placeholder="State or region"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Postal Code -->
                                <div>
                                    <label
                                        for="company-postal-code"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Postal Code
                                    </label>

                                    <input
                                        id="company-postal-code"
                                        v-model="form.postal_code"
                                        type="text"
                                        maxlength="255"
                                        autocomplete="postal-code"
                                        placeholder="Postal code"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Country -->
                                <div>
                                    <label
                                        for="company-country"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Country
                                    </label>

                                    <input
                                        id="company-country"
                                        v-model="form.country"
                                        type="text"
                                        maxlength="255"
                                        autocomplete="country-name"
                                        placeholder="Country"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Description -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Description
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Add notes or other useful information about this company.
                                </p>
                            </div>

                            <textarea
                                id="company-description"
                                v-model="form.description"
                                rows="4"
                                maxlength="65535"
                                placeholder="Write a short description..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                            ></textarea>

                            <p class="mt-2 text-right text-xs text-slate-400">
                                Optional
                            </p>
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
                            to="/companies"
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

                            {{ loading ? 'Saving...' : 'Save Company' }}
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';

import { useCompaniesStore } from '../../stores/companies';
import { useToastStore } from '../../stores/toast';

import Navigation from '../../components/Navigation.vue';

const router = useRouter();

const companiesStore = useCompaniesStore();
const toast = useToastStore();

const form = ref({
    name: '',
    email: '',
    phone: '',
    website: '',
    industry: '',
    address: '',
    city: '',
    state: '',
    postal_code: '',
    country: '',
    description: '',
});

const loading = ref(false);
const websiteError = ref('');

function validateWebsite() {
    const website = form.value.website.trim();

    if (!website) {
        websiteError.value = '';
        return true;
    }

    const urlPattern = /^https?:\/\/.+/i;

    if (!urlPattern.test(website)) {
        websiteError.value =
            'Please enter a valid URL starting with http:// or https://.';

        return false;
    }

    try {
        const url = new URL(website);

        if (!url.hostname || !url.hostname.includes('.')) {
            websiteError.value =
                'Please enter a valid website address.';

            return false;
        }
    } catch {
        websiteError.value =
            'Please enter a valid website address.';

        return false;
    }

    websiteError.value = '';

    return true;
}

async function handleSubmit() {
    if (loading.value) {
        return;
    }

    if (!validateWebsite()) {
        return;
    }

    try {
        loading.value = true;

        await companiesStore.createCompany(form.value);

        toast.success('Company created successfully.');

        router.push('/companies');
    } catch (error) {
        console.error(
            'Error creating company:',
            error.response?.data || error
        );

        toast.error('Failed to create company.');
    } finally {
        loading.value = false;
    }
}
</script>
