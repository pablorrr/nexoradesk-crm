<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">

                            Edit Company

                        </h1>


                        <p class="mt-3 text-lg text-slate-500">

                            Update company information in your CRM.

                        </p>

                    </div>


                    <router-link
                        :to="`/companies/${route.params.id}`"
                        class="
                        shrink-0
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
                v-if="initialLoading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">

                    Loading company...

                </div>

            </div>


            <!-- Error -->

            <div
                v-else-if="loadError"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-red-500 font-medium mb-4">

                    Unable to load company.

                </div>


                <p class="text-sm text-slate-500 mb-6">

                    The company could not be found or an error occurred while loading it.

                </p>


                <router-link
                    to="/companies"
                    class="
                    inline-flex
                    items-center
                    gap-2
                    rounded-xl
                    bg-indigo-600
                    px-5 py-3
                    text-white
                    font-semibold
                    shadow-lg
                    shadow-indigo-200
                    hover:bg-indigo-700
                    transition
                    "
                >

                    <span>
                        ←
                    </span>

                    Back to Companies

                </router-link>

            </div>


            <!-- Form -->

            <form
                v-else-if="company"
                @submit.prevent="handleSubmit"
                class="space-y-8 animate-fade-up"
            >


                <!-- Company Information -->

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

                                Company Information

                            </h2>


                            <p class="mt-2 text-sm text-slate-500">

                                Update company and business details.

                            </p>

                        </div>


                        <!-- Fields -->

                        <div class="lg:col-span-2 space-y-6">


                            <!-- Company Name -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Company name

                                </label>


                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.name"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.name[0] }}

                                </p>

                            </div>


                            <!-- Industry -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Industry

                                </label>


                                <input
                                    v-model="form.industry"
                                    type="text"
                                    placeholder="e.g. Technology"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.industry"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.industry[0] }}

                                </p>

                            </div>


                            <!-- Website -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Website

                                </label>


                                <input
                                    v-model="form.website"
                                    type="url"
                                    placeholder="https://example.com"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.website"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.website[0] }}

                                </p>

                            </div>


                            <!-- Phone -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Phone

                                </label>


                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.phone"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.phone[0] }}

                                </p>

                            </div>


                            <!-- Email -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Email

                                </label>


                                <input
                                    v-model="form.email"
                                    type="email"
                                    placeholder="company@example.com"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.email"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.email[0] }}

                                </p>

                            </div>


                            <!-- Address -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Address

                                </label>


                                <input
                                    v-model="form.address"
                                    type="text"
                                    placeholder="Company address"
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                />


                                <p
                                    v-if="validationErrors.address"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.address[0] }}

                                </p>

                            </div>


                            <!-- Description -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">

                                    Description

                                </label>


                                <textarea
                                    v-model="form.description"
                                    rows="5"
                                    placeholder="Describe the company..."
                                    class="
                                    w-full
                                    rounded-xl
                                    border-slate-300
                                    px-4 py-3
                                    shadow-sm
                                    focus:border-indigo-500
                                    focus:ring-indigo-500
                                    "
                                ></textarea>


                                <p
                                    v-if="validationErrors.description"
                                    class="mt-2 text-sm text-red-500"
                                >

                                    {{ validationErrors.description[0] }}

                                </p>

                            </div>


                            <!-- General error -->

                            <div
                                v-if="submitError"
                                class="
                                rounded-xl
                                bg-red-50
                                border
                                border-red-200
                                px-4 py-3
                                text-sm
                                text-red-600
                                "
                            >

                                {{ submitError }}

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Save -->

                <div class="flex justify-end gap-3">


                    <router-link
                        :to="`/companies/${route.params.id}`"
                        class="
                        rounded-xl
                        bg-white
                        px-6 py-3
                        text-slate-700
                        font-medium
                        border
                        border-slate-200
                        shadow-sm
                        hover:bg-slate-100
                        transition
                        "
                    >

                        Cancel

                    </router-link>


                    <button
                        type="submit"
                        :disabled="saving"
                        class="
                        rounded-xl
                        bg-indigo-600
                        px-6 py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        disabled:opacity-50
                        disabled:cursor-not-allowed
                        "
                    >

                        {{ saving ? 'Saving...' : 'Save Changes' }}

                    </button>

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


const {
    company,
} = storeToRefs(companiesStore);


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

        await companiesStore.fetchCompany(
            route.params.id
        );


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

        const updatedCompany =
            await companiesStore.updateCompany(
                route.params.id,
                data
            );


        /*
         * Aktualizujemy aktualnie otwartą firmę
         * w store, żeby Show od razu otrzymał nowe dane.
         */

        companiesStore.company = updatedCompany;


        await router.push(
            `/companies/${route.params.id}`
        );

    } catch (error) {

        console.error(
            'Error updating company:',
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
                'Unable to update company. Please try again.';

        }

    } finally {

        saving.value = false;

    }

}

</script>
