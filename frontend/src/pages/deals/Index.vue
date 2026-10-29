<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Header -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.18em] text-indigo-600">
                            CRM / Sales
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Deals Pipeline
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Manage your sales opportunities and revenue pipeline.
                        </p>
                    </div>

                    <router-link
                        v-if="activeView === 'active'"
                        to="/deals/create"
                        class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-600/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:self-auto"
                    >
                        <span class="text-xl">+</span>
                        New Deal
                    </router-link>
                </div>
            </header>

            <!-- View switcher -->
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="inline-flex w-full rounded-xl border border-slate-200 bg-white p-1 shadow-sm sm:w-auto">
                    <button
                        type="button"
                        @click="switchView('active')"
                        :class="[
                            'flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none',
                            activeView === 'active'
                                ? 'bg-slate-900 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        Active
                    </button>

                    <button
                        type="button"
                        @click="switchView('deleted')"
                        :class="[
                            'flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none',
                            activeView === 'deleted'
                                ? 'bg-slate-900 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        Deleted
                    </button>
                </div>

                <!-- Active deals layout switcher -->
                <div
                    v-if="activeView === 'active'"
                    class="flex items-center rounded-xl border border-slate-200 bg-white p-1 shadow-sm"
                >
                    <button
                        type="button"
                        @click="activeLayout = 'list'"
                        :class="[
                            'rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                            activeLayout === 'list'
                                ? 'bg-slate-900 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        List
                    </button>

                    <button
                        type="button"
                        @click="activeLayout = 'pipeline'"
                        :class="[
                            'rounded-lg px-4 py-2.5 text-sm font-semibold transition',
                            activeLayout === 'pipeline'
                                ? 'bg-slate-900 text-white shadow-sm'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        Pipeline
                    </button>
                </div>
            </div>

            <!-- Bulk actions -->
            <div
                v-if="activeView === 'active' && activeLayout === 'list' && selectedDealIds.length > 0"
                class="mb-5 flex flex-col gap-3 rounded-2xl border border-indigo-100 bg-indigo-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-indigo-100">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M5 6h14v14H5zM9 6V4h6v2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900">
                            {{ selectedDealIds.length }}
                            {{ selectedDealIds.length === 1 ? 'deal selected' : 'deals selected' }}
                        </p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Selected deals can be moved to Deleted.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="bulkDelete"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                >
                    Delete selected
                </button>
            </div>

            <!-- Loading -->
            <div
                v-if="loading || stagesLoading"
                class="rounded-2xl border border-slate-200/80 bg-white px-6 py-16 text-center shadow-sm animate-pulse"
            >
                Loading deals...
            </div>

            <template v-else>

                <!-- Empty active -->
                <div
                    v-if="activeView === 'active' && deals.length === 0"
                    class="rounded-2xl border border-slate-200/80 bg-white px-6 py-16 text-center text-slate-500 shadow-sm"
                >
                    <p class="text-lg font-semibold text-slate-700">
                        No deals found
                    </p>

                    <p class="mt-2 text-sm">
                        Create your first deal to start building your pipeline.
                    </p>
                </div>

                <!-- Active deals -->
                <template v-else-if="activeView === 'active'">

                    <!-- LIST VIEW -->
                    <div
                        v-if="activeLayout === 'list'"
                        class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
                    >
                        <!-- Select all -->
                        <div class="flex items-center gap-3 border-b border-slate-100 bg-slate-50 px-6 py-4">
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
                        <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2 xl:grid-cols-4">
                            <div
                                v-for="deal in deals"
                                :key="deal.id"
                                class="group relative rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md animate-fade-up"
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
                                <div class="flex items-start justify-between gap-3 pl-6">
                                    <div class="min-w-0">
                                        <h3 class="truncate text-lg font-bold text-slate-900 transition group-hover:text-indigo-600">
                                            {{ deal.name }}
                                        </h3>

                                        <p class="mt-2 truncate text-sm text-slate-500">
                                            {{ deal.contact?.first_name }}
                                            {{ deal.contact?.last_name }}
                                        </p>
                                    </div>

                                    <span
                                        class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold"
                                        :style="stageBadgeStyle(deal.stage)"
                                    >
                                        {{ deal.stage?.name || 'No Stage' }}
                                    </span>
                                </div>

                                <!-- Value -->
                                <div class="mt-8 rounded-2xl bg-slate-50 p-4">
                                    <p class="text-xs uppercase tracking-wide text-slate-400">
                                        Deal Value
                                    </p>

                                    <div class="mt-2 flex items-end justify-between gap-2">
                                        <p class="text-2xl font-bold text-slate-900">
                                            {{ formatCurrency(deal.value, deal.currency) }}
                                        </p>

                                        <p class="text-sm font-semibold text-indigo-600">
                                            {{ deal.probability ?? 0 }}%
                                        </p>
                                    </div>
                                </div>

                                <!-- Probability -->
                                <div class="mt-5">
                                    <div class="mb-2 flex justify-between text-xs text-slate-400">
                                        <span>Probability</span>
                                        <span>{{ deal.probability ?? 0 }}%</span>
                                    </div>

                                    <div class="h-2 overflow-hidden rounded-full bg-slate-200">
                                        <div
                                            class="h-full rounded-full bg-indigo-600 transition-all"
                                            :style="{ width: `${deal.probability || 0}%` }"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-5">
                                    <router-link
                                        :to="`/deals/${deal.id}`"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                    >
                                        View
                                        <span class="text-base">→</span>
                                    </router-link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PIPELINE VIEW -->
                    <div
                        v-else
                        class="overflow-x-auto pb-4"
                    >
                        <div
                            v-if="dealStages.length === 0"
                            class="rounded-2xl border border-slate-200/80 bg-white px-6 py-16 text-center text-slate-500 shadow-sm"
                        >
                            No deal stages found.
                        </div>

                        <div
                            v-else
                            class="flex min-h-[420px] items-start gap-5"
                        >
                            <section
                                v-for="stage in dealStages"
                                :key="stage.id"
                                class="w-[290px] min-w-[290px] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100/70"
                            >
                                <!-- Column header -->
                                <div class="border-b border-slate-200 bg-white p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-2">
                                            <span
                                                class="h-3 w-3 shrink-0 rounded-full"
                                                :style="{ backgroundColor: stage.color || '#6366f1' }"
                                            ></span>

                                            <h2 class="truncate font-bold text-slate-800">
                                                {{ stage.name }}
                                            </h2>
                                        </div>

                                        <span class="flex h-7 min-w-7 items-center justify-center rounded-lg bg-slate-100 px-2 text-xs font-bold text-slate-600">
                                            {{ dealsForStage(stage.id).length }}
                                        </span>
                                    </div>

                                    <p class="mt-3 text-lg font-bold text-slate-900">
                                        {{ formatCurrency(stageTotal(stage.id), stageCurrency(stage.id)) }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Total deal value
                                    </p>
                                </div>

                                <!-- Column deals -->
                                <div class="space-y-3 p-3">
                                    <article
                                        v-for="deal in dealsForStage(stage.id)"
                                        :key="deal.id"
                                        class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md"
                                    >
                                        <div class="flex items-start justify-between gap-2">
                                            <router-link
                                                :to="`/deals/${deal.id}`"
                                                class="min-w-0 text-sm font-bold text-slate-900 transition hover:text-indigo-600"
                                            >
                                                <span class="break-words">
                                                    {{ deal.name }}
                                                </span>
                                            </router-link>

                                            <span class="shrink-0 text-xs font-semibold text-indigo-600">
                                                {{ deal.probability ?? 0 }}%
                                            </span>
                                        </div>

                                        <p class="mt-2 truncate text-xs text-slate-500">
                                            <template v-if="deal.contact">
                                                {{ deal.contact.first_name }}
                                                {{ deal.contact.last_name }}
                                            </template>
                                            <template v-else>
                                                No contact
                                            </template>
                                        </p>

                                        <div class="mt-4 flex items-center justify-between gap-2">
                                            <span class="text-base font-bold text-slate-900">
                                                {{ formatCurrency(deal.value, deal.currency) }}
                                            </span>

                                            <router-link
                                                :to="`/deals/${deal.id}`"
                                                class="text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                                            >
                                                View →
                                            </router-link>
                                        </div>

                                        <!-- Change stage -->
                                        <div class="mt-4 border-t border-slate-100 pt-3">
                                            <label
                                                :for="`stage-${deal.id}`"
                                                class="mb-1.5 block text-xs font-medium text-slate-500"
                                            >
                                                Move to stage
                                            </label>

                                            <select
                                                :id="`stage-${deal.id}`"
                                                :value="deal.deal_stage_id ?? deal.stage?.id ?? ''"
                                                :disabled="updatingDealId === deal.id"
                                                @change="changeDealStage(deal, $event)"
                                                class="w-full rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-xs text-slate-700 outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 disabled:cursor-wait disabled:opacity-60"
                                            >
                                                <option
                                                    v-for="option in dealStages"
                                                    :key="option.id"
                                                    :value="option.id"
                                                >
                                                    {{ option.name }}
                                                </option>
                                            </select>

                                            <p
                                                v-if="updatingDealId === deal.id"
                                                class="mt-2 text-xs text-indigo-600"
                                            >
                                                Updating stage...
                                            </p>
                                        </div>
                                    </article>

                                    <!-- Empty column -->
                                    <div
                                        v-if="dealsForStage(stage.id).length === 0"
                                        class="rounded-xl border border-dashed border-slate-300 px-3 py-8 text-center"
                                    >
                                        <p class="text-sm text-slate-400">
                                            No deals in this stage
                                        </p>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </template>

                <!-- Empty deleted -->
                <div
                    v-else-if="deletedDeals.length === 0"
                    class="rounded-2xl border border-slate-200/80 bg-white px-6 py-16 text-center text-slate-500 shadow-sm"
                >
                    No deleted deals found
                </div>

                <!-- Deleted deals -->
                <div
                    v-else
                    class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"
                >
                    <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2 xl:grid-cols-4">
                        <div
                            v-for="deal in deletedDeals"
                            :key="deal.id"
                            class="group relative rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md animate-fade-up"
                        >
                            <!-- Top -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="truncate text-lg font-bold text-slate-900">
                                        {{ deal.name }}
                                    </h3>

                                    <p class="mt-2 truncate text-sm text-slate-500">
                                        {{ deal.contact?.first_name }}
                                        {{ deal.contact?.last_name }}
                                    </p>
                                </div>

                                <span class="shrink-0 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                    Deleted
                                </span>
                            </div>

                            <!-- Value -->
                            <div class="mt-8 rounded-2xl bg-slate-50 p-4">
                                <p class="text-xs uppercase tracking-wide text-slate-400">
                                    Deal Value
                                </p>

                                <p class="mt-2 text-2xl font-bold text-slate-900">
                                    {{ formatCurrency(deal.value, deal.currency) }}
                                </p>
                            </div>

                            <!-- Deleted date -->
                            <div
                                v-if="deal.deleted_at"
                                class="mt-4 text-xs text-slate-400"
                            >
                                Deleted: {{ formatDate(deal.deleted_at) }}
                            </div>

                            <!-- Restore -->
                            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                                <button
                                    type="button"
                                    @click="restoreDeal(deal.id)"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:border-emerald-600 hover:bg-emerald-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
                                >
                                    Restore
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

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
import { useDealStagesStore } from '../../stores/dealStages';
import { useToastStore } from '../../stores/toast';

const dealsStore = useDealsStore();
const dealStagesStore = useDealStagesStore();
const toast = useToastStore();

const {
    deals,
    deletedDeals,
    loading,
} = storeToRefs(dealsStore);

const {
    dealStages,
    loading: stagesLoading,
} = storeToRefs(dealStagesStore);

const activeView = ref('active');
const activeLayout = ref('list');

const selectedDealIds = ref([]);
const updatingDealId = ref(null);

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

/*
|--------------------------------------------------------------------------
| Selection
|--------------------------------------------------------------------------
*/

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

    selectedDealIds.value = deals.value.map(deal => deal.id);
}

