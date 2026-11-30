<?php
/**
 * Single source of truth for FastAPI endpoint paths.
 *
 * Rule: never write a raw endpoint string in a view or controller. Add it here.
 * Verified against the live OpenAPI spec at http://localhost:8000/openapi.json
 */

if (!defined('API_ENDPOINTS')) {
    define('API_ENDPOINTS', [
        // ---- Authentication -----------------------------------------------
        'auth.login'      => '/api/v1/auth/login',
        'auth.verify_otp' => '/api/v1/auth/verify-otp',
        'auth.resend_otp' => '/api/v1/auth/resend-otp',

        // ---- Customer requests (inquiries) --------------------------------
        'customers.list'  => '/api/v1/customers',
        'customers.stats' => '/api/v1/customers/stats',
        'customers.get'   => '/api/v1/customers/{id}',

        // ---- Customer dashboard -------------------------------------------
        'dashboard.campaigns' => '/api/v1/customer/dashboard/campaigns',
    ]);
}

if (!function_exists('api_endpoint')) {
    /**
     * Resolve a logical endpoint name to a real path, substituting {placeholders}.
     *
     *   api_endpoint('customers.list')
     *   => '/api/v1/customers'
     */
    function api_endpoint(string $name, array $params = []): string
    {
        $endpoints = API_ENDPOINTS;

        if (!isset($endpoints[$name])) {
            throw new InvalidArgumentException("Unknown API endpoint key: {$name}");
        }

        $path = $endpoints[$name];

        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', rawurlencode((string) $value), $path);
        }

        return $path;
    }
}
