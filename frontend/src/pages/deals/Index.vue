<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>


        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Deals Pipeline
                        </h1>


                        <p class="mt-3 text-lg text-slate-500">
                            Manage your sales opportunities and revenue pipeline.
                        </p>

                    </div>


                    <!-- New Deal -->

                    <router-link
                        to="/deals/create"
                        class="
                        hidden
                        md:flex
                        items-center
                        gap-2
                        rounded-xl
                        bg-indigo-600
                        px-5
                        py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-1
                        transition-all
                        duration-300
                        "
                    >

                        <span class="text-xl">
                            +
                        </span>

                        New Deal

                    </router-link>


                </div>

            </div>


            <!-- Loading -->

            <div
                v-if="loading"
                class="crm-card p-10 text-center animate-pulse"
            >

                Loading deals...

            </div>


            <!-- Empty -->

            <div
                v-else-if="deals.length === 0"
                class="crm-card p-10 text-center text-slate-500"
            >

                No deals found

            </div>


            <!-- Deals -->

            <div
                v-else
                class="
                grid
                grid-cols-1
                md:grid-cols-2
                xl:grid-cols-4
                gap-6
                "
            >


                <div
                    v-for="deal in deals"
                    :key="deal.id"
                    class="
                    crm-card
                    p-6
                    group
                    animate-fade-up
                    "
                >


                    <!-- Top -->

                    <div
                        class="
                        flex
                        items-start
                        justify-between
                        gap-3
                        "
                    >


                        <div class="min-w-0">

                            <h3
                                class="
                                text-lg
                                font-bold
                                text-slate-900
                                group-hover:text-indigo-600
                                transition
                                truncate
                                "
                            >

                                {{ deal.name }}

                            </h3>


                            <p
                                class="
                                mt-2
                                text-sm
                                text-slate-500
                                truncate
                                "
                            >

                                {{ deal.contact?.first_name }}
                                {{ deal.contact?.last_name }}

                            </p>

                        </div>


                        <!-- Stage -->

                        <span
                            class="
                            shrink-0
                            rounded-full
                            bg-green-100
                            px-3
                            py-1
                            text-xs
                            font-semibold
                            text-green-700
                            "
                        >

                            {{ deal.stage?.name || 'No Stage' }}

                        </span>


                    </div>


                    <!-- Value -->

                    <div
                        class="
                        mt-8
                        rounded-2xl
                        bg-slate-50
                        p-4
                        "
                    >


                        <p
                            class="
                            text-xs
                            uppercase
                            tracking-wide
                            text-slate-400
                            "
                        >

                            Deal Value

                        </p>


                        <div
                            class="
                            mt-2
                            flex
                            items-end
                            justify-between
                            "
                        >


                            <p
                                class="
                                text-3xl
                                font-bold
                                text-slate-900
                                "
                            >

                                ${{ deal.value }}

                            </p>


                            <p
                                class="
                                text-sm
                                font-semibold
                                text-indigo-600
                                "
                            >

                                {{ deal.probability }}%

                            </p>


                        </div>


                    </div>


                    <!-- Progress -->

                    <div class="mt-5">


                        <div
                            class="
                            flex
                            justify-between
                            text-xs
                            text-slate-400
                            mb-2
                            "
                        >

                            <span>
                                Probability
                            </span>


                            <span>
                                {{ deal.probability }}%
                            </span>


                        </div>


                        <div
                            class="
                            h-2
                            bg-slate-200
                            rounded-full
                            overflow-hidden
                            "
                        >

                            <div
                                class="
                                h-full
                                bg-indigo-600
                                rounded-full
                                transition-all
                                "
                                :style="{
                                    width: `${deal.probability || 0}%`
                                }"
                            ></div>

                        </div>


                    </div>


                    <!-- Actions -->

                    <div
                        class="
                        mt-6
                        pt-5
                        border-t
                        border-slate-100
                        flex
                        justify-end
                        "
                    >

                        <router-link
                            :to="`/deals/${deal.id}`"
                            class="
                            inline-flex
                            items-center
                            gap-2
                            rounded-xl
                            bg-indigo-50
                            px-4
                            py-2
                            text-sm
                            font-semibold
                            text-indigo-600
                            hover:bg-indigo-600
                            hover:text-white
                            hover:-translate-y-0.5
                            transition
                            duration-200
                            "
                        >

                            <span>
                                View
                            </span>

                            <span class="text-base">
                                →
                            </span>

                        </router-link>

                    </div>


                </div>


            </div>


        </main>


    </div>

</template>


<script setup>

import { onMounted } from 'vue';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import { useDealsStore } from '../../stores/deals';


const dealsStore = useDealsStore();


const {
    deals,
    loading
} = storeToRefs(dealsStore);


onMounted(async () => {

    await dealsStore.fetchDeals();

});

</script>
