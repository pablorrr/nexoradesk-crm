<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="modelValue"
            class="fixed inset-0 z-50 flex items-center justify-center px-4"
            role="dialog"
            aria-modal="true"
            :aria-labelledby="titleId"
            @keydown.esc="handleCancel"
        >
            <!-- Backdrop -->
            <div
                class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm"
                @click="handleCancel"
            ></div>

            <!-- Modal -->
            <Transition
                appear
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 translate-y-2 scale-95"
                enter-to-class="opacity-100 translate-y-0 scale-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0 scale-100"
                leave-to-class="opacity-0 translate-y-2 scale-95"
            >
                <div
                    v-if="modelValue"
                    class="
                        relative
                        w-full
                        max-w-md
                        overflow-hidden
                        rounded-2xl
                        border
                        border-slate-200
                        bg-white
                        shadow-2xl
                    "
                    @click.stop
                >
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Icon -->
                        <div
                            class="
                                mb-5
                                flex
                                h-12
                                w-12
                                items-center
                                justify-center
                                rounded-xl
                            "
                            :class="iconBackgroundClass"
                        >
                            <svg
                                v-if="type === 'danger'"
                                class="h-6 w-6"
                                :class="iconClass"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path
                                    d="M10.3 2.9 1.8 17a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 2.9a2 2 0 0 0-3.4 0Z"
                                />
                                <path d="M12 9v4" />
                                <path d="M12 17h.01" />
                            </svg>

                            <svg
                                v-else
                                class="h-6 w-6"
                                :class="iconClass"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M12 3v12" />
                                <path d="m8 11 4 4 4-4" />
                                <path d="M5 21h14" />
                            </svg>
                        </div>

                        <!-- Title -->
                        <h2
                            :id="titleId"
                            class="
                                text-lg
                                font-semibold
                                tracking-tight
                                text-slate-900
                            "
                        >
                            {{ title }}
                        </h2>

                        <!-- Message -->
                        <p
                            class="
                                mt-2
                                text-sm
                                leading-6
                                text-slate-500
                            "
                        >
                            {{ message }}
                        </p>
                    </div>

                    <!-- Actions -->
                    <div
                        class="
                            flex
                            items-center
                            justify-end
                            gap-3
                            border-t
                            border-slate-100
                            bg-slate-50/70
                            px-6
                            py-4
                        "
                    >
                        <button
                            type="button"
                            class="
                                rounded-xl
                                px-4
                                py-2.5
                                text-sm
                                font-medium
                                text-slate-600
                                transition
                                hover:bg-slate-200
                                hover:text-slate-900
                                focus:outline-none
                                focus:ring-2
                                focus:ring-slate-300
                                focus:ring-offset-2
                            "
                            @click="handleCancel"
                        >
                            {{ cancelText }}
                        </button>

                        <button
                            type="button"
                            class="
                                rounded-xl
                                px-4
                                py-2.5
                                text-sm
                                font-medium
                                text-white
                                shadow-sm
                                transition
                                focus:outline-none
                                focus:ring-2
                                focus:ring-offset-2
                            "
                            :class="confirmButtonClass"
                            @click="handleConfirm"
                        >
                            {{ confirmText }}
                        </button>
                    </div>
                </div>
            </Transition>
        </div>
    </Transition>
</template>

<script setup>
import { computed, onBeforeUnmount, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },

    title: {
        type: String,
        default: 'Are you sure?',
    },

    message: {
        type: String,
        default: 'This action cannot be undone.',
    },

    confirmText: {
        type: String,
        default: 'Confirm',
    },

    cancelText: {
        type: String,
        default: 'Cancel',
    },

    type: {
        type: String,
        default: 'danger',
        validator: value => ['danger', 'restore'].includes(value),
    },
});

const emit = defineEmits([
    'update:modelValue',
    'confirm',
    'cancel',
]);

const titleId = `confirm-modal-title-${Math.random()
    .toString(36)
    .slice(2)}`;

const iconBackgroundClass = computed(() => {
    return props.type === 'danger'
        ? 'bg-red-50'
        : 'bg-emerald-50';
});

const iconClass = computed(() => {
    return props.type === 'danger'
        ? 'text-red-600'
        : 'text-emerald-600';
});

const confirmButtonClass = computed(() => {
    return props.type === 'danger'
        ? 'bg-red-600 hover:bg-red-700 focus:ring-red-500'
        : 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500';
});

function handleConfirm() {
    emit('confirm');
    emit('update:modelValue', false);
}

function handleCancel() {
    emit('cancel');
    emit('update:modelValue', false);
}

function handleEscape(event) {
    if (props.modelValue && event.key === 'Escape') {
        handleCancel();
    }
}

watch(
    () => props.modelValue,
    value => {
        if (value) {
            document.addEventListener('keydown', handleEscape);
        } else {
            document.removeEventListener('keydown', handleEscape);
        }
    }
);

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleEscape);
});
</script>
