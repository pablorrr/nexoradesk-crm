<script setup>
import { ref, onMounted } from 'vue';
import uninstallApi from '../../api/uninstall';

console.log('[UNINSTALL] Komponent Uninstall.vue został załadowany.');

const password = ref('');
const confirmation = ref('');

const loading = ref(false);
const error = ref('');
const success = ref('');

onMounted(() => {
    console.log('[UNINSTALL] Komponent został zamontowany w DOM.');
});

console.log('[UNINSTALL] Inicjalizacja formularza zakończona.');

const uninstall = async () => {
    console.log('[UNINSTALL] Kliknięto przycisk – funkcja uninstall() uruchomiona');

    error.value = '';
    success.value = '';

    console.log('[UNINSTALL] Sprawdzanie formularza...');

    if (!password.value) {
        console.warn('[UNINSTALL] Nie podano hasła.');
        error.value = 'Podaj hasło administratora.';
        return;
    }

    if (confirmation.value !== 'ODINSTALUJ CRM') {
        console.warn('[UNINSTALL] Nieprawidłowa fraza potwierdzająca.');
        error.value = 'Wpisz dokładnie: ODINSTALUJ CRM';
        return;
    }

    console.log('[UNINSTALL] Walidacja formularza zakończona.');
    console.log('[UNINSTALL] Rozpoczynam wysyłanie żądania API...');

    loading.value = true;

    try {
        const response = await uninstallApi.uninstall({
            password: password.value,
            confirmation: confirmation.value,
        });

        console.log('[UNINSTALL] Odpowiedź API:', response.status);
        console.log('[UNINSTALL] Komunikat serwera:', response.data);

        success.value = response.data.message;

        setTimeout(() => {
            const appUrl = document.querySelector('meta[name="app-url"]')?.content;

            console.log('[UNINSTALL] appUrl:', appUrl);
            console.log('[UNINSTALL] Cel przekierowania:', `${appUrl}/install.php`);

            window.location.assign(`${appUrl}/install.php`);
        }, 2000);
    } catch (err) {
        console.error('[UNINSTALL] Błąd deinstalacji:', err);
        console.error('[UNINSTALL] Status HTTP:', err.response?.status);
        console.error('[UNINSTALL] Odpowiedź serwera:', err.response?.data);

        error.value =
            err.response?.data?.message ||
            'Wystąpił błąd podczas odinstalowywania CRM.';

    } finally {
        loading.value = false;
        console.log('[UNINSTALL] Zakończono obsługę żądania.');
    }
};
</script>

<template>
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">
                Odinstaluj CRM
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Przywróć aplikację do stanu sprzed instalacji.
            </p>
        </div>

        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <div class="flex gap-3">
                <div class="mt-0.5 text-red-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v3m0 4h.01M10.29 3.86l-8.1 14.02A2 2 0 003.92 21h16.16a2 2 0 001.73-3.12l-8.1-14.02a2 2 0 00-3.46 0z"
                        />
                    </svg>
                </div>

                <div>
                    <h2 class="font-semibold text-red-800">
                        Uwaga! Operacja jest nieodwracalna.
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-red-700">
                        Deinstalacja usunie dane CRM oraz tabele aplikacji
                        z bazy danych. Zostanie również zresetowana
                        konfiguracja instalacji.
                    </p>

                    <p class="mt-2 text-sm font-medium text-red-700">
                        Pliki aplikacji i sama baza danych MySQL nie zostaną
                        usunięte.
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">
                Potwierdzenie deinstalacji
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Aby kontynuować, potwierdź swoją tożsamość i zamiar
                odinstalowania aplikacji.
            </p>

            <form class="mt-6 space-y-5" @submit.prevent="uninstall">
                <div>
                    <label
                        for="password"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Hasło administratora
                    </label>

                    <input
                        id="password"
                        v-model="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        :disabled="loading || !!success"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 disabled:bg-slate-100"
                        placeholder="Wpisz swoje hasło"
                    />
                </div>

                <div>
                    <label
                        for="confirmation"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Wpisz frazę potwierdzającą
                    </label>

                    <input
                        id="confirmation"
                        v-model="confirmation"
                        type="text"
                        autocomplete="off"
                        required
                        :disabled="loading || !!success"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 disabled:bg-slate-100"
                        placeholder="ODINSTALUJ CRM"
                    />

                    <p class="mt-1.5 text-xs text-slate-500">
                        Wpisz dokładnie:
                        <span class="font-semibold text-red-600">
                            ODINSTALUJ CRM
                        </span>
                    </p>
                </div>

                <div
                    v-if="error"
                    role="alert"
                    class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                >
                    {{ error }}
                </div>

                <div
                    v-if="success"
                    role="status"
                    class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
                >
                    {{ success }}
                    <p class="mt-1">
                        Za chwilę nastąpi przekierowanie do instalatora.
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <button
                        type="submit"
                        :disabled="loading || !!success"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                    >
                        <span v-if="loading">
                            Odinstalowywanie...
                        </span>

                        <span v-else>
                            Odinstaluj CRM
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
