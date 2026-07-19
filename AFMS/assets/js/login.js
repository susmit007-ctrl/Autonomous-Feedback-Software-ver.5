/**
 * AFMS Login Page — Client-Side Controller
 * ============================================================
 * Responsibilities:
 *   1. Tab switching with animation
 *   2. Client-side field validation
 *   3. Password show / hide toggle
 *   4. AJAX form submission with loading state
 *   5. Friendly inline error display
 *   6. Enter-key submit support
 * ============================================================
 */

'use strict';

// ─── Constants ────────────────────────────────────────────────────────────────
const TABS = ['student', 'faculty', 'admin', 'others'];

const ALPHANUMERIC_RE = /^[a-zA-Z0-9]+$/;
const EMAIL_RE        = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const MIN_PW_LENGTH   = 8;

// ─── Tab Switching ─────────────────────────────────────────────────────────────
/**
 * Activates the given tab and hides the others.
 * Updates aria-selected, visual styles, and the hidden "tab" input.
 *
 * @param {string} tabId  One of: student | faculty | admin | others
 */
function switchTab(tabId) {
    document.getElementById('active-tab').value = tabId;

    TABS.forEach(id => {
        const btn   = document.getElementById(`tab-${id}`);
        const panel = document.getElementById(`panel-${id}`);
        const active = (id === tabId);

        // ARIA
        btn.setAttribute('aria-selected', active ? 'true' : 'false');

        // Button visual
        btn.classList.toggle('bg-white',     active);
        btn.classList.toggle('shadow-sm',    active);
        btn.classList.toggle('text-blue-700', active);
        btn.classList.toggle('font-semibold', active);
        btn.classList.toggle('text-slate-500', !active);
        btn.classList.toggle('hover:text-slate-700', !active);

        // Panel visibility + animation
        if (active) {
            panel.classList.remove('hidden');
            panel.classList.add('tab-panel-enter');
            // Remove animation class so it can replay next time
            setTimeout(() => panel.classList.remove('tab-panel-enter'), 300);
        } else {
            panel.classList.add('hidden');
        }
    });

    // Clear all errors when switching tabs
    clearAllErrors();
}

// ─── Password Toggle ──────────────────────────────────────────────────────────
/**
 * Toggles the password field between type="password" and type="text".
 */
function togglePassword() {
    const pwInput   = document.getElementById('password');
    const eyeIcon   = document.getElementById('eye-icon');
    const slashIcon = document.getElementById('eye-slash-icon');

    const isPassword = pwInput.type === 'password';
    pwInput.type = isPassword ? 'text' : 'password';

    eyeIcon.classList.toggle('hidden', isPassword);
    slashIcon.classList.toggle('hidden', !isPassword);

    // Keep focus on input after toggle
    pwInput.focus();
}

// ─── Error Utilities ─────────────────────────────────────────────────────────

/**
 * Marks a field as invalid: shows error text and highlights border.
 *
 * @param {string} fieldId  Input element id
 * @param {string} message  User-facing error text
 */
function showFieldError(fieldId, message) {
    const errEl = document.getElementById(`err-${fieldId}`);
    const input = document.getElementById(fieldId);

    if (errEl) {
        errEl.textContent = message;
        errEl.classList.remove('hidden');
    }
    if (input) {
        input.classList.add('input-error', 'border-red-400');
        input.classList.remove('border-slate-200');
        input.setAttribute('aria-invalid', 'true');
    }
}

/** Clears all field-level errors and the global auth error banner. */
function clearAllErrors() {
    document.querySelectorAll('.field-error').forEach(el => {
        el.classList.add('hidden');
        el.textContent = '';
    });
    document.querySelectorAll('.form-input').forEach(el => {
        el.classList.remove('input-error', 'border-red-400');
        el.classList.add('border-slate-200');
        el.removeAttribute('aria-invalid');
    });
    hideAuthError();
}

/** Clears error state for a single field (used on input event). */
function clearFieldError(fieldId) {
    const errEl = document.getElementById(`err-${fieldId}`);
    const input = document.getElementById(fieldId);
    if (errEl) { errEl.classList.add('hidden'); errEl.textContent = ''; }
    if (input) {
        input.classList.remove('input-error', 'border-red-400');
        input.classList.add('border-slate-200');
        input.removeAttribute('aria-invalid');
    }
    hideAuthError();
}

/**
 * Displays the global auth-error banner below the tab nav.
 *
 * @param {string} message
 */
