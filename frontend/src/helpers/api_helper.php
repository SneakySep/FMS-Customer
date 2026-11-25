<?php
require_once dirname(__DIR__) . '/config/config.php';

/**
 * Shared FastAPI request helpers.
 *
 * Two things live here beyond the original single-request function:
 *
 *   1. A request-scoped GET cache. The sales layout fetches the same lead list
 *      from the sidebar badges, the dashboard and the notification bell on one
 *      page load. Without this that was three identical synchronous cURL calls.
 *      The cache dies with the request, so it cannot serve stale data across
 *      page views. Mutations should call api_request_cache_clear().
 *
 *   2. make_api_requests_parallel() for the dashboard's independent feeds
 *      (KPIs, leads, kanban, quotations). One curl_multi round trip instead of
 *      four sequential ones, each of which could wait up to 45 seconds.
 */

if (!isset($GLOBALS['__api_request_cache']) || !is_array($GLOBALS['__api_request_cache'])) {
    $GLOBALS['__api_request_cache'] = [];
}

if (!function_exists('api_cache_key')) {
    function api_cache_key(string $endpoint, string $method, $data, bool $is_form_data): string
    {
        return strtoupper($method) . ' ' . $endpoint . ' ' . ($is_form_data ? 'form:' : 'json:') . md5((string) json_encode($data));
    }
}

if (!function_exists('api_request_cache_clear')) {
    /**
     * Forget one endpoint (prefix match) or the whole request cache.
     * Call after any successful POST/PUT/PATCH/DELETE.
     */
    function api_request_cache_clear(?string $endpoint = null): void
    {
        if ($endpoint === null) {
            $GLOBALS['__api_request_cache'] = [];
            return;
        }

        foreach (array_keys($GLOBALS['__api_request_cache']) as $key) {
            if (strpos($key, $endpoint) !== false) {
                unset($GLOBALS['__api_request_cache'][$key]);
            }
        }
    }
}

if (!function_exists('api_prepare_curl')) {
    /**
     * Build a configured cURL handle. Shared by the single and parallel paths
     * so authentication, timeouts and body handling cannot drift apart.
     *
     * @return array{0:resource|\CurlHandle,1:string}
     */
    function api_prepare_curl(string $endpoint, string $method, $data, bool $is_form_data, array $custom_headers): array
    {
        if (strpos($endpoint, '/') !== 0) {
            $endpoint = '/' . $endpoint;
        }

        $ch = curl_init(API_BASE_URL . $endpoint);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_TIMEOUT, 45);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);

        $headers = [];

        if (isset($_SESSION['access_token']) && !empty($_SESSION['access_token'])) {
            $headers[] = 'Authorization: Bearer ' . $_SESSION['access_token'];
        }

        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            $headers[] = 'x-user-id: ' . $_SESSION['user_id'];
        }

        if (!empty($custom_headers) && is_array($custom_headers)) {
            $headers = array_merge($headers, $custom_headers);
        }

        if ($data !== null) {
            if ($is_form_data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            } else {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                $headers[] = 'Content-Type: application/json';
            }
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        return [$ch, $endpoint];
    }
}

if (!function_exists('api_decode_response')) {
    /**
     * @return array{status_code:int,data:mixed,error:?string}
     */
    function api_decode_response($response, int $http_code, string $curl_error): array
    {
        // curl_multi_getcontent() returns '' (not false) when the handle never
        // connected, so a failed transfer must also be detected from the error
        // string or a 0 status. Otherwise the dashboard renders zeros and the
        // caller thinks the request succeeded.
        if ($response === false || $curl_error !== '' || $http_code === 0) {
            return [
                'status_code' => 503,
                'data' => null,
                'error' => 'Couldn\'t connect to Backend Server: '
                    . ($curl_error !== '' ? $curl_error : 'no response'),
            ];
        }

        $decoded_data = json_decode((string) $response, true);

        return [
            'status_code' => $http_code,
            'data' => $decoded_data ?? $response,
            'error' => ($http_code >= 400) ? ($decoded_data['detail'] ?? 'API Request Failed') : null,
        ];
    }
}

