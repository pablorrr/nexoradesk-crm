<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->
            <div class="mb-10 animate-fade-up">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Dashboard
                        </h1>

                        <p class="mt-3 text-slate-500 text-lg">
                            Welcome back. Here is your CRM overview.
                        </p>
                    </div>

                    <div class="hidden md:block glass rounded-2xl px-5 py-3">
                        <p class="text-sm text-slate-500">
                            CRM Status
                        </p>

                        <p class="font-semibold text-indigo-600">
                            System Online
                        </p>
                    </div>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <!-- Contacts -->
                <div class="crm-card p-6 group animate-fade-up">
                    <p class="text-sm font-medium text-slate-500">
                        Total Contacts
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.contacts }}
                    </p>
                </div>

                <!-- Companies -->
                <div class="crm-card p-6 group animate-fade-up">
                    <p class="text-sm text-slate-500">
                        Companies
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.companies }}
                    </p>
                </div>

                <!-- Deals -->
                <div class="crm-card p-6 group animate-fade-up">
                    <p class="text-sm text-slate-500">
                        Active Deals
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.deals }}
                    </p>
                </div>

                <!-- Tasks -->
                <div class="crm-card p-6 group animate-fade-up">
                    <p class="text-sm text-slate-500">
                        Tasks
                    </p>

                    <p class="mt-3 text-4xl font-bold text-slate-900">
                        {{ stats.tasks }}
                    </p>
                </div>
            </div>

            <!-- Deal Status Chart -->
            <section class="mt-10 animate-fade-up">
                <div class="mb-5">
                    <h2 class="text-2xl font-bold text-slate-900">
                        Deal Status
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Distribution of active, won and lost deals.
                    </p>
                </div>

                <div class="crm-card p-6 sm:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                        <!-- Doughnut chart -->
                        <div class="flex justify-center">
                            <div class="relative w-56 h-56 sm:w-64 sm:h-64">
                                <svg
                                    viewBox="0 0 240 240"
                                    class="w-full h-full -rotate-90"
                                    role="img"
                                    aria-label="Deal status doughnut chart"
                                >
                                    <circle
                                        cx="120"
                                        cy="120"
                                        r="82"
                                        fill="none"
                                        stroke="#e2e8f0"
                                        stroke-width="28"
                                    />

                                    <circle
                                        v-for="segment in dealStatusSegments"
                                        :key="segment.key"
                                        cx="120"
                                        cy="120"
                                        r="82"
                                        fill="none"
                                        :stroke="segment.color"
                                        stroke-width="28"
                                        stroke-linecap="butt"
                                        :stroke-dasharray="`${segment.length} ${circumference - segment.length}`"
                                        :stroke-dashoffset="-segment.offset"
                                        class="transition-all duration-700"
                                    >
                                        <title>
                                            {{ segment.label }}: {{ segment.count }}
                                        </title>
                                    </circle>
                                </svg>

                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-sm font-medium text-slate-500">
                                        Total Deals
                                    </span>

                                    <span class="mt-1 text-4xl font-bold text-slate-900">
                                        {{ dealStatus.total }}
                                    </span>

                                    <span class="mt-1 text-xs text-slate-400">
                                        All statuses
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Chart legend -->
                        <div class="space-y-4">
                            <div
                                v-for="item in dealStatus.items"
                                :key="item.key"
                                class="rounded-2xl border border-slate-100 p-4 transition hover:border-slate-200 hover:bg-slate-50"
                            >
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="h-3 w-3 shrink-0 rounded-full"
                                            :style="{ backgroundColor: item.color }"
                                        ></span>

                                        <span class="font-medium text-slate-700">
                                            {{ item.label }}
                                        </span>
                                    </div>

                                    <span class="text-lg font-bold text-slate-900">
                                        {{ item.count }}
                                    </span>
                                </div>

                                <div class="mt-3 flex items-center gap-3">
                                    <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100">
                                        <div
                                            class="h-full rounded-full transition-all duration-500"
                                            :style="{
                                                width: `${item.percentage}%`,
                                                backgroundColor: item.color,
                                            }"
                                        ></div>
                                    </div>

                                    <span class="w-12 text-right text-sm font-semibold text-slate-500">
                                        {{ item.percentage }}%
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs text-slate-400">
                                For a detailed sales report, visit Reports & Analytics.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Premium Banner -->
            <div
                class="mt-10 rounded-3xl p-8 bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-xl animate-fade-up"
            >
                <h2 class="text-2xl font-bold">
                    Upgrade to Premium CRM
                </h2>

                <p class="mt-3 text-indigo-100 max-w-xl">
                    Unlock employee chat, advanced analytics,
                    automation and collaboration tools.
                </p>
            </div>

            <!-- Recent Activity -->
            <section class="mt-10 animate-fade-up">
                <div class="mb-5">
                    <h2 class="text-2xl font-bold text-slate-900">
                        Recent Activity
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Your 5 latest CRM activities.
                    </p>
                </div>

                <div class="crm-card p-6">
                    <ActivityTimeline :limit="5" />
                </div>
            </section>

        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

import Navigation from '../components/Navigation.vue';
import ActivityTimeline from '../components/ActivityTimeline.vue';

import { useContactsStore } from '../stores/contacts';
import { useCompaniesStore } from '../stores/companies';
import { useDealsStore } from '../stores/deals';
import { useTasksStore } from '../stores/tasks';

const contactsStore = useContactsStore();
const companiesStore = useCompaniesStore();
const dealsStore = useDealsStore();
const tasksStore = useTasksStore();

const stats = ref({
    contacts: 0,
    companies: 0,
    deals: 0,
    tasks: 0,
});

const circumference = 2 * Math.PI * 82;

const dealStatus = computed(() => {
    const deals = dealsStore.deals ?? [];

    const total = deals.length;

    const won = deals.filter(deal => {
        return Boolean(deal.is_won);
    }).length;

    const lost = deals.filter(deal => {
        return Boolean(deal.is_lost);
    }).length;

    const active = Math.max(0, total - won - lost);

    const items = [
        {
            key: 'active',
            label: 'Active Deals',
            count: active,
            color: '#6366f1',
        },
        {
            key: 'won',
            label: 'Won Deals',
            count: won,
            color: '#10b981',
        },
        {
            key: 'lost',
            label: 'Lost Deals',
            count: lost,
            color: '#f43f5e',
        },
    ].map(item => ({
        ...item,
        percentage: total > 0
            ? Math.round((item.count / total) * 100)
            : 0,
    }));

    return {
        total,
        items,
    };
});

const dealStatusSegments = computed(() => {
    let offset = 0;

    return dealStatus.value.items.map(item => {
        const length = dealStatus.value.total > 0
            ? (item.count / dealStatus.value.total) * circumference
            : 0;

        const segment = {
            ...item,
            length,
            offset,
        };

        offset += length;

        return segment;
    });
});

onMounted(async () => {
    try {
        await companiesStore.fetchCompanies();
        stats.value.companies = companiesStore.companies.length;
    } catch (error) {
        console.error('Companies loading error:', error);
    }

    try {
        await contactsStore.fetchContacts();
        stats.value.contacts = contactsStore.contacts.length;
    } catch (error) {
        console.error('Contacts loading error:', error);
    }

    try {
        await dealsStore.fetchDeals();
        stats.value.deals = dealsStore.deals.length;
    } catch (error) {
        console.error('Deals loading error:', error);
    }

    try {
        await tasksStore.fetchTasks();
        stats.value.tasks = tasksStore.tasks.length;
    } catch (error) {
        console.error('Tasks loading error:', error);
    }
});
</script>
