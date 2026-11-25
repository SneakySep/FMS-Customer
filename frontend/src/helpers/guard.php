<?php
/**
 * Shared session guard for controllers.
 *
 * The dev login shim already proves the token against the API before storing
 * it, so pages only need to know that a session token exists. Role gating
 * arrives with real customer accounts.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('require_auth')) {
    function require_auth(string $redirect = '/login.php'): void
    {
        if (empty($_SESSION['access_token'])) {
            header('Location: ' . $redirect);
            exit();
        }
    }
}
