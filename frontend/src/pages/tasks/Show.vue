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

                            {{ deal?.name || 'Deal' }}

                        </h1>

                        <p class="mt-3 text-lg text-slate-500">

                            Deal details and information.

                        </p>

                    </div>


                    <!-- Actions -->

                    <div class="flex items-center gap-3 shrink-0">

                        <!-- Actions -->

                        <div class="shrink-0 flex items-center gap-3">

                            <router-link
                                v-if="deal"
                                :to="`/deals/${deal.id}/edit`"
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

        <span class="text-lg leading-none">
            ✎
        </span>

                                Edit

                            </router-link>


                            <router-link
                                to="/deals"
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

                                Back to Deals

                            </router-link>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="loading"
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="animate-pulse text-slate-500">

                    Loading deal...

                </div>

            </div>


            <!-- Deal -->

            <div
                v-else-if="deal"
                class="space-y-6 animate-fade-up"
            >

                <div class="crm-card p-8">

                    <!-- Deal heading -->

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
                                deal.name?.charAt(0)?.toUpperCase() || '?'
                            }}

                        </div>

                        <div>

                            <h2 class="text-2xl font-bold text-slate-900">

                                {{ deal.name }}

                            </h2>

                            <p class="text-slate-500 mt-1">

                                Deal information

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

                        <!-- Deal Name -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Deal Name

                            </p>

                            <p class="text-slate-900 font-medium">

                                {{ deal.name }}

                            </p>

                        </div>


                        <!-- Value -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Value

                            </p>

                            <p class="text-slate-900 font-semibold">

                                ${{ deal.value ?? 0 }}

                            </p>

                        </div>


                        <!-- Probability -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Probability

                            </p>

                            <p class="text-slate-900">

                                {{ deal.probability ?? 0 }}%

                            </p>

                        </div>


                        <!-- Stage -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Stage

                            </p>

                            <span
                                class="
                                inline-flex
                                rounded-full
                                bg-purple-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-purple-700
                                "
                            >

                                {{ deal.stage?.name || 'No stage' }}

                            </span>

                        </div>


                        <!-- Contact -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Contact

                            </p>

                            <router-link
                                v-if="deal.contact"
                                :to="`/contacts/${deal.contact.id}`"
                                class="
                                text-indigo-600
                                hover:text-indigo-700
                                transition
                                "
                            >

                                {{ deal.contact.first_name }}
                                {{ deal.contact.last_name }}

                            </router-link>

                            <span
                                v-else
                                class="text-slate-900"
                            >

                                -

                            </span>

                        </div>


                        <!-- Company -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Company

                            </p>

                            <router-link
                                v-if="deal.company"
                                :to="`/companies/${deal.company.id}`"
                                class="
                                text-indigo-600
                                hover:text-indigo-700
                                transition
                                "
                            >

                                {{ deal.company.name }}

                            </router-link>

                            <span
                                v-else
                                class="text-slate-900"
                            >

                                -

                            </span>

                        </div>


                        <!-- Expected Close Date -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Expected Close Date

                            </p>

                            <p class="text-slate-900">

                                {{ deal.expected_close_date || '-' }}

                            </p>

                        </div>


                        <!-- Status -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Status

                            </p>

                            <span
                                v-if="deal.is_won"
                                class="
                                inline-flex
                                items-center
                                rounded-full
                                bg-green-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-green-700
                                "
                            >

                                Won

                            </span>

                            <span
                                v-else-if="deal.is_lost"
                                class="
                                inline-flex
                                items-center
                                rounded-full
                                bg-red-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-red-700
                                "
                            >

                                Lost

                            </span>

                            <span
                                v-else
                                class="
                                inline-flex
                                items-center
                                rounded-full
                                bg-blue-100
                                px-3
                                py-1
                                text-xs
                                font-medium
                                text-blue-700
                                "
                            >

                                Active

                            </span>

                        </div>


                        <!-- Description -->

                        <div class="md:col-span-2">

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Description

                            </p>

                            <p
                                class="
                                text-slate-700
                                whitespace-pre-line
                                leading-relaxed
                                "
                            >

                                {{ deal.description || '-' }}

                            </p>

                        </div>


                        <!-- Created -->

                        <div>

                            <p class="text-sm font-medium text-slate-500 mb-2">

                                Created at

                            </p>

                            <p class="text-slate-900">

                                {{
                                    deal.created_at
                                        ? new Date(deal.created_at).toLocaleDateString()
                                        : '-'
                                }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Deal not found -->

            <div
                v-else
                class="crm-card p-10 text-center animate-fade-up"
            >

                <div class="text-slate-500 mb-6">

                    Deal not found.

                </div>

                <router-link
                    to="/deals"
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

                    <span>
                        ←
                    </span>

                    Back to Deals

                </router-link>

            </div>

        </main>

    </div>

</template>


<script setup>

import {onMounted} from 'vue';
import {useRoute} from 'vue-router';
import {storeToRefs} from 'pinia';

import Navigation from '../../components/Navigation.vue';
import {useDealsStore} from '../../stores/deals';


const route = useRoute();

const dealsStore = useDealsStore();


const {
    deal,
    loading
} = storeToRefs(dealsStore);


onMounted(async () => {

    try {

        await dealsStore.fetchDeal(route.params.id);

    } catch (err) {

        console.error('Failed to load deal:', err);

    }

});

</script>
