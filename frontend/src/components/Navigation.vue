<template>
    <div class="crm-shell">
        <!-- Mobile backdrop -->
        <button
            v-if="mobileMenuOpen"
            type="button"
            class="crm-sidebar-backdrop lg:hidden"
            aria-label="Close navigation"
            @click="mobileMenuOpen = false"
        ></button>

        <!-- Sidebar -->
        <aside
            class="crm-sidebar"
            :class="{ 'crm-sidebar-open': mobileMenuOpen }"
            aria-label="Main navigation"
        >
            <div class="crm-brand">
                <router-link to="/" class="crm-brand-link" @click="mobileMenuOpen = false">
                    <span class="crm-brand-mark">C</span>
                    <span>
                        <span class="crm-brand-name">CRM</span>
                        <span class="crm-brand-caption">Business workspace</span>
                    </span>
                </router-link>
                <button
                    type="button"
                    class="crm-mobile-close lg:hidden"
                    aria-label="Close navigation"
                    @click="mobileMenuOpen = false"
                >
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="crm-sidebar-section-label">WORKSPACE</div>
            <nav class="crm-nav-list">
                <router-link
                    v-for="item in navigationItems"
                    :key="item.name"
                    :to="item.to"
                    class="crm-nav-link"
                    :class="{ 'crm-nav-link-active': isActive(item) }"
                    @click="mobileMenuOpen = false"
                >
                    <span class="crm-nav-icon" v-html="item.icon" aria-hidden="true"></span>
                    <span>{{ item.label }}</span>
                    <span v-if="isActive(item)" class="crm-nav-active-dot"></span>
                </router-link>
            </nav>

            <nav v-if="authStore.user?.role === 'admin'" class="crm-nav-list mt-3">
                <router-link
                    to="/settings/uninstall"
                    class="crm-nav-link"
                    :class="{ 'crm-nav-link-active': route.path === '/settings/uninstall' }"
                    @click="mobileMenuOpen = false"
                >
                    <span class="crm-nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v5m4-5v5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span>Odinstaluj CRM</span>
                    <span v-if="route.path === '/settings/uninstall'" class="crm-nav-active-dot"></span>
                </router-link>
            </nav>

            <div class="crm-sidebar-bottom">
                <div class="crm-sidebar-tip">
                    <div class="crm-tip-icon">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3.5 14.2 9l5.8 2-5.8 2.1L12 19l-2.2-5.9L4 11l5.8-2L12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <p class="crm-tip-title">Keep your work moving</p>
                    <p class="crm-tip-text">Manage relationships, deals and tasks in one place.</p>
                </div>
                <div class="crm-sidebar-footer">CRM Workspace <span>•</span> v1.0</div>
            </div>
        </aside>

        <!-- Top bar -->
        <header class="crm-topbar">
            <div class="crm-topbar-left">
                <button
                    type="button"
                    class="crm-menu-toggle lg:hidden"
                    aria-label="Open navigation"
                    @click="mobileMenuOpen = true"
                >
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
                <div class="crm-breadcrumb">
                    <span>Workspace</span>
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m7.5 4.5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <strong>{{ currentPageLabel }}</strong>
                </div>
            </div>

            <div class="crm-topbar-actions">
                <!-- Global search -->
                <div class="crm-search-wrap">
                    <div class="crm-search-box">
                        <svg class="crm-search-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.7" />
                            <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                        </svg>
                        <input
                            v-model="searchQuery"
                            type="search"
                            placeholder="Search anything..."
                            aria-label="Global search"
                            @input="handleSearch"
                            @keydown.escape="clearSearch"
                        />
                        <kbd>ESC</kbd>
                    </div>

                    <div
                        v-if="searchQuery.trim() && (hasResults || searchStore.loading)"
                        class="crm-search-results"
                    >
                        <div v-if="searchStore.loading" class="crm-search-status">Searching…</div>

                        <template v-else>
                            <div v-if="searchStore.results.companies.length" class="crm-search-group">
                                <div class="crm-search-heading">Companies</div>
                                <button
                                    v-for="company in searchStore.results.companies"
                                    :key="`company-${company.id}`"
                                    type="button"
                                    class="crm-search-result"
                                    @click="openCompany(company.id)"
                                >
                                    <span class="crm-result-avatar crm-avatar-company">C</span>
                                    <span class="crm-result-copy">
                                        <span class="crm-result-title">{{ company.name }}</span>
                                        <span v-if="company.email" class="crm-result-subtitle">{{ company.email }}</span>
                                    </span>
                                </button>
                            </div>

                            <div v-if="searchStore.results.contacts.length" class="crm-search-group">
                                <div class="crm-search-heading">Contacts</div>
                                <button
                                    v-for="contact in searchStore.results.contacts"
                                    :key="`contact-${contact.id}`"
                                    type="button"
                                    class="crm-search-result"
                                    @click="openContact(contact.id)"
                                >
                                    <span class="crm-result-avatar crm-avatar-contact">P</span>
                                    <span class="crm-result-copy">
                                        <span class="crm-result-title">{{ contact.first_name }} {{ contact.last_name }}</span>
                                        <span v-if="contact.email" class="crm-result-subtitle">{{ contact.email }}</span>
                                    </span>
                                </button>
                            </div>

                            <div v-if="searchStore.results.deals.length" class="crm-search-group">
                                <div class="crm-search-heading">Deals</div>
                                <button
                                    v-for="deal in searchStore.results.deals"
                                    :key="`deal-${deal.id}`"
                                    type="button"
                                    class="crm-search-result"
                                    @click="openDeal(deal.id)"
                                >
                                    <span class="crm-result-avatar crm-avatar-deal">$</span>
                                    <span class="crm-result-copy">
                                        <span class="crm-result-title">{{ deal.name }}</span>
                                        <span v-if="deal.company?.name" class="crm-result-subtitle">{{ deal.company.name }}</span>
                                    </span>
                                </button>
                            </div>

                            <div v-if="searchStore.results.tasks.length" class="crm-search-group">
                                <div class="crm-search-heading">Tasks</div>
                                <button
                                    v-for="task in searchStore.results.tasks"
                                    :key="`task-${task.id}`"
                                    type="button"
                                    class="crm-search-result"
                                    @click="openTask(task.id)"
                                >
                                    <span class="crm-result-avatar crm-avatar-task">✓</span>
                                    <span class="crm-result-copy">
                                        <span class="crm-result-title">{{ task.title }}</span>
                                        <span v-if="task.company?.name" class="crm-result-subtitle">{{ task.company.name }}</span>
                                    </span>
                                </button>
                            </div>

                            <div v-if="!hasResults" class="crm-search-status">No results found.</div>
                        </template>
                    </div>
                </div>

                <div class="crm-topbar-divider"></div>

                <div class="crm-user">
                    <div class="crm-user-avatar">{{ userInitials }}</div>
                    <div class="crm-user-copy">
                        <span class="crm-user-name">{{ authStore.user?.name || 'User' }}</span>
                        <span class="crm-user-role">CRM account</span>
                    </div>
                </div>

                <button type="button" class="crm-logout-button" title="Log out" aria-label="Log out" @click="handleLogout">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M10 4H5.8A1.8 1.8 0 0 0 4 5.8v12.4A1.8 1.8 0 0 0 5.8 20H10M15 16l4-4-4-4M19 12H9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </header>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';
