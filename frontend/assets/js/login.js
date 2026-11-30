/**
 * Public sign-in page behaviours.
 *
 * Kept out of login.php so the markup stays readable. Everything here is
 * progressive: with JS disabled the form still submits and the server still
 * validates.
 *
 *   - autofocus the email field on large screens (not on mobile, where it would
 *     force the keyboard open)
 *   - password show / hide toggle
 *   - a submit loading state so the server round-trip gives feedback
 */
(function (window, document) {
    'use strict';

    var form = document.getElementById('loginForm');
    if (!form) return;

    var emailField    = document.getElementById('email');
    var passwordField = document.getElementById('password');
    var submit        = document.getElementById('loginSubmit');
    var toggle        = document.getElementById('passwordToggle');
    var toggleIcon    = document.querySelector('[data-password-icon]');

    // Autofocus only where there is room for it, so mobile does not open the
    // keyboard the moment the page loads.
    if (emailField && window.matchMedia && window.matchMedia('(min-width: 1024px)').matches) {
        emailField.focus();
    }

    if (toggle && passwordField) {
        toggle.addEventListener('click', function () {
            var show = passwordField.type === 'password';

            passwordField.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');

            if (toggleIcon) {
                toggleIcon.className = show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            }

            passwordField.focus();
        });
    }

    form.addEventListener('submit', function () {
        if (!submit) return;

        submit.disabled = true;
        submit.setAttribute('aria-busy', 'true');
        submit.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs" aria-hidden="true"></i> Signing in...';
    });
})(window, document);