/**
 * Form validation in the browser (register and login forms).
 *
 * The same rules are checked again on the server in PHP, because
 * JavaScript checks can be switched off by the user.
 */

/**
 * Shows an error message under a form field.
 *
 * @param {HTMLElement} field - The input or select with the problem
 * @param {string} message - The error text to show
 */
function showError(field, message) {
    const error = document.createElement('small');
    error.className = 'error-text';
    error.textContent = message;

    field.classList.add('invalid');
    field.parentElement.appendChild(error);
}

/**
 * Removes all error messages from a form.
 *
 * @param {HTMLFormElement} form - The form to clear
 */
function clearErrors(form) {
    form.querySelectorAll('.error-text').forEach(function (error) {
        error.remove();
    });
    form.querySelectorAll('.invalid').forEach(function (field) {
        field.classList.remove('invalid');
    });
}

/**
 * Checks if a text looks like an email address (name@domain.ext).
 *
 * @param {string} email - The text to check
 * @returns {boolean} True if the email format is valid
 */
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) && email.length <= 100;
}

/**
 * Validates the registration form.
 *
 * @param {HTMLFormElement} form - The registration form
 * @returns {boolean} True if all fields are valid
 */
function validateRegisterForm(form) {
    const fields = form.elements;
    let valid = true;

    clearErrors(form);

    if (!/^[A-Za-z0-9_]{3,30}$/.test(fields.username.value.trim())) {
        showError(fields.username, 'Username must be 3-30 characters long and use only letters, numbers or _.');
        valid = false;
    }
    if (!isValidEmail(fields.email.value.trim())) {
        showError(fields.email, 'Please enter a valid email address.');
        valid = false;
    }

    const password = fields.password.value;
    if (password.length < 8 || !/[A-Za-z]/.test(password) || !/[0-9]/.test(password)) {
        showError(fields.password, 'Password must be at least 8 characters long and contain a letter and a number.');
        valid = false;
    }
    if (fields.role_id.value === '') {
        showError(fields.role_id, 'Please choose a role.');
        valid = false;
    }
    // Only check that a code was typed. The codes are checked on the server,
    // so they are not visible in the page's source code.
    if (fields.registration_code.value.trim() === '') {
        showError(fields.registration_code, 'Please enter the registration code.');
        valid = false;
    }

    return valid;
}

/**
 * Validates the login form.
 *
 * @param {HTMLFormElement} form - The login form
 * @returns {boolean} True if all fields are valid
 */
function validateLoginForm(form) {
    const fields = form.elements;
    let valid = true;

    clearErrors(form);

    if (!isValidEmail(fields.email.value.trim())) {
        showError(fields.email, 'Please enter a valid email address.');
        valid = false;
    }
    if (fields.password.value === '') {
        showError(fields.password, 'Please enter your password.');
        valid = false;
    }

    return valid;
}

// Run the checks when a form is submitted and stop the submit if something is wrong
const registerForm = document.getElementById('register-form');
if (registerForm) {
    registerForm.addEventListener('submit', function (event) {
        if (!validateRegisterForm(registerForm)) {
            event.preventDefault();
        }
    });
}

const loginForm = document.getElementById('login-form');
if (loginForm) {
    loginForm.addEventListener('submit', function (event) {
        if (!validateLoginForm(loginForm)) {
            event.preventDefault();
        }
    });
}