import { useSearchStore } from '../stores/search';
import authApi from '../api/auth';

const authStore = useAuthStore();
const searchStore = useSearchStore();
const router = useRouter();
const route = useRoute();

const searchQuery = ref('');
const mobileMenuOpen = ref(false);
const loggingOut = ref(false);

let searchTimeout = null;

const navigationItems = [
    {
        name: 'Dashboard',
        label: 'Dashboard',
        to: '/',
        icon: '<svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/></svg>',
    },
    {
        name: 'Contacts',
        label: 'Contacts',
        to: '/contacts',
        icon: '<svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.5-3.1 2.4-4.7 5.5-4.7s5 1.6 5.5 4.7M16 5.5a3 3 0 0 1 0 5.8M17 14.5c2.1.5 3.3 2 3.5 4.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    },
    {
        name: 'Companies',
        label: 'Companies',
        to: '/companies',
        icon: '<svg viewBox="0 0 24 24" fill="none"><rect x="4" y="3.5" width="16" height="17" rx="1.8" stroke="currentColor" stroke-width="1.7"/><path d="M8 7.5h2M14 7.5h2M8 11.5h2M14 11.5h2M10 20.5v-4h4v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    },
    {
        name: 'Deals',
        label: 'Deals & Pipeline',
        to: '/deals',
        icon: '<svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h16M8 15l3.5-4 3 2 5-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.5 7H19v2.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    },
    {
        name: 'Tasks',
        label: 'Tasks',
        to: '/tasks',
        icon: '<svg viewBox="0 0 24 24" fill="none"><rect x="4" y="3.5" width="16" height="17" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="m7.5 9 1.5 1.5L12 7.5M14 9h2.5M7.5 15l1.5 1.5 3-3M14 15h2.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    },
    {
        name: 'Calendar',
        label: 'Calendar',
        to: '/calendar',
        icon: '<svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="5" width="17" height="15.5" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h2M14 13h2M8 16.5h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
    },
    {
        name: 'Reports',
        label: 'Reports',
        to: '/reports',
        icon: '<svg viewBox="0 0 24 24" fill="none"><path d="M5 20V11M12 20V4M19 20v-7" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><path d="M3 20.5h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
    },
];

const hasResults = computed(() => (
    searchStore.results.companies.length > 0 ||
    searchStore.results.contacts.length > 0 ||
    searchStore.results.deals.length > 0 ||
    searchStore.results.tasks.length > 0
));

const currentPageLabel = computed(() => {
    if (route.path === '/settings/uninstall' && authStore.user?.role === 'admin') {
        return 'Odinstaluj CRM';
    }

    const matched = navigationItems.find((item) => isActive(item));
    return matched?.label || 'Workspace';
});

const userInitials = computed(() => {
    const name = authStore.user?.name?.trim();

    if (!name) {
        return 'U';
    }

    return name
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0))
        .join('')
        .toUpperCase();
});

function isActive(item) {
    if (item.to === '/') {
        return route.path === '/';
    }

    return route.path === item.to || route.path.startsWith(`${item.to}/`);
}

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
            console.error('Search error:', error);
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
    if (loggingOut.value) {
        return;
    }

    loggingOut.value = true;

    try {
        await authApi.logout();
    } catch (error) {
        console.error('Logout error:', error);
    } finally {
        authStore.logout();
        await router.push('/login');
        loggingOut.value = false;
    }
}

onBeforeUnmount(() => {
    clearTimeout(searchTimeout);
    searchStore.clearResults();
});
</script>

<style>
/* Global layout offset: all authenticated pages that render Navigation share this sidebar. */
body:has(.crm-shell) {
    padding-left: 16rem;
}

.crm-shell {
    position: relative;
    z-index: 30;
}

.crm-sidebar {
    position: fixed;
    z-index: 60;
    inset: 0 auto 0 0;
    display: flex;
    width: 16rem;
    flex-direction: column;
    padding: 1.5rem 1rem 1rem;
    color: #cbd5e1;
    background: #111827;
    border-right: 1px solid #263244;
    overflow-y: auto;
}

.crm-brand {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.15rem 0.5rem 1.8rem;
}

.crm-brand-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 0;
    text-decoration: none;
}