if (!function_exists('make_api_request')) {
    /**
     * @param string $endpoint
     * @param string $method GET, POST, PUT, PATCH, DELETE
     * @param array|null $data
     * @param bool $is_form_data
     * @param array $custom_headers
     * @return array{status_code:int,data:mixed,error:?string}
     */
    function make_api_request($endpoint, $method = 'GET', $data = null, $is_form_data = false, $custom_headers = [])
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (strpos((string) $endpoint, '/') !== 0) {
            $endpoint = '/' . $endpoint;
        }

        $method = strtoupper((string) $method);
        $cache_key = null;

        if ($method === 'GET') {
            $cache_key = api_cache_key($endpoint, $method, $data, (bool) $is_form_data);
            if (isset($GLOBALS['__api_request_cache'][$cache_key])) {
                return $GLOBALS['__api_request_cache'][$cache_key];
            }
        }

        [$ch] = api_prepare_curl($endpoint, $method, $data, (bool) $is_form_data, (array) $custom_headers);

        $response   = curl_exec($ch);
        $http_code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = (string) curl_error($ch);
        curl_close($ch);

        $result = api_decode_response($response, $http_code, $curl_error);

        if ($method !== 'GET') {
            // A write invalidates any GETs already cached in this request.
            api_request_cache_clear();
        }

        if ($cache_key !== null && $http_code === 200) {
            $GLOBALS['__api_request_cache'][$cache_key] = $result;
        }

        return $result;
    }
}

if (!function_exists('make_api_requests_parallel')) {
    /**
     * Run independent API calls concurrently.
     *
     *   $responses = make_api_requests_parallel([
     *       'kpis' => ['endpoint' => '/api/sales/dashboard/kpis'],
     *       'leads' => ['endpoint' => '/api/sales/leads/?limit=100', 'headers' => $headers],
     *   ]);
     *
     * Returns the same ['status_code','data','error'] shape keyed by request
     * name. GET results participate in the request-scoped cache.
     *
     * @param array<string,array{endpoint:string,method?:string,data?:mixed,is_form_data?:bool,headers?:array}> $requests
     * @return array<string,array{status_code:int,data:mixed,error:?string}>
     */
    function make_api_requests_parallel(array $requests): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $results = [];
        $multi   = curl_multi_init();
        $handles = [];

        foreach ($requests as $key => $request) {
            $endpoint  = (string) ($request['endpoint'] ?? '');
            $method    = strtoupper((string) ($request['method'] ?? 'GET'));
            $data      = $request['data'] ?? null;
            $is_form   = (bool) ($request['is_form_data'] ?? false);
            $headers   = (array) ($request['headers'] ?? []);
            $cache_key = null;

            if (strpos($endpoint, '/') !== 0) {
                $endpoint = '/' . $endpoint;
            }

            if ($method === 'GET') {
                $cache_key = api_cache_key($endpoint, $method, $data, $is_form);
                if (isset($GLOBALS['__api_request_cache'][$cache_key])) {
                    $results[$key] = $GLOBALS['__api_request_cache'][$cache_key];
                    continue;
                }
            }

            [$ch] = api_prepare_curl($endpoint, $method, $data, $is_form, $headers);
            curl_multi_add_handle($multi, $ch);
            $handles[$key] = ['ch' => $ch, 'cache' => $cache_key];
        }

        if ($handles !== []) {
            do {
                $status = curl_multi_exec($multi, $active);
                if ($active) {
                    curl_multi_select($multi, 1.0);
                }
            } while ($active && $status === CURLM_OK);

            // A failed transfer reports its CURLcode on the *multi* handle;
            // curl_error() on the individual handle is empty in that case.
            $transfer_results = [];
            while ($info = curl_multi_info_read($multi)) {
                $transfer_results[spl_object_id($info['handle'])] = $info['result'];
            }

            foreach ($handles as $key => $handle) {
                $ch         = $handle['ch'];
                $body       = curl_multi_getcontent($ch);
                $http_code  = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curl_error = '';
                $result_code = $transfer_results[spl_object_id($ch)] ?? 0;

                if ($result_code !== 0) {
                    $curl_error = curl_strerror($result_code) ?: 'transfer failed';
                } else {
                    $curl_error = (string) curl_error($ch);
                }

                $result = api_decode_response($body, $http_code, $curl_error);
                $results[$key] = $result;

                if ($handle['cache'] !== null && $http_code === 200) {
                    $GLOBALS['__api_request_cache'][$handle['cache']] = $result;
                }

                curl_multi_remove_handle($multi, $ch);
                curl_close($ch);
            }
        }

        curl_multi_close($multi);

        return $results;
    }
}