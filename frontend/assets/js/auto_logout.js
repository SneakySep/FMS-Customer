/**
 * Inactivity auto-logout.
 *
 * Freight's copy posted to a relative 'logout.php' that only resolved from one
 * folder depth. The portal uses root-absolute paths so the file behaves the
 * same from any page.
 */
(function (window, document) {
    'use strict';

    var INACTIVITY_LIMIT = 30 * 60 * 1000; // 30 minutes
    var timer;

    function clearClientState() {
        try {
            localStorage.clear();
            sessionStorage.clear();
        } catch (e) { /* storage can be blocked; the server session still drops */ }
    }

    function goToLogin() {
        window.location.href = '/login.php?status=session_expired';
    }

    function triggerAutoLogout() {
        clearClientState();

        fetch('/logout.php', { method: 'POST', credentials: 'same-origin' })
            .then(goToLogin)
            .catch(goToLogin);
    }

    function resetInactivityTimer() {
        window.clearTimeout(timer);
        timer = window.setTimeout(triggerAutoLogout, INACTIVITY_LIMIT);
    }

    window.addEventListener('load', resetInactivityTimer);
    document.addEventListener('mousemove', resetInactivityTimer);
    document.addEventListener('keydown', resetInactivityTimer);
    document.addEventListener('click', resetInactivityTimer);
    document.addEventListener('scroll', resetInactivityTimer, true);
    document.addEventListener('touchstart', resetInactivityTimer);

})(window, document);
