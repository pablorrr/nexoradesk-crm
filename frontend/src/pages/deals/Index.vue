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
                        v-if="activeView === 'active'"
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

            <!-- View switcher -->

            <div class="mb-6 flex items-center gap-2">

                <button
                    type="button"
                    @click="switchView('active')"
                    :class="[
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        activeView === 'active'
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100'
                    ]"
                >
                    Active
                </button>

                <button
                    type="button"
                    @click="switchView('deleted')"
                    :class="[
                        'rounded-xl px-4 py-2 text-sm font-semibold transition',
                        activeView === 'deleted'
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100'
                    ]"
                >
                    Deleted
                </button>

            </div>

            <!-- Bulk actions -->

            <div
                v-if="activeView === 'active' && selectedDealIds.length > 0"
                class="
                    mb-6
                    flex
                    items-center
                    justify-between
                    rounded-xl
                    border
                    border-slate-200
                    bg-white
                    px-5
                    py-4
                    shadow-sm
                "
            >

                <div class="text-sm font-medium text-slate-700">
                    Selected: {{ selectedDealIds.length }}
                </div>

                <button
                    type="button"
                    @click="bulkDelete"
                    class="
                        rounded-lg
                        bg-red-600
                        px-4
                        py-2
                        text-sm
                        font-semibold
                        text-white
                        hover:bg-red-700
                        transition
                    "
                >
                    Delete selected
                </button>

            </div>

            <!-- Loading -->

            <div
                v-if="loading"
                class="crm-card p-10 text-center animate-pulse"
            >

                Loading deals...

            </div>

            <!-- Empty active -->

            <div
                v-else-if="activeView === 'active' && deals.length === 0"
                class="crm-card p-10 text-center text-slate-500"
            >

                No deals found

            </div>

            <!-- Empty deleted -->

            <div
                v-else-if="activeView === 'deleted' && deletedDeals.length === 0"
                class="crm-card p-10 text-center text-slate-500"
            >

                No deleted deals found

            </div>

            <!-- Active deals -->

            <div
                v-else-if="activeView === 'active'"
                class="crm-card overflow-hidden"
            >

                <!-- Select all -->

                <div
                    class="
                        flex
                        items-center
                        gap-3
                        border-b
                        border-slate-100
                        bg-slate-50
                        px-6
                        py-4
                    "
                >

                    <input
                        type="checkbox"
                        :checked="allDealsSelected"
                        :indeterminate="someDealsSelected"
                        @change="toggleSelectAll"
                        class="h-4 w-4 rounded border-slate-300"
                    />

                    <span class="text-sm font-medium text-slate-600">
                        Select all
                    </span>

                </div>

                <!-- Deal cards -->

                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2
                        xl:grid-cols-4
                        gap-6
                        p-6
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
                            relative
                        "
                    >

                        <!-- Checkbox -->

                        <div class="absolute left-4 top-4 z-10">

                            <input
                                v-model="selectedDealIds"
                                :value="deal.id"
                                type="checkbox"
                                class="h-4 w-4 rounded border-slate-300"
                            />

                        </div>

                        <!-- Top -->

                        <div
                            class="
                                flex
                                items-start
                                justify-between
                                gap-3
                                pl-6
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
                                gap-2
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

            </div>

            <!-- Deleted deals -->

            <div
                v-else
                class="crm-card overflow-hidden"
            >

                <div
                    class="
                        grid
                        grid-cols-1
                        md:grid-cols-2
                        xl:grid-cols-4
                        gap-6
                        p-6
                    "
                >

                    <div
                        v-for="deal in deletedDeals"
                        :key="deal.id"
                        class="
                            crm-card
                            p-6
                            group
                            animate-fade-up
                            relative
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

                            <span
                                class="
                                    shrink-0
                                    rounded-full
                                    bg-slate-100
                                    px-3
                                    py-1
                                    text-xs
                                    font-semibold
                                    text-slate-500
                                "
                            >

                                Deleted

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

                            <p
                                class="
                                    mt-2
                                    text-3xl
                                    font-bold
                                    text-slate-900
                                "
                            >

                                ${{ deal.value }}

                            </p>

                        </div>

                        <!-- Deleted date -->

                        <div
                            v-if="deal.deleted_at"
                            class="mt-4 text-xs text-slate-400"
                        >

                            Deleted:
                            {{ formatDate(deal.deleted_at) }}

                        </div>

                        <!-- Restore -->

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

                            <button
                                type="button"
                                @click="restoreDeal(deal.id)"
                                class="
                                    inline-flex
                                    items-center
                                    gap-2
                                    rounded-xl
                                    bg-green-50
                                    px-4
                                    py-2
                                    text-sm
                                    font-semibold
                                    text-green-600
                                    hover:bg-green-600
                                    hover:text-white
                                    transition
                                "
                            >

                                Restore

                            </button>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Delete confirmation modal -->

            <ConfirmModal
                v-model="showBulkDeleteModal"
                title="Delete selected deals?"
                :message="bulkDeleteModalMessage"
                confirm-text="Delete"
                cancel-text="Cancel"
                type="danger"
                @confirm="confirmBulkDelete"
            />

            <!-- Restore confirmation modal -->

            <ConfirmModal
                v-model="showRestoreModal"
                title="Restore deal?"
                :message="restoreModalMessage"
                confirm-text="Restore"
                cancel-text="Cancel"
                type="restore"
                @confirm="confirmRestore"
            />

        </main>

    </div>

