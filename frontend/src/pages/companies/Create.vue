<template>
    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Create Company
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Add a new company to your CRM database.
                        </p>

                    </div>

                    <router-link
                        to="/companies"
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
                        transition
                        hover:shadow-lg
                    "
                >

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                        <!-- Description -->

                        <div>

                            <h2 class="text-xl font-semibold text-slate-900">
                                Company Information
                            </h2>

                            <p class="mt-2 text-sm text-slate-500">
                                Basic information about this company.
                            </p>

                        </div>

                        <!-- Inputs -->

                        <div class="lg:col-span-2 space-y-6">

                            <!-- Name -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Company Name
                                </label>

                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    maxlength="255"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                        transition
                                    "
                                />

                            </div>


                            <!-- Email / Phone -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <!-- Email -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Email
                                    </label>

                                    <input
                                        v-model="form.email"
                                        type="email"
                                        maxlength="255"
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>


                                <!-- Phone -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Phone
                                    </label>

                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        maxlength="255"
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>

                            </div>


                            <!-- Website -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Website
                                </label>

                                <input
                                    v-model="form.website"
                                    type="url"
                                    maxlength="255"
                                    placeholder="https://example.com"
                                    pattern="https?://.+"
                                    :class="[
                                        'w-full rounded-xl shadow-sm px-4 py-3 transition focus:ring-indigo-500',
                                        websiteError
                                            ? 'border-red-500 focus:border-red-500'
                                            : 'border-slate-300 focus:border-indigo-500'
                                    ]"
                                    @input="validateWebsite"
                                    @blur="validateWebsite"
                                />

                                <p
                                    v-if="websiteError"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ websiteError }}
                                </p>

                                <p
                                    v-else
                                    class="mt-2 text-xs text-slate-400"
                                >
                                    Enter a valid URL, for example: https://example.com
                                </p>

                            </div>


                            <!-- Industry -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Industry
                                </label>

                                <input
                                    v-model="form.industry"
                                    type="text"
                                    maxlength="255"
                                    placeholder="e.g. Technology, Finance, Healthcare"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                        transition
                                    "
                                />

                            </div>


                            <!-- Address -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Address
                                </label>

                                <input
                                    v-model="form.address"
                                    type="text"
                                    maxlength="255"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                        transition
                                    "
                                />

                            </div>


                            <!-- City / State / Postal Code -->

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                                <!-- City -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        City
                                    </label>

                                    <input
                                        v-model="form.city"
                                        type="text"
                                        maxlength="255"
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>


                                <!-- State -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        State
                                    </label>

                                    <input
                                        v-model="form.state"
                                        type="text"
                                        maxlength="255"
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>


                                <!-- Postal Code -->

                                <div>

                                    <label class="block text-sm font-medium text-slate-700 mb-2">
                                        Postal Code
                                    </label>

                                    <input
                                        v-model="form.postal_code"
                                        type="text"
                                        maxlength="255"
                                        class="
                                            w-full
                                            rounded-xl
                                            border-slate-300
                                            shadow-sm
                                            focus:border-indigo-500
                                            focus:ring-indigo-500
                                            px-4
                                            py-3
                                        "
                                    />

                                </div>

                            </div>


                            <!-- Country -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Country
                                </label>

                                <input
                                    v-model="form.country"
                                    type="text"
                                    maxlength="255"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                    "
                                />

                            </div>


                            <!-- Description -->

                            <div>

                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Description
                                </label>

                                <textarea
                                    v-model="form.description"
                                    rows="4"
                                    maxlength="65535"
                                    class="
                                        w-full
                                        rounded-xl
                                        border-slate-300
                                        shadow-sm
                                        focus:border-indigo-500
                                        focus:ring-indigo-500
                                        px-4
                                        py-3
                                    "
                                ></textarea>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Save Button -->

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

                        {{ loading ? 'Saving...' : 'Save Company' }}

                    </button>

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

        if (!url.hostname) {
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
