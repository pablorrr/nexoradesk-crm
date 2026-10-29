<script setup>

import { ref, onMounted } from 'vue';

import { useRouter } from 'vue-router';

import { useDealsStore } from '../../stores/deals';

import { useContactsStore } from '../../stores/contacts';

import { useCompaniesStore } from '../../stores/companies';

import { useDealStagesStore } from '../../stores/dealStages';

import { useToastStore } from '../../stores/toast';

import Navigation from '../../components/Navigation.vue';


const router = useRouter();


const dealsStore = useDealsStore();

const contactsStore = useContactsStore();

const companiesStore = useCompaniesStore();

const dealStagesStore = useDealStagesStore();

const toast = useToastStore();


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


const contacts = ref([]);

const companies = ref([]);

const stages = ref([]);


/*
|--------------------------------------------------------------------------
| Load Contacts, Companies & Deal Stages
|--------------------------------------------------------------------------
*/

onMounted(async () => {

    try {

        await contactsStore.fetchContacts();

        await companiesStore.fetchCompanies();

        await dealStagesStore.fetchDealStages();


        contacts.value = contactsStore.contacts;

        companies.value = companiesStore.companies;

        stages.value = dealStagesStore.dealStages;


        const defaultStage = stages.value.find(
            stage => stage.is_default
        );


        if (defaultStage) {

            form.value.deal_stage_id = defaultStage.id;

        } else if (stages.value.length > 0) {

            form.value.deal_stage_id = stages.value[0].id;

        }


        console.log('Deal stages:', stages.value);

    } catch (error) {

        console.error(
            'Error loading deal data:',
            error.response?.data || error
        );

        toast.error('Failed to load deal data.');

    }

});


/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

async function handleSubmit() {

    try {

        loading.value = true;


        console.log('Sending deal:', form.value);


        await dealsStore.createDeal({

            ...form.value,

            value: Number(form.value.value),

            deal_stage_id: Number(form.value.deal_stage_id),

        });


        toast.success('Deal created successfully.');


        router.push('/deals');


    } catch (error) {

        console.error(
            'Error creating deal:',
            error.response?.data || error
        );

        toast.error('Failed to create deal.');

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

            <header class="mb-8 animate-fade-up">

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <div class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Deals
                        </div>


                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Create Deal
                        </h1>


                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Create a new sales opportunity and manage its pipeline, value, and related records.
                        </p>

                    </div>


                    <router-link
                        to="/deals"
                        class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:self-auto"
                    >

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="m15 18-6-6 6-6" />
                            <path d="M9 12h12" />
                        </svg>

                        Back to Deals

                    </router-link>

                </div>

            </header>


            <!-- Form -->

            <form
                @submit.prevent="handleSubmit"
                class="space-y-6 animate-fade-up"
            >


                <!-- Deal Information -->

                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">

                    <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-5 sm:px-8">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <rect x="3" y="4" width="18" height="16" rx="2" />
                                <path d="M8 9h8" />
                                <path d="M8 13h5" />
                                <path d="M8 17h3" />
                            </svg>

                        </div>


                        <div>

                            <h2 class="text-sm font-semibold text-slate-900">
                                Deal Information
                            </h2>


                            <p class="mt-1 text-xs text-slate-500">
                                Basic information about the sales opportunity and its related records.
                            </p>

                        </div>

                    </div>


                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">


                        <!-- Basic Information -->

                        <div>

                            <div class="mb-5">

                                <h3 class="text-sm font-semibold text-slate-900">
                                    Basic Information
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Enter the deal name and select its current pipeline stage.
                                </p>

                            </div>


                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                                <!-- Deal Name -->

                                <div class="md:col-span-2">

                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                        Deal name
                                    </label>


                                    <input
                                        v-model="form.name"
                                        type="text"
                                        required
                                        placeholder="e.g. CRM implementation for ABC"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />

                                </div>


                                <!-- Deal Stage -->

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


                                    <p class="mt-2 text-xs text-slate-400">
                                        Select the current stage of this sales opportunity.
                                    </p>

                                </div>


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
                                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    />

                                    <p class="mt-2 text-xs text-slate-400">
                                        Estimated probability of successfully closing the deal.
                                    </p>

                                </div>

                            </div>

                        </div>


                        <!-- Related Records -->

                        <div class="border-t border-slate-100 pt-8">

                            <div class="mb-5">

                                <h3 class="text-sm font-semibold text-slate-900">
                                    Related Records
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Optionally connect this opportunity to a company and a contact.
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

                    <div class="flex items-start gap-4 border-b border-slate-100 px-5 py-5 sm:px-8">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 10h18" />
                                <path d="M7 15h3" />
                            </svg>

                        </div>


                        <div>

                            <h2 class="text-sm font-semibold text-slate-900">
                                Sales Information
                            </h2>


                            <p class="mt-1 text-xs text-slate-500">
                                Financial details, expected closing date, and additional information.
                            </p>

                        </div>

                    </div>


                    <div class="space-y-8 px-5 py-7 sm:px-8 sm:py-8">


                        <!-- Financial Details -->

                        <div>

                            <div class="mb-5">

                                <h3 class="text-sm font-semibold text-slate-900">
                                    Financial Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Set the estimated deal value and its currency.
                                </p>

                            </div>


                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">


                                <!-- Deal Value -->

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

                                        <option value="USD">
                                            USD
                                        </option>

                                        <option value="EUR">
                                            EUR
                                        </option>

                                        <option value="PLN">
                                            PLN
                                        </option>

                                        <option value="GBP">
                                            GBP
                                        </option>

                                    </select>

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


                        <!-- Additional Details -->

                        <div class="border-t border-slate-100 pt-8">

                            <div class="mb-5">

                                <h3 class="text-sm font-semibold text-slate-900">
                                    Additional Details
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Add a description and any internal notes for this opportunity.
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
                                        placeholder="Describe the opportunity..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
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
                                        placeholder="Additional notes..."
                                        class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                    ></textarea>

                                    <p class="mt-2 text-xs text-slate-400">
                                        Internal notes related to this sales opportunity.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                <!-- Form Actions -->

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200/80 pt-5 sm:flex-row sm:items-center sm:justify-between">


                    <p class="text-xs leading-5 text-slate-500">
                        Fields marked with <span class="text-red-500">*</span> are required.
                    </p>


                    <div class="flex flex-col-reverse gap-3 sm:flex-row">


                        <!-- Cancel -->

                        <router-link
                            to="/deals"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Cancel
                        </router-link>


                        <!-- Submit -->

                        <button
                            type="submit"
                            :disabled="loading || !form.deal_stage_id || stages.length === 0"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                        >

                            <svg
                                v-if="loading"
                                class="h-4 w-4 animate-spin"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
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
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>


                            <span>
                                {{ loading ? 'Saving...' : 'Save Deal' }}
                            </span>


                            <svg
                                v-if="!loading"
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>

                        </button>

                    </div>

                </div>


            </form>


        </main>

    </div>

</template>
