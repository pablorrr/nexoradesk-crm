<template>

    <div class="min-h-screen bg-slate-50">

        <Navigation />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Header -->

            <div class="mb-10 animate-fade-up">

                <div class="flex items-center justify-between">

                    <div>

                        <h1 class="text-4xl font-bold tracking-tight text-slate-900">
                            Contacts
                        </h1>

                        <p class="mt-3 text-lg text-slate-500">
                            Manage your customers and business relationships.
                        </p>

                    </div>

                    <router-link
                        v-if="viewMode === 'active'"
                        to="/contacts/create"
                        class="
                            flex items-center gap-2
                            rounded-xl
                            bg-indigo-600
                            px-5 py-3
                            text-white
                            font-medium
                            shadow-lg shadow-indigo-200
                            hover:bg-indigo-700
                            hover:-translate-y-0.5
                            transition
                        "
                    >

                        <span class="text-xl">
                            +
                        </span>

                        Add Contact

                    </router-link>

                </div>

            </div>

            <!-- View switcher -->

            <div class="mb-6 flex items-center gap-2">

                <button
                    type="button"
                    @click="switchView('active')"
                    :class="[
                        'rounded-xl px-4 py-2 text-sm font-medium transition',
                        viewMode === 'active'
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
                        'rounded-xl px-4 py-2 text-sm font-medium transition',
                        viewMode === 'deleted'
                            ? 'bg-slate-700 text-white shadow-sm'
                            : 'bg-white text-slate-600 hover:bg-slate-100'
                    ]"
                >
                    Deleted
                </button>

            </div>

            <!-- Bulk actions -->

            <div
                v-if="viewMode === 'active' && selectedContactIds.length > 0"
                class="
                    mb-4
                    flex
                    items-center
                    justify-between
                    rounded-xl
                    border
                    border-slate-200
                    bg-white
                    px-5 py-4
                    shadow-sm
                "
            >

                <div class="text-sm text-slate-600">

                    Selected:
                    <span class="font-semibold text-slate-900">
                        {{ selectedContactIds.length }}
                    </span>

                </div>

                <button
                    type="button"
                    @click="bulkDelete"
                    class="
                        rounded-lg
                        bg-red-50
                        px-4 py-2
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

            <!-- Table -->

            <div class="crm-card p-6 animate-fade-up">

                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead>

                        <tr class="border-b border-slate-200">

                            <!-- Select all -->

                            <th
                                v-if="viewMode === 'active'"
                                class="w-12 px-6 py-4"
                            >

                                <input
                                    type="checkbox"
                                    :checked="allContactsSelected"
                                    :indeterminate.prop="someContactsSelected"
                                    @change="toggleSelectAll"
                                    class="
                                        h-4 w-4
                                        rounded
                                        border-slate-300
                                        text-indigo-600
                                        focus:ring-indigo-500
                                    "
                                >

                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Name
                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Email
                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Phone
                            </th>

                            <th
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Company
                            </th>

                            <th
                                v-if="viewMode === 'deleted'"
                                class="px-6 py-4 text-left text-sm font-semibold text-slate-500"
                            >
                                Deleted
                            </th>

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
                                :colspan="viewMode === 'active' ? 6 : 6"
                                class="py-10 text-center text-slate-500"
                            >

                                <div class="animate-pulse">
                                    Loading contacts...
                                </div>

                            </td>

                        </tr>

                        <!-- Empty -->

                        <tr v-else-if="currentContacts.length === 0">

                            <td
                                :colspan="viewMode === 'active' ? 6 : 6"
                                class="py-10 text-center text-slate-500"
                            >

                                {{ viewMode === 'active'
                                ? 'No contacts found'
                                : 'No deleted contacts'
                                }}

                            </td>

                        </tr>

                        <!-- Contacts -->

                        <tr
                            v-for="contact in currentContacts"
                            :key="contact.id"
                            class="
                                border-b
                                border-slate-100
                                hover:bg-slate-50
                                transition
                                group
                            "
                        >

                            <!-- Checkbox -->

                            <td
                                v-if="viewMode === 'active'"
                                class="px-6 py-5"
                            >

                                <input
                                    type="checkbox"
                                    :value="contact.id"
                                    v-model="selectedContactIds"
                                    class="
                                        h-4 w-4
                                        rounded
                                        border-slate-300
                                        text-indigo-600
                                        focus:ring-indigo-500
                                    "
                                >

                            </td>

                            <!-- Name -->

                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="
                                            h-11 w-11
                                            rounded-xl
                                            bg-indigo-100
                                            flex items-center justify-center
                                            text-indigo-600
                                            font-bold
                                        "
                                    >

                                        {{ contact.first_name?.charAt(0) || '?' }}

                                    </div>

                                    <div>

                                        <p
                                            class="
                                                text-sm
                                                font-semibold
                                                text-slate-900
                                            "
                                        >

                                            {{ contact.first_name }}
                                            {{ contact.last_name }}

                                        </p>

                                        <p class="text-xs text-slate-400">

                                            Contact

                                        </p>

                                    </div>

                                </div>

                            </td>

                            <!-- Email -->

                            <td class="px-6 py-5 text-sm text-slate-500">

                                {{ contact.email }}

                            </td>

                            <!-- Phone -->

                            <td class="px-6 py-5 text-sm text-slate-500">

                                {{ contact.phone || '-' }}

                            </td>

                            <!-- Company -->

                            <td class="px-6 py-5">

                                <span
                                    class="
                                        inline-flex
                                        rounded-full
                                        bg-purple-100
                                        px-3 py-1
                                        text-xs
                                        font-medium
                                        text-purple-700
                                    "
                                >

                                    {{ contact.company?.name || 'No company' }}

                                </span>

                            </td>

                            <!-- Deleted at -->

                            <td
                                v-if="viewMode === 'deleted'"
                                class="px-6 py-5 text-sm text-slate-500"
                            >

                                {{ formatDate(contact.deleted_at) }}

                            </td>

                            <!-- Actions -->

                            <td class="px-6 py-5 text-right">

                                <template v-if="viewMode === 'active'">

                                    <div class="flex justify-end gap-2">

                                        <router-link
                                            :to="`/contacts/${contact.id}`"
                                            class="
                                                rounded-xl
                                                bg-indigo-50
                                                px-4 py-2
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
                                            @click="deleteContact(contact.id)"
                                            class="
                                                rounded-xl
                                                bg-red-50
                                                px-4 py-2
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

                                    </div>

                                </template>

                                <template v-else>

                                    <button
                                        type="button"
                                        @click="restoreContact(contact.id)"
                                        class="
                                            rounded-xl
                                            bg-emerald-50
                                            px-4 py-2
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

                            </td>

                        </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

    </div>
