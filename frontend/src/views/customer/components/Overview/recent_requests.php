<?php
/**
 * Requests list.
 *
 * Expects from the dashboard controller: $tableRequests, $statusFilters, $total,
 * $statusFilter, $search, $hasFilters.
 *
 * Filtering is server-side: the pills and the search box are plain GET links
 * that hit the FastAPI endpoint through the controller. Every row links to the
 * request detail page, which is where the customer's questions get answered.
 */

$dashboardUrl = '/src/views/customer/components/Overview/dashboard.php';

$buildUrl = static function (array $overrides) use ($dashboardUrl, $statusFilter, $search): string {
    $params = array_filter(
        ['status' => $statusFilter, 'search' => $search],
        static fn($value) => $value !== ''
    );

    foreach ($overrides as $key => $value) {
        if ($value === '' || $value === null) {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
    }

    return $dashboardUrl . ($params !== [] ? '?' . http_build_query($params) : '');
};
?>
<section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

    <!-- Card header -->
    <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <h2 class="text-sm font-bold text-slate-800">Your requests</h2>
            <p class="text-[10px] text-slate-500 mt-0.5">
                <?= count($tableRequests) ?> shown<?= $total > 0 ? ' · ' . number_format($total) . ' total' : '' ?>
            </p>
        </div>

        <form method="get" action="<?= htmlspecialchars($dashboardUrl) ?>" class="relative shrink-0" role="search">
            <?php if ($statusFilter !== ''): ?>
                <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter) ?>">
            <?php endif; ?>
            <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Reference, route or cargo..."
                aria-label="Search requests"
                class="w-full sm:w-64 bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-3 py-1.5 text-[11px] text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition"
            >
            <i class="fa-solid fa-magnifying-glass text-[10px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </form>
    </div>

    <!-- Status pills -->
    <?php if (!empty($statusFilters) || $hasFilters): ?>
        <div class="px-5 py-3 border-b border-slate-100 flex items-center gap-1.5 overflow-x-auto">
            <a
                href="<?= htmlspecialchars($buildUrl(['status' => ''])) ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[10px] font-bold whitespace-nowrap transition <?= $statusFilter === ''
                    ? 'bg-brand-blue border-brand-blue text-white shadow-sm shadow-blue-600/20'
                    : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' ?>"
            >
                All
                <span class="tabular-nums opacity-70"><?= number_format($total) ?></span>
            </a>

            <?php foreach ($statusFilters as $filter): ?>
                <?php $isActive = strtolower($statusFilter) === strtolower($filter['key']); ?>
                <a
                    href="<?= htmlspecialchars($buildUrl(['status' => $filter['key']])) ?>"
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[10px] font-bold whitespace-nowrap transition <?= $isActive
                        ? 'bg-brand-blue border-brand-blue text-white shadow-sm shadow-blue-600/20'
                        : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' ?>"
                >
                    <?= htmlspecialchars($filter['label']) ?>
                    <span class="tabular-nums opacity-70"><?= number_format($filter['count']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($tableRequests)): ?>

        <div class="px-5 py-14 text-center">
            <div class="w-11 h-11 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center mx-auto mb-3">
                <i class="fa-regular fa-folder-open text-slate-300"></i>
            </div>
            <p class="text-xs font-semibold text-slate-600">
                <?= $hasFilters ? 'No requests match those filters' : 'No requests yet' ?>
            </p>
            <p class="mt-1 text-[10px] text-slate-500">
                <?= $hasFilters
                    ? 'Try a different status or clear the search.'
                    : 'Requests you send us will appear here.' ?>
            </p>
            <?php if ($hasFilters): ?>
                <a href="<?= htmlspecialchars($dashboardUrl) ?>"
                   class="inline-flex items-center gap-1.5 mt-4 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-[10px] font-semibold transition">
                    <i class="fa-solid fa-xmark text-[9px]"></i> Clear filters
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <!-- ============ Desktop table ============ -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/70">
                    <tr>
                        <th class="px-5 py-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Request</th>
                        <th class="px-5 py-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Route</th>
                        <th class="px-5 py-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Status</th>
                        <th class="px-5 py-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Pickup</th>
                        <th class="px-5 py-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap text-right">Estimate</th>
                        <th class="px-5 py-2.5 w-10"><span class="sr-only">Open</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($tableRequests as $request): ?>
                        <tr data-row-href="<?= htmlspecialchars($request['url']) ?>"
                            class="hover:bg-slate-50/70 transition-colors cursor-pointer">
                            <td class="px-5 py-3.5">
                                <a href="<?= htmlspecialchars($request['url']) ?>"
                                   class="text-[11px] font-bold text-slate-800 hover:text-brand-blue transition whitespace-nowrap">
                                    <?= htmlspecialchars($request['code']) ?>
                                </a>
                                <p class="text-[10px] text-slate-500 truncate max-w-[190px]">
                                    <?= htmlspecialchars($request['cargo'] !== '' ? clip($request['cargo'], 46) : '—') ?>
                                </p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-[11px] text-slate-700 whitespace-nowrap">
                                    <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                                    <i class="fa-solid fa-arrow-right text-[8px] text-slate-300 mx-1"></i>
                                    <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                                </p>
                                <p class="text-[10px] text-slate-500 whitespace-nowrap"><?= htmlspecialchars($request['service']) ?></p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border text-[10px] font-bold whitespace-nowrap <?= $request['status_class'] ?>">
                                    <span class="w-1.5 h-1.5 rounded-full <?= $request['status_dot'] ?>"></span>
                                    <?= htmlspecialchars($request['status_label']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-[11px] whitespace-nowrap <?= $request['pickup_passed']
                                    ? 'font-semibold text-amber-700 dark:text-amber-300'
                                    : 'text-slate-700' ?>">
                                    <?= htmlspecialchars($request['pickup_date']) ?>
                                </p>
                                <p class="text-[10px] text-slate-500 whitespace-nowrap">
                                    Requested <?= htmlspecialchars($request['created_human']) ?>
                                </p>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <span class="text-[11px] font-semibold tabular-nums whitespace-nowrap <?= $request['has_estimate']
                                    ? 'text-slate-700'
                                    : 'text-slate-300' ?>"
                                      <?= $request['has_estimate'] ? 'title="Estimate only — final invoice may differ"' : '' ?>>
                                    <?= htmlspecialchars($request['amount_display']) ?>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="<?= htmlspecialchars($request['url']) ?>"
                                   class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-slate-300 hover:text-brand-blue hover:bg-blue-50 transition"
                                   aria-label="Open request <?= htmlspecialchars($request['code']) ?>">
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ============ Mobile cards ============ -->
        <div class="md:hidden divide-y divide-slate-100">
            <?php foreach ($tableRequests as $request): ?>
                <a href="<?= htmlspecialchars($request['url']) ?>" class="block p-4 hover:bg-slate-50/70 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-slate-800"><?= htmlspecialchars($request['code']) ?></p>
                            <p class="text-[10px] text-slate-500 truncate mt-0.5">
                                <?= htmlspecialchars($request['cargo'] !== '' ? clip($request['cargo'], 38) : '—') ?>
                            </p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border text-[9px] font-bold whitespace-nowrap shrink-0 <?= $request['status_class'] ?>">
                            <span class="w-1.5 h-1.5 rounded-full <?= $request['status_dot'] ?>"></span>
                            <?= htmlspecialchars($request['status_label']) ?>
                        </span>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 text-[10px]">
                        <span class="text-slate-600 truncate">
                            <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                            <i class="fa-solid fa-arrow-right text-[8px] text-slate-300 mx-1"></i>
                            <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                        </span>
                        <span class="shrink-0 <?= $request['pickup_passed'] ? 'font-semibold text-amber-700' : 'text-slate-500' ?>">
                            <?= htmlspecialchars($request['pickup_date']) ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</section>