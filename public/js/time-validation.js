(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var firstError = document.querySelector('.t-error');

        if (!firstError) {
            return;
        }

        var field = firstError.closest('.t-field, .admin-field, .t-question, .time-ai-field')
            || firstError.parentElement;

        if (!field) {
            return;
        }

        field.scrollIntoView({ behavior: 'smooth', block: 'center' });

        var control = field.querySelector('input:not([type="hidden"]), select, textarea');

        if (control) {
            window.setTimeout(function () {
                try {
                    control.focus({ preventScroll: true });
                } catch (error) {
                    control.focus();
                }
            }, 350);
        }
    });
})();
