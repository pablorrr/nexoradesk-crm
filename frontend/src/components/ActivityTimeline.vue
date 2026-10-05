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
            v-else-if="activities.length === 0"
            class="py-6 text-center text-sm text-gray-500"
        >
            No activities yet.
        </div>

        <div
            v-else
            class="relative"
        >
            <!-- Timeline line -->
            <div
                class="absolute left-4 top-2 bottom-2 w-px bg-gray-200"
                aria-hidden="true"
            ></div>

            <div class="space-y-6">
                <div
                    v-for="activity in activities"
                    :key="activity.id"
                    class="relative flex gap-4"
                >
                    <!-- Timeline dot -->
                    <div
                        class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white ring-1 ring-gray-200"
                    >
                        <span
                            class="h-2.5 w-2.5 rounded-full bg-gray-400"
                        ></span>
                    </div>

                    <!-- Activity -->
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

                            <div
                                v-if="activity.old_value || activity.new_value"
                                class="mt-3 space-y-1 text-xs text-gray-500"
                            >
                                <div v-if="activity.old_value">
                                    <span class="font-medium">From:</span>
                                    {{ activity.old_value }}
                                </div>

                                <div v-if="activity.new_value">
                                    <span class="font-medium">To:</span>
                                    {{ activity.new_value }}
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
import { computed, onMounted } from 'vue';
import { useActivitiesStore } from '../stores/activities';

const activitiesStore = useActivitiesStore();

const activities = computed(() => activitiesStore.activities);
const loading = computed(() => activitiesStore.loading);
const error = computed(() => activitiesStore.error);

onMounted(async () => {
    try {
        await activitiesStore.fetchActivities({
            limit: 10,
        });
    } catch (err) {
        console.error('Failed to load activities:', err);
    }
});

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
    return action.replaceAll('_', ' ');
};
</script>
