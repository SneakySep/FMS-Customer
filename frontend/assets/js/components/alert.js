/**
 * Shared alert API for the whole frontend.
 *
 * Loaded once by src/includes/alerts.php. Every page - sales_agent, admin,
 * super_admin, customer, and the auth screens - gets this file.
 *
 * Rules:
 *   - Do not call native alert() / confirm() anywhere else in the codebase.
 *   - Do not define a local showAlert() / showToast(). Use these.
 *   - If SweetAlert2 fails to load (CDN blocked, offline), every function here
 *     degrades to a native dialog or a console line. The app must never lose
 *     the ability to tell the user something.
 */
(function (window, document) {
    'use strict';

    /** True when the SweetAlert2 CDN actually loaded. */
    function hasSwal() {
        return typeof window.Swal !== 'undefined' && window.Swal !== null;
    }

    /** Strip tags so a title/message can't inject markup into the modal. */
    function esc(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // ---- Theme ------------------------------------------------------------
    // Matches the existing purple/slate palette already used across the app.
    function theme() {
        return window.Swal.mixin({
            customClass: {
                popup: 'rounded-2xl border border-slate-200/80 shadow-2xl font-sans',
                title: 'text-slate-800 text-xl font-bold',
                htmlContainer: 'text-slate-600 text-sm',
                confirmButton: 'px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-xl text-sm transition shadow-sm ml-2',
                cancelButton: 'px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition'
            },
            buttonsStyling: false
        });
    }

    // ---- Toast ------------------------------------------------------------
    /**
     * Corner toast. Auto-dismisses, pauses on hover.
     * @param {string} message
     * @param {string} type success | error | warning | info
     */
    function showToast(message, type) {
        type = type || 'success';

        if (!hasSwal()) {
            // No Swal: a native alert would be far too intrusive for a toast.
            console.log('[toast:' + type + '] ' + message);
            return;
        }

        var Toast = window.Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#1E293B',
            color: '#F8FAFC',
            didOpen: function (toast) {
                toast.addEventListener('mouseenter', window.Swal.stopTimer);
                toast.addEventListener('mouseleave', window.Swal.resumeTimer);
            }
        });

        Toast.fire({ icon: type, title: message });
    }

    // ---- Modal ------------------------------------------------------------
    /**
     * Blocking modal with one OK button.
     * @returns {Promise}
     */
    function showAlert(title, text, icon) {
        icon = icon || 'success';

        if (!hasSwal()) {
            window.alert((title ? title + '\n\n' : '') + (text || ''));
            return Promise.resolve();
        }
        return theme().fire({
            title: title ? '<span class="text-slate-800 text-xl font-bold">' + esc(title) + '</span>' : undefined,
            html: text ? '<p class="text-slate-600 text-sm mt-1">' + esc(text) + '</p>' : undefined,
            icon: icon,
            confirmButtonText: 'Got it'
        });
    }

    function showSuccess(message, title) {
        return showAlert(title || 'Success', message, 'success');
    }

    function showError(message, title) {
        return showAlert(title || 'Something went wrong', message, 'error');
    }

    function showInfo(message, title) {
        return showAlert(title || 'Heads up', message, 'info');
    }

    function showWarning(message, title) {
        return showAlert(title || 'Careful', message, 'warning');
    }

    // ---- Confirm ----------------------------------------------------------
    /**
     * Promise-based replacement for native confirm().
     *
     *   if (!await confirmAction({ title: 'Close as WON?', text: 'Cannot be undone.' })) return;
     *
     * @param {{title?:string, text?:string, confirmText?:string, cancelText?:string, icon?:string, danger?:boolean}} opts
     * @returns {Promise<boolean>} true when confirmed
     */
    function confirmAction(opts) {
        opts = opts || {};

        var title = opts.title || 'Are you sure?';
        var text = opts.text || '';
        var icon = opts.icon || (opts.danger ? 'warning' : 'question');
        var confirmText = opts.confirmText || 'Yes, continue';
        var cancelText = opts.cancelText || 'Cancel';

        if (!hasSwal()) {
            // Native confirm is always present in a browser, but guard anyway:
            // an embedded webview or a test harness may not expose it.
            if (typeof window.confirm === 'function') {
                return Promise.resolve(window.confirm(title + (text ? '\n\n' + text : '')));
            }
            console.warn('[confirmAction] no Swal and no native confirm; defaulting to false:', title);
            return Promise.resolve(false);
        }

        var mixin = theme();
        var confirmClass = opts.danger
            ? 'px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold rounded-xl text-sm transition shadow-sm ml-2'
            : 'px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-xl text-sm transition shadow-sm ml-2';

        return mixin.fire({
            title: '<span class="text-slate-800 text-xl font-bold">' + esc(title) + '</span>',
            html: text ? '<p class="text-slate-600 text-sm mt-1">' + esc(text) + '</p>' : undefined,
            icon: icon,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            reverseButtons: true,
            focusCancel: !!opts.danger,
            customClass: Object.assign({}, mixin.params && mixin.params.customClass, {
                confirmButton: confirmClass
            })
        }).then(function (result) {
            return !!result.isConfirmed;
        });
    }

    // ---- Loading ----------------------------------------------------------
    /**
     * Show a spinner while a promise runs, then close it.
     *
     *   const data = await withLoading(fetch(url), 'Saving...');
     *
     * @param {Promise} promise
     * @param {string} message
     * @returns {Promise} resolves with the original promise's value
     */
    function withLoading(promise, message) {
        if (!hasSwal()) {
            return Promise.resolve(promise);
        }

        window.Swal.fire({
            title: '<span class="text-slate-700 text-base font-semibold">' + esc(message || 'Working...') + '</span>',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function () {
                window.Swal.showLoading();
            }
        });

        var close = function () {
            if (hasSwal()) {
                window.Swal.close();
            }
        };

        return Promise.resolve(promise).then(
            function (value) { close(); return value; },
            function (err) { close(); throw err; }
        );
    }

    // ---- Response helper --------------------------------------------------
    /**
     * Pull a human message out of a backend response and toast it.
     *
     * The backend returns {detail: "..."} on error (FastAPI) and
     * {success, message} on success, so this reads both shapes.
     *
     * @param {object} body  Parsed JSON body
     * @param {boolean} ok   Whether the request succeeded
     * @param {string} fallback
     */
    function toastFromResponse(body, ok, fallback) {
        var message = fallback || (ok ? 'Done.' : 'Request failed.');

        if (body) {
            var detail = body.detail || body.message || body.error;
            if (typeof detail === 'string' && detail.trim() !== '') {
                message = detail;
            } else if (Array.isArray(detail) && detail.length && detail[0] && detail[0].msg) {
                message = detail[0].msg;
            }
        }

        if (ok) {
            showToast(message, 'success');
        } else {
            showError(message);
        }

        return message;
    }

    // ---- Export -----------------------------------------------------------
    window.showToast = showToast;
    window.showAlert = showAlert;
    window.showSuccess = showSuccess;
    window.showError = showError;
    window.showInfo = showInfo;
    window.showWarning = showWarning;
    window.confirmAction = confirmAction;
    window.withLoading = withLoading;
    window.toastFromResponse = toastFromResponse;

    // Kept for backwards compatibility with code written against the old file.
    window.SwiftAlert = hasSwal() ? theme() : null;

})(window, document);
