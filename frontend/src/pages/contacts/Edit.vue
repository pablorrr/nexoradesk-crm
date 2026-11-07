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
                            Edit Contact
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Update contact information and keep your CRM records up to date.
                        </p>
                    </div>

                    <router-link
                        :to="`/contacts/${route.params.id}`"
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

                        Back to Contact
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
                        Loading contact
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Please wait while we retrieve the contact details.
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
                        Unable to load contact
                    </h2>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        The contact could not be found or an error occurred while loading its information.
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

            <!-- Edit Form -->
            <form
                v-else-if="contact"
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >
                <!-- Contact Information -->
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
                                    d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 11H8a4 4 0 1 1 0-8h4a4 4 0 0 1 2 8Z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Contact Information
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Update this contact's personal and business details.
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
                                    The essential information used to identify this contact.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- First Name -->
                                <div>
                                    <label
                                        for="contact-first-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        First Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="contact-first-name"
                                        v-model="form.first_name"
                                        type="text"
                                        required
                                        autocomplete="given-name"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.first_name
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.first_name)"
                                        aria-describedby="contact-first-name-error"
                                    />

                                    <p
                                        v-if="validationErrors.first_name"
                                        id="contact-first-name-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.first_name[0] }}
                                    </p>
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <label
                                        for="contact-last-name"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Last Name <span class="text-red-500">*</span>
                                    </label>

                                    <input
                                        id="contact-last-name"
                                        v-model="form.last_name"
                                        type="text"
                                        required
                                        autocomplete="family-name"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.last_name
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.last_name)"
                                        aria-describedby="contact-last-name-error"
                                    />

                                    <p
                                        v-if="validationErrors.last_name"
                                        id="contact-last-name-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.last_name[0] }}
                                    </p>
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
                                    Email address and phone number used to reach this contact.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Email -->
                                <div>
                                    <label
                                        for="contact-email"
                                        class="mb-2 block text-sm font-medium text-slate-700"
                                    >
                                        Email Address <span class="text-red-500">*</span>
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
                                            id="contact-email"
                                            v-model="form.email"
                                            type="email"
                                            required
                                            autocomplete="email"
                                            :class="[
                                                'w-full rounded-xl border bg-white py-3 pl-10 pr-4 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                                validationErrors.email
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.email)"
                                            aria-describedby="contact-email-error"
                                        />
                                    </div>

                                    <p
                                        v-if="validationErrors.email"
                                        id="contact-email-error"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.email[0] }}
                                    </p>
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
                                            autocomplete="tel"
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
                            </div>
                        </div>

                        <div class="border-t border-slate-100"></div>

                        <!-- Business Details -->
                        <div>
                            <div class="mb-5">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Business Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Associate this contact with a company and specify their job title.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Company -->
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
                                            :class="[
                                                'min-w-0 flex-1 rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:ring-4',
                                                validationErrors.company_id
                                                    ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                    : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                            ]"
                                            :aria-invalid="Boolean(validationErrors.company_id)"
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
                                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-indigo-100 bg-indigo-50 px-5 py-3 text-sm font-semibold text-indigo-600 transition hover:border-indigo-600 hover:bg-indigo-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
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

                                            New
                                        </router-link>
                                    </div>

                                    <p
                                        v-if="validationErrors.company_id"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.company_id[0] }}
                                    </p>
                                </div>

                                <!-- Job Title -->
                                <div>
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
                                        autocomplete="organization-title"
                                        :class="[
                                            'w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                            validationErrors.job_title
                                                ? 'border-red-300 focus:border-red-500 focus:ring-red-500/10'
                                                : 'border-slate-200 hover:border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/10'
                                        ]"
                                        :aria-invalid="Boolean(validationErrors.job_title)"
                                    />

                                    <p
                                        v-if="validationErrors.job_title"
                                        class="mt-2 text-sm font-medium text-red-600"
                                        role="alert"
                                    >
                                        {{ validationErrors.job_title[0] }}
                                    </p>
                                </div>
                            </div>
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
                        Changes will be saved to this contact record.
                    </p>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <router-link
                            :to="`/contacts/${route.params.id}`"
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

                            {{ saving ? 'Saving...' : 'Save Changes' }}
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
import { useContactsStore } from '../../stores/contacts';
import { useCompaniesStore } from '../../stores/companies';

const route = useRoute();
const router = useRouter();

const contactsStore = useContactsStore();
const companiesStore = useCompaniesStore();

const {
    contact,
    loading: contactLoading,
} = storeToRefs(contactsStore);

const {
    companies
} = storeToRefs(companiesStore);

const initialLoading = ref(true);
const saving = ref(false);
const loadError = ref(false);
const submitError = ref('');
const validationErrors = ref({});

const form = ref({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    company_id: '',
    job_title: '',
});

onMounted(async () => {
    try {
        await Promise.all([
            contactsStore.fetchContact(route.params.id),
            companiesStore.fetchCompanies(),
        ]);

        if (!contact.value) {
            loadError.value = true;
            return;
        }

        form.value = {
            first_name: contact.value.first_name || '',
            last_name: contact.value.last_name || '',
            email: contact.value.email || '',
            phone: contact.value.phone || '',
            company_id: contact.value.company_id ?? contact.value.company?.id ?? '',
            job_title: contact.value.job_title || '',
        };
    } catch (error) {
        console.error(
            'Failed to load contact:',
            error.response?.data || error
        );

        loadError.value = true;
    } finally {
        initialLoading.value = false;
    }
});

async function handleSubmit() {
    saving.value = true;
    submitError.value = '';
    validationErrors.value = {};

    const data = {
        first_name: form.value.first_name.trim(),
        last_name: form.value.last_name.trim(),
        email: form.value.email.trim(),
        phone: form.value.phone.trim(),
        company_id: form.value.company_id === ''
            ? null
            : form.value.company_id,
        job_title: form.value.job_title.trim(),
    };

    try {
        const updatedContact = await contactsStore.updateContact(
            route.params.id,
            data
        );

        /*
         * Aktualizujemy również aktualnie otwarty kontakt
         * w store, żeby Show od razu otrzymał nowe dane.
         */

        contactsStore.contact = updatedContact;

        await router.push(`/contacts/${route.params.id}`);
    } catch (error) {
        console.error(
            'Error updating contact:',
            error.response?.data || error
        );

        if (error.response?.status === 422) {
            validationErrors.value =
                error.response.data.errors || {};

            submitError.value =
                error.response.data.message ||
                'Please correct the highlighted fields.';
        } else {
            submitError.value =
                error.response?.data?.message ||
                'Unable to update contact. Please try again.';
        }
    } finally {
        saving.value = false;
    }
}
</script>
