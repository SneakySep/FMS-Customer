<?php
/**
 * Pre-paint theme bootstrap.
 *
 * Included by BOTH heads:
 *   - src/includes/header.php  (every authenticated portal page)
 *   - src/components/head.php  (login / OTP / account-locked)
 *
 * Runs synchronously in <head> so a returning dark-mode user never sees a light
 * flash. Dark is opt-in; the default stays light unless a page sets
 * $default_theme = 'dark' before including its head (the public login page does,
 * because it is dark-first). Reads the same 'ph-theme' key that
 * assets/js/theme_toggle.js writes.
 */

$bootDefault = (($default_theme ?? 'light') === 'dark') ? 'dark' : 'light';
?>
<script>
(function () {
    var stored = null;
    try { stored = localStorage.getItem('ph-theme'); } catch (e) { /* private mode */ }
    var theme = (stored === 'dark' || stored === 'light') ? stored : <?= json_encode($bootDefault) ?>;

    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.style.colorScheme = 'dark';
    } else {
        document.documentElement.style.colorScheme = 'light';
    }
})();
</script>