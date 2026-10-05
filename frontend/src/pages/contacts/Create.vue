<template>
    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Create Contact
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Add a new contact to your CRM.
                        </p>

                    </div>

                    <router-link
                        to="/contacts"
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
                                Personal and business details.
                            </p>

                        </div>

                        <!-- Fields -->

                        <div class="lg:col-span-2 space-y-6">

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
                                            px-4
                                            py-3
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                        "
                                    />

                                </div>

                            </div>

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
                                    Phone
                                </label>

                                <input
                                    v-model="form.phone"
                                    type="tel"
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
                                            px-4
                                            py-3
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
                                            px-5
                                            py-3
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
                                        px-4
                                        py-3
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                    "
                                />

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Save -->

                <div class="flex justify-end">

                    <button
                        type="submit"
                        :disabled="loading"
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

                        {{ loading ? 'Saving...' : 'Save Contact' }}

                    </button>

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
