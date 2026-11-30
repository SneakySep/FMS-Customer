<?php
/**
 * Shared session guard for controllers.
 *
 * The login flow only stores a token after the backend verifies the password
 * and the one-time code, so pages only need to know that a session token
 * exists.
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
