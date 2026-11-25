<?php
/**
 * Dev login shim.
 *
 * There are no customer accounts in the database yet, so this screen accepts a
 * JWT minted by the backend, proves it against a real protected endpoint, and
 * only then stores it in the PHP session. It is not a replacement for a login
 * endpoint — when one exists, this controller is replaced, not extended.
 *
 * Enabled only while DEV_LOGIN_ENABLED=true in frontend/.env.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/config/api_endpoints.php';
require_once SRC_ROOT . '/helpers/api_helper.php';
require_once SRC_ROOT . '/helpers/jwt.php';

$error = null;

// Already signed in: no reason to show the form again.
if (!empty($_SESSION['access_token']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /src/views/customer/components/Overview/dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = trim((string) ($_POST['access_token'] ?? ''));

    if (!DEV_LOGIN_ENABLED) {
        $error = 'Dev login is disabled. Set DEV_LOGIN_ENABLED=true in frontend/.env to use it locally.';
    } elseif ($token === '') {
        $error = 'Paste an access token to continue.';
    } elseif (count(explode('.', $token)) !== 3) {
        $error = 'That does not look like a JWT. It should have three dot-separated parts.';
    } else {
        $payload = jwt_payload($token);

        if ($payload === null) {
            $error = 'The token payload could not be decoded.';
        } elseif (isset($payload['exp']) && (int) $payload['exp'] < time()) {
            $error = 'This token expired on ' . date('M j, Y g:i A', (int) $payload['exp']) . '. Mint a fresh one.';
        } else {
            // The signature is verified by the API, not here. A 200 from a
            // protected route means the backend accepted this exact token.
            $probe = make_api_request(
                api_endpoint('customers.stats'),
                'GET',
                null,
                false,
                ['Authorization: Bearer ' . $token]
            );

            if ($probe['status_code'] === 200) {
                $email = (string) ($payload['email'] ?? $payload['sub'] ?? 'customer');

                session_regenerate_id(true);

                $_SESSION['access_token']     = $token;
                $_SESSION['user_id']          = (string) ($payload['sub'] ?? '');
                $_SESSION['email']            = $email;
                $_SESSION['role']             = (string) ($payload['role'] ?? 'customer');
                $_SESSION['token_expires_at'] = isset($payload['exp']) ? (int) $payload['exp'] : null;
                $_SESSION['login_at']         = time();

                header('Location: /src/views/customer/components/Overview/dashboard.php');
                exit();
            }

            if ($probe['status_code'] === 401 || $probe['status_code'] === 403) {
                $error = 'The backend rejected this token. It may be signed with a different secret or already revoked.';
            } elseif (!empty($probe['error'])) {
                $error = (string) $probe['error'];
            } else {
                $error = 'The token could not be verified (HTTP ' . $probe['status_code'] . ').';
            }
        }
    }
}
