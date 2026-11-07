<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';

import { useDealsStore } from '../../stores/deals';
import { useContactsStore } from '../../stores/contacts';
import { useCompaniesStore } from '../../stores/companies';
import { useDealStagesStore } from '../../stores/dealStages';

import Navigation from '../../components/Navigation.vue';

const router = useRouter();
const route = useRoute();

const dealsStore = useDealsStore();
const contactsStore = useContactsStore();
const companiesStore = useCompaniesStore();
const dealStagesStore = useDealStagesStore();

const form = ref({
    name: '',
    contact_id: null,
    company_id: null,
    deal_stage_id: null,
    value: '',
    currency: 'USD',
    probability: 0,
    expected_close_date: '',
    description: '',
    notes: '',
});

const loading = ref(false);
const pageLoading = ref(true);
const error = ref(null);

const contacts = ref([]);
const companies = ref([]);
const stages = ref([]);

onMounted(async () => {
    try {
        pageLoading.value = true;
        error.value = null;

        await Promise.all([
            dealsStore.fetchDeal(route.params.id),
            contactsStore.fetchContacts(),
            companiesStore.fetchCompanies(),
            dealStagesStore.fetchDealStages(),
        ]);

        contacts.value = contactsStore.contacts;
        companies.value = companiesStore.companies;
        stages.value = dealStagesStore.dealStages;

        const deal = dealsStore.deal;

        if (!deal) {
            throw new Error('Deal not found.');
        }

        form.value = {
            name: deal.name || '',
            contact_id: deal.contact_id ?? deal.contact?.id ?? null,
            company_id: deal.company_id ?? deal.company?.id ?? null,
            deal_stage_id: deal.deal_stage_id ?? deal.stage?.id ?? null,
            value: deal.value ?? '',
            currency: deal.currency || 'USD',
            probability: deal.probability ?? 0,
            expected_close_date: deal.expected_close_date || '',
            description: deal.description || '',
            notes: deal.notes || '',
        };
    } catch (err) {
        console.error(
            'Error loading deal:',
            err.response?.data || err
        );

        error.value = 'Unable to load deal.';
    } finally {
        pageLoading.value = false;
    }
});

