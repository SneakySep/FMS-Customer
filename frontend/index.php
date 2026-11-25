<?php
/**
 * Portal entry point: send the visitor to the right place.
 *
 * Authenticated  -> dashboard
 * Anonymous      -> login
 */

require_once __DIR__ . '/src/bootstrap.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['access_token'])) {
    header('Location: /src/views/customer/components/Overview/dashboard.php');
    exit();
}

header('Location: /login.php');
exit();