.crm-brand-mark {
    display: grid;
    width: 2.6rem;
    height: 2.6rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 0.85rem;
    color: white;
    background: linear-gradient(135deg, #818cf8, #6366f1 55%, #4f46e5);
    box-shadow: 0 7px 18px rgb(79 70 229 / 0.3);
    font-size: 1.25rem;
    font-weight: 800;
}

.crm-brand-name,
.crm-brand-caption {
    display: block;
}

.crm-brand-name {
    color: #f8fafc;
    font-size: 1.12rem;
    font-weight: 750;
    letter-spacing: -0.025em;
    line-height: 1.25;
}

.crm-brand-caption {
    margin-top: 0.2rem;
    color: #94a3b8;
    font-size: 0.68rem;
    letter-spacing: 0.025em;
}

.crm-sidebar-section-label {
    padding: 0 0.75rem;
    margin: 0.5rem 0 0.75rem;
    color: #64748b;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.14em;
}

.crm-nav-list {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.crm-nav-link {
    position: relative;
    display: flex;
    min-height: 2.85rem;
    align-items: center;
    gap: 0.85rem;
    padding: 0.7rem 0.8rem;
    border: 1px solid transparent;
    border-radius: 0.8rem;
    color: #aab6c8;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 550;
    transition: color 160ms ease, background-color 160ms ease, border-color 160ms ease;
}

.crm-nav-link:hover {
    color: #f8fafc;
    background: #1d293b;
}

.crm-nav-link-active {
    color: #fff;
    background: linear-gradient(100deg, rgb(99 102 241 / 0.24), rgb(99 102 241 / 0.1));
    border-color: rgb(129 140 248 / 0.2);
}

.crm-nav-link-active:hover {
    background: linear-gradient(100deg, rgb(99 102 241 / 0.3), rgb(99 102 241 / 0.13));
}

.crm-nav-icon {
    display: inline-flex;
    width: 1.25rem;
    height: 1.25rem;
    flex: 0 0 auto;
}

.crm-nav-icon svg {
    width: 100%;
    height: 100%;
}

.crm-nav-active-dot {
    width: 0.35rem;
    height: 0.35rem;
    margin-left: auto;
    border-radius: 999px;
    background: #a5b4fc;
    box-shadow: 0 0 0 3px rgb(165 180 252 / 0.12);
}

.crm-sidebar-bottom {
    margin-top: auto;
    padding-top: 2rem;
}

.crm-sidebar-tip {
    padding: 1rem;
    border: 1px solid #2b3547;
    border-radius: 1rem;
    background: linear-gradient(145deg, #1b2638, #172131);
}

.crm-tip-icon {
    display: grid;
    width: 2rem;
    height: 2rem;
    place-items: center;
    margin-bottom: 0.8rem;
    border-radius: 0.65rem;
    color: #c7d2fe;
    background: rgb(99 102 241 / 0.16);
}

.crm-tip-icon svg {
    width: 1.2rem;
    height: 1.2rem;
}

.crm-tip-title {
    margin: 0;
    color: #f1f5f9;
    font-size: 0.78rem;
    font-weight: 650;
}

.crm-tip-text {
    margin: 0.4rem 0 0;
    color: #94a3b8;
    font-size: 0.7rem;
    line-height: 1.55;
}

.crm-sidebar-footer {
    padding: 1.2rem 0.4rem 0;
    color: #64748b;
    font-size: 0.68rem;
}

.crm-sidebar-footer span {
    padding: 0 0.25rem;
    color: #818cf8;
}

.crm-topbar {
    display: flex;
    min-height: 4.75rem;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 0.75rem clamp(1rem, 3vw, 2.25rem);
    background: rgb(255 255 255 / 0.92);
    border-bottom: 1px solid #e8edf4;
    box-shadow: 0 3px 12px rgb(15 23 42 / 0.025);
}

.crm-topbar-left,
.crm-topbar-actions {
    display: flex;
    align-items: center;
    min-width: 0;
}

.crm-topbar-actions {
    gap: 1.1rem;
}

.crm-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    color: #94a3b8;
    font-size: 0.8rem;
}

.crm-breadcrumb svg {
    width: 0.9rem;
    height: 0.9rem;
}

.crm-breadcrumb strong {
    color: #1e293b;
    font-size: 0.84rem;
    font-weight: 700;
}

.crm-search-wrap {
    position: relative;
    width: min(25rem, 34vw);
}

.crm-search-box {
    display: flex;
    height: 2.65rem;
    align-items: center;
    gap: 0.6rem;
    padding: 0 0.7rem 0 0.85rem;
    border: 1px solid #e2e8f0;
    border-radius: 0.8rem;
    background: #f8fafc;
    transition: border-color 160ms ease, box-shadow 160ms ease, background 160ms ease;
}

.crm-search-box:focus-within {
    border-color: #a5b4fc;
    background: #fff;
    box-shadow: 0 0 0 3px rgb(99 102 241 / 0.1);
}

.crm-search-icon {
    width: 1.1rem;
    height: 1.1rem;
    flex: 0 0 auto;
    color: #94a3b8;
}

.crm-search-box input {
    width: 100%;
    min-width: 0;
    border: 0;
    outline: 0;
    background: transparent;
    color: #334155;
    font-size: 0.78rem;
}

.crm-search-box input::placeholder {
    color: #94a3b8;
}

.crm-search-box kbd {
    flex: 0 0 auto;
    padding: 0.15rem 0.35rem;
    border: 1px solid #e2e8f0;
    border-radius: 0.3rem;
    background: #fff;
    color: #94a3b8;
    font-size: 0.58rem;
}

.crm-search-results {
    position: absolute;
    z-index: 100;
    top: calc(100% + 0.55rem);
    right: 0;
    width: min(25rem, calc(100vw - 2rem));
    max-height: 70vh;
    overflow-y: auto;
    border: 1px solid #e2e8f0;
    border-radius: 0.9rem;
    background: #fff;
    box-shadow: 0 18px 45px rgb(15 23 42 / 0.16);
}

.crm-search-group + .crm-search-group {
    border-top: 1px solid #edf1f6;
}

.crm-search-heading {
    padding: 0.65rem 0.9rem 0.45rem;
    background: #f8fafc;
    color: #64748b;
    font-size: 0.63rem;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.crm-search-result {
    display: flex;
    width: 100%;
    align-items: center;
    gap: 0.7rem;
    padding: 0.65rem 0.9rem;
    border: 0;
    border-top: 1px solid #f1f5f9;
    background: #fff;
    text-align: left;
    cursor: pointer;
}

.crm-search-result:hover {
    background: #f8fafc;
}

.crm-result-avatar {
    display: grid;
    width: 2rem;
    height: 2rem;
    flex: 0 0 auto;
    place-items: center;
    border-radius: 0.65rem;
    font-size: 0.75rem;
    font-weight: 750;
}

.crm-avatar-company { color: #4338ca; background: #eef2ff; }
.crm-avatar-contact { color: #047857; background: #d1fae5; }
.crm-avatar-deal { color: #b45309; background: #fef3c7; }
.crm-avatar-task { color: #0369a1; background: #e0f2fe; }

.crm-result-copy {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 0.2rem;
}

.crm-result-title {
    overflow: hidden;
    color: #1e293b;
    font-size: 0.78rem;
    font-weight: 650;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-result-subtitle {
    overflow: hidden;
    color: #94a3b8;
    font-size: 0.68rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-search-status {
    padding: 1rem;
    color: #64748b;
    font-size: 0.8rem;
}

.crm-topbar-divider {
    width: 1px;
    height: 2rem;
    background: #e2e8f0;
}

.crm-user {
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

.crm-user-avatar {
    display: grid;
    width: 2.35rem;
    height: 2.35rem;
    place-items: center;
    border: 2px solid #e0e7ff;
    border-radius: 50%;
    background: #eef2ff;
    color: #4338ca;
    font-size: 0.75rem;
    font-weight: 800;
}

.crm-user-copy {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
}

.crm-user-name {
    max-width: 10rem;
    overflow: hidden;
    color: #334155;
    font-size: 0.76rem;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.crm-user-role {
    color: #94a3b8;
    font-size: 0.66rem;
}

.crm-logout-button,
.crm-menu-toggle,
.crm-mobile-close {
    display: inline-grid;
    width: 2.4rem;
    height: 2.4rem;
    flex: 0 0 auto;
    place-items: center;
    border: 1px solid #e2e8f0;
    border-radius: 0.7rem;
    background: #fff;
    color: #64748b;
    cursor: pointer;
}

.crm-logout-button:hover,
.crm-menu-toggle:hover,
.crm-mobile-close:hover {
    border-color: #c7d2fe;
    background: #eef2ff;
    color: #4338ca;
}

.crm-logout-button svg,
.crm-menu-toggle svg,
.crm-mobile-close svg {
    width: 1.15rem;
    height: 1.15rem;
}

.crm-sidebar-backdrop {
    position: fixed;
    z-index: 55;
    inset: 0;
    border: 0;
    background: rgb(15 23 42 / 0.55);
}

.crm-menu-toggle,
.crm-mobile-close {
    display: none;
}

@media (max-width: 1023px) {
    body:has(.crm-shell) {
        padding-left: 0;
    }

    .crm-sidebar {
        transform: translateX(-100%);
        transition: transform 220ms ease;
        box-shadow: 18px 0 40px rgb(15 23 42 / 0.2);
    }

    .crm-sidebar.crm-sidebar-open {
        transform: translateX(0);
    }

    .crm-menu-toggle,
    .crm-mobile-close {
        display: inline-grid;
    }

    .crm-topbar-left {
        gap: 0.75rem;
    }

    .crm-search-wrap {
        width: min(20rem, 35vw);
    }
}

@media (max-width: 640px) {
    .crm-topbar {
        min-height: 4.25rem;
        padding: 0.65rem 0.8rem;
        gap: 0.5rem;
    }

    .crm-topbar-actions {
        gap: 0.55rem;
    }

    .crm-breadcrumb > span,
    .crm-breadcrumb > svg,
    .crm-user-copy,
    .crm-user-role,
    .crm-topbar-divider,
    .crm-search-box kbd {
        display: none;
    }

    .crm-breadcrumb strong {
        font-size: 0.78rem;
    }

    .crm-search-wrap {
        width: min(12rem, 37vw);
    }

    .crm-search-box {
        height: 2.4rem;
        gap: 0.35rem;
        padding: 0 0.5rem;
    }

    .crm-search-box input {
        font-size: 0.72rem;
    }

    .crm-user-avatar {
        width: 2.1rem;
        height: 2.1rem;
    }

    .crm-logout-button {
        width: 2.2rem;
        height: 2.2rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .crm-sidebar,
    .crm-nav-link,
    .crm-search-box {
        transition: none;
    }
}
</style>
