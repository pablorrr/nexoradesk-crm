<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation/>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Companies
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Manage all companies connected with your CRM.
                        </p>

                    </div>

                    <router-link
                        v-if="!showDeleted"
                        to="/companies/create"
                        class="
                        hidden md:flex
                        items-center gap-2
                        rounded-xl
                        bg-indigo-600
                        px-5 py-3
                        text-white
                        font-medium
                        shadow-lg
                        shadow-indigo-200
                        hover:bg-indigo-700
                        hover:-translate-y-0.5
                        transition
                        "
                    >

                        <span class="text-xl">
                            +
                        </span>

                        Add Company

                    </router-link>

                </div>

            </div>


            <!-- View Switcher -->

            <div class="mb-6 flex items-center gap-2">

                <button
                    type="button"
                    @click="switchToActive"
                    :class="
                        !showDeleted
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-50'
                    "
                    class="
                    rounded-lg
                    px-4
                    py-2
                    text-sm
                    font-medium
                    transition
                    "
                >
                    Active Companies
                </button>

                <button
                    type="button"
                    @click="switchToDeleted"
                    :class="
                        showDeleted
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-50'
                    "
                    class="
                    rounded-lg
                    px-4
                    py-2
                    text-sm
                    font-medium
                    transition
                    "
                >
                    Deleted Companies
                </button>

            </div>


            <!-- Bulk Actions -->

            <div
                v-if="!showDeleted && selectedCompanyIds.length > 0"
                class="
                mb-4
                flex
                items-center
                justify-between
                gap-4
                rounded-xl
                border
                border-slate-200
                bg-white
                px-5
                py-3
                "
            >

                <div class="text-sm text-slate-600">

                    <span class="font-semibold text-slate-900">
                        {{ selectedCompanyIds.length }}
                    </span>

                    compan{{ selectedCompanyIds.length === 1 ? 'y' : 'ies' }}
                    selected

                </div>

                <button
                    type="button"
                    @click="bulkDeleteCompanies"
                    class="
                    inline-flex
                    items-center
                    rounded-lg
                    bg-red-50
                    px-4
                    py-2
                    text-sm
                    font-medium
                    text-red-600
                    hover:bg-red-600
                    hover:text-white
                    transition
                    "
                >

                    Delete selected

                </button>

            </div>


            <!-- Companies Table -->

            <div class="crm-card p-6 animate-fade-up">

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead>

                        <tr class="border-b border-slate-200">

                            <!-- Select -->

                            <th
                                v-if="!showDeleted"
                                class="w-[5%] px-4 py-4 text-center"
                            >

                                <input
                                    type="checkbox"
                                    :checked="allCompaniesSelected"
                                    :indeterminate="someCompaniesSelected"
                                    :disabled="currentCompanies.length === 0"
                                    @change="toggleSelectAll"
                                    class="
                                        h-4
                                        w-4
                                        rounded
                                        border-slate-300
                                        text-indigo-600
                                        focus:ring-indigo-500
                                        "
                                    aria-label="Select all companies"
                                >

                            </th>


                            <!-- Name -->

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Name
                            </th>


                            <!-- Website -->

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Website
                            </th>


                            <!-- Industry -->

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Industry
                            </th>


                            <!-- Date -->

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                {{ showDeleted ? 'Deleted At' : '' }}
                            </th>


                            <!-- Actions -->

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
                                :colspan="showDeleted ? 5 : 6"
                                class="py-10 text-center text-slate-500"
                            >

                                <div class="animate-pulse">
                                    Loading companies...
                                </div>

                            </td>

                        </tr>


                        <!-- Empty -->

                        <tr
                            v-else-if="currentCompanies.length === 0"
                        >

                            <td
                                :colspan="showDeleted ? 5 : 6"
                                class="py-10 text-center text-slate-500"
                            >

                                {{ showDeleted
                                ? 'No deleted companies found'
                                : 'No companies found'
                                }}

                            </td>

                        </tr>


                        <!-- Data -->

                        <tr
                            v-for="company in currentCompanies"
                            :key="company.id"
                            class="
                                border-b
                                border-slate-100
                                hover:bg-slate-50
                                transition
                                group
                                "
                        >

                            <!-- Select -->

                            <td
                                v-if="!showDeleted"
                                class="px-4 py-5 text-center"
                            >

                                <input
                                    type="checkbox"
                                    :value="company.id"
                                    v-model="selectedCompanyIds"
                                    class="
                                        h-4
                                        w-4
                                        rounded
                                        border-slate-300
                                        text-indigo-600
                                        focus:ring-indigo-500
                                        "
                                    :aria-label="`Select company ${company.name}`"
                                >

                            </td>


                            <!-- Name -->

                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="
                                            h-10
                                            w-10
                                            rounded-xl
                                            bg-indigo-100
                                            flex
                                            items-center
                                            justify-center
                                            text-indigo-600
                                            font-bold
                                            "
                                    >

                                        {{ company.name?.charAt(0)?.toUpperCase() || '?' }}

                                    </div>

                                    <div>

                                        <p
                                            class="
                                                text-sm
                                                font-semibold
                                                text-slate-900
                                                "
                                        >

                                            {{ company.name }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            <!-- Website -->

                            <td
                                class="
                                    px-6
                                    py-5
                                    text-sm
                                    text-slate-500
                                    "
                            >

                                    <span v-if="company.website">
                                        {{ company.website }}
                                    </span>

                                <span v-else>
                                        -
                                    </span>

                            </td>


                            <!-- Industry -->

                            <td class="px-6 py-5">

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

                                        {{ company.industry || 'Other' }}

                                    </span>

                            </td>


                            <!-- Deleted At -->

                            <td
                                class="
                                    px-6
                                    py-5
                                    text-sm
                                    text-slate-500
                                    "
                            >

                                    <span v-if="showDeleted">
                                        {{ formatDate(company.deleted_at) }}
                                    </span>

                                <span v-else>
                                        -
                                    </span>

                            </td>


                            <!-- Actions -->

                            <td
                                class="
                                    px-6
                                    py-5
                                    text-right
                                    "
                            >

                                <div class="flex items-center justify-end gap-2">

                                    <!-- Active actions -->

                                    <template v-if="!showDeleted">

                                        <router-link
                                            :to="`/companies/${company.id}`"
                                            class="
                                                inline-flex
                                                rounded-xl
                                                bg-indigo-50
                                                px-4
                                                py-2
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


                                        <button
                                            type="button"
                                            @click="deleteCompany(company.id)"
                                            class="
                                                inline-flex
                                                rounded-xl
                                                bg-red-50
                                                px-4
                                                py-2
                                                text-sm
                                                font-medium
                                                text-red-600
                                                hover:bg-red-600
                                                hover:text-white
                                                transition
                                                "
                                        >

                                            Delete

                                        </button>

                                    </template>


                                    <!-- Deleted actions -->

                                    <template v-else>

                                        <button
                                            type="button"
                                            @click="restoreCompany(company.id)"
                                            class="
                                                inline-flex
                                                rounded-xl
                                                bg-emerald-50
                                                px-4
                                                py-2
                                                text-sm
                                                font-medium
                                                text-emerald-600
                                                hover:bg-emerald-600
                                                hover:text-white
                                                transition
                                                "
                                        >

                                            Restore

                                        </button>

                                    </template>

                                </div>

                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>


    <!-- Delete confirmation modal -->

    <ConfirmModal
        v-model="showDeleteModal"
        title="Delete company?"
        :message="deleteModalMessage"
        confirm-text="Delete"
        cancel-text="Cancel"
        type="danger"
        @confirm="confirmDelete"
    />


    <!-- Bulk delete confirmation modal -->

    <ConfirmModal
        v-model="showBulkDeleteModal"
        title="Delete selected companies?"
        :message="bulkDeleteModalMessage"
        confirm-text="Delete"
        cancel-text="Cancel"
        type="danger"
        @confirm="confirmBulkDelete"
    />


    <!-- Restore confirmation modal -->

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

        console.error(
            'Error loading deleted companies:',
            error
        );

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

        console.error(
            'Error deleting company:',
            error
        );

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

        console.error(
            'Error bulk deleting companies:',
            error
        );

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

        console.error(
            'Error restoring company:',
            error
        );

        toast.error('Failed to restore company.');

    }

}

</script>
