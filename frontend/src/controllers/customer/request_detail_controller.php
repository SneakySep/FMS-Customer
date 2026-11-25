<?php
/**
 * Single request detail controller.
 *
 * Uses the existing GET /api/v1/customers/{id} endpoint. Exposes $request (a
 * request_display() array), $notFound and $apiError. The view decides how to
 * render each case; this file never echoes.
 */

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once SRC_ROOT . '/helpers/guard.php';
require_once SRC_ROOT . '/helpers/api_helper.php';
require_once SRC_ROOT . '/helpers/format.php';
require_once SRC_ROOT . '/config/api_endpoints.php';

require_auth();

$requestId = trim((string) ($_GET['id'] ?? ''));

$request  = null;
$notFound = false;
$apiError = null;

if ($requestId === '') {
    $notFound = true;
} else {
    $response = make_api_request(api_endpoint('customers.get', ['id' => $requestId]));

    if ($response['status_code'] === 404) {
        $notFound = true;
    } elseif ($response['status_code'] !== 200) {
        $apiError = $response['error'] ?: 'The request could not be loaded (HTTP ' . $response['status_code'] . ').';
    } elseif (!is_array($response['data'])) {
        $apiError = 'The API returned an unexpected response.';
    } else {
        $request = request_display($response['data']);
    }
}

if ($notFound) {
    http_response_code(404);
}

// Customer-facing journey. Keyed by step number so the view can compare.
$journey = [
    1 => ['label' => 'Received',   'icon' => 'fa-inbox'],
    2 => ['label' => 'In review',  'icon' => 'fa-magnifying-glass'],
    3 => ['label' => 'Quote sent', 'icon' => 'fa-file-invoice-dollar'],
    4 => ['label' => 'In transit', 'icon' => 'fa-truck-fast'],
    5 => ['label' => 'Delivered',  'icon' => 'fa-circle-check'],
];