<?php
/**
 * Minimal JWT payload reader for the dev login shim.
 *
 * This does NOT verify the signature. The login controller only calls it after
 * the FastAPI backend has accepted the same token, so the payload is trusted
 * for display purposes (email, role, expiry) only.
 */

if (!function_exists('jwt_payload')) {
    function jwt_payload(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        $payload = strtr($parts[1], '-_', '+/');
        $payload .= str_repeat('=', (4 - strlen($payload) % 4) % 4);

        $decoded = base64_decode($payload, true);
        if ($decoded === false) {
            return null;
        }

        $data = json_decode($decoded, true);
        return is_array($data) ? $data : null;
    }
}
