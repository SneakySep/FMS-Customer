<?php
/**
 * One-time-code verification for customer sign-in.
 *
 * Reached only after login_controller.php stores temp_email in the session.
 * Handles both the code submission and the "resend" button (Post / Redirect /
 * Get, so it works with JavaScript disabled too).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/config/api_endpoints.php';
require_once SRC_ROOT . '/helpers/api_helper.php';
require_once SRC_ROOT . '/helpers/jwt.php';

$error  = null;
$notice = null;

if (empty($_SESSION['temp_email'])) {
    header('Location: /login.php');
    exit();
}

$email = (string) $_SESSION['temp_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? 'verify');

    if ($action === 'resend') {
        $response = make_api_request(
            api_endpoint('auth.resend_otp'),
            'POST',
            ['email' => $email]
        );

        if ($response['status_code'] === 200) {
            header('Location: /otp_verification.php?status=resent');
            exit();
        }

        $detail = $response['data']['detail'] ?? $response['error'] ?? 'Could not resend the code. Please try again.';
        $error  = is_array($detail) ? json_encode($detail) : $detail;
    } else {
        $otp = trim((string) ($_POST['otp_code'] ?? ''));

        if ($otp === '') {
            $error = 'OTP should not be empty.';
        } else {
            $response = make_api_request(
                api_endpoint('auth.verify_otp'),
                'POST',
                ['email' => $email, 'otp' => $otp]
            );

            if ($response['status_code'] === 200 && !empty($response['data']['access_token'])) {
                $data     = $response['data'];
                $customer = is_array($data['customer'] ?? null) ? $data['customer'] : [];
                $payload  = jwt_payload((string) $data['access_token']);

                session_regenerate_id(true);

                $_SESSION['access_token']     = $data['access_token'];
                $_SESSION['token_type']       = $data['token_type'] ?? 'bearer';
                $_SESSION['email']            = $email;
                $_SESSION['user_id']          = (string) ($customer['auth_user_id'] ?? '');
                $_SESSION['role']             = 'customer';
                $_SESSION['customer']         = $customer;
                $_SESSION['token_expires_at'] = isset($payload['exp'])
                    ? (int) $payload['exp']
                    : time() + (8 * 60 * 60);
                $_SESSION['login_at']         = time();

                unset($_SESSION['temp_email'], $_SESSION['lockout_email']);

                header('Location: /src/views/customer/components/Overview/dashboard.php');
                exit();
            }

            $detail = $response['data']['detail'] ?? $response['error'] ?? 'Invalid or expired OTP code.';
            $error  = is_array($detail) ? json_encode($detail) : $detail;
        }
    }
} elseif (isset($_GET['status']) && $_GET['status'] === 'resent') {
    $notice = 'A new verification code has been sent to your email.';
}