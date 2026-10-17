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
                            Contacts
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Manage and organize all contacts connected with your CRM.
                        </p>
                    </div>

                    <router-link
                        v-if="viewMode === 'active'"
                        to="/contacts/create"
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

                        Add Contact
                    </router-link>
                </div>
            </header>

            <!-- View Switcher -->
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="inline-flex w-full rounded-xl border border-slate-200 bg-white p-1 shadow-sm sm:w-auto">
                    <button
                        type="button"
                        @click="switchView('active')"
                        :class="viewMode === 'active'
                            ? 'bg-slate-900 text-white shadow-sm'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                        class="flex-1 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none"
                    >
                        <span class="inline-flex items-center justify-center gap-2">
                            <span
                                class="h-2 w-2 rounded-full"
                                :class="viewMode === 'active' ? 'bg-emerald-400' : 'bg-slate-300'"
                            ></span>

                            Active Contacts
                        </span>
                    </button>

                    <button
                        type="button"
                        @click="switchView('deleted')"
                        :class="viewMode === 'deleted'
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

                            Deleted Contacts
                        </span>
                    </button>
                </div>

                <p class="text-sm text-slate-500">
                    <span class="font-semibold text-slate-900">
                        {{ currentContacts.length }}
                    </span>

                    {{ currentContacts.length === 1 ? 'contact' : 'contacts' }}
                    {{ viewMode === 'deleted' ? 'in Deleted' : 'in your directory' }}
                </p>
            </div>

            <!-- Bulk Actions -->
            <div
                v-if="viewMode === 'active' && selectedContactIds.length > 0"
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
                            {{ selectedContactIds.length }}
                            {{ selectedContactIds.length === 1 ? 'contact selected' : 'contacts selected' }}
                        </p>

                        <p class="mt-0.5 text-xs text-slate-500">
                            Selected contacts can be moved to Deleted.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="bulkDelete"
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

            <!-- Contacts Table -->
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm animate-fade-up">

                <!-- Table Header -->
                <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-900">
                        {{ viewMode === 'deleted' ? 'Deleted contacts' : 'Contact directory' }}
                    </h2>

                    <p class="text-sm text-slate-500">
                        {{
                            viewMode === 'deleted'
                                ? 'Review deleted contacts and restore them when needed.'
                                : 'An overview of the contacts in your CRM.'
                        }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50/80">
                        <tr>
                            <!-- Select -->
                            <th
                                v-if="viewMode === 'active'"
                                scope="col"
                                class="w-14 px-5 py-4 text-center"
                            >
                                <input
                                    type="checkbox"
                                    :checked="allContactsSelected"
                                    :indeterminate.prop="someContactsSelected"
                                    :disabled="currentContacts.length === 0"
                                    @change="toggleSelectAll"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-40"
                                    aria-label="Select all contacts"
                                />
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Contact
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Email
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Phone
                            </th>

                            <th
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Company
                            </th>

                            <th
                                v-if="viewMode === 'deleted'"
                                scope="col"
                                class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-6"
                            >
                                Deleted At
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
                                :colspan="viewMode === 'deleted' ? 5 : 5"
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
                                        Loading contacts...
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Please wait a moment.
                                    </p>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty -->
                        <tr v-else-if="currentContacts.length === 0">
                            <td
                                :colspan="viewMode === 'deleted' ? 5 : 5"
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
                                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.75M20 21v-2a4 4 0 0 0-3-3.87"
                                            />
                                        </svg>
                                    </div>

                                    <h3 class="mt-4 text-sm font-semibold text-slate-900">
                                        {{ viewMode === 'deleted' ? 'No deleted contacts' : 'No contacts yet' }}
                                    </h3>

                                    <p class="mt-1 text-sm leading-6 text-slate-500">
                                        {{
                                            viewMode === 'deleted'
                                                ? 'Deleted contacts will appear here. You can restore them when needed.'
                                                : 'Add your first contact to start building your CRM directory.'
                                        }}
                                    </p>

                                    <router-link
                                        v-if="viewMode === 'active'"
                                        to="/contacts/create"
                                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                    >
                                        <span class="text-lg leading-none">+</span>
                                        Add Contact
                                    </router-link>
                                </div>
                            </td>
                        </tr>

                        <!-- Contact Rows -->
                        <tr
                            v-for="contact in currentContacts"
                            v-else
                            :key="contact.id"
                            class="group transition-colors duration-150 hover:bg-slate-50/80"
                        >
                            <!-- Select -->
                            <td
                                v-if="viewMode === 'active'"
                                class="px-5 py-5 text-center"
                            >
                                <input
                                    v-model="selectedContactIds"
                                    type="checkbox"
                                    :value="contact.id"
                                    :aria-label="`Select ${contact.first_name} ${contact.last_name}`"
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                />
                            </td>

                            <!-- Contact Name -->
                            <td class="whitespace-nowrap px-5 py-5 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-violet-100 text-sm font-bold text-indigo-700">
                                        {{ contact.first_name?.charAt(0)?.toUpperCase() || '?' }}{{ contact.last_name?.charAt(0)?.toUpperCase() || '' }}
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">
                                            {{ contact.first_name }} {{ contact.last_name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Contact #{{ contact.id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-5 py-5 sm:px-6">
                                <a
                                    v-if="contact.email"
                                    :href="`mailto:${contact.email}`"
                                    class="inline-block max-w-[220px] truncate text-sm text-slate-600 transition hover:text-indigo-600"
                                >
                                    {{ contact.email }}
                                </a>

                                <span
                                    v-else
                                    class="text-sm text-slate-400"
                                >
                                    —
                                </span>
                            </td>

                            <!-- Phone -->
                            <td class="whitespace-nowrap px-5 py-5 text-sm sm:px-6">
                                <a
                                    v-if="contact.phone"
                                    :href="`tel:${contact.phone}`"
                                    class="text-slate-600 transition hover:text-indigo-600"
                                >
                                    {{ contact.phone }}
                                </a>

                                <span
                                    v-else
                                    class="text-slate-400"
                                >
                                    —
                                </span>
                            </td>

                            <!-- Company -->
                            <td class="px-5 py-5 sm:px-6">
                                <span
                                    v-if="contact.company?.name"
                                    class="inline-flex max-w-48 items-center rounded-lg border border-violet-100 bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700"
                                >
                                    <span class="truncate">
                                        {{ contact.company.name }}
                                    </span>
                                </span>

                                <span
                                    v-else
                                    class="text-sm text-slate-400"
                                >
                                    —
                                </span>
                            </td>

                            <!-- Deleted At -->
                            <td
                                v-if="viewMode === 'deleted'"
                                class="whitespace-nowrap px-5 py-5 text-sm text-slate-500 sm:px-6"
                            >
                                {{ formatDate(contact.deleted_at) }}
                            </td>

                            <!-- Actions -->
                            <td class="whitespace-nowrap px-5 py-5 text-right sm:px-6">
                                <div class="flex items-center justify-end gap-2">

                                    <!-- Active Actions -->
                                    <template v-if="viewMode === 'active'">
                                        <router-link
                                            :to="`/contacts/${contact.id}`"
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
                                            @click="deleteContact(contact.id)"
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
                                            @click="restoreContact(contact.id)"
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
                    v-if="!loading && currentContacts.length > 0"
                    class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6"
                >
                    <p class="text-xs text-slate-500">
                        Showing
                        <span class="font-semibold text-slate-700">
                            {{ currentContacts.length }}
                        </span>

                        {{ currentContacts.length === 1 ? 'contact' : 'contacts' }}
                    </p>

                    <p class="text-xs text-slate-400">
                        {{ viewMode === 'deleted' ? 'Deleted contacts can be restored.' : 'Contact directory' }}
                    </p>
                </div>
            </section>
        </main>

        <!-- Delete Confirmation Modal -->
        <ConfirmModal
            v-model="showDeleteModal"
            title="Delete contact?"
            :message="deleteModalMessage"
            confirm-text="Delete"
            cancel-text="Cancel"
            type="danger"
            @confirm="confirmDelete"
        />

        <!-- Bulk Delete Confirmation Modal -->
        <ConfirmModal
            v-model="showBulkDeleteModal"
            title="Delete selected contacts?"
            :message="bulkDeleteModalMessage"
            confirm-text="Delete"
            cancel-text="Cancel"
            type="danger"
            @confirm="confirmBulkDelete"
        />

        <!-- Restore Confirmation Modal -->
        <ConfirmModal
            v-model="showRestoreModal"
            title="Restore contact?"
            :message="restoreModalMessage"
            confirm-text="Restore"
            cancel-text="Cancel"
            type="restore"
            @confirm="confirmRestore"
        />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';

import Navigation from '../../components/Navigation.vue';
import ConfirmModal from '../../components/ConfirmModal.vue';

import { useContactsStore } from '../../stores/contacts';
import { useToastStore } from '../../stores/toast';

const contactsStore = useContactsStore();
const toast = useToastStore();

const {
    contacts,
    deletedContacts,
    loading,
} = storeToRefs(contactsStore);

const viewMode = ref('active');
const selectedContactIds = ref([]);

/*
|--------------------------------------------------------------------------
| Confirmation modal state
|--------------------------------------------------------------------------
*/

const showDeleteModal = ref(false);
const showBulkDeleteModal = ref(false);
const showRestoreModal = ref(false);

const contactIdToDelete = ref(null);
const contactIdToRestore = ref(null);

const deleteModalMessage = ref(
    'The contact will be moved to Deleted. You can restore it later.'
);

const bulkDeleteModalMessage = ref('');
const restoreModalMessage = ref('');

/*
|--------------------------------------------------------------------------
| Current contacts
|--------------------------------------------------------------------------
*/

const currentContacts = computed(() => {
    return viewMode.value === 'deleted'
        ? deletedContacts.value
        : contacts.value;
});

const allContactsSelected = computed(() => {
    const currentIds = currentContacts.value.map(contact => contact.id);

    return (
        currentIds.length > 0 &&
        currentIds.every(id => selectedContactIds.value.includes(id))
    );
});

const someContactsSelected = computed(() => {
    const currentIds = currentContacts.value.map(contact => contact.id);

    const selectedCount = currentIds.filter(
        id => selectedContactIds.value.includes(id)
    ).length;

    return selectedCount > 0 && selectedCount < currentIds.length;
});

/*
|--------------------------------------------------------------------------
| Loading and view switching
|--------------------------------------------------------------------------
*/

onMounted(async () => {
    try {
        await contactsStore.fetchContacts({
            with: ['company'],
        });
    } catch (error) {
        console.error(
            'Error loading contacts:',
            error.response?.data || error
        );

        toast.error('Failed to load contacts.');
    }
});

async function switchView(mode) {
    selectedContactIds.value = [];
    viewMode.value = mode;

    if (mode === 'deleted') {
        try {
            await contactsStore.fetchDeletedContacts();
        } catch (error) {
            console.error(
                'Error loading deleted contacts:',
                error.response?.data || error
            );

            toast.error('Failed to load deleted contacts.');
        }
    }
}

function toggleSelectAll(event) {
    if (event.target.checked) {
        selectedContactIds.value = currentContacts.value.map(
            contact => contact.id
        );

        return;
    }

    selectedContactIds.value = [];
}

function formatDate(date) {
    if (!date) {
        return '-';
    }

    const parsedDate = new Date(date);

    if (Number.isNaN(parsedDate.getTime())) {
        return '-';
    }

    return parsedDate.toLocaleString('pl-PL');
}

/*
|--------------------------------------------------------------------------
| Single delete
|--------------------------------------------------------------------------
*/

function deleteContact(id) {
    contactIdToDelete.value = id;

    const contact = currentContacts.value.find(
        item => item.id === id
    );

    const contactName = contact
        ? `${contact.first_name} ${contact.last_name}`.trim()
        : 'this contact';

    deleteModalMessage.value =
        `Are you sure you want to delete ${contactName}?`;

    showDeleteModal.value = true;
}

async function confirmDelete() {
    if (contactIdToDelete.value === null) {
        return;
    }

    const id = contactIdToDelete.value;

    try {
        await contactsStore.deleteContact(id);

        toast.success('Contact deleted successfully.');

        selectedContactIds.value = selectedContactIds.value.filter(
            contactId => contactId !== id
        );

        contactIdToDelete.value = null;
    } catch (error) {
        console.error(
            'Error deleting contact:',
            error.response?.data || error
        );

        toast.error('Failed to delete contact.');
    }
}

/*
|--------------------------------------------------------------------------
| Bulk delete
|--------------------------------------------------------------------------
*/

function bulkDelete() {
    if (selectedContactIds.value.length === 0) {
        return;
    }

    const count = selectedContactIds.value.length;

    bulkDeleteModalMessage.value =
        `You are about to move ${count} selected contact${count === 1 ? '' : 's'} to Deleted. ` +
        'You can restore them later.';

    showBulkDeleteModal.value = true;
}

async function confirmBulkDelete() {
    const ids = [...selectedContactIds.value];

    if (ids.length === 0) {
        return;
    }

    try {
        const count = ids.length;

        await contactsStore.bulkDeleteContacts(ids);

        toast.success(
            `${count} ${count === 1 ? 'contact' : 'contacts'} deleted successfully.`
        );

        selectedContactIds.value = [];
    } catch (error) {
        console.error(
            'Error bulk deleting contacts:',
            error.response?.data || error
        );

        toast.error('Failed to delete selected contacts.');
    }
}

/*
|--------------------------------------------------------------------------
| Restore
|--------------------------------------------------------------------------
*/

function restoreContact(id) {
    contactIdToRestore.value = id;

    const contact = currentContacts.value.find(
        item => item.id === id
    );

    const contactName = contact
        ? `${contact.first_name} ${contact.last_name}`.trim()
        : 'this contact';

    restoreModalMessage.value =
        `Are you sure you want to restore ${contactName}?`;

    showRestoreModal.value = true;
}

async function confirmRestore() {
    if (contactIdToRestore.value === null) {
        return;
    }

    const id = contactIdToRestore.value;

    try {
        await contactsStore.restoreContact(id);

        toast.success('Contact restored successfully.');

        contactIdToRestore.value = null;
    } catch (error) {
        console.error(
            'Error restoring contact:',
            error.response?.data || error
        );

        toast.error('Failed to restore contact.');
    }
}
</script>
