import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const routes = [
    {
        path: '/login',
        name: 'Login',
        component: () => import('../pages/auth/Login.vue'),
    },
    {
        path: '/register',
        name: 'Register',
        component: () => import('../pages/auth/Register.vue'),
    },
    {
        path: '/',
        name: 'Dashboard',
        component: () => import('../pages/Dashboard.vue'),
        meta: { requiresAuth: true },
    },

    // Contacts
    {
        path: '/contacts',
        name: 'Contacts',
        component: () => import('../pages/contacts/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/contacts/create',
        name: 'ContactCreate',
        component: () => import('../pages/contacts/Create.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/contacts/:id/edit',
        name: 'ContactEdit',
        component: () => import('../pages/contacts/Edit.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/contacts/:id',
        name: 'ContactShow',
        component: () => import('../pages/contacts/Show.vue'),
        meta: { requiresAuth: true },
    },

    // Companies
    {
        path: '/companies',
        name: 'Companies',
        component: () => import('../pages/companies/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/companies/create',
        name: 'CompanyCreate',
        component: () => import('../pages/companies/Create.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/companies/:id/edit',
        name: 'CompanyEdit',
        component: () => import('../pages/companies/Edit.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/companies/:id',
        name: 'CompanyShow',
        component: () => import('../pages/companies/Show.vue'),
        meta: { requiresAuth: true },
    },

    // Deals
    {
        path: '/deals',
        name: 'Deals',
        component: () => import('../pages/deals/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/deals/create',
        name: 'DealCreate',
        component: () => import('../pages/deals/Create.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/deals/:id/edit',
        name: 'DealEdit',
        component: () => import('../pages/deals/Edit.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/deals/:id',
        name: 'DealShow',
        component: () => import('../pages/deals/Show.vue'),
        meta: { requiresAuth: true },
    },

    // Tasks
    {
        path: '/tasks',
        name: 'Tasks',
        component: () => import('../pages/tasks/Index.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks/create',
        name: 'TaskCreate',
        component: () => import('../pages/tasks/Create.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks/:id/edit',
        name: 'TaskEdit',
        component: () => import('../pages/tasks/Edit.vue'),
        meta: { requiresAuth: true },
    },
    {
        path: '/tasks/:id',
        name: 'TaskShow',
        component: () => import('../pages/tasks/Show.vue'),
        meta: { requiresAuth: true },
    },

    // Calendar
    {
        path: '/calendar',
        name: 'Calendar',
        component: () => import('../pages/calendar/Index.vue'),
        meta: { requiresAuth: true },
    },

    // Reports
    {
        path: '/reports',
        name: 'Reports',
        component: () => import('../pages/reports/Index.vue'),
        meta: { requiresAuth: true },
    },

    // Uninstall
    {
        path: '/settings/uninstall',
        name: 'Uninstall',
        component: () => import('../pages/settings/Uninstall.vue'),
        meta: {
            requiresAuth: true,
            requiresAdmin: true,
        },
    },
];

// Automatyczne ustalenie katalogu instalacji CRM.
const appUrl = document
    .querySelector('meta[name="app-url"]')
    ?.getAttribute('content');

const routerBase = appUrl
    ? `${new URL(appUrl).pathname.replace(/\/+$/, '')}/`
    : '/';

const router = createRouter({
    history: createWebHistory(routerBase),
    routes,
});

// Authentication guard
router.beforeEach((to) => {
    const authStore = useAuthStore();

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        return '/login';
    }

    if (
        (to.name === 'Login' || to.name === 'Register') &&
        authStore.isAuthenticated
    ) {
        return '/';
    }

    // Dostęp do deinstalatora wyłącznie dla Admina.
    if (to.meta.requiresAdmin && authStore.user?.role !== 'admin') {
        return '/';
    }

    return true;
});
console.log('[ROUTER TEST]', router.resolve('/settings/uninstall'));
export default router;
