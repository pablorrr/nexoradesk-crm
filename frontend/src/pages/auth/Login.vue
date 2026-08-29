<template>

    <div
        class="
    min-h-screen
    bg-gradient-to-br
    from-slate-100
    via-white
    to-indigo-100
    flex
    items-center
    justify-center
    px-4
    "
    >


        <div
            class="
        w-full
        max-w-md
        animate-fade-up
        "
        >


            <!-- Logo / Brand -->

            <div class="text-center mb-8">


                <div
                    class="
                mx-auto
                h-16
                w-16
                rounded-2xl
                bg-indigo-600
                flex
                items-center
                justify-center
                shadow-xl
                shadow-indigo-200
                "
                >

                <span
                    class="
                    text-3xl
                    font-bold
                    text-white
                    "
                >
                    C
                </span>


                </div>


                <h1
                    class="
                mt-6
                text-4xl
                font-bold
                text-slate-900
                "
                >

                    Welcome back

                </h1>


                <p
                    class="
                mt-3
                text-slate-500
                "
                >

                    Sign in to your CRM account

                </p>


            </div>


            <!-- Card -->


            <div
                class="
            glass
            rounded-3xl
            p-8
            shadow-xl
            "
            >


                <form
                    @submit.prevent="handleLogin"
                    class="space-y-6"
                >


                    <!-- Error -->


                    <div
                        v-if="error"

                        class="
                    rounded-2xl
                    bg-red-50
                    border
                    border-red-100
                    p-4
                    text-red-700
                    animate-fade-up
                    "
                    >


                        <div class="flex gap-3">


                            <svg
                                class="h-5 w-5 text-red-500"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >

                                <path
                                    fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd"
                                />

                            </svg>


                            <div>

                                <p class="font-semibold">
                                    Login failed
                                </p>


                                <p class="text-sm mt-1">
                                    {{ error }}
                                </p>


                            </div>


                        </div>


                    </div>


                    <!-- Email -->


                    <div>


                        <label
                            class="
                        block
                        text-sm
                        font-medium
                        text-slate-700
                        "
                        >

                            Email address

                        </label>


                        <input

                            v-model="form.email"

                            type="email"

                            required

                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        bg-white
                        px-4
                        py-3
                        text-slate-900
                        outline-none
                        focus:ring-4
                        focus:ring-indigo-100
                        focus:border-indigo-500
                        transition
                        "

                        />


                    </div>


                    <!-- Password -->


                    <div>


                        <label
                            class="
                        block
                        text-sm
                        font-medium
                        text-slate-700
                        "
                        >

                            Password

                        </label>


                        <input

                            v-model="form.password"

                            type="password"

                            required

                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        bg-white
                        px-4
                        py-3
                        text-slate-900
                        outline-none
                        focus:ring-4
                        focus:ring-indigo-100
                        focus:border-indigo-500
                        transition
                        "

                        />


                    </div>


                    <!-- Button -->


                    <button

                        type="submit"

                        :disabled="loading"

                        class="
                    w-full
                    rounded-xl
                    bg-indigo-600
                    py-3
                    text-white
                    font-semibold
                    shadow-lg
                    shadow-indigo-200
                    hover:bg-indigo-700
                    hover:-translate-y-0.5
                    transition
                    disabled:opacity-50
                    "

                    >


                    <span v-if="loading">
                        Signing in...
                    </span>


                        <span v-else>
                        Sign in
                    </span>


                    </button>


                </form>


                <!-- Register -->


                <p
                    class="
                mt-8
                text-center
                text-sm
                text-slate-500
                "
                >

                    Don't have an account?


                    <router-link

                        to="/register"

                        class="
                    font-semibold
                    text-indigo-600
                    hover:text-indigo-700
                    "

                    >

                        Create account

                    </router-link>


                </p>


            </div>


        </div>


    </div>


</template>

<script setup>
import {ref} from 'vue';
import {useRouter} from 'vue-router';
import {useAuthStore} from '../../stores/auth';
import authApi from '../../api/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
    email: '',
    password: '',
});

const loading = ref(false);
const error = ref('');

async function handleLogin() {
    loading.value = true;
    error.value = '';

    try {
        const response = await authApi.login(form.value);
        authStore.setToken(response.data.data.token);
        authStore.setUser(response.data.data.user);
        router.push('/');
    } catch (err) {
        error.value = err.response?.data?.message || 'Login failed. Please check your credentials.';
    } finally {
        loading.value = false;
    }
}
</script>
