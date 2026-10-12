<template>
    <div class="space-y-4">
        <div
            v-if="loading"
            class="py-6 text-center text-sm text-gray-500"
        >
            Loading activities...
        </div>

        <div
            v-else-if="error"
            class="py-6 text-center text-sm text-red-500"
        >
            {{ error }}
        </div>

        <div
            v-else-if="displayedActivities.length === 0"
            class="py-6 text-center text-sm text-gray-500"
        >
            No activities yet.
        </div>

        <div v-else class="relative">
            <div
                class="absolute bottom-2 left-4 top-2 w-px bg-gray-200"
                aria-hidden="true"
            ></div>

            <div class="space-y-6">
                <div
                    v-for="activity in displayedActivities"
                    :key="activity.id"
                    class="relative flex gap-4"
                >
                    <div
                        class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-gray-200"
                    >
                        <span
                            class="h-2.5 w-2.5 rounded-full bg-gray-400"
                        ></span>
                    </div>

                    <div class="min-w-0 flex-1 pb-1">
                        <div
                            class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm"
                        >
                            <div
                                class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between"
                            >
                                <p class="text-sm font-medium text-gray-900">
                                    {{ activity.description || activity.action }}
                                </p>

                                <span class="text-xs text-gray-400">
                                    {{ formatDate(activity.created_at) }}
                                </span>
                            </div>

                            <div
                                v-if="activity.action"
                                class="mt-2"
                            >
                                <span
                                    class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium capitalize text-gray-600"
                                >
                                    {{ formatAction(activity.action) }}
                                </span>
                            </div>

                            <!-- Czytelne zmiany -->
                            <div
                                v-if="getChanges(activity).length"
                                class="mt-4 space-y-3 border-t border-gray-100 pt-3"
                            >
                                <div
                                    v-for="change in getChanges(activity)"
                                    :key="change.field"
                                    class="text-sm"
                                >
                                    <p class="mb-1 font-medium text-gray-700">
                                        {{ change.label }}
                                    </p>

                                    <div
                                        class="flex flex-wrap items-center gap-2 text-xs"
                                    >
                                        <span
                                            class="break-all rounded-md bg-red-50 px-2.5 py-1.5 text-red-700"
                                        >
                                            {{ formatValue(change.oldValue) }}
                                        </span>

                                        <span class="text-gray-400">
                                            →
                                        </span>

                                        <span
                                            class="break-all rounded-md bg-green-50 px-2.5 py-1.5 text-green-700"
                                        >
                                            {{ formatValue(change.newValue) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Zwykłe wartości, jeśli nie są obiektami zmian -->
                            <div
                                v-else-if="hasSimpleValues(activity)"
                                class="mt-3 space-y-1 text-xs text-gray-500"
                            >
                                <div
                                    v-if="activity.old_value !== null && activity.old_value !== undefined"
                                >
                                    <span class="font-medium">From:</span>
                                    {{ formatValue(activity.old_value) }}
                                </div>

                                <div
                                    v-if="activity.new_value !== null && activity.new_value !== undefined"
                                >
                                    <span class="font-medium">To:</span>
                                    {{ formatValue(activity.new_value) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

import { useActivitiesStore } from '../stores/activities';
import companiesApi from '../api/companies';
import contactsApi from '../api/contacts';
import dealsApi from '../api/deals';
import tasksApi from '../api/tasks';

const props = defineProps({
    companyId: {
        type: [String, Number],
        default: null,
    },

    contactId: {
        type: [String, Number],
        default: null,
    },

    dealId: {
        type: [String, Number],
        default: null,
    },

    taskId: {
        type: [String, Number],
        default: null,
    },

    // Limit opcjonalny, np. 5 aktywności na Dashboardzie.
    // null oznacza brak limitu.
    limit: {
        type: Number,
        default: null,
        validator: value => value === null || value >= 0,
    },
});

const activitiesStore = useActivitiesStore();

// Lokalne dane historii konkretnego rekordu.
const recordActivities = ref([]);
const recordLoading = ref(false);
const recordError = ref(null);

const hasId = (id) => {
    return id !== null && id !== undefined && id !== '';
};

const hasRecordId = computed(() => {
    return [
        props.companyId,
        props.contactId,
        props.dealId,
        props.taskId,
    ].some(hasId);
});

const activities = computed(() => {
    return hasRecordId.value
        ? recordActivities.value
        : activitiesStore.activities;
});

// Ograniczenie dotyczy wyłącznie wyświetlania.
// Nie zmienia danych w store ani historii rekordów.
const displayedActivities = computed(() => {
    const items = activities.value ?? [];

    return props.limit !== null
        ? items.slice(0, props.limit)
        : items;
});

const loading = computed(() => {
    return hasRecordId.value
        ? recordLoading.value
        : activitiesStore.loading;
});

const error = computed(() => {
    return hasRecordId.value
        ? recordError.value
        : activitiesStore.error;
});

onMounted(async () => {
    if (hasRecordId.value) {
        await fetchRecordActivities();
        return;
    }

    // Dashboard pobiera tylko 5 aktywności,
    // jeśli przekazano limit.
    try {
        await activitiesStore.fetchActivities({
            limit: props.limit ?? 10,
        });
    } catch (err) {
        console.error('Failed to load activities:', err);
    }
});

const fetchRecordActivities = async () => {
    recordLoading.value = true;
    recordError.value = null;

    try {
        let response;

        if (hasId(props.companyId)) {
            response = await companiesApi.activities(props.companyId);
        } else if (hasId(props.contactId)) {
            response = await contactsApi.activities(props.contactId);
        } else if (hasId(props.dealId)) {
            response = await dealsApi.activities(props.dealId);
        } else if (hasId(props.taskId)) {
            response = await tasksApi.activities(props.taskId);
        }

        recordActivities.value = response?.data?.data ?? [];
    } catch (err) {
        console.error('Failed to load record activities:', err);

        recordError.value =
            err.response?.data?.message ||
            'Failed to load activities.';
    } finally {
        recordLoading.value = false;
    }
};

const fieldLabels = {
    name: 'Name',
    first_name: 'First name',
    last_name: 'Last name',
    job_title: 'Job title',
    website: 'Website',
    industry: 'Industry',
    phone: 'Phone',
    email: 'Email',
    address: 'Address',
    description: 'Description',
    value: 'Value',
    currency: 'Currency',
    probability: 'Probability',
    expected_close_date: 'Expected close date',
    actual_close_date: 'Actual close date',
    deal_stage_id: 'Deal stage',
    contact_id: 'Contact',
    company_id: 'Company',
    title: 'Title',
    status: 'Status',
    due_date: 'Due date',
    priority: 'Priority',
};

const parseValue = (value) => {
    if (value === null || value === undefined || value === '') {
        return null;
    }

    if (typeof value === 'object') {
        return value;
    }

    if (typeof value === 'string') {
        try {
            return JSON.parse(value);
        } catch {
            return value;
        }
    }

    return value;
};

const getChanges = (activity) => {
    const oldValue = parseValue(activity.old_value);
    const newValue = parseValue(activity.new_value);

    if (
        !oldValue ||
        !newValue ||
        typeof oldValue !== 'object' ||
        typeof newValue !== 'object' ||
        Array.isArray(oldValue) ||
        Array.isArray(newValue)
    ) {
        return [];
    }

    const fields = new Set([
        ...Object.keys(oldValue),
        ...Object.keys(newValue),
    ]);

    return [...fields]
        .filter((field) => {
            return JSON.stringify(oldValue[field] ?? null) !==
                JSON.stringify(newValue[field] ?? null);
        })
        .map((field) => ({
            field,
            label: fieldLabels[field] || formatFieldName(field),
            oldValue: oldValue[field],
            newValue: newValue[field],
        }));
};

const hasSimpleValues = (activity) => {
    const oldValue = parseValue(activity.old_value);
    const newValue = parseValue(activity.new_value);

    return (
        (oldValue !== null && typeof oldValue !== 'object') ||
        (newValue !== null && typeof newValue !== 'object')
    );
};

const formatValue = (value) => {
    if (value === null || value === undefined || value === '') {
        return '—';
    }

    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    if (typeof value === 'object') {
        return JSON.stringify(value);
    }

    return String(value);
};

const formatFieldName = (field) => {
    return field
        .replaceAll('_', ' ')
        .replace(/\b\w/g, (letter) => letter.toUpperCase());
};

const formatDate = (date) => {
    if (!date) {
        return '';
    }

    return new Intl.DateTimeFormat('en-GB', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(date));
};

const formatAction = (action) => {
    return (action || '').replaceAll('_', ' ');
};
</script>
