<?php
/**
 * Customer sign-in.
 *
 * Mirrors the Freight (CRM) login: the email and password are verified by the
 * portal backend, which then emails a one-time code. The session token is only
 * issued after the code is verified — see otp_controller.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/config/api_endpoints.php';
require_once SRC_ROOT . '/helpers/api_helper.php';

$error = null;
$email = '';

// Already signed in: no reason to show the form again.
if (!empty($_SESSION['access_token']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /src/views/customer/components/Overview/dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Email and Password should not be empty.';
    } else {
        $response = make_api_request(
            api_endpoint('auth.login'),
            'POST',
            ['email' => $email, 'password' => $password]
        );

        // 403 Forbidden -> account is temporarily locked out.
        if ($response['status_code'] === 403) {
            $_SESSION['lockout_email'] = $email;
            header('Location: /account_locked.php');
            exit();
        }

        // Correct credentials: the backend has emailed an OTP.
        if ($response['status_code'] === 200 && !empty($response['data']['requires_otp'])) {
            $_SESSION['temp_email'] = $email;
            header('Location: /otp_verification.php');
            exit();
        }

        $detail = $response['data']['detail'] ?? $response['error'] ?? null;

        if (is_array($detail)) {
            $error = $detail[0]['msg'] ?? 'Invalid email or password.';
        } elseif (is_string($detail) && $detail !== '') {
            // The backend may return a plain "locked" notice instead of a 403.
            if (stripos($detail, 'locked') !== false) {
                $_SESSION['lockout_email'] = $email;
                header('Location: /account_locked.php');
                exit();
            }

            $error = $detail;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}