async function handleSubmit() {
    try {
        loading.value = true;
        error.value = null;

        const data = {
            ...form.value,
            value: Number(form.value.value),
            probability: Number(form.value.probability),
            deal_stage_id: Number(form.value.deal_stage_id),
            contact_id: form.value.contact_id
                ? Number(form.value.contact_id)
                : null,
            company_id: form.value.company_id
                ? Number(form.value.company_id)
                : null,
        };

        await dealsStore.updateDeal(
            route.params.id,
            data
        );

        await dealsStore.fetchDeal(route.params.id);

        router.push(`/deals/${route.params.id}`);
    } catch (err) {
        console.error(
            'Error updating deal:',
            err.response?.data || err
        );

        error.value = 'Unable to update deal.';
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <div class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Deals
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Edit Deal
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Update the sales opportunity and its details.
                        </p>
                    </div>

                    <router-link
                        :to="`/deals/${route.params.id}`"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200/70"
                    >
                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 19l-7-7 7-7"
                            />
                        </svg>

                        Back to Deal
                    </router-link>
                </div>
            </div>

            <!-- Loading -->
            <div
                v-if="pageLoading"
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-10 text-center shadow-sm"
            >
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                    <svg
                        class="h-6 w-6 animate-spin"
                        fill="none"
                        viewBox="0 0 24 24"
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
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                        />
                    </svg>
                </div>

                <h2 class="text-base font-semibold text-slate-900">
                    Loading deal
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Please wait while we load the deal information.
                </p>
            </div>

            <!-- Error -->
            <div
                v-else-if="error"
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-8 text-center shadow-sm sm:p-10"
            >
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600 ring-1 ring-red-100">
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
                        />
                    </svg>
                </div>

                <h2 class="text-lg font-semibold text-slate-900">
                    Unable to load deal
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    {{ error }}
                </p>

                <router-link
                    to="/deals"
                    class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20"
                >
                    Back to Deals
                </router-link>
            </div>

            <!-- Form -->
            <form
                v-else
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >

                <!-- Deal Information -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-4 border-b border-slate-200/80 px-5 py-5 sm:px-8">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Deal Information
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Basic information about the sales opportunity.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">

                        <!-- Basic Details -->
                        <div>
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Basic Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Enter the deal name and select its current stage.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Name -->
                                <div class="md:col-span-2">
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Deal name
                                    </label>

                                    <input
                                        v-model="form.name"
                                        type="text"
                                        required
                                        placeholder="Enter deal name"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Stage -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Deal Stage
                                    </label>

                                    <select
                                        v-model="form.deal_stage_id"
                                        required
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    >
                                        <option :value="null" disabled>
                                            Select deal stage
                                        </option>

                                        <option
                                            v-for="stage in stages"
                                            :key="stage.id"
                                            :value="stage.id"
                                        >
                                            {{ stage.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-200/80"></div>

                        <!-- Company and Contact -->
                        <div>
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Related Records
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Connect this deal with a company and contact.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Company -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Company
                                    </label>

                                    <select
                                        v-model="form.company_id"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    >
                                        <option :value="null">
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
                                </div>

                                <!-- Contact -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Contact
                                    </label>

                                    <select
                                        v-model="form.contact_id"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    >
                                        <option :value="null">
                                            Select contact
                                        </option>

                                        <option
                                            v-for="contact in contacts"
                                            :key="contact.id"
                                            :value="contact.id"
                                        >
                                            {{ contact.first_name }}
                                            {{ contact.last_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Sales Information -->
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center gap-4 border-b border-slate-200/80 px-5 py-5 sm:px-8">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m8-6a8 8 0 11-16 0 8 8 0 0116 0z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-base font-semibold text-slate-900">
                                Sales Information
                            </h2>

                            <p class="mt-1 text-xs text-slate-500">
                                Financial and sales pipeline information.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">

                        <!-- Financial Details -->
                        <div>
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Financial Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Set the estimated value and currency of the deal.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Value -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Deal value
                                    </label>

                                    <input
                                        v-model="form.value"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Currency -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Currency
                                    </label>

                                    <select
                                        v-model="form.currency"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    >
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="PLN">PLN</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-200/80"></div>

                        <!-- Sales Progress -->
                        <div>
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Sales Progress
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Define the probability and expected closing date.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Probability -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Probability (%)
                                    </label>

                                    <input
                                        v-model.number="form.probability"
                                        type="number"
                                        min="0"
                                        max="100"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>

                                <!-- Expected Close Date -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Expected close date
                                    </label>

                                    <input
                                        v-model="form.expected_close_date"
                                        type="date"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-200/80"></div>

                        <!-- Description and Notes -->
                        <div>
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-slate-900">
                                    Additional Information
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Add a description and any internal notes.
                                </p>
                            </div>

                            <div class="space-y-6">
                                <!-- Description -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Description
                                    </label>

                                    <textarea
                                        v-model="form.description"
                                        rows="4"
                                        placeholder="Describe the sales opportunity..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    ></textarea>
                                </div>

                                <!-- Notes -->
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Notes
                                    </label>

                                    <textarea
                                        v-model="form.notes"
                                        rows="4"
                                        placeholder="Add internal notes..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-5 text-slate-500">
                        Make sure the deal information is correct before saving.
                    </p>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <router-link
                            :to="`/deals/${route.params.id}`"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200/70"
                        >
                            Cancel
                        </router-link>

                        <button
                            type="submit"
                            :disabled="loading || !form.deal_stage_id || stages.length === 0"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0"
                        >
                            <svg
                                v-if="loading"
                                class="h-4 w-4 animate-spin"
                                fill="none"
                                viewBox="0 0 24 24"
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
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                                />
                            </svg>

                            <svg
                                v-else
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>

                            {{ loading ? 'Saving...' : 'Save Changes' }}
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</template>
