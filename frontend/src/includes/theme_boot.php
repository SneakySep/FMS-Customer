<?php
/**
 * Pre-paint theme bootstrap.
 *
 * Included by BOTH heads:
 *   - src/includes/header.php  (every authenticated portal page)
 *   - src/components/head.php  (login / OTP / account-locked)
 *
 * Runs synchronously in <head> so a returning dark-mode user never sees a light
 * flash. Dark is opt-in; the default stays light. Reads the same 'ph-theme' key
 * that assets/js/theme_toggle.js writes.
 */
?>
<script>
(function () {
    try {
        if (localStorage.getItem('ph-theme') === 'dark') {
            document.documentElement.classList.add('dark');
            document.documentElement.style.colorScheme = 'dark';
        }
    } catch (e) { /* private mode: stay light */ }
})();
</script>