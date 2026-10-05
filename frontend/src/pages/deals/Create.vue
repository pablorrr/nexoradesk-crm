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

    <div>

        <Navigation />


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Create Deal
                        </h1>


                        <p class="mt-3 text-lg text-slate-500">
                            Create a new sales opportunity.
                        </p>

                    </div>


                    <router-link

                        to="/deals"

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


            <!-- Form -->

            <form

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


                        <!-- Info -->

                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">
                                Deal Information
                            </h2>


                            <p class="mt-2 text-sm text-slate-500">
                                Basic information about the sales opportunity.
                            </p>

                        </div>


                        <!-- Fields -->

                        <div class="lg:col-span-2 space-y-6">


                            <!-- Deal Name -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Deal name
                                </label>


                                <input

                                    v-model="form.name"

                                    type="text"

                                    required

                                    placeholder="e.g. CRM implementation for ABC"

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


                                <p class="mt-2 text-sm text-slate-400">

                                    Select the current stage of this sales opportunity.

                                </p>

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


                        <!-- Info -->

                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">
                                Sales Information
                            </h2>


                            <p class="mt-2 text-sm text-slate-500">
                                Financial and sales pipeline information.
                            </p>

                        </div>


                        <!-- Fields -->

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

                                        placeholder="0.00"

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

                                    placeholder="Describe the opportunity..."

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

                                    placeholder="Additional notes..."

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

                        {{ loading ? 'Saving...' : 'Save Deal' }}

                    </button>


                </div>


            </form>


        </main>

    </div>

</template>