function showAuthError(message) {
    const banner = document.getElementById('auth-error');
    const text   = document.getElementById('auth-error-text');

    text.textContent = message;
    banner.classList.remove('hidden');
    banner.classList.add('flex', 'alert-animate');

    // Shake the login card for extra emphasis
    const card = document.querySelector('.login-card-inner');
    if (card) {
        card.classList.add('shake');
        card.addEventListener('animationend', () => card.classList.remove('shake'), { once: true });
    }

    banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function hideAuthError() {
    const banner = document.getElementById('auth-error');
    banner.classList.add('hidden');
    banner.classList.remove('flex', 'alert-animate');
}

// ─── Client-Side Validation ───────────────────────────────────────────────────
/**
 * Validates all visible fields for the currently active tab.
 *
 * @returns {boolean}  TRUE if all fields pass validation.
 */
function validateForm() {
    clearAllErrors();

    const tab      = document.getElementById('active-tab').value;
    const password = document.getElementById('password').value; // raw — no trim for passwords
    let   valid    = true;

    // ── Tab-specific fields ───────────────────────────────
    switch (tab) {

        case 'student': {
            const sid = document.getElementById('student_id').value.trim();
            if (!sid) {
                showFieldError('student_id', 'Student ID is required.');
                valid = false;
            } else if (!ALPHANUMERIC_RE.test(sid)) {
                showFieldError('student_id', 'Student ID must be alphanumeric (letters and digits only).');
                valid = false;
            }
            break;
        }

        case 'faculty': {
            const fid   = document.getElementById('faculty_id').value.trim();
            const email = document.getElementById('faculty_email').value.trim();

            if (!fid) {
                showFieldError('faculty_id', 'Faculty ID is required.');
                valid = false;
            } else if (!ALPHANUMERIC_RE.test(fid)) {
                showFieldError('faculty_id', 'Faculty ID must be alphanumeric.');
                valid = false;
            }

            if (!email) {
                showFieldError('faculty_email', 'Email address is required.');
                valid = false;
            } else if (!EMAIL_RE.test(email)) {
                showFieldError('faculty_email', 'Please enter a valid email address.');
                valid = false;
            }
            break;
        }

        case 'admin': {
            const aid   = document.getElementById('admin_id').value.trim();
            const email = document.getElementById('admin_email').value.trim();

            if (!aid) {
                showFieldError('admin_id', 'Admin ID is required.');
                valid = false;
            } else if (!ALPHANUMERIC_RE.test(aid)) {
                showFieldError('admin_id', 'Admin ID must be alphanumeric.');
                valid = false;
            }

            if (!email) {
                showFieldError('admin_email', 'Email address is required.');
                valid = false;
            } else if (!EMAIL_RE.test(email)) {
                showFieldError('admin_email', 'Please enter a valid email address.');
                valid = false;
            }
            break;
        }

        case 'others': {
            const type  = document.getElementById('user_type').value;
            const email = document.getElementById('others_email').value.trim();

            if (!type) {
                showFieldError('user_type', 'Please select a user type.');
                valid = false;
            }

            if (!email) {
                showFieldError('others_email', 'Email address is required.');
                valid = false;
            } else if (!EMAIL_RE.test(email)) {
                showFieldError('others_email', 'Please enter a valid email address.');
                valid = false;
            }
            break;
        }

        default:
            showAuthError('Unknown login type. Please refresh the page.');
            return false;
    }

    // ── Password (shared across all tabs) ─────────────────
    if (!password) {
        showFieldError('password', 'Password is required.');
        valid = false;
    } else if (password.length < MIN_PW_LENGTH) {
        showFieldError('password', `Password must be at least ${MIN_PW_LENGTH} characters long.`);
        valid = false;
    }

    return valid;
}

// ─── Loading State ────────────────────────────────────────────────────────────
/**
 * Enables or disables the submit button and shows/hides the spinner.
 *
 * @param {boolean} loading
 */
function setLoading(loading) {
    const btn     = document.getElementById('login-btn');
    const spinner = document.getElementById('login-spinner');
    const btnText = document.getElementById('login-btn-text');

    btn.disabled           = loading;
    spinner.classList.toggle('hidden', !loading);
    btnText.textContent    = loading ? 'Signing in…' : 'Sign In';
}

// ─── Form Submission ──────────────────────────────────────────────────────────
/**
 * Handles the login form submit event:
 *   1. Client-side validation
 *   2. AJAX POST to authenticate.php
 *   3. Redirect on success / show error on failure
 *
 * @param {SubmitEvent} event
 */
async function handleSubmit(event) {
    event.preventDefault();

    if (!validateForm()) return;

    setLoading(true);

    const formData = new FormData(document.getElementById('login-form'));

    try {
        const response = await fetch('authenticate.php', {
            method:  'POST',
            body:    formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
        });

        // Non-2xx HTTP status
        if (!response.ok) {
            throw new Error(`HTTP ${response.status} — ${response.statusText}`);
        }

        let data;
        try {
            data = await response.json();
        } catch {
            throw new Error('The server returned an unexpected response. Please try again.');
        }

        if (data.success && data.redirect) {
            document.getElementById('login-btn-text').textContent = 'Redirecting…';
            window.location.href = data.redirect;
        } else {
            showAuthError(data.message ?? 'An unexpected error occurred. Please try again.');
            setLoading(false);
        }

    } catch (err) {
        console.error('[AFMS] Login request failed:', err);
        showAuthError(
            err.message.startsWith('HTTP')
                ? `Server error (${err.message}). Please try again later.`
                : 'Unable to reach the server. Please check your connection.'
        );
        setLoading(false);
    }
}

// ─── Initialization ────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {

    // Activate default tab
    switchTab('student');

    // Form submit
    const form = document.getElementById('login-form');
    form.addEventListener('submit', handleSubmit);

    // Enter key inside any input submits the form
    form.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey && e.target.tagName !== 'BUTTON') {
            e.preventDefault();
            document.getElementById('login-btn').click();
        }
    });

    // Live clear of individual field errors on user input
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('input', () => clearFieldError(input.id));
        input.addEventListener('change', () => clearFieldError(input.id));
    });

    // Auto-focus first field of active tab
    const firstInput = document.querySelector('#panel-student .form-input');
    if (firstInput) firstInput.focus();
});
