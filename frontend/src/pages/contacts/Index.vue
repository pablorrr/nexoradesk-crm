<template>
    <!-- todo:nie widac companies -->
    <div class="min-h-screen bg-slate-50">

        <Navigation />


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


            <!-- Header -->

            <div class="mb-10 animate-fade-up">


                <div class="flex items-center justify-between">


                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Contacts
                        </h1>


                        <p class="mt-3 text-lg text-slate-500">
                            Manage your customers and business relationships.
                        </p>

                    </div>




                    <router-link
                        to="/contacts/create"
                        class="
                    flex items-center gap-2
                    rounded-xl
                    bg-indigo-600
                    px-5 py-3
                    text-white
                    font-medium
                    shadow-lg shadow-indigo-200
                    hover:bg-indigo-700
                    hover:-translate-y-0.5
                    transition
                    "
                    >

                    <span class="text-xl">
                        +
                    </span>

                        Add Contact

                    </router-link>



                </div>


            </div>





            <!-- Table -->


            <div
                class="crm-card p-6 animate-fade-up"
            >


                <div class="overflow-x-auto">


                    <table class="min-w-full">


                        <thead>


                        <tr class="border-b border-slate-200">


                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Name
                            </th>



                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Email
                            </th>



                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Phone
                            </th>




                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Company
                            </th>




                            <th
                                class="px-6 py-4 text-right text-sm font-semibold text-slate-500"
                            >
                                Actions
                            </th>


                        </tr>


                        </thead>






                        <tbody>



                        <!-- Loading -->

                        <tr v-if="loading">


                            <td
                                colspan="5"
                                class="py-10 text-center text-slate-500"
                            >

                                <div class="animate-pulse">
                                    Loading contacts...
                                </div>


                            </td>


                        </tr>






                        <!-- Empty -->


                        <tr v-else-if="contacts.length === 0">


                            <td
                                colspan="5"
                                class="py-10 text-center text-slate-500"
                            >

                                No contacts found

                            </td>


                        </tr>







                        <!-- Contacts -->


                        <tr
                            v-for="contact in contacts"
                            :key="contact.id"

                            class="
                        border-b
                        border-slate-100
                        hover:bg-slate-50
                        transition
                        group
                        "
                        >





                            <!-- Name -->


                            <td
                                class="px-6 py-5"
                            >


                                <div class="flex items-center gap-3">


                                    <div
                                        class="
                                    h-11 w-11
                                    rounded-xl
                                    bg-indigo-100
                                    flex items-center justify-center
                                    text-indigo-600
                                    font-bold
                                    "
                                    >

                                        {{ contact.first_name.charAt(0) }}

                                    </div>



                                    <div>


                                        <p
                                            class="
                                        text-sm
                                        font-semibold
                                        text-slate-900
                                        "
                                        >

                                            {{ contact.first_name }}
                                            {{ contact.last_name }}

                                        </p>


                                        <p class="text-xs text-slate-400">

                                            Contact

                                        </p>


                                    </div>



                                </div>



                            </td>







                            <!-- Email -->


                            <td
                                class="px-6 py-5 text-sm text-slate-500"
                            >

                                {{ contact.email }}


                            </td>








                            <!-- Phone -->


                            <td
                                class="px-6 py-5 text-sm text-slate-500"
                            >

                                {{ contact.phone || '-' }}


                            </td>







                            <!-- Company -->


                            <td
                                class="px-6 py-5"
                            >


                            <span
                                class="
                                inline-flex
                                rounded-full
                                bg-purple-100
                                px-3 py-1
                                text-xs
                                font-medium
                                text-purple-700
                                "
                            >

                                {{ contact.company?.name || 'No company' }}


                            </span>


                            </td>







                            <!-- Action -->


                            <td
                                class="
                            px-6 py-5
                            text-right
                            "
                            >


                                <router-link
                                    :to="`/contacts/${contact.id}`"

                                    class="
                                rounded-xl
                                bg-indigo-50
                                px-4 py-2
                                text-sm
                                font-medium
                                text-indigo-600
                                hover:bg-indigo-600
                                hover:text-white
                                transition
                                "
                                >

                                    View

                                </router-link>


                            </td>





                        </tr>




                        </tbody>



                    </table>



                </div>



            </div>





        </main>



    </div>


</template>

<script setup>

import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';

import { useContactsStore } from '../../stores/contacts';
import Navigation from '../../components/Navigation.vue';



const contactsStore = useContactsStore();


const { contacts, loading } = storeToRefs(contactsStore);



onMounted(async () => {

    await contactsStore.fetchContacts();

});


</script>
