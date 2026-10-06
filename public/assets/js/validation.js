/* ========================================
   MAR SOLUTIONS
   Form Validation JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function () {
    initializeFormValidation();
});

/*
 * Initialize validation for forms
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll(
        'form[data-validate]'
    );

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            clearValidationErrors(form);

            let isValid = true;

            const requiredFields = form.querySelectorAll(
                '[required]'
            );

            requiredFields.forEach(function (field) {
                if (!validateRequiredField(field)) {
                    isValid = false;
                }
            });

            const emailFields = form.querySelectorAll(
                'input[type="email"]'
            );

            emailFields.forEach(function (field) {
                if (
                    field.value.trim() !== '' &&
                    !validateEmail(field.value.trim())
                ) {
                    showValidationError(
                        field,
                        'Please enter a valid email address.'
                    );

                    isValid = false;
                }
            });

            if (!isValid) {
                event.preventDefault();

                const firstError =
                    form.querySelector('.form-control.error');

                if (firstError) {
                    firstError.focus();
                }
            }
        });
    });
}

/*
 * Validate required field
 */
function validateRequiredField(field) {
    const value = field.value.trim();

    if (value === '') {
        showValidationError(
            field,
            'This field is required.'
        );

        return false;
    }

    field.classList.add('success');

    return true;
}

/*
 * Validate email
 */
function validateEmail(email) {
    const pattern =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    return pattern.test(email);
}

/*
 * Show validation error
 */
function showValidationError(field, message) {
    field.classList.add('error');
    field.classList.remove('success');

    let errorElement =
        field.parentElement.querySelector('.form-error');

    if (!errorElement) {
        errorElement = document.createElement('div');
        errorElement.className = 'form-error';

        field.parentElement.appendChild(
            errorElement
        );
    }

    errorElement.textContent = message;
}

/*
 * Clear validation errors
 */
function clearValidationErrors(form) {
    const fields = form.querySelectorAll(
        '.form-control'
    );

    fields.forEach(function (field) {
        field.classList.remove(
            'error',
            'success'
        );
    });

    const errors = form.querySelectorAll(
        '.form-error'
    );

    errors.forEach(function (error) {
        error.remove();
    });
}