/*
|--------------------------------------------------------------------------
| View switching
|--------------------------------------------------------------------------
*/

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
        console.error(`Error loading ${view} deals:`, error);

        toast.error(
            view === 'deleted'
                ? 'Failed to load deleted deals.'
                : 'Failed to load deals.'
        );
    }
}

/*
|--------------------------------------------------------------------------
| Pipeline helpers
|--------------------------------------------------------------------------
*/

function dealsForStage(stageId) {
    return deals.value.filter(deal => {
        const dealStageId = deal.deal_stage_id ?? deal.stage?.id;

        return Number(dealStageId) === Number(stageId);
    });
}

function stageTotal(stageId) {
    return dealsForStage(stageId).reduce((total, deal) => {
        return total + (Number(deal.value) || 0);
    }, 0);
}

function stageCurrency(stageId) {
    const stageDeals = dealsForStage(stageId);

    if (stageDeals.length === 0) {
        return 'USD';
    }

    const currencies = [
        ...new Set(
            stageDeals.map(deal => deal.currency || 'USD')
        ),
    ];

    // Do not combine different currencies into one misleading total.
    if (currencies.length > 1) {
        return null;
    }

    return currencies[0];
}

function formatCurrency(value, currency = 'USD') {
    if (!currency) {
        return 'Multiple currencies';
    }

    try {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency,
            maximumFractionDigits: 2,
        }).format(Number(value) || 0);
    } catch {
        return `${currency} ${(Number(value) || 0).toFixed(2)}`;
    }
}

