<?php
/**
 * Customer dashboard controller.
 *
 * Pattern (same as the Freight frontend):
 *   1. guard the session
 *   2. fetch everything the view needs
 *   3. expose named variables
 *   4. close the PHP tag — the view renders, this file never echoes markup
 *
 * The three feeds are independent, so they go out in one curl_multi round trip
 * instead of three sequential requests.
 *
 * Everything below is shaped around the three questions a customer actually
 * has: what is moving, do I need to do anything, what is it costing me.
 */

require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once SRC_ROOT . '/helpers/guard.php';
require_once SRC_ROOT . '/helpers/api_helper.php';
require_once SRC_ROOT . '/helpers/format.php';
require_once SRC_ROOT . '/config/api_endpoints.php';

require_auth();

$statusFilter = trim((string) ($_GET['status'] ?? ''));
$search       = trim((string) ($_GET['search'] ?? ''));

$listPath = api_endpoint('customers.list');
$listQuery = [];

if ($statusFilter !== '') {
    $listQuery['status'] = $statusFilter;
}

if ($search !== '') {
    $listQuery['search'] = $search;
}

if ($listQuery !== []) {
    $listPath .= '?' . http_build_query($listQuery);
}

// The filters narrow the table only. KPIs and the attention banner must always
// describe the whole account, so when a filter is active the unfiltered list is
// fetched alongside it (both go out in the same parallel round trip).
$summaryPath = api_endpoint('customers.list');
$hasTableFilter = $listPath !== $summaryPath;

$feeds = [
    'stats'     => ['endpoint' => api_endpoint('customers.stats')],
    'campaigns' => ['endpoint' => api_endpoint('dashboard.campaigns')],
    'summary'   => ['endpoint' => $summaryPath],
];

if ($hasTableFilter) {
    $feeds['requests'] = ['endpoint' => $listPath];
}

$responses = make_api_requests_parallel($feeds);

$feedLabels = [
    'stats'     => 'Stats',
    'summary'   => 'Requests',
    'requests'  => 'Filtered requests',
    'campaigns' => 'Campaigns',
];

$apiErrors = [];

foreach ($responses as $key => $response) {
    if (!empty($response['error'])) {
        $apiErrors[] = ($feedLabels[$key] ?? ucfirst($key)) . ': ' . $response['error'];
    }
}

$stats     = $responses['stats']['data']['data'] ?? [];
$campaigns = $responses['campaigns']['data'] ?? [];
$summaryRows = $responses['summary']['data']['data'] ?? [];
$tableRows   = $hasTableFilter
    ? ($responses['requests']['data']['data'] ?? [])
    : $summaryRows;

if (!is_array($stats)) {
    $stats = [];
}

if (!is_array($campaigns)) {
    $campaigns = [];
}

if (!is_array($summaryRows)) {
    $summaryRows = [];
}

if (!is_array($tableRows)) {
    $tableRows = [];
}

$byStatus = is_array($stats['by_status'] ?? null) ? $stats['by_status'] : [];
$total    = (int) ($stats['total'] ?? 0);

/** @var array<int,array<string,mixed>> $requests — the whole account */
$requests = array_map('request_display', $summaryRows);

/** @var array<int,array<string,mixed>> $tableRequests — what the table shows */
$tableRequests = $hasTableFilter
    ? array_map('request_display', $tableRows)
    : $requests;

// ---- Status pills: "All" plus whatever stages actually exist ---------------
$statusFilters = [];

foreach ($byStatus as $key => $count) {
    $meta = inquiry_status_meta((string) $key);

    $statusFilters[] = [
        'key'   => (string) $key,
        'label' => $meta['label'],
        'count' => (int) $count,
    ];
}

usort($statusFilters, static fn($a, $b) => $b['count'] <=> $a['count']);
// Every status the account actually has stays filterable. Slicing to the top
// four silently hid stages (e.g. "In transit") on accounts dominated by
// completed work, which is exactly when a customer needs the filter.

$hasFilters = $statusFilter !== '' || $search !== '';

// ---- Attention queue ------------------------------------------------------
// Derived from the data, never invented: a quote waiting on the customer, or a
// pickup date that has passed while the request is still open.
$activeRequests = array_values(array_filter($requests, static fn($r) => $r['is_active']));
$deliveredCount = count(array_filter($requests, static fn($r) => $r['is_delivered']));
$needsYou       = array_values(array_filter($requests, static fn($r) => $r['needs_action']));

$attention = [];

