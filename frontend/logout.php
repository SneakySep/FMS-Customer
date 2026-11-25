<?php
/**
 * Signs the customer out and returns them to the login screen.
 *
 * Both a link (GET) and the inactivity script (POST) land here; the controller
 * destroys the session either way.
 */

require_once __DIR__ . '/src/bootstrap.php';
require_once SRC_ROOT . '/controllers/auth/logout_controller.php';

header('Location: /login.php?status=signed_out');
exit();
