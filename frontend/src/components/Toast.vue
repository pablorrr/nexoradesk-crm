<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="translate-y-2 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-2 opacity-0"
    >
        <div
            v-if="visible"
            class="fixed top-6 right-6 z-50 w-full max-w-sm"
        >
            <div
                class="flex items-start gap-3 rounded-2xl border p-4 shadow-lg"
                :class="typeClasses"
            >
                <div class="flex-1 min-w-0">
                    <p
                        v-if="title"
                        class="font-semibold"
                    >
                        {{ title }}
                    </p>

                    <p class="text-sm mt-1">
                        {{ message }}
                    </p>
                </div>

                <button
                    type="button"
                    class="shrink-0 opacity-60 hover:opacity-100 transition"
                    @click="close"
                    aria-label="Close notification"
                >
                    ×
                </button>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { computed, onBeforeUnmount, ref } from 'vue';

const emit = defineEmits(['close']);

const props = defineProps({
    title: {
        type: String,
        default: '',
    },

    message: {
        type: String,
        default: '',
    },

    type: {
        type: String,
        default: 'success',
    },

    duration: {
        type: Number,
        default: 4000,
    },
});

const visible = ref(true);

let timeout = null;

const typeClasses = computed(() => {
    switch (props.type) {
        case 'error':
            return 'bg-red-50 border-red-100 text-red-700';

        case 'warning':
            return 'bg-amber-50 border-amber-100 text-amber-700';

        case 'info':
            return 'bg-blue-50 border-blue-100 text-blue-700';

        case 'success':
        default:
            return 'bg-green-50 border-green-100 text-green-700';
    }
});

const close = () => {
    visible.value = false;

    if (timeout) {
        clearTimeout(timeout);
        timeout = null;
    }

    emit('close');
};

if (props.duration > 0) {
    timeout = setTimeout(() => {
        close();
    }, props.duration);
}

onBeforeUnmount(() => {
    if (timeout) {
        clearTimeout(timeout);
    }
});
</script>
