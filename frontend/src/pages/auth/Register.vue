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
    py-10
    "
    >


        <div
            class="
        w-full
        max-w-md
        animate-fade-up
        "
        >





            <!-- Brand -->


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

                    Create account

                </h1>




                <p
                    class="
                mt-3
                text-slate-500
                "
                >

                    Start managing your CRM today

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
                    @submit.prevent="handleRegister"
                    class="space-y-5"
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


                        <p class="font-semibold">
                            Registration error
                        </p>


                        <p class="text-sm mt-1">
                            {{ error }}
                        </p>


                    </div>








                    <!-- Name -->


                    <div>


                        <label
                            class="
                        text-sm
                        font-medium
                        text-slate-700
                        "
                        >

                            Full name

                        </label>



                        <input

                            v-model="form.name"

                            type="text"

                            autocomplete="name"

                            required

                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        px-4
                        py-3
                        bg-white
                        outline-none
                        focus:ring-4
                        focus:ring-indigo-100
                        focus:border-indigo-500
                        transition
                        "

                        />


                    </div>









                    <!-- Email -->


                    <div>


                        <label
                            class="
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

                            autocomplete="email"

                            required

                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        px-4
                        py-3
                        bg-white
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

                            autocomplete="new-password"

                            minlength="8"

                            required

                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        px-4
                        py-3
                        bg-white
                        outline-none
                        focus:ring-4
                        focus:ring-indigo-100
                        focus:border-indigo-500
                        transition
                        "

                        />


                    </div>









                    <!-- Confirm Password -->


                    <div>


                        <label
                            class="
                        text-sm
                        font-medium
                        text-slate-700
                        "
                        >

                            Confirm password

                        </label>



                        <input

                            v-model="form.password_confirmation"

                            type="password"

                            autocomplete="new-password"

                            required


                            class="
                        mt-2
                        w-full
                        rounded-xl
                        border
                        border-slate-200
                        px-4
                        py-3
                        bg-white
                        outline-none
                        focus:ring-4
                        focus:ring-indigo-100
                        focus:border-indigo-500
                        transition
                        "

                        />


                    </div>








                    <!-- Submit -->


                    <button

                        type="submit"

                        :disabled="loading"

                        class="
                    mt-3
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

                        Creating account...

                    </span>


                        <span v-else>

                        Create account

                    </span>


                    </button>





                </form>







                <!-- Login link -->


                <p
                    class="
                mt-8
                text-center
                text-sm
                text-slate-500
                "
                >

                    Already have an account?


                    <router-link

                        to="/login"

                        class="
                    font-semibold
                    text-indigo-600
                    hover:text-indigo-700
                    "

                    >

                        Sign in

                    </router-link>


                </p>






            </div>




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
    router.push('/');
  } catch (err) {
    error.value = err.response?.data?.message || 'Registration failed. Please try again.';
  } finally {
    loading.value = false;
  }
}
</script>
