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


/*
|--------------------------------------------------------------------------
| Load Deal + Contacts + Companies + Deal Stages
|--------------------------------------------------------------------------
*/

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


/*
|--------------------------------------------------------------------------
| Submit
|--------------------------------------------------------------------------
*/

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

        <Navigation/>


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">

                            Edit Deal

                        </h1>


                        <p class="mt-3 text-lg text-slate-500">

                            Update the sales opportunity.

                        </p>

                    </div>


                    <router-link

                        :to="`/deals/${route.params.id}`"

                        class="
                        rounded-xl
                        bg-white
                        px-5 py-3
                        text-sm
                        font-medium
                        text-slate-700
                        border
                        border-slate-200
                        shadow-sm
                        hover:bg-slate-100
                        transition
                        "

                    >

                        Cancel

                    </router-link>

                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="pageLoading"
                class="crm-card p-10 text-center animate-pulse"
            >

                Loading deal...

            </div>


            <!-- Error -->

            <div
                v-else-if="error"
                class="crm-card p-10 text-center"
            >

                <p class="text-red-500 font-medium">

                    {{ error }}

                </p>

            </div>


            <!-- Form -->

            <form

                v-else

                @submit.prevent="handleSubmit"

                class="space-y-8"

            >


                <!-- Deal Information -->

                <div
                    class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-200
                    shadow-sm
                    p-8
                    hover:shadow-lg
                    transition
                    "
                >

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">


                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">

                                Deal Information

                            </h2>


                            <p class="mt-2 text-sm text-slate-500">

                                Basic information about the sales opportunity.

                            </p>

                        </div>


                        <div class="lg:col-span-2 space-y-6">


                            <!-- Name -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Deal name

                                </label>


                                <input

                                    v-model="form.name"

                                    type="text"

                                    required

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

                                />

                            </div>


                            <!-- Stage -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Deal Stage

                                </label>


                                <select

                                    v-model="form.deal_stage_id"

                                    required

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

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


                            <!-- Company -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Company

                                </label>


                                <select

                                    v-model="form.company_id"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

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

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Contact

                                </label>


                                <select

                                    v-model="form.contact_id"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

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


                <!-- Sales Information -->

                <div
                    class="
                    bg-white
                    rounded-2xl
                    border
                    border-slate-200
                    shadow-sm
                    p-8
                    hover:shadow-lg
                    transition
                    "
                >

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">


                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">

                                Sales Information

                            </h2>


                            <p class="mt-2 text-sm text-slate-500">

                                Financial and sales pipeline information.

                            </p>

                        </div>


                        <div class="lg:col-span-2 space-y-6">


                            <!-- Value + Currency -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">

                                        Deal value

                                    </label>


                                    <input

                                        v-model="form.value"

                                        type="number"

                                        min="0"

                                        step="0.01"

                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4
                                        py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "

                                    />

                                </div>


                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">

                                        Currency

                                    </label>


                                    <select

                                        v-model="form.currency"

                                        class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        px-4
                                        py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "

                                    >

                                        <option value="USD">USD</option>

                                        <option value="EUR">EUR</option>

                                        <option value="PLN">PLN</option>

                                        <option value="GBP">GBP</option>

                                    </select>

                                </div>

                            </div>


                            <!-- Probability -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Probability (%)

                                </label>


                                <input

                                    v-model.number="form.probability"

                                    type="number"

                                    min="0"

                                    max="100"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

                                />

                            </div>


                            <!-- Expected Close Date -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Expected close date

                                </label>


                                <input

                                    v-model="form.expected_close_date"

                                    type="date"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

                                />

                            </div>


                            <!-- Description -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Description

                                </label>


                                <textarea

                                    v-model="form.description"

                                    rows="4"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

                                ></textarea>

                            </div>


                            <!-- Notes -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Notes

                                </label>


                                <textarea

                                    v-model="form.notes"

                                    rows="4"

                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4
                                    py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "

                                ></textarea>

                            </div>


                        </div>

                    </div>

                </div>


                <!-- Save -->

                <div class="flex justify-end">

                    <button

                        type="submit"

                        :disabled="loading || !form.deal_stage_id || stages.length === 0"

                        class="
                        rounded-xl
                        bg-indigo-600
                        px-6
                        py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        disabled:opacity-50
                        "

                    >

                        {{ loading ? 'Saving...' : 'Update Deal' }}

                    </button>

                </div>


            </form>

        </main>

    </div>

</template>
