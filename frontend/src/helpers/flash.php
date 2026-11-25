<?php
/**
 * Server-side flash message queue.
 *
 * Why this exists: the frontend had no way to show a message after a redirect.
 * Controllers set $error and the view printed an inline red div, so a failure
 * that redirected (login, OTP, guard redirects) lost its message entirely.
 *
 * Messages are queued in the session and drained exactly once on the next page
 * render by src/includes/alerts.php, which hands them to the JS layer.
 *
 *   flash_error('Invalid email or password.');
 *   header('Location: /login.php');
 *   exit();
 *
 * Never echo these directly - let alerts.php drain them.
 */

if (!function_exists('flash_push')) {
    /**
     * Queue one message. Internal - use the typed helpers below.
     *
     * @param string $type  success | error | info | warning
     * @param string $message Body text
     * @param string $title   Optional heading
     */
    function flash_push(string $type, string $message, string $title = ''): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
            $_SESSION['_flash'] = [];
        }

        $_SESSION['_flash'][] = [
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
        ];
    }
}

if (!function_exists('flash_success')) {
    function flash_success(string $message, string $title = 'Success'): void
    {
        flash_push('success', $message, $title);
    }
}

if (!function_exists('flash_error')) {
    function flash_error(string $message, string $title = 'Something went wrong'): void
    {
        flash_push('error', $message, $title);
    }
}

if (!function_exists('flash_info')) {
    function flash_info(string $message, string $title = 'Heads up'): void
    {
        flash_push('info', $message, $title);
    }
}

if (!function_exists('flash_warning')) {
    function flash_warning(string $message, string $title = 'Careful'): void
    {
        flash_push('warning', $message, $title);
    }
}

if (!function_exists('flash_drain')) {
    /**
     * Return every queued message and clear the queue.
     *
     * Called once per page render by alerts.php. Draining rather than reading
     * is what makes a message appear exactly once instead of on every reload.
     *
     * @return array<int, array{type:string,title:string,message:string}>
     */
    function flash_drain(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return is_array($messages) ? array_values($messages) : [];
    }
}

if (!function_exists('flash_has')) {
    /** True when at least one message is waiting (does not drain). */
    function flash_has(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return !empty($_SESSION['_flash']);
    }
}
