import { ref } from 'vue';

export function useFormValidation() {
    const errors = ref({});
    const generalError = ref('');

    function clearErrors() {
        errors.value = {};
        generalError.value = '';
    }

    function clearFieldError(field) {
        if (!errors.value[field]) {
            return;
        }

        const nextErrors = { ...errors.value };
        delete nextErrors[field];
        errors.value = nextErrors;
    }

    function handleValidationError(error) {
        if (error.response?.status === 422 && error.response.data?.errors) {
            errors.value = error.response.data.errors;
            generalError.value = '';
            return true;
        }

        generalError.value = error.response?.data?.message
            || 'Something went wrong. Please try again.';

        return false;
    }

    function fieldError(field) {
        const messages = errors.value[field];

        return Array.isArray(messages) && messages.length > 0
            ? messages[0]
            : null;
    }

    function hasFieldError(field) {
        return Boolean(fieldError(field));
    }

    function fieldClass(field, baseClasses) {
        if (!hasFieldError(field)) {
            return baseClasses;
        }

        return `${baseClasses} border-red-500 focus:border-red-500 focus:ring-red-500`;
    }

    return {
        errors,
        generalError,
        clearErrors,
        clearFieldError,
        handleValidationError,
        fieldError,
        hasFieldError,
        fieldClass,
    };
}
