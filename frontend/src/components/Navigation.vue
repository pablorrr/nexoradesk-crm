<template>
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">

                <div class="flex">

                    <div class="flex-shrink-0 flex items-center">
                        <router-link
                            to="/"
                            class="text-xl font-bold text-gray-900"
                        >
                            CRM
                        </router-link>
                    </div>

                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">

                        <!-- Dashboard -->
                        <router-link
                            to="/"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Dashboard'
                            }"
                        >
                            Dashboard
                        </router-link>

                        <!-- Contacts -->
                        <router-link
                            to="/contacts"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Contacts'
                            }"
                        >
                            Contacts
                        </router-link>

                        <!-- Companies -->
                        <router-link
                            to="/companies"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Companies'
                            }"
                        >
                            Companies
                        </router-link>

                        <!-- Deals -->
                        <router-link
                            to="/deals"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Deals'
                            }"
                        >
                            Deals
                        </router-link>

                        <!-- Tasks -->
                        <router-link
                            to="/tasks"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Tasks'
                            }"
                        >
                            Tasks
                        </router-link>
                        <!-- Reports -->
                        <router-link
                            to="/reports"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Reports'
                            }"
                        >
                            Reports
                        </router-link>
                        <!-- Calendar -->
                        <router-link
                            to="/calendar"
                            class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                            :class="{
                                'border-indigo-500 text-gray-900':
                                    $route.name === 'Calendar'
                            }"
                        >
                            Calendar
                        </router-link>

                    </div>
                </div>

                <!-- Search + user -->
                <div class="flex items-center">

                    <div class="flex items-center space-x-4">

                        <!-- Global Search -->
                        <div class="relative hidden md:block w-64">

                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search..."
                                class="w-full border border-gray-300 rounded-md py-2 pl-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                @input="handleSearch"
                                @keydown.escape="clearSearch"
                            />

                            <span
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400"
                            >
                                🔍
                            </span>

                            <!-- Search results -->
                            <div
                                v-if="searchQuery.trim() && hasResults"
                                class="absolute z-50 mt-2 w-96 right-0 bg-white border border-gray-200 rounded-md shadow-lg overflow-hidden"
                            >

                                <!-- Companies -->
                                <div
                                    v-if="searchStore.results.companies.length"
                                >
                                    <div class="px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                        Companies
                                    </div>

                                    <button
                                        v-for="company in searchStore.results.companies"
                                        :key="`company-${company.id}`"
                                        type="button"
                                        class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100"
                                        @click="openCompany(company.id)"
                                    >
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ company.name }}
                                        </div>

                                        <div
                                            v-if="company.email"
                                            class="text-xs text-gray-500 mt-1"
                                        >
                                            {{ company.email }}
                                        </div>
                                    </button>
                                </div>

                                <!-- Contacts -->
                                <div
                                    v-if="searchStore.results.contacts.length"
                                >
                                    <div class="px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                        Contacts
                                    </div>

                                    <button
                                        v-for="contact in searchStore.results.contacts"
                                        :key="`contact-${contact.id}`"
                                        type="button"
                                        class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100"
                                        @click="openContact(contact.id)"
                                    >
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ contact.first_name }} {{ contact.last_name }}
                                        </div>

                                        <div
                                            v-if="contact.email"
                                            class="text-xs text-gray-500 mt-1"
                                        >
                                            {{ contact.email }}
                                        </div>
                                    </button>
                                </div>

                                <!-- Deals -->
                                <div
                                    v-if="searchStore.results.deals.length"
                                >
                                    <div class="px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                        Deals
                                    </div>

                                    <button
                                        v-for="deal in searchStore.results.deals"
                                        :key="`deal-${deal.id}`"
                                        type="button"
                                        class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100"
                                        @click="openDeal(deal.id)"
                                    >
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ deal.name }}
                                        </div>

                                        <div
                                            v-if="deal.company?.name"
                                            class="text-xs text-gray-500 mt-1"
                                        >
                                            {{ deal.company.name }}
                                        </div>
                                    </button>
                                </div>

                                <!-- Tasks -->
                                <div
                                    v-if="searchStore.results.tasks.length"
                                >
                                    <div class="px-4 py-2 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">
                                        Tasks
                                    </div>

                                    <button
                                        v-for="task in searchStore.results.tasks"
                                        :key="`task-${task.id}`"
                                        type="button"
                                        class="w-full text-left px-4 py-3 hover:bg-gray-50 border-b border-gray-100"
                                        @click="openTask(task.id)"
                                    >
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ task.title }}
                                        </div>

                                        <div
                                            v-if="task.company?.name"
                                            class="text-xs text-gray-500 mt-1"
                                        >
                                            {{ task.company.name }}
                                        </div>
                                    </button>
                                </div>

                            </div>

                            <!-- No results -->
                            <div
                                v-if="
                                    searchQuery.trim() &&
                                    !searchStore.loading &&
                                    !hasResults
                                "
                                class="absolute z-50 mt-2 w-96 right-0 bg-white border border-gray-200 rounded-md shadow-lg px-4 py-4 text-sm text-gray-500"
                            >
                                No results found.
                            </div>

                            <!-- Loading -->
                            <div
                                v-if="searchStore.loading"
                                class="absolute z-50 mt-2 w-96 right-0 bg-white border border-gray-200 rounded-md shadow-lg px-4 py-4 text-sm text-gray-500"
                            >
                                Searching...
                            </div>

                        </div>

                        <!-- User -->
                        <span class="text-sm text-gray-700">
                            {{ authStore.user?.name }}
                        </span>

                        <!-- Logout -->
                        <button
                            @click="handleLogout"
                            class="bg-white border border-gray-300 rounded-md py-2 px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            Logout
                        </button>

                    </div>
                </div>

            </div>
        </div>
    </nav>
</template>

<script setup>
import { computed, ref } from 'vue';

import { useAuthStore } from '../stores/auth';
import { useSearchStore } from '../stores/search';

import { useRouter } from 'vue-router';

import authApi from '../api/auth';

const authStore = useAuthStore();
const searchStore = useSearchStore();
const router = useRouter();

const searchQuery = ref('');

const hasResults = computed(() => {
    return (
        searchStore.results.companies.length > 0 ||
        searchStore.results.contacts.length > 0 ||
        searchStore.results.deals.length > 0 ||
        searchStore.results.tasks.length > 0
    );
});

let searchTimeout = null;

function handleSearch() {
    clearTimeout(searchTimeout);

    const query = searchQuery.value.trim();

    if (!query) {
        searchStore.clearResults();
        return;
    }

    searchTimeout = setTimeout(async () => {
        try {
            await searchStore.search(query);
        } catch (error) {
            console.error(
                'Search error:',
                error
            );
        }
    }, 300);
}

function clearSearch() {
    searchQuery.value = '';
    searchStore.clearResults();
}

function openCompany(id) {
    clearSearch();
    router.push(`/companies/${id}`);
}

function openContact(id) {
    clearSearch();
    router.push(`/contacts/${id}`);
}

function openDeal(id) {
    clearSearch();
    router.push(`/deals/${id}`);
}

function openTask(id) {
    clearSearch();
    router.push(`/tasks/${id}`);
}

async function handleLogout() {
    try {
        await authApi.logout();
    } catch (error) {
        console.error(
            'Logout error:',
            error
        );
    } finally {
        authStore.logout();
        router.push('/login');
    }
}
</script>
