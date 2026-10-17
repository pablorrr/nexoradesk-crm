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
                            Edit Company
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Update company information and keep your CRM records up to date.
                        </p>
                    </div>

                    <router-link
                        :to="`/companies/${route.params.id}`"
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

                        Back to Company
                    </router-link>
                </div>
            </header>

            <!-- Loading -->
            <section
                v-if="initialLoading"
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

            <!-- Load Error -->
            <section
                v-else-if="loadError"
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

            <!-- Edit Form -->
            <form
                v-else-if="company"
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >
                <!-- Company Information -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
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
                                Update the company's business and contact details.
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
                                    The essential information used to identify this company.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label
                                        for="company-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Company Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="company-name"
                                        v-model="form.name"
                                        type="text"
                                        required
                                        maxlength="255"
                                        autocomplete="organization"
                                        placeholder="Enter company name"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.name
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.name)"
                                        aria-describedby="company-name-error"
                                    />

                                    <p
                                        v-if="validationErrors.name"
                                        id="company-name-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.name[0] }}
                                    </p>
                                </div>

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
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.industry
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.industry)"
                                    />

                                    <p
                                        v-if="validationErrors.industry"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.industry[0] }}
                                    </p>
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
                                    Contact details used to reach this company.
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
                                                <rect x="3" y="5" width="18" height="14" rx="2" />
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
                                            :class="[
                                                'w-full rounded-xl border bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                                validationErrors.email
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.email)"
                                        />
                                    </div>

                                    <p
                                        v-if="validationErrors.email"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.email[0] }}
                                    </p>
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
                                            :class="[
                                                'w-full rounded-xl border bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                                validationErrors.phone
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.phone)"
                                        />
                                    </div>

                                    <p
                                        v-if="validationErrors.phone"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.phone[0] }}
                                    </p>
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
                                            :class="[
                                                'w-full rounded-xl border bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                                validationErrors.website
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.website)"
                                        />
                                    </div>

                                    <p
                                        v-if="validationErrors.website"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.website[0] }}
                                    </p>

                                    <p v-else class="mt-2 text-xs text-slate-400">
                                        Include the full website address, starting with http:// or https://.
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
                                    The company's registered or business address.
                                </p>
                            </div>

                            <div>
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
                                    :class="[
                                        'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                        validationErrors.address
                                            ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                            : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                    ]"
                                    :aria-invalid="Boolean(validationErrors.address)"
                                />

                                <p
                                    v-if="validationErrors.address"
                                    class="mt-2 text-sm font-medium text-red-600"
                                    role="alert"
                                >
                                    {{ validationErrors.address[0] }}
                                </p>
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
                                    Add notes or useful background information about this company.
                                </p>
                            </div>

                            <textarea
                                id="company-description"
                                v-model="form.description"
                                rows="4"
                                maxlength="65535"
                                placeholder="Write a short description..."
                                :class="[
                                    'w-full resize-y rounded-xl border bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                    validationErrors.description
                                        ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                        : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                ]"
                                :aria-invalid="Boolean(validationErrors.description)"
                            ></textarea>

                            <p
                                v-if="validationErrors.description"
                                class="mt-2 text-sm font-medium text-red-600"
                                role="alert"
                            >
                                {{ validationErrors.description[0] }}
                            </p>

                            <p v-else class="mt-2 text-right text-xs text-slate-400">
                                Optional
                            </p>
                        </div>

                        <!-- General Error -->
                        <div
                            v-if="submitError"
                            class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-700"
                            role="alert"
                        >
                            <svg
                                class="mt-0.5 h-5 w-5 shrink-0"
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
                                    d="M12 8v4m0 4h.01"
                                />
                            </svg>

                            <p>{{ submitError }}</p>
                        </div>
                    </div>
                </section>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-5 text-slate-500">
                        Changes will be saved to this company record.
                    </p>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <router-link
                            :to="`/companies/${route.params.id}`"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Cancel
                        </router-link>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                        >
                            <svg
                                v-if="saving"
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

                            {{ saving ? 'Saving Changes...' : 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import { useCompaniesStore } from '../../stores/companies';

const route = useRoute();
const router = useRouter();

const companiesStore = useCompaniesStore();

const { company } = storeToRefs(companiesStore);

const initialLoading = ref(true);
const saving = ref(false);
const loadError = ref(false);
const submitError = ref('');
const validationErrors = ref({});

const form = ref({
    name: '',
    industry: '',
    website: '',
    phone: '',
    email: '',
    address: '',
    description: '',
});

/*
|--------------------------------------------------------------------------
| Load Company
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    try {
        await companiesStore.fetchCompany(route.params.id);

        if (!company.value) {
            loadError.value = true;
            return;
        }

        form.value = {
            name: company.value.name || '',
            industry: company.value.industry || '',
            website: company.value.website || '',
            phone: company.value.phone || '',
            email: company.value.email || '',
            address: company.value.address || '',
            description: company.value.description || '',
        };
    } catch (error) {
        console.error(
            'Failed to load company:',
            error.response?.data || error
        );

        loadError.value = true;
    } finally {
        initialLoading.value = false;
    }
});

/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

async function handleSubmit() {
    if (saving.value) {
        return;
    }

    saving.value = true;
    submitError.value = '';
    validationErrors.value = {};

    const data = {
        name: form.value.name.trim(),
        industry: form.value.industry.trim(),
        website: form.value.website.trim(),
        phone: form.value.phone.trim(),
        email: form.value.email.trim(),
        address: form.value.address.trim(),
        description: form.value.description.trim(),
    };

    try {
        const updatedCompany = await companiesStore.updateCompany(
            route.params.id,
            data
        );

        // Update the currently selected company in the Pinia store.
        companiesStore.company = updatedCompany;

        await router.push(`/companies/${route.params.id}`);
    } catch (error) {
        console.error(
            'Error updating company:',
            error.response?.data || error
        );

        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors || {};

            submitError.value =
                error.response.data.message ||
                'Please correct the highlighted fields.';
        } else {
            submitError.value =
                error.response?.data?.message ||
                'Unable to update company. Please try again.';
        }
    } finally {
        saving.value = false;
    }
}
</script>
