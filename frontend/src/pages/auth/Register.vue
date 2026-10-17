<template>
    <div
        class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-50 px-4 py-10"
    >
        <!-- Background decoration -->
        <div
            class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-indigo-100/60 blur-3xl"
        ></div>

        <div
            class="pointer-events-none absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-blue-100/50 blur-3xl"
        ></div>

        <!-- Register container -->
        <div class="relative z-10 w-full max-w-md">
            <!-- Brand -->
            <div class="mb-8">
                <div class="mb-3 flex items-center justify-center gap-4">
                    <!-- Logo -->
                    <div
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-slate-900 shadow-lg shadow-slate-900/15"
                    >
                        <span class="text-3xl font-bold text-white">C</span>
                    </div>

                    <!-- Heading -->
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                        Create account
                    </h1>
                </div>

                <p class="text-center text-sm text-slate-500">
                    Start managing your CRM today
                </p>
            </div>

            <!-- Register card -->
            <div
                class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-200/50 sm:p-9"
            >
                <!-- Card heading -->
                <div class="mb-7">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Get started
                    </h2>

                    <p class="mt-1.5 text-sm text-slate-500">
                        Create your account to access your workspace.
                    </p>
                </div>

                <form @submit.prevent="handleRegister" class="space-y-5">
                    <!-- Error -->
                    <div
                        v-if="error"
                        class="flex gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700"
                        role="alert"
                    >
                        <svg
                            class="mt-0.5 h-5 w-5 shrink-0 text-red-500"
                            viewBox="0 0 20 20"
                            fill="currentColor"
                            aria-hidden="true"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"
                            />
                        </svg>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold">
                                Registration error
                            </p>

                            <p class="mt-1 break-words text-sm">
                                {{ error }}
                            </p>
                        </div>
                    </div>

                    <!-- Name -->
                    <div>
                        <label
                            for="name"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Full name
                        </label>

                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <circle cx="12" cy="8" r="4" />
                                <path
                                    d="M5 21v-2a7 7 0 0 1 14 0v2"
                                />
                            </svg>

                            <input
                                id="name"
                                v-model.trim="form.name"
                                type="text"
                                name="name"
                                autocomplete="name"
                                placeholder="Your full name"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                            />
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label
                            for="email"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Email address
                        </label>

                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <rect
                                    x="3"
                                    y="5"
                                    width="18"
                                    height="14"
                                    rx="2"
                                />
                                <path d="m3 7 9 6 9-6" />
                            </svg>

                            <input
                                id="email"
                                v-model.trim="form.email"
                                type="email"
                                name="email"
                                autocomplete="email"
                                placeholder="you@example.com"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                            />
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label
                            for="password"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Password
                        </label>

                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <rect
                                    x="4"
                                    y="10"
                                    width="16"
                                    height="11"
                                    rx="2"
                                />
                                <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                                <path d="M12 14v3" />
                            </svg>

                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                name="password"
                                autocomplete="new-password"
                                placeholder="At least 8 characters"
                                minlength="8"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                            />
                        </div>

                        <p class="mt-2 text-xs text-slate-400">
                            Use at least 8 characters.
                        </p>
                    </div>

                    <!-- Confirm password -->
                    <div>
                        <label
                            for="password_confirmation"
                            class="mb-2 block text-sm font-medium text-slate-700"
                        >
                            Confirm password
                        </label>

                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                aria-hidden="true"
                            >
                                <path
                                    d="m5 12 4 4L19 6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                                <path
                                    d="M21 12a9 9 0 1 1-2.64-6.36"
                                    stroke-linecap="round"
                                />
                            </svg>

                            <input
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Repeat your password"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                            />
                        </div>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        :disabled="loading"
                        class="group mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-indigo-700/20 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0"
                    >
                        <svg
                            v-if="loading"
                            class="h-5 w-5 animate-spin"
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
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                            />
                        </svg>

                        <span>
                            {{ loading ? 'Creating account...' : 'Create account' }}
                        </span>

                        <svg
                            v-if="!loading"
                            class="h-4 w-4 transition-transform group-hover:translate-x-1"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-7 border-t border-slate-100"></div>

                <!-- Login link -->
                <p class="text-center text-sm text-slate-500">
                    Already have an account?

                    <router-link
                        to="/login"
                        class="ml-1 font-semibold text-indigo-600 transition hover:text-indigo-800"
                    >
                        Sign in
                    </router-link>
                </p>
            </div>

            <!-- Footer -->
            <p class="mt-8 text-center text-xs text-slate-400">
                Secure access to your CRM workspace
            </p>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import authApi from '../../api/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const loading = ref(false);
const error = ref('');

async function handleRegister() {
    if (loading.value) {
        return;
    }

    loading.value = true;
    error.value = '';

    if (form.value.password !== form.value.password_confirmation) {
        error.value = 'Passwords do not match.';
        loading.value = false;
        return;
    }

    try {
        const response = await authApi.register(form.value);

        authStore.setToken(response.data.data.token);
        authStore.setUser(response.data.data.user);

        await router.push('/');
    } catch (err) {
        const validationErrors = err.response?.data?.errors;

        error.value =
            Object.values(validationErrors || {}).flat()[0] ||
            err.response?.data?.message ||
            'Registration failed. Please try again.';
    } finally {
        loading.value = false;
    }
}
</script>
