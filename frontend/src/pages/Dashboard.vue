<template>
    <div class="min-h-screen bg-slate-50">
        <Navigation />

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <!-- Dashboard Header -->
            <!-- todo: uzupelnij dashboard o system status w momencie gdy aplikacja juz bedzie w sieci ale bedzie robudowywana -->
            <!-- todo: zrob build  wszytskich plikow tak aby byly gotowe na produjcji ale tona samym koncu w finalnych pracach -->
            <!-- todo:  w dashboardzie powinny byc  mozliwwosci rejrstrowania dodoawania nowych userow ale wg rol,
            brak mozliwosci rejestrwoanai sie dla koazdego bez uprzedniego logowania sie-->
            <!-- todo: wwwerrsji na produkcje usun plik env.copy -->
            <!-- todo: koniecznosc testowania na online produkcji-->
            <!-- todo: przygotowqanie dokumentacji do aplikacji readme-->
            <!-- todo: mozliwosc widzenia nowych userow przezz managerofw orazadmina glowngo-->
            <!-- todo: koniecznosc reorganizacji struktury folderow zmany sciezek na produkcji produkcji-->
            <!-- todo: -usuniecie w wersjii produkcyjnej unit testow
            debug true w env  env.copy ,insttaaltion.lock, oraz seederow -->
            <header class="mb-8 animate-fade-up">
                <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <div class="mb-3 flex items-center gap-2">
                            <span class="h-1.5 w-7 rounded-full bg-indigo-600"></span>

                            <span class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">
                                Overview
                            </span>
                        </div>

                        <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Dashboard
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 sm:text-base">
                            Welcome back. Here's what's happening in your CRM today.
                        </p>
                    </div>

                    <!-- Dashboard Actions -->
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                        <!-- Uninstall Button - Admin Only -->
                        <router-link
                            v-if="authStore.user?.role === 'admin'"
                            to="/settings/uninstall"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl border border-red-200 bg-white px-4 py-3 text-sm font-semibold text-red-600 shadow-sm transition hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        >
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
                                    d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                                />
                            </svg>

                            Uninstall CRM
                        </router-link>
                    </div>
                </div>
            </header>

            <!-- KPI Cards -->
            <section aria-label="CRM statistics">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-700">
                        At a glance
                    </h2>

                    <span class="text-xs text-slate-400">
                        Your CRM overview
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <!-- Contacts -->
                    <div class="dashboard-stat-card group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Total Contacts
                                </p>

                                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ stats.contacts }}
                                </p>
                            </div>

                            <div class="dashboard-stat-icon bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                                    />
                                    <circle cx="10" cy="7" r="4" />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"
                                    />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>

                            <span class="text-xs text-slate-500">
                                Contacts in your CRM
                            </span>
                        </div>
                    </div>

                    <!-- Companies -->
                    <div class="dashboard-stat-card group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Companies
                                </p>

                                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ stats.companies }}
                                </p>
                            </div>

                            <div class="dashboard-stat-icon bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h2m2 0h2M9 11h2m2 0h2M9 15h2m2 0h2"
                                    />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>

                            <span class="text-xs text-slate-500">
                                Companies in your CRM
                            </span>
                        </div>
                    </div>

                    <!-- Deals -->
                    <div class="dashboard-stat-card group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Active Deals
                                </p>

                                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ stats.deals }}
                                </p>
                            </div>

                            <div class="dashboard-stat-icon bg-violet-50 text-violet-600 group-hover:bg-violet-600 group-hover:text-white">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3v18m6-14H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"
                                    />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>

                            <span class="text-xs text-slate-500">
                                Deals currently loaded
                            </span>
                        </div>
                    </div>

                    <!-- Tasks -->
                    <div class="dashboard-stat-card group">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Tasks
                                </p>

                                <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                                    {{ stats.tasks }}
                                </p>
                            </div>

                            <div class="dashboard-stat-icon bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white">
                                <svg
                                    class="h-6 w-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m9 11 3 3L22 4"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"
                                    />
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>

                            <span class="text-xs text-slate-500">
                                Tasks currently loaded
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Deal Status -->
            <section class="mt-10 animate-fade-up">
                <div class="mb-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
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
                                    d="M3 3v18h18M18 17V9M13 17V5M8 17v-3"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                                Deal Status
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                Distribution of active, won and lost deals.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="grid grid-cols-1 items-center gap-8 p-5 sm:p-8 lg:grid-cols-2 lg:gap-12">

                        <!-- Doughnut Chart -->
                        <div class="flex flex-col items-center justify-center">
                            <div class="relative h-56 w-56 sm:h-64 sm:w-64">
                                <svg
                                    viewBox="0 0 240 240"
                                    class="h-full w-full -rotate-90"
                                    role="img"
                                    aria-label="Deal status doughnut chart"
                                >
                                    <circle
                                        cx="120"
                                        cy="120"
                                        r="82"
                                        fill="none"
                                        stroke="#f1f5f9"
                                        stroke-width="25"
                                    />

                                    <circle
                                        v-for="segment in dealStatusSegments"
                                        :key="segment.key"
                                        cx="120"
                                        cy="120"
                                        r="82"
                                        fill="none"
                                        :stroke="segment.color"
                                        stroke-width="25"
                                        stroke-linecap="round"
                                        :stroke-dasharray="`${segment.length} ${circumference - segment.length}`"
                                        :stroke-dashoffset="-segment.offset"
                                        class="transition-all duration-700"
                                    >
                                        <title>
                                            {{ segment.label }}: {{ segment.count }}
                                        </title>
                                    </circle>
                                </svg>

                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Total deals
                                    </span>

                                    <span class="mt-2 text-4xl font-bold tracking-tight text-slate-900">
                                        {{ dealStatus.total }}
                                    </span>

                                    <span class="mt-1 text-xs text-slate-500">
                                        All statuses
                                    </span>
                                </div>
                            </div>

                            <p class="mt-4 text-center text-xs text-slate-400">
                                Overview of your sales pipeline
                            </p>
                        </div>

                        <!-- Chart Legend -->
                        <div>
                            <div class="mb-4">
                                <h3 class="text-sm font-semibold text-slate-800">
                                    Deal breakdown
                                </h3>

                                <p class="mt-1 text-xs text-slate-500">
                                    Deals grouped by current status.
                                </p>
                            </div>

                            <div class="space-y-3">
                                <div
                                    v-for="item in dealStatus.items"
                                    :key="item.key"
                                    class="rounded-xl border border-slate-100 bg-white p-4 transition-colors duration-200 hover:border-slate-200 hover:bg-slate-50/70"
                                >
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="h-3 w-3 shrink-0 rounded-full"
                                                :style="{ backgroundColor: item.color }"
                                            ></span>

                                            <span class="text-sm font-medium text-slate-700">
                                                {{ item.label }}
                                            </span>
                                        </div>

                                        <div class="text-right">
                                            <span class="text-lg font-bold text-slate-900">
                                                {{ item.count }}
                                            </span>

                                            <span class="ml-2 text-xs text-slate-400">
                                                deals
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-3 flex items-center gap-3">
                                        <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                            <div
                                                class="h-full rounded-full transition-all duration-500"
                                                :style="{
                                                    width: `${item.percentage}%`,
                                                    backgroundColor: item.color,
                                                }"
                                            ></div>
                                        </div>

                                        <span class="w-10 text-right text-xs font-semibold text-slate-500">
                                            {{ item.percentage }}%
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <p class="mt-4 text-xs leading-5 text-slate-400">
                                For a more detailed sales overview, visit Reports & Analytics.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Premium Banner -->
            <section class="mt-10 animate-fade-up">
                <div class="relative overflow-hidden rounded-2xl bg-slate-900 p-6 shadow-sm sm:p-8">
                    <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -right-2 -top-10 h-44 w-44 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -bottom-24 right-24 h-48 w-48 rounded-full bg-indigo-500/20 blur-3xl"></div>

                    <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-center">
                        <div class="max-w-2xl">
                            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-indigo-400/30 bg-indigo-400/10 px-3 py-1.5">
                                <svg
                                    class="h-4 w-4 text-indigo-300"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z"
                                    />
                                </svg>

                                <span class="text-xs font-semibold tracking-wide text-indigo-200">
                                    CRM PREMIUM
                                </span>
                            </div>

                            <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                                Take your CRM further
                            </h2>

                            <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                                Explore future possibilities for employee chat, advanced analytics,
                                automation and team collaboration.
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-3">
                            <div class="hidden h-14 w-14 items-center justify-center rounded-2xl border border-white/10 bg-white/5 sm:flex">
                                <svg
                                    class="h-7 w-7 text-indigo-300"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12"
                                    />
                                    <circle cx="12" cy="12" r="4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Create Manager - Admin Only -->
            <section
                v-if="authStore.user?.role === 'admin'"
                class="mt-10 animate-fade-up"
            >
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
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
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m-3-3h6"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                            Create New Manager
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Add a manager account to your CRM.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <form class="space-y-5" @submit.prevent="submitManager">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="manager-first-name" class="mb-2 block text-sm font-medium text-slate-700">
                                    First Name
                                </label>
                                <input
                                    id="manager-first-name"
                                    v-model="managerForm.first_name"
                                    type="text"
                                    name="first_name"
                                    autocomplete="given-name"
                                    placeholder="Enter first name"
                                    :class="managerValidation.fieldClass('first_name', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10')"
                                    @input="managerValidation.clearFieldError('first_name')"
                                />
                                <p v-if="managerValidation.fieldError('first_name')" class="mt-1 text-xs text-red-600">
                                    {{ managerValidation.fieldError('first_name') }}
                                </p>
                            </div>

                            <div>
                                <label for="manager-last-name" class="mb-2 block text-sm font-medium text-slate-700">
                                    Last Name
                                </label>
                                <input
                                    id="manager-last-name"
                                    v-model="managerForm.last_name"
                                    type="text"
                                    name="last_name"
                                    autocomplete="family-name"
                                    placeholder="Enter last name"
                                    :class="managerValidation.fieldClass('last_name', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10')"
                                    @input="managerValidation.clearFieldError('last_name')"
                                />
                                <p v-if="managerValidation.fieldError('last_name')" class="mt-1 text-xs text-red-600">
                                    {{ managerValidation.fieldError('last_name') }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="manager-email" class="mb-2 block text-sm font-medium text-slate-700">
                                    Email Address
                                </label>
                                <input
                                    id="manager-email"
                                    v-model="managerForm.email"
                                    type="email"
                                    name="email"
                                    autocomplete="email"
                                    placeholder="manager@example.com"
                                    :class="managerValidation.fieldClass('email', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10')"
                                    @input="managerValidation.clearFieldError('email')"
                                />
                                <p v-if="managerValidation.fieldError('email')" class="mt-1 text-xs text-red-600">
                                    {{ managerValidation.fieldError('email') }}
                                </p>
                            </div>

                            <div>
                                <label for="manager-password" class="mb-2 block text-sm font-medium text-slate-700">
                                    Password
                                </label>
                                <input
                                    id="manager-password"
                                    v-model="managerForm.password"
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                    placeholder="Create a password"
                                    :class="managerValidation.fieldClass('password', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10')"
                                    @input="managerValidation.clearFieldError('password')"
                                />
                                <p v-if="managerValidation.fieldError('password')" class="mt-1 text-xs text-red-600">
                                    {{ managerValidation.fieldError('password') }}
                                </p>
                            </div>

                            <div>
                                <label for="manager-password-confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                                    Confirm Password
                                </label>
                                <input
                                    id="manager-password-confirmation"
                                    v-model="managerForm.password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                    placeholder="Confirm the password"
                                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                />
                            </div>
                        </div>

                        <p v-if="managerValidation.generalError.value" class="text-sm text-red-600">
                            {{ managerValidation.generalError.value }}
                        </p>

                        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-5 text-slate-500">
                                The account will be created with the Manager role.
                            </p>

                            <button
                                type="submit"
                                :disabled="managerLoading"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                <svg
                                    v-if="!managerLoading"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    aria-hidden="true"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                </svg>
                                <span v-else class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>

                                {{ managerLoading ? 'Creating...' : 'Create Manager' }}
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Create Employee - Manager Only -->
            <section
                v-if="authStore.user?.role === 'manager'"
                class="mt-10 animate-fade-up"
            >
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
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
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m-3-3h6"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                            Create New Employee
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Add an employee account to your team.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <form class="space-y-5" @submit.prevent="submitEmployee">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <label for="employee-first-name" class="mb-2 block text-sm font-medium text-slate-700">
                                    First Name
                                </label>
                                <input
                                    id="employee-first-name"
                                    v-model="employeeForm.first_name"
                                    type="text"
                                    name="first_name"
                                    autocomplete="given-name"
                                    placeholder="Enter first name"
                                    :class="employeeValidation.fieldClass('first_name', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10')"
                                    @input="employeeValidation.clearFieldError('first_name')"
                                />
                                <p v-if="employeeValidation.fieldError('first_name')" class="mt-1 text-xs text-red-600">
                                    {{ employeeValidation.fieldError('first_name') }}
                                </p>
                            </div>

                            <div>
                                <label for="employee-last-name" class="mb-2 block text-sm font-medium text-slate-700">
                                    Last Name
                                </label>
                                <input
                                    id="employee-last-name"
                                    v-model="employeeForm.last_name"
                                    type="text"
                                    name="last_name"
                                    autocomplete="family-name"
                                    placeholder="Enter last name"
                                    :class="employeeValidation.fieldClass('last_name', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10')"
                                    @input="employeeValidation.clearFieldError('last_name')"
                                />
                                <p v-if="employeeValidation.fieldError('last_name')" class="mt-1 text-xs text-red-600">
                                    {{ employeeValidation.fieldError('last_name') }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="employee-email" class="mb-2 block text-sm font-medium text-slate-700">
                                    Email Address
                                </label>
                                <input
                                    id="employee-email"
                                    v-model="employeeForm.email"
                                    type="email"
                                    name="email"
                                    autocomplete="email"
                                    placeholder="employee@example.com"
                                    :class="employeeValidation.fieldClass('email', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10')"
                                    @input="employeeValidation.clearFieldError('email')"
                                />
                                <p v-if="employeeValidation.fieldError('email')" class="mt-1 text-xs text-red-600">
                                    {{ employeeValidation.fieldError('email') }}
                                </p>
                            </div>

                            <div>
                                <label for="employee-password" class="mb-2 block text-sm font-medium text-slate-700">
                                    Password
                                </label>
                                <input
                                    id="employee-password"
                                    v-model="employeeForm.password"
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                    placeholder="Create a password"
                                    :class="employeeValidation.fieldClass('password', 'block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10')"
                                    @input="employeeValidation.clearFieldError('password')"
                                />
                                <p v-if="employeeValidation.fieldError('password')" class="mt-1 text-xs text-red-600">
                                    {{ employeeValidation.fieldError('password') }}
                                </p>
                            </div>

                            <div>
                                <label for="employee-password-confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                                    Confirm Password
                                </label>
                                <input
                                    id="employee-password-confirmation"
                                    v-model="employeeForm.password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                    placeholder="Confirm the password"
                                    class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10"
                                />
                            </div>
                        </div>

                        <p v-if="employeeValidation.generalError.value" class="text-sm text-red-600">
                            {{ employeeValidation.generalError.value }}
                        </p>

                        <div class="flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-5 text-slate-500">
                                The account will be created with the Employee role and assigned to your team.
                            </p>

                            <button
                                type="submit"
                                :disabled="employeeLoading"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                <svg
                                    v-if="!employeeLoading"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    aria-hidden="true"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                </svg>
                                <span v-else class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>

                                {{ employeeLoading ? 'Creating...' : 'Create Employee' }}
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Recently Created Users -->
            <section
                v-if="['admin', 'manager'].includes(authStore.user?.role)"
                class="mt-10 animate-fade-up"
            >
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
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
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-3v6m-3-3h6"
                            />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                            Recently Created Users
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Accounts you have created.
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Name
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Email
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Role
                                    </th>
                                    <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                        Created
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                <tr v-if="usersLoading">
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">
                                        Loading users...
                                    </td>
                                </tr>

                                <tr v-else-if="recentUsers.length === 0">
                                    <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">
                                        No users have been created yet.
                                    </td>
                                </tr>

                                <template v-else>
                                    <tr
                                        v-for="user in recentUsers"
                                        :key="user.id"
                                        class="transition-colors hover:bg-slate-50/70"
                                    >
                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-900">
                                            {{ user.name }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                            {{ user.email }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span
                                                class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                                                :class="user.role === 'manager'
                                                    ? 'bg-indigo-50 text-indigo-700'
                                                    : 'bg-emerald-50 text-emerald-700'"
                                            >
                                                {{ formatUserRole(user.role) }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">
                                            {{ formatUserDate(user.created_at) }}
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="mt-10 animate-fade-up">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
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
                                d="M12 8v4l3 2"
                            />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
                            Recent Activity
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Your latest CRM activities.
                        </p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <ActivityTimeline :limit="5" />
                </div>
            </section>

            <!-- Footer spacing -->
            <div class="h-4"></div>
        </main>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';

import Navigation from '../components/Navigation.vue';
import ActivityTimeline from '../components/ActivityTimeline.vue';

import { useContactsStore } from '../stores/contacts';
import { useCompaniesStore } from '../stores/companies';
import { useDealsStore } from '../stores/deals';
import { useTasksStore } from '../stores/tasks';
import { useAuthStore } from '../stores/auth';
import { useToastStore } from '../stores/toast';

import usersApi from '../api/users';
import { useFormValidation } from '../composables/useFormValidation';

const authStore = useAuthStore();
const toast = useToastStore();

const contactsStore = useContactsStore();
const companiesStore = useCompaniesStore();
const dealsStore = useDealsStore();
const tasksStore = useTasksStore();

const managerForm = ref({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const employeeForm = ref({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const managerValidation = useFormValidation();
const employeeValidation = useFormValidation();

const managerLoading = ref(false);
const employeeLoading = ref(false);

const recentUsers = ref([]);
const usersLoading = ref(false);

const stats = ref({
    contacts: 0,
    companies: 0,
    deals: 0,
    tasks: 0,
});

const circumference = 2 * Math.PI * 82;

const dealStatus = computed(() => {
    const deals = dealsStore.deals ?? [];

    const total = deals.length;

    const won = deals.filter(deal => {
        return Boolean(deal.is_won);
    }).length;

    const lost = deals.filter(deal => {
        return Boolean(deal.is_lost);
    }).length;

    const active = Math.max(0, total - won - lost);

    const items = [
        {
            key: 'active',
            label: 'Active Deals',
            count: active,
            color: '#6366f1',
        },
        {
            key: 'won',
            label: 'Won Deals',
            count: won,
            color: '#10b981',
        },
        {
            key: 'lost',
            label: 'Lost Deals',
            count: lost,
            color: '#f43f5e',
        },
    ].map(item => ({
        ...item,
        percentage: total > 0
            ? Math.round((item.count / total) * 100)
            : 0,
    }));

    return {
        total,
        items,
    };
});

const dealStatusSegments = computed(() => {
    let offset = 0;

    return dealStatus.value.items.map(item => {
        const length = dealStatus.value.total > 0
            ? (item.count / dealStatus.value.total) * circumference
            : 0;

        const segment = {
            ...item,
            length,
            offset,
        };

        offset += length;

        return segment;
    });
});

function formatUserRole(role) {
    if (!role) {
        return '';
    }

    return role.charAt(0).toUpperCase() + role.slice(1);
}

function formatUserDate(date) {
    if (!date) {
        return '—';
    }

    const parsedDate = new Date(date);

    if (Number.isNaN(parsedDate.getTime())) {
        return '—';
    }

    return new Intl.DateTimeFormat('en-US', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(parsedDate);
}

async function fetchRecentUsers() {
    if (!['admin', 'manager'].includes(authStore.user?.role)) {
        recentUsers.value = [];
        return;
    }

    usersLoading.value = true;

    try {
        const response = await usersApi.index();
        const payload = response.data;

        if (Array.isArray(payload)) {
            recentUsers.value = payload;
        } else if (Array.isArray(payload?.users)) {
            recentUsers.value = payload.users;
        } else if (Array.isArray(payload?.data)) {
            recentUsers.value = payload.data;
        } else {
            recentUsers.value = [];
        }
    } catch (error) {
        console.error('Users loading error:', error);
    } finally {
        usersLoading.value = false;
    }
}

async function submitManager() {
    if (managerLoading.value) {
        return;
    }

    managerValidation.clearErrors();
    managerLoading.value = true;

    try {
        const response = await usersApi.storeManager(managerForm.value);

        managerForm.value = {
            first_name: '',
            last_name: '',
            email: '',
            password: '',
            password_confirmation: '',
        };

        await fetchRecentUsers();

        toast.success(
            response.data.message || 'Manager account created successfully.',
        );
    } catch (error) {
        const isValidationError = managerValidation.handleValidationError(error);

        if (!isValidationError) {
            toast.error(managerValidation.generalError.value);
        }
    } finally {
        managerLoading.value = false;
    }
}

async function submitEmployee() {
    if (employeeLoading.value) {
        return;
    }

    employeeValidation.clearErrors();
    employeeLoading.value = true;

    try {
        const response = await usersApi.storeEmployee(employeeForm.value);

        employeeForm.value = {
            first_name: '',
            last_name: '',
            email: '',
            password: '',
            password_confirmation: '',
        };

        await fetchRecentUsers();

        toast.success(
            response.data.message || 'Employee account created successfully.',
        );
    } catch (error) {
        const isValidationError = employeeValidation.handleValidationError(error);

        if (!isValidationError) {
            toast.error(employeeValidation.generalError.value);
        }
    } finally {
        employeeLoading.value = false;
    }
}

onMounted(async () => {
    await fetchRecentUsers();

    try {
        await companiesStore.fetchCompanies();
        stats.value.companies = companiesStore.companies.length;
    } catch (error) {
        console.error('Companies loading error:', error);
    }

    try {
        await contactsStore.fetchContacts();
        stats.value.contacts = contactsStore.contacts.length;
    } catch (error) {
        console.error('Contacts loading error:', error);
    }

    try {
        await dealsStore.fetchDeals();
        stats.value.deals = dealsStore.deals.length;
    } catch (error) {
        console.error('Deals loading error:', error);
    }

    try {
        await tasksStore.fetchTasks();
        stats.value.tasks = tasksStore.tasks.length;
    } catch (error) {
        console.error('Tasks loading error:', error);
    }
});
</script>

<style scoped>
.dashboard-stat-card {
    min-width: 0;
    border: 1px solid rgb(226 232 240 / 0.85);
    border-radius: 1rem;
    background: #fff;
    padding: 1.25rem;
    box-shadow: 0 2px 8px rgb(15 23 42 / 0.025);
    transition:
        border-color 200ms ease,
        box-shadow 200ms ease,
        transform 200ms ease;
}

.dashboard-stat-card:hover {
    transform: translateY(-3px);
    border-color: rgb(203 213 225);
    box-shadow: 0 12px 24px -12px rgb(15 23 42 / 0.16);
}

.dashboard-stat-icon {
    display: flex;
    height: 3rem;
    width: 3rem;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 0.875rem;
    transition:
        background-color 200ms ease,
        color 200ms ease;
}

@media (min-width: 640px) {
    .dashboard-stat-card {
        padding: 1.5rem;
    }
}

@media (prefers-reduced-motion: reduce) {
    .dashboard-stat-card,
    .dashboard-stat-icon {
        transition: none;
    }

    .dashboard-stat-card:hover {
        transform: none;
    }
}
</style>
