<?php
/**
 * Customer portal configuration.
 *
 * Loads frontend/.env once, exposes small env() helper and the constants the
 * rest of the portal reads. Mirrors the Freight frontend loader so the two
 * codebases stay familiar.
 */

function load_frontend_env($path) {
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }

        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name  = trim($name);
            $value = trim($value);

            $value = trim($value, '"\'');

            // Do not overwrite values injected by the web server / Docker.
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv("{$name}={$value}");
                $_ENV[$name]    = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

load_frontend_env(dirname(__DIR__, 2) . '/.env');

function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $_ENV[$key] ?? $default;
    }
    return $value;
}

// Server-side (PHP cURL) base URL. Inside Docker Compose this is the backend
// service name; running PHP on the host instead? Use http://127.0.0.1:8000.
define('INTERNAL_API_URL', env('INTERNAL_API_URL', 'http://backend:8000'));

// Browser-side base URL for any client-side fetch.
define('PUBLIC_API_URL', env('PUBLIC_API_URL', 'http://localhost:8000'));

// Backwards-compatible alias used by helpers/api_helper.php.
define('API_BASE_URL', INTERNAL_API_URL);

define('APP_NAME', env('APP_NAME', 'Priority Handling Customer Portal'));

// Display timezone. The API stores UTC; every date the portal renders is
// converted to Philippine time here so "Created 2h ago" is not off by 8 hours.
date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Manila'));

// Local-only login shim. Never leave this enabled on a public deployment.
define('DEV_LOGIN_ENABLED', filter_var(env('DEV_LOGIN_ENABLED', 'true'), FILTER_VALIDATE_BOOLEAN));