foreach ($needsYou as $request) {
    $lane = $request['origin'] !== '' && $request['destination'] !== ''
        ? $request['origin'] . ' → ' . $request['destination']
        : 'this request';

    if ($request['action_reason'] === 'quote_ready') {
        $attention[] = [
            'tone'  => 'warning',
            'icon'  => 'fa-file-invoice-dollar',
            'title' => 'Quote ready · ' . $request['code'],
            'meta'  => $lane . ' · requested ' . $request['created_human'],
            'cta'   => 'Review quote',
            'url'   => $request['url'],
        ];
    } elseif ($request['action_reason'] === 'pickup_passed') {
        $days    = (int) ($request['overdue_days'] ?? 0);
        $overdue = $days <= 0
            ? 'pickup was today'
            : ($days === 1 ? '1 day overdue' : $days . ' days overdue');

        $attention[] = [
            'tone'  => 'critical',
            'icon'  => 'fa-calendar-xmark',
            'title' => 'Pickup date passed · ' . $request['code'],
            'meta'  => $lane . ' · ' . $overdue,
            'cta'   => 'Reschedule',
            'url'   => $request['url'],
        ];
    }
}

// Critical first: a missed pickup costs money, a quote review does not.
$toneRank = ['critical' => 0, 'warning' => 1];
usort($attention, static fn($a, $b) => ($toneRank[$a['tone']] ?? 2) <=> ($toneRank[$b['tone']] ?? 2));

$criticalCount = count(array_filter($attention, static fn($item) => $item['tone'] === 'critical'));

// ---- Next scheduled pickup ------------------------------------------------
$upcoming = array_values(array_filter(
    $activeRequests,
    static fn($r) => $r['pickup_raw'] !== null && !$r['pickup_passed']
));

usort($upcoming, static function ($a, $b) {
    // to_local_time() parses the fractional seconds Supabase returns; plain
    // strtotime() drops them on some builds and returns false.
    $left  = to_local_time($a['pickup_raw']);
    $right = to_local_time($b['pickup_raw']);

    return ($left?->getTimestamp() ?? 0) <=> ($right?->getTimestamp() ?? 0);
});
$nextPickup = $upcoming[0] ?? null;

// ---- Session context ------------------------------------------------------
$sessionEmail = (string) ($_SESSION['email'] ?? 'customer');
$localPart    = strstr($sessionEmail, '@', true) ?: $sessionEmail;
$firstName    = ucfirst(preg_split('/[._-]/', $localPart)[0] ?? 'there');

$hour = (int) date('G');

if ($hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour < 18) {
    $greeting = 'Good afternoon';
} else {
    $greeting = 'Good evening';
}

$tokenExpiresAt = $_SESSION['token_expires_at'] ?? null;
$sessionRole    = (string) ($_SESSION['role'] ?? 'customer');
$renderedAt     = date('g:i A');

// A customer's freight contact: the agent most of their requests are assigned
// to. Empty when nothing has been assigned yet.
$agentCounts = [];

foreach ($requests as $request) {
    if ($request['agent'] !== '') {
        $agentCounts[$request['agent']] = ($agentCounts[$request['agent']] ?? 0) + 1;
    }
}

arsort($agentCounts);
$accountAgent = (string) (array_key_first($agentCounts) ?? '');

// ---- KPI strip ------------------------------------------------------------
$activeCount  = count($activeRequests);
$needsYouCount = count($needsYou);

$kpis = [
    [
        'label' => 'Active requests',
        'value' => (string) $activeCount,
        'note'  => $activeCount === 0
            ? 'Nothing in progress'
            : ($activeCount === 1 ? '1 request in progress' : $activeCount . ' requests in progress'),
        'icon'  => 'fa-truck-fast',
        'tone'  => 'neutral',
    ],
    [
        'label' => 'Needs your input',
        'value' => (string) $needsYouCount,
        'note'  => $needsYouCount === 0
            ? 'Nothing waiting on you'
            : ($needsYouCount === 1 ? '1 thing to sort out' : $needsYouCount . ' things to sort out'),
        'icon'  => 'fa-circle-exclamation',
        'tone'  => $criticalCount > 0 ? 'critical' : ($needsYouCount > 0 ? 'warning' : 'neutral'),
    ],
    [
        'label' => 'Delivered',
        'value' => (string) $deliveredCount,
        'note'  => $deliveredCount === 1 ? '1 completed request' : $deliveredCount . ' completed requests',
        'icon'  => 'fa-circle-check',
        'tone'  => 'neutral',
    ],
    [
        'label' => 'Next pickup',
        'value' => $nextPickup ? $nextPickup['pickup_short'] : '—',
        'note'  => $nextPickup
            ? $nextPickup['code'] . ' · ' . $nextPickup['destination']
            : 'Nothing scheduled',
        'icon'  => 'fa-calendar-check',
        'tone'  => 'neutral',
    ],
];