</template>

<script setup>

import { computed, onMounted, ref } from 'vue';
import { storeToRefs } from 'pinia';

import { useContactsStore } from '../../stores/contacts';
import Navigation from '../../components/Navigation.vue';

const contactsStore = useContactsStore();

const {
    contacts,
    deletedContacts,
    loading
} = storeToRefs(contactsStore);

const viewMode = ref('active');

const selectedContactIds = ref([]);

const currentContacts = computed(() => {
    return viewMode.value === 'active'
        ? contacts.value
        : deletedContacts.value;
});

const allContactsSelected = computed(() => {
    return (
        currentContacts.value.length > 0 &&
        selectedContactIds.value.length === currentContacts.value.length
    );
});

const someContactsSelected = computed(() => {
    return (
        selectedContactIds.value.length > 0 &&
        selectedContactIds.value.length < currentContacts.value.length
    );
});

function switchView(mode) {
    viewMode.value = mode;
    selectedContactIds.value = [];

    if (mode === 'deleted') {
        contactsStore.fetchDeletedContacts();
    }
}

function toggleSelectAll(event) {
    if (event.target.checked) {
        selectedContactIds.value = currentContacts.value.map(
            contact => contact.id
        );
    } else {
        selectedContactIds.value = [];
    }
}

async function deleteContact(id) {
    if (!confirm('Are you sure you want to delete this contact?')) {
        return;
    }

    await contactsStore.deleteContact(id);

    selectedContactIds.value = selectedContactIds.value.filter(
        contactId => contactId !== id
    );
}

async function bulkDelete() {
    if (selectedContactIds.value.length === 0) {
        return;
    }

    if (
        !confirm(
            `Are you sure you want to delete ${selectedContactIds.value.length} selected contacts?`
        )
    ) {
        return;
    }

    const ids = [...selectedContactIds.value];

    await contactsStore.bulkDeleteContacts(ids);

    selectedContactIds.value = [];
}

async function restoreContact(id) {
    if (!confirm('Are you sure you want to restore this contact?')) {
        return;
    }

    await contactsStore.restoreContact(id);
}

function formatDate(date) {
    if (!date) {
        return '-';
    }

    return new Date(date).toLocaleString();
}

onMounted(async () => {
    await contactsStore.fetchContacts({
        with: ['company']
    });
});

</script>
