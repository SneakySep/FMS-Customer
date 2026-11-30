/**
 * OTP verification screen behaviours.
 *
 *   - force the field to digits and submit automatically once six are entered
 *   - submit only once: the code is single-use, so a second request (an Enter
 *     press or a click right after the auto-submit) would consume nothing and
 *     show "Invalid or expired OTP code." over a login that actually started
 *   - a cooldown on the "Resend code" button so it cannot be spammed (the
 *     backend also rate-limits the resend endpoint)
 *
 * Degrades cleanly: without JS the field still submits and resend still works.
 */
(function (window, document) {
    'use strict';

    var form      = document.getElementById('otpForm');
    var input     = document.getElementById('otp_code');
    var submitBtn = document.getElementById('otpSubmit');
    var resendBtn = document.getElementById('resendBtn');

    // The field auto-submits on the sixth digit, and the natural reflex is to
    // also press Enter or click "Verify code". Without this guard both requests
    // go out, the backend consumes the code on the first one, and the second
    // paints "Invalid or expired OTP code." over a login that actually worked.
    // Once a submit is committed, ignore any further ones.
    var submitted = false;

    if (form) {
        form.addEventListener('submit', function (e) {
            if (submitted) {
                e.preventDefault();
                return;
            }

            submitted = true;

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.setAttribute('aria-busy', 'true');
                submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs" aria-hidden="true"></i> Verifying...';
            }

            if (input) {
                input.readOnly = true;
            }
        });
    }

    if (input) {
        input.focus();

        input.addEventListener('input', function () {
            var digits = (input.value || '').replace(/\D/g, '').slice(0, 6);
            input.value = digits;

            // Submit as soon as a full code is present.
            if (digits.length === 6 && form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        });
    }

    if (resendBtn) {
        var cooldown  = parseInt(resendBtn.getAttribute('data-cooldown') || '30', 10);
        var remaining = cooldown;
        var label     = resendBtn.innerHTML;

        (function tick() {
            if (remaining > 0) {
                resendBtn.disabled = true;
                resendBtn.textContent = 'Resend in ' + remaining + 's';
                remaining -= 1;
                window.setTimeout(tick, 1000);
            } else {
                resendBtn.disabled = false;
                resendBtn.innerHTML = label;
            }
        })();
    }
})(window, document);