<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between gap-6">

                    <div class="min-w-0">

                        <h1
                            class="
                            text-4xl
                            font-bold
                            tracking-tight
                            text-slate-900
                            "
                        >

                            {{ contact?.first_name }}
                            {{ contact?.last_name }}

                        </h1>

                        <p class="mt-3 text-lg text-slate-500">

                            Contact details and information.

                        </p>

                    </div>


                    <!-- Actions -->

                    <div class="shrink-0 flex items-center gap-3">

                        <!-- Edit -->

                        <router-link
                            v-if="contact"
                            :to="`/contacts/${contact.id}/edit`"
                            class="
                            inline-flex
                            items-center
                            gap-2
                            rounded-xl
                            bg-indigo-600
                            px-5
                            py-3
                            text-sm
                            font-semibold
                            text-white
                            shadow-lg
                            shadow-indigo-200
                            hover:bg-indigo-700
                            hover:-translate-y-0.5
                            transition
                            duration-200
                            "
                        >

                            <span class="text-base">
                                ✎
                            </span>

                            Edit

                        </router-link>


                        <!-- Back -->

                        <router-link
                            to="/contacts"
                            class="
                            inline-flex
                            items-center
                            gap-2
                            rounded-xl
                            bg-white
                            px-5
                            py-3
                            text-sm
                            font-semibold
                            text-slate-700
                            border
                            border-slate-200
                            shadow-sm
                            hover:bg-slate-100
                            hover:-translate-y-0.5
                            transition
                            duration-200
                            "
                        >

                            <span class="text-lg leading-none">
                                ←
                            </span>

                            Back to Contacts

                        </router-link>

                    </div>

                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="loading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">

                    Loading contact...

                </div>

            </div>


            <!-- Contact -->

            <div
                v-else-if="contact"
                class="space-y-6 animate-fade-up"
            >

                <div class="crm-card p-8">

                    <!-- Contact heading -->

                    <div class="flex items-center gap-5 mb-8">

                        <div
                            class="
                            h-16
                            w-16
                            rounded-2xl
                            bg-indigo-100
                            flex
                            items-center
                            justify-center
                            text-indigo-600
                            text-2xl
                            font-bold
                            "
                        >

                            {{
                                contact.first_name?.charAt(0)?.toUpperCase() || '?'
                            }}

                        </div>

                        <div>

                            <h2 class="text-2xl font-bold text-slate-900">

                                {{ contact.first_name }}
                                {{ contact.last_name }}

                            </h2>

                            <p
                                v-if="contact.job_title"
                                class="text-slate-500 mt-1"
                            >

                                {{ contact.job_title }}

                            </p>

                            <p
                                v-else
                                class="text-slate-500 mt-1"
                            >

                                Contact information

                            </p>

                        </div>

                    </div>


                    <!-- Information -->

                    <div
                        class="
                        grid
                        grid-cols-1
                        md:grid-cols-2
                        gap-6
                        "
                    >

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Full name
                            </p>

                            <p class="text-slate-900 font-medium">

                                {{ contact.first_name }}
                                {{ contact.last_name }}

                            </p>

                        </div>


                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Email
                            </p>

                            <a
                                v-if="contact.email"
                                :href="`mailto:${contact.email}`"
                                class="
                                text-indigo-600
                                hover:text-indigo-700
                                transition
                                "
                            >

                                {{ contact.email }}

                            </a>

                            <span v-else class="text-slate-900">
                                -
                            </span>

                        </div>


                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Phone
                            </p>

                            <a
                                v-if="contact.phone"
                                :href="`tel:${contact.phone}`"
                                class="
                                text-slate-900
                                hover:text-indigo-600
                                transition
                                "
                            >

                                {{ contact.phone }}

                            </a>

                            <span v-else class="text-slate-900">
                                -
                            </span>

                        </div>


                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Job Title
                            </p>

                            <p class="text-slate-900">

                                {{ contact.job_title || '-' }}

                            </p>

                        </div>


                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Company
                            </p>

                            <router-link
                                v-if="contact.company"
                                :to="`/companies/${contact.company.id}`"
                                class="
                                text-indigo-600
                                hover:text-indigo-700
                                transition
                                "
                            >

                                {{ contact.company.name }}

                            </router-link>

                            <span v-else class="text-slate-900">
                                -
                            </span>

                        </div>


                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">
                                Created at
                            </p>

                            <p class="text-slate-900">

                                {{
                                    contact.created_at
                                        ? new Date(contact.created_at).toLocaleDateString()
                                        : '-'
                                }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Not found -->

            <div
                v-else
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-slate-500 mb-6">
                    Contact not found.
                </div>

                <router-link
                    to="/contacts"
                    class="
                    inline-flex
                    items-center
                    gap-2
                    rounded-xl
                    bg-indigo-600
                    px-5
                    py-3
                    text-white
                    font-semibold
                    shadow-lg
                    shadow-indigo-200
                    hover:bg-indigo-700
                    transition
                    "
                >

                    <span>←</span>

                    Back to Contacts

                </router-link>

            </div>

        </main>

    </div>

</template>


<script setup>

import { onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import { useContactsStore } from '../../stores/contacts';


const route = useRoute();

const contactsStore = useContactsStore();


const {
    contact,
    loading
} = storeToRefs(contactsStore);


onMounted(async () => {

    try {

        await contactsStore.fetchContact(route.params.id);

    } catch (err) {

        console.error(
            'Failed to load contact:',
            err
        );

    }

});

</script>
