/**
 * Public sign-in page behaviours.
 *
 * Kept out of login.php so the markup stays readable. Everything here is
 * progressive: with JS disabled the form still submits and the server still
 * validates, and the submit button is never disabled in the HTML.
 *
 *   - autofocus the token field on large screens (not on mobile, where it would
 *     force the keyboard open)
 *   - Paste / Clear helpers around the field
 *   - a live, non-blocking "does this look like a JWT" hint
 *   - a submit loading state so the server round-trip gives feedback
 */
(function (window, document) {
    'use strict';

    var form      = document.getElementById('loginForm');
    if (!form) return;

    var field     = document.getElementById('access_token');
    var submit    = document.getElementById('loginSubmit');
    var hint      = document.getElementById('tokenHint');
    var pasteBtn  = document.getElementById('tokenPaste');
    var clearBtn  = document.getElementById('tokenClear');

    function looksLikeJwt(value) {
        return value !== '' && value.split('.').length === 3;
    }

    function refresh() {
        var value = (field.value || '').trim();

        if (submit)   submit.disabled = value === '';
        if (clearBtn) clearBtn.disabled = value === '';

        if (hint) {
            hint.classList.remove('lp-hint-ok', 'lp-hint-warn');

            if (value === '') {
                hint.textContent = 'Paste the token printed by the mint script.';
            } else if (looksLikeJwt(value)) {
                hint.textContent = 'Looks like a JWT.';
                hint.classList.add('lp-hint-ok');
            } else {
                hint.textContent = 'A JWT has three dot-separated parts.';
                hint.classList.add('lp-hint-warn');
            }
        }
    }

    if (field) {
        field.addEventListener('input', refresh);

        // Autofocus only where there is room for it, so mobile does not open
        // the keyboard the moment the page loads.
        if (window.matchMedia && window.matchMedia('(min-width: 1024px)').matches) {
            field.focus();
        }
    }

    if (pasteBtn && field) {
        if (navigator.clipboard && navigator.clipboard.readText) {
            pasteBtn.addEventListener('click', function () {
                navigator.clipboard.readText().then(function (text) {
                    field.value = (text || '').trim();
                    refresh();
                    field.focus();
                }).catch(function () {
                    field.focus();
                });
            });
        } else {
            pasteBtn.remove();
        }
    }

    if (clearBtn && field) {
        clearBtn.addEventListener('click', function () {
            field.value = '';
            refresh();
            field.focus();
        });
    }

    form.addEventListener('submit', function () {
        // Only take over once the token is plausibly well-formed; otherwise let
        // the server return its specific message.
        if (!field || !looksLikeJwt((field.value || '').trim())) return;
        if (!submit) return;

        submit.disabled = true;
        submit.setAttribute('aria-busy', 'true');
        submit.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs" aria-hidden="true"></i> Verifying...';
    });

    refresh();
})(window, document);
