import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useToastStore = defineStore('toast', () => {
    const visible = ref(false);
    const title = ref('');
    const message = ref('');
    const type = ref('success');
    const duration = ref(4000);

    let timeout = null;

    const show = (options = {}) => {
        if (timeout) {
            clearTimeout(timeout);
        }

        title.value = options.title ?? '';
        message.value = options.message ?? '';
        type.value = options.type ?? 'success';
        duration.value = options.duration ?? 4000;

        visible.value = true;

        if (duration.value > 0) {
            timeout = setTimeout(() => {
                hide();
            }, duration.value);
        }
    };

    const success = (message, title = 'Success') => {
        show({
            title,
            message,
            type: 'success',
        });
    };

    const error = (message, title = 'Error') => {
        show({
            title,
            message,
            type: 'error',
        });
    };

    const warning = (message, title = 'Warning') => {
        show({
            title,
            message,
            type: 'warning',
        });
    };

    const info = (message, title = 'Information') => {
        show({
            title,
            message,
            type: 'info',
        });
    };

    const hide = () => {
        visible.value = false;

        if (timeout) {
            clearTimeout(timeout);
            timeout = null;
        }
    };

    return {
        visible,
        title,
        message,
        type,
        duration,
        show,
        success,
        error,
        warning,
        info,
        hide,
    };
});