</template>

<script setup>

import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import ConfirmModal from '../../components/ConfirmModal.vue';

import { useDealsStore } from '../../stores/deals';
import { useToastStore } from '../../stores/toast';

const dealsStore = useDealsStore();
const toast = useToastStore();

const {
    deals,
    deletedDeals,
    loading
} = storeToRefs(dealsStore);

const activeView = ref('active');

const selectedDealIds = ref([]);

/*
|--------------------------------------------------------------------------
| Confirmation modal state
|--------------------------------------------------------------------------
*/

const showBulkDeleteModal = ref(false);
const showRestoreModal = ref(false);

const restoreDealId = ref(null);

const bulkDeleteModalMessage = ref('');
const restoreModalMessage = ref('');

const allDealsSelected = computed(() => {

    return (
        deals.value.length > 0 &&
        selectedDealIds.value.length === deals.value.length
    );

});

const someDealsSelected = computed(() => {

    return (
        selectedDealIds.value.length > 0 &&
        selectedDealIds.value.length < deals.value.length
    );

});

function toggleSelectAll() {

    if (allDealsSelected.value) {

        selectedDealIds.value = [];

        return;

    }

    selectedDealIds.value = deals.value.map(
        deal => deal.id
    );

}

async function switchView(view) {

    activeView.value = view;

    selectedDealIds.value = [];

    try {

        if (view === 'deleted') {

            await dealsStore.fetchDeletedDeals();

        } else {

            await dealsStore.fetchDeals();

        }

    } catch (error) {

        console.error(
            `Error loading ${view} deals:`,
            error
        );

        toast.error(
            view === 'deleted'
                ? 'Failed to load deleted deals.'
                : 'Failed to load deals.'
        );

    }

}

/*
|--------------------------------------------------------------------------
| Bulk Delete
|--------------------------------------------------------------------------
*/

function bulkDelete() {

    if (selectedDealIds.value.length === 0) {
        return;
    }

    const count = selectedDealIds.value.length;

    bulkDeleteModalMessage.value =
        `Are you sure you want to delete ${count} selected deal${count === 1 ? '' : 's'}?`;

    showBulkDeleteModal.value = true;

}

async function confirmBulkDelete() {

    const ids = [...selectedDealIds.value];

    if (ids.length === 0) {
        return;
    }

    try {

        const count = ids.length;

        await dealsStore.bulkDeleteDeals(ids);

        toast.success(
            `${count} ${
                count === 1
                    ? 'deal'
                    : 'deals'
            } deleted successfully.`
        );

        selectedDealIds.value = [];

    } catch (error) {

        console.error(
            'Error bulk deleting deals:',
            error
        );

        toast.error('Failed to delete selected deals.');

    }

}

/*
|--------------------------------------------------------------------------
| Restore
|--------------------------------------------------------------------------
*/

function restoreDeal(id) {

    restoreDealId.value = id;

    const deal = deletedDeals.value.find(
        deal => deal.id === id
    );

    const dealName = deal?.name || 'this deal';

    restoreModalMessage.value =
        `Are you sure you want to restore ${dealName}?`;

    showRestoreModal.value = true;

}

async function confirmRestore() {

    if (!restoreDealId.value) {
        return;
    }

    const id = restoreDealId.value;

    try {

        await dealsStore.restoreDeal(id);

        toast.success('Deal restored successfully.');

        restoreDealId.value = null;

    } catch (error) {

        console.error(
            'Error restoring deal:',
            error
        );

        toast.error('Failed to restore deal.');

    }

}

function formatDate(date) {

    if (!date) {
        return '';
    }

    return new Date(date).toLocaleString();

}

onMounted(async () => {

    try {

        await dealsStore.fetchDeals();

    } catch (error) {

        console.error(
            'Error loading deals:',
            error
        );

        toast.error('Failed to load deals.');

    }

});

</script>
