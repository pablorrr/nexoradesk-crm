<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Directory
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Companies
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Manage and organize all companies connected with your CRM.
                        </p>
                    </div>

                    <router-link
                        v-if="!showDeleted"
                        to="/companies/create"
                        class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:self-auto"
                    >
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 5v14m-7-7h14"
                            />
                        </svg>

                        Add Company
                    </router-link>
                </div>
            </header>

            <!-- View Switcher -->
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="inline-flex w-full rounded-xl border border-slate-200 bg-white p-1 shadow-sm sm:w-auto">
                    <button
                        type="button"
                        @click="switchToActive"
                        :class="!showDeleted
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                        class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none"
                    >
                        <span class="inline-flex items-center justify-center gap-2">
                            <span
                                class="h-2 w-2 rounded-full"
                                :class="!showDeleted ? 'bg-emerald-400' : 'bg-slate-300'"
                            ></span>

                            Active Companies
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="switchToDeleted"
                        :class="showDeleted
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                        class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none"
                    >
                        <span class="inline-flex items-center justify-center gap-2">
                            <svg
                                class="h-4 w-4"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                                />
                            </svg>

                            Deleted Companies
                        </span>
                    </button>
                </div>

                <p class="text-sm text-slate-500">
                    <span class="font-semibold text-slate-900">
                        {{ currentCompanies.length }}
                    </span>

                    {{ currentCompanies.length === 1 ? 'company' : 'companies' }}
                    {{ showDeleted ? 'in Deleted' : 'in your directory' }}
                </p>
            </div>

            <!-- Bulk Actions -->
            <div
                v-if="!showDeleted && selectedCompanyIds.length > 0"
                class="mb-5 flex flex-col gap-3 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-indigo-100">
                        <svg
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12h6m-6 4h6M5 6h14v14H5zM9 6V4h6v2"
                            />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            {{ selectedCompanyIds.length }}
                            {{ selectedCompanyIds.length === 1 ? 'company selected' : 'companies selected' }}
                        </p>

                        <p class="mt-0.5 text-xs text-slate-500">
                            Selected companies can be moved to Deleted.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="bulkDeleteCompanies"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    <svg
                        class="h-4 w-4"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14"
                        />
                    </svg>

                    Delete selected
                </button>
            </div>

            <!-- Companies Table -->
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm animate-fade-up">

                <!-- Table Header -->
                <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-900">
                        {{ showDeleted ? 'Deleted companies' : 'Company directory' }}
                    </h2>

                    <p class="text-sm text-slate-500">
                        {{
                            showDeleted
                                ? 'Review deleted companies and restore them when needed.'
                                : 'An overview of the companies in your CRM.'
                        }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50/80">
                        <tr>
                            <!-- Select -->
                            <th
                                v-if="!showDeleted"
                                scope="col"
                                class="w-14 px-5 py-4 text-center"
                            >
                                <input
                                    type="checkbox"
                                    :checked="allCompaniesSelected"
                                    :indeterminate="someCompaniesSelected"
                                    :disabled="currentCompanies.length === 0"
                                    @change="toggleSelectAll"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-40"
                                    aria-label="Select all companies"
                                >
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Company
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Website
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Industry
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                {{ showDeleted ? 'Deleted At' : '' }}
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Actions
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                        <!-- Loading -->
                        <tr v-if="loading">
                            <td
                                :colspan="showDeleted ? 5 : 6"
                                class="px-6 py-16 text-center"
                            >
                                <div class="flex flex-col items-center justify-center">
                                    <svg
                                        class="h-8 w-8 animate-spin text-indigo-600"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        aria-hidden="true"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        />
                                        <path
                                            class="opacity-90"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"
                                        />
                                    </svg>

                                    <p class="mt-4 text-sm font-medium text-slate-600">
                                        Loading companies...
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Please wait a moment.
                                    </p>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty -->
                        <tr v-else-if="currentCompanies.length === 0">
                            <td
                                :colspan="showDeleted ? 5 : 6"
                                class="px-6 py-16 text-center"
                            >
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <svg
                                            class="h-7 w-7"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            aria-hidden="true"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01"
                                            />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-slate-900">
                                        {{ showDeleted ? 'No deleted companies' : 'No companies yet' }}
                                    </h3>

                                    <p class="mt-1 text-sm leading-6 text-slate-500">
                                        {{
                                            showDeleted
                                                ? 'Deleted companies will appear here. You can restore them when needed.'
                                                : 'Add your first company to start building your CRM directory.'
                                        }}
                                    </p>

                                    <router-link
                                        v-if="!showDeleted"
                                        to="/companies/create"
                                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    >
                                        <span class="text-lg leading-none">+</span>
                                        Add Company
                                    </router-link>
                                </div>
                            </td>
                        </tr>

                        <!-- Company Rows -->
                        <tr
                            v-for="company in currentCompanies"
                            v-else
                            :key="company.id"
                            class="group transition-colors duration-150 hover:bg-slate-50/80"
                        >
                            <!-- Select -->
                            <td
                                v-if="!showDeleted"
                                class="px-5 py-5 text-center"
                            >
                                <input
                                    type="checkbox"
                                    :value="company.id"
                                    v-model="selectedCompanyIds"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                    :aria-label="`Select company ${company.name}`"
                                >
                            </td>

                            <!-- Company Name -->
                            <td class="whitespace-nowrap px-5 py-5 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-violet-100 text-sm font-bold text-indigo-700"
                                    >
                                        {{ company.name?.charAt(0)?.toUpperCase() || '?' }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">
                                            {{ company.name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Company #{{ company.id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Website -->
                            <td class="px-5 py-5 sm:px-6">
                                <a
                                    v-if="company.website"
                                    :href="company.website.startsWith('http')
                                            ? company.website
                                            : `https://${company.website}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex max-w-[220px] items-center gap-1.5 truncate text-sm text-slate-600 transition hover:text-indigo-600"
                                >
                                        <span class="truncate">
                                            {{ company.website }}
                                        </span>

                                    <svg
                                        class="h-3.5 w-3.5 shrink-0 text-slate-400"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        aria-hidden="true"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M14 4h6v6m-11 4L20 4M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"
                                        />
                                    </svg>
                                </a>

                                <span
                                    v-else
                                    class="text-sm text-slate-400"
                                >
                                        —
                                    </span>
                            </td>

                            <!-- Industry -->
                            <td class="px-5 py-5 sm:px-6">
                                    <span
                                        class="inline-flex items-center rounded-lg border border-violet-100 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700"
                                    >
                                        {{ company.industry || 'Other' }}
                                    </span>
                            </td>

                            <!-- Deleted At -->
                            <td class="whitespace-nowrap px-5 py-5 text-sm text-slate-500 sm:px-6">
                                    <span v-if="showDeleted">
                                        {{ formatDate(company.deleted_at) }}
                                    </span>

                                <span v-else class="text-slate-300">
                                        —
                                    </span>
                            </td>

                            <!-- Actions -->
                            <td class="whitespace-nowrap px-5 py-5 text-right sm:px-6">
                                <div class="flex items-center justify-end gap-2">

                                    <!-- Active Actions -->
                                    <template v-if="!showDeleted">
                                        <router-link
                                            :to="`/companies/${company.id}`"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                                                />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            View
                                        </router-link>

                                        <button
                                            type="button"
                                            @click="deleteCompany(company.id)"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-transparent px-3 py-2 text-xs font-semibold text-red-600 transition hover:border-red-100 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14"
                                                />
                                            </svg>

                                            Delete
                                        </button>
                                    </template>

                                    <!-- Deleted Actions -->
                                    <template v-else>
                                        <button
                                            type="button"
                                            @click="restoreCompany(company.id)"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:border-emerald-600 hover:bg-emerald-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                aria-hidden="true"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M3 12a9 9 0 1 0 2.64-6.36M3 4v5h5m4-1v4l3 2"
                                                />
                                            </svg>

                                            Restore
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div
                    v-if="!loading && currentCompanies.length > 0"
                    class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
                >
                    <p class="text-xs text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700">
                            {{ currentCompanies.length }}
                        </span>
                        {{ currentCompanies.length === 1 ? 'company' : 'companies' }}
                    </p>

                    <p class="text-xs text-slate-400">
                        {{ showDeleted ? 'Deleted companies can be restored.' : 'Company directory' }}
                    </p>
                </div>
            </section>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <ConfirmModal
        v-model="showDeleteModal"
        title="Delete company?"
        :message="deleteModalMessage"
        confirm-text="Delete"
        cancel-text="Cancel"
        type="danger"
        @confirm="confirmDelete"
    />

    <!-- Bulk Delete Confirmation Modal -->
    <ConfirmModal
        v-model="showBulkDeleteModal"
        title="Delete selected companies?"
        :message="bulkDeleteModalMessage"
        confirm-text="Delete"
        cancel-text="Cancel"
        type="danger"
        @confirm="confirmBulkDelete"
    />

    <!-- Restore Confirmation Modal -->
    <ConfirmModal
        v-model="showRestoreModal"
        title="Restore company?"
        :message="restoreModalMessage"
        confirm-text="Restore"
        cancel-text="Cancel"
        type="restore"
        @confirm="confirmRestore"
    />
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import ConfirmModal from '../../components/ConfirmModal.vue';

import { useCompaniesStore } from '../../stores/companies';
import { useToastStore } from '../../stores/toast';

const companiesStore = useCompaniesStore();
const toast = useToastStore();

const {
    companies,
    deletedCompanies,
    loading,
} = storeToRefs(companiesStore);

const showDeleted = ref(false);
const selectedCompanyIds = ref([]);

/*
|--------------------------------------------------------------------------
| Confirmation modal state
|--------------------------------------------------------------------------
*/

const showDeleteModal = ref(false);
const showBulkDeleteModal = ref(false);
const showRestoreModal = ref(false);

const companyIdToDelete = ref(null);
const companyIdToRestore = ref(null);

const deleteModalMessage = ref(
    'The company will be moved to Deleted. You can restore it later.'
);

const bulkDeleteModalMessage = ref('');
const restoreModalMessage = ref('');

/*
|--------------------------------------------------------------------------
| Current companies
|--------------------------------------------------------------------------
*/

const currentCompanies = computed(() => {
    return showDeleted.value
        ? deletedCompanies.value
        : companies.value;
});

const allCompaniesSelected = computed(() => {
    return (
        currentCompanies.value.length > 0 &&
        selectedCompanyIds.value.length === currentCompanies.value.length
    );
});

const someCompaniesSelected = computed(() => {
    return (
        selectedCompanyIds.value.length > 0 &&
        selectedCompanyIds.value.length < currentCompanies.value.length
    );
});

onMounted(() => {
    companiesStore.fetchCompanies();
});

async function loadDeletedCompanies() {
    try {
        await companiesStore.fetchDeletedCompanies();
    } catch (error) {
        console.error('Error loading deleted companies:', error);
        toast.error('Failed to load deleted companies.');
    }
}

function switchToDeleted() {
    selectedCompanyIds.value = [];
    showDeleted.value = true;

    loadDeletedCompanies();
}

function switchToActive() {
    selectedCompanyIds.value = [];
    showDeleted.value = false;
}

function toggleSelectAll() {
    if (allCompaniesSelected.value) {
        selectedCompanyIds.value = [];
        return;
    }

    selectedCompanyIds.value = currentCompanies.value.map(
        company => company.id
    );
}

function formatDate(date) {
    if (!date) {
        return '-';
    }

    const value = new Date(date);

    if (Number.isNaN(value.getTime())) {
        return '-';
    }

    return value.toLocaleString('pl-PL');
}

/*
|--------------------------------------------------------------------------
| Single delete
|--------------------------------------------------------------------------
*/

function deleteCompany(id) {
    companyIdToDelete.value = id;
    showDeleteModal.value = true;
}

async function confirmDelete() {
    if (!companyIdToDelete.value) {
        return;
    }

    try {
        await companiesStore.deleteCompany(
            companyIdToDelete.value
        );

        toast.success('Company deleted successfully.');

        selectedCompanyIds.value = selectedCompanyIds.value.filter(
            companyId => companyId !== companyIdToDelete.value
        );

        companyIdToDelete.value = null;
    } catch (error) {
        console.error('Error deleting company:', error);
        toast.error('Failed to delete company.');
    }
}

/*
|--------------------------------------------------------------------------
| Bulk delete
|--------------------------------------------------------------------------
*/

function bulkDeleteCompanies() {
    if (selectedCompanyIds.value.length === 0) {
        return;
    }

    const count = selectedCompanyIds.value.length;

    bulkDeleteModalMessage.value =
        `You are about to move ${count} selected compan${count === 1 ? 'y' : 'ies'} to Deleted. ` +
        'You can restore them later.';

    showBulkDeleteModal.value = true;
}

async function confirmBulkDelete() {
    if (selectedCompanyIds.value.length === 0) {
        return;
    }

    try {
        const count = selectedCompanyIds.value.length;

        await companiesStore.bulkDeleteCompanies(
            selectedCompanyIds.value
        );

        toast.success(
            `${count} ${
                count === 1
                    ? 'company'
                    : 'companies'
            } deleted successfully.`
        );

        selectedCompanyIds.value = [];
    } catch (error) {
        console.error('Error bulk deleting companies:', error);
        toast.error('Failed to delete selected companies.');
    }
}

/*
|--------------------------------------------------------------------------
| Restore
|--------------------------------------------------------------------------
*/

/**
 * Otwiera modal potwierdzenia przywrócenia firmy.
 */
function restoreCompany(id) {
    companyIdToRestore.value = id;

    const company = currentCompanies.value.find(
        company => company.id === id
    );

    const companyName = company?.name || 'this company';

    restoreModalMessage.value =
        `Are you sure you want to restore ${companyName}?`;

    showRestoreModal.value = true;
}

/**
 * Wykonuje przywrócenie po potwierdzeniu.
 */
async function confirmRestore() {
    if (!companyIdToRestore.value) {
        return;
    }

    try {
        await companiesStore.restoreCompany(
            companyIdToRestore.value
        );

        toast.success('Company restored successfully.');

        companyIdToRestore.value = null;
    } catch (error) {
        console.error('Error restoring company:', error);
        toast.error('Failed to restore company.');
    }
}
</script>
