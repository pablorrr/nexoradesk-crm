<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Edit Contact
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Update contact information in your CRM.
                        </p>

                    </div>

                    <router-link
                        :to="`/contacts/${route.params.id}`"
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


            <!-- Loading contact -->

            <div
                v-if="initialLoading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">

                    Loading contact...

                </div>

            </div>


            <!-- Error -->

            <div
                v-else-if="loadError"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-red-500 font-medium mb-4">

                    Unable to load contact.

                </div>

                <p class="text-sm text-slate-500 mb-6">

                    The contact could not be found or an error occurred while loading it.

                </p>

                <router-link
                    to="/contacts"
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

                    Back to Contacts

                </router-link>

            </div>


            <!-- Form -->

            <form
                v-else-if="contact"
                @submit.prevent="handleSubmit"
                class="space-y-8 animate-fade-up"
            >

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
                                Contact Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Update personal and business details.
                            </p>

                        </div>


                        <!-- Fields -->

                        <div class="lg:col-span-2 space-y-6">

                            <!-- First / Last name -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        First name
                                    </label>

                                    <input
                                        v-model="form.first_name"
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
                                        v-if="validationErrors.first_name"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.first_name[0] }}
                                    </p>

                                </div>


                                <div>

                                    <label class="block mb-2 text-sm font-medium text-slate-700">
                                        Last name
                                    </label>

                                    <input
                                        v-model="form.last_name"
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
                                        v-if="validationErrors.last_name"
                                        class="mt-2 text-sm text-red-500"
                                    >
                                        {{ validationErrors.last_name[0] }}
                                    </p>

                                </div>

                            </div>


                            <!-- Email -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Email address
                                </label>

                                <input
                                    v-model="form.email"
                                    type="email"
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
                                    v-if="validationErrors.email"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.email[0] }}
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


                            <!-- Company -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Company
                                </label>

                                <div class="flex gap-3">

                                    <select
                                        v-model="form.company_id"
                                        class="
                                        flex-1
                                        rounded-xl
                                        border-slate-300
                                        px-4 py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        "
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
                                        class="
                                        rounded-xl
                                        bg-indigo-50
                                        px-5 py-3
                                        text-indigo-600
                                        font-medium
                                        hover:bg-indigo-600
                                        hover:text-white
                                        transition
                                        "
                                    >

                                        + New

                                    </router-link>

                                </div>

                                <p
                                    v-if="validationErrors.company_id"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.company_id[0] }}
                                </p>

                            </div>


                            <!-- Job title -->

                            <div>

                                <label class="block mb-2 text-sm font-medium text-slate-700">
                                    Job Title
                                </label>

                                <input
                                    v-model="form.job_title"
                                    type="text"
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
                                    v-if="validationErrors.job_title"
                                    class="mt-2 text-sm text-red-500"
                                >
                                    {{ validationErrors.job_title[0] }}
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
                        :to="`/contacts/${route.params.id}`"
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