function stageBadgeStyle(stage) {
    const color = stage?.color;

    if (!color) {
        return {
            backgroundColor: '#dcfce7',
            color: '#15803d',
        };
    }

    return {
        backgroundColor: `${color}20`,
        color,
    };
}

/*
|--------------------------------------------------------------------------
| Change deal stage
|--------------------------------------------------------------------------
*/

async function changeDealStage(deal, event) {
    const stageId = Number(event.target.value);
    const currentStageId = Number(
        deal.deal_stage_id ?? deal.stage?.id
    );

    if (!stageId || stageId === currentStageId) {
        return;
    }

    if (updatingDealId.value !== null) {
        return;
    }

    updatingDealId.value = deal.id;

    try {
        await dealsStore.updateDealStage(deal.id, stageId);

        toast.success('Deal stage updated successfully.');
    } catch (error) {
        console.error('Error updating deal stage:', error);

        toast.error('Failed to update deal stage.');

        // Restore the selection to the deal's current stage.
        event.target.value = String(currentStageId);
    } finally {
        updatingDealId.value = null;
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
            `${count} ${count === 1 ? 'deal' : 'deals'} deleted successfully.`
        );

        selectedDealIds.value = [];
    } catch (error) {
        console.error('Error bulk deleting deals:', error);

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
        item => Number(item.id) === Number(id)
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
        console.error('Error restoring deal:', error);

        toast.error('Failed to restore deal.');
    }
}

/*
|--------------------------------------------------------------------------
| Formatting
|--------------------------------------------------------------------------
*/

function formatDate(date) {
    if (!date) {
        return '';
    }

    return new Date(date).toLocaleString();
}

/*
|--------------------------------------------------------------------------
| Initial data
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    try {
        await Promise.all([
            dealsStore.fetchDeals(),
            dealStagesStore.fetchDealStages(),
        ]);
    } catch (error) {
        console.error('Error loading deals pipeline:', error);

        toast.error('Failed to load deals or deal stages.');
    }
});
</script>
