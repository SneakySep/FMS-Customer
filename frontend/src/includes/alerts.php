<?php
/**
 * SweetAlert2 - the ONE place in the frontend that knows alerts exist.
 *
 * Included from:
 *   src/includes/header.php   (every authenticated portal page)
 *   src/components/head.php   (auth pages: login, otp, account_locked)
 *
 * Before this file existed, SweetAlert2 was loaded by
 * src/views/sales_agent/components/Overview/alert.php, which only three pages
 * included. Admin, super_admin and customer pages had no Swal at all and fell
 * back to native browser alert().
 *
 * Do not add a second <script src="...sweetalert2..."> anywhere. If a page
 * needs alerts, include header.php or head.php and it already has them.
 */

require_once __DIR__ . '/../helpers/flash.php';

// Guard: this file may be reached twice (header.php plus a legacy shim).
// Emitting the CDN twice would be a duplicate load, so bail out early.
if (defined('PERCH_ALERTS_LOADED')) {
    return;
}
define('PERCH_ALERTS_LOADED', true);

// Drain once per render. Any message queued before a redirect lands here.
$__flash_messages = flash_drain();
?>
<!-- SweetAlert2 (single CDN reference for the whole system) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Shared alert API: showToast, showSuccess, showError, showInfo, confirmAction, withLoading, toastFromResponse -->
<script src="/assets/js/components/alert.js"></script>
<script>
    // Server-side flash messages, handed to the JS layer.
    window.__FLASH__ = <?= json_encode($__flash_messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    // Fire any queued flash messages once the DOM and alert.js are ready.
    document.addEventListener('DOMContentLoaded', function () {
        if (!Array.isArray(window.__FLASH__) || window.__FLASH__.length === 0) {
            return;
        }

        window.__FLASH__.forEach(function (item) {
            var type = (item && item.type) ? item.type : 'info';
            var message = (item && item.message) ? item.message : '';
            var title = (item && item.title) ? item.title : '';

            if (!message) {
                return;
            }

            // Modal for errors (the user must acknowledge), toast for the rest.
            if (type === 'error') {
                if (typeof showError === 'function') {
                    showError(message, title || undefined);
                }
            } else if (typeof showToast === 'function') {
                showToast(message, type);
            }
        });

        // Consumed - stop a stale copy firing on a client-side re-render.
        window.__FLASH__ = [];
    });
</script>
