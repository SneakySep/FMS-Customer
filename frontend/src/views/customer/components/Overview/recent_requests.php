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
 *
 * Density rules:
 *   - 13px primary text, 12px support, 11px uppercase headers only.
 *   - 56px rows, fixed column widths, sticky header.
 *   - tabular numerals on reference, date and money.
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
<section class="card overflow-hidden">

    <!-- Card header -->
    <div class="flex flex-col gap-3 border-b border-line-subtle px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h2 class="text-[15px] font-semibold text-ink">Your requests</h2>
            <p class="mt-0.5 text-[12px] text-ink-muted">
                <?= count($tableRequests) ?> shown<?= $total > 0 ? ' · ' . number_format($total) . ' total' : '' ?>
                <?php if ($hasFilters): ?>
                    · <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="font-medium text-action-text hover:underline">Clear filters</a>
                <?php endif; ?>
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
                placeholder="Reference, route or cargo"
                aria-label="Search requests"
                class="input w-full rounded-lg border border-line bg-inset py-1.5 pl-8 pr-3 text-[12px] text-ink
                       transition-colors focus:border-action focus:bg-surface focus:outline-none
                       focus:ring-2 focus:ring-[hsl(var(--c-action-hsl)/.18)] sm:w-72"
            >
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[11px] text-ink-faint"></i>
        </form>
    </div>

    <!-- Status pills -->
    <?php if (!empty($statusFilters) || $hasFilters): ?>
        <div class="flex items-center gap-1.5 overflow-x-auto border-b border-line-subtle px-4 py-2.5">
            <a
                href="<?= htmlspecialchars($buildUrl(['status' => ''])) ?>"
                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-3 py-1 text-[12px] font-semibold transition-colors <?= $statusFilter === ''
                    ? 'border-action bg-action text-white'
                    : 'border-line bg-surface text-ink-mid hover:bg-inset' ?>"
            >
                All
                <span class="text-[11px] opacity-80 tabular-nums"><?= number_format($total) ?></span>
            </a>

            <?php foreach ($statusFilters as $filter): ?>
                <?php $isActive = strtolower($statusFilter) === strtolower($filter['key']); ?>
                <a
                    href="<?= htmlspecialchars($buildUrl(['status' => $filter['key']])) ?>"
                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-3 py-1 text-[12px] font-semibold transition-colors <?= $isActive
                        ? 'border-action bg-action text-white'
                        : 'border-line bg-surface text-ink-mid hover:bg-inset' ?>"
                >
                    <?= htmlspecialchars($filter['label']) ?>
                    <span class="text-[11px] opacity-80 tabular-nums"><?= number_format($filter['count']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($tableRequests)): ?>

        <div class="px-5 py-14 text-center">
            <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-inset">
                <i class="fa-regular fa-folder-open text-ink-faint"></i>
            </div>
            <p class="text-[13px] font-semibold text-ink">
                <?= $hasFilters ? 'No requests match those filters' : 'No requests yet' ?>
            </p>
            <p class="mt-1 text-[12px] text-ink-muted">
                <?= $hasFilters
                    ? 'Try a different status or clear the search.'
                    : 'Requests you send us will appear here.' ?>
            </p>
            <?php if ($hasFilters): ?>
                <a href="<?= htmlspecialchars($dashboardUrl) ?>"
                   class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-action px-3 py-1.5 text-[12px] font-semibold text-white transition-colors hover:bg-action-hover">
                    <i class="fa-solid fa-xmark text-[10px]" aria-hidden="true"></i> Clear filters
                </a>
            <?php endif; ?>
        </div>

    <?php else: ?>

        <!-- ============ Desktop table ============ -->
        <div class="hidden overflow-x-auto md:block md:overflow-visible">
            <table class="w-full table-fixed text-left">
                <colgroup>
                    <col class="w-[29%]">
                    <col class="w-[23%]">
                    <col class="w-[14%]">
                    <col class="w-[17%]">
                    <col class="w-[13%]">
                    <col class="w-[4%]">
                </colgroup>
                <thead class="sticky top-0 z-10 bg-inset">
                    <tr>
                        <th scope="col" class="px-4 py-2.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Request</th>
                        <th scope="col" class="px-4 py-2.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Route</th>
                        <th scope="col" class="px-4 py-2.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Status</th>
                        <th scope="col" class="px-4 py-2.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Pickup / ETA</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Estimate (PHP)</th>
                        <th scope="col"><span class="sr-only">Open</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-subtle">
                    <?php foreach ($tableRequests as $request): ?>
                        <tr data-row-href="<?= htmlspecialchars($request['url']) ?>"
                            data-tone="<?= htmlspecialchars($request['row_tone']) ?>"
                            class="group h-14 cursor-pointer transition-colors hover:bg-inset">
                            <td class="px-4">
                                <a href="<?= htmlspecialchars($request['url']) ?>"
                                   class="block truncate text-[13px] font-semibold text-ink tabular-nums transition-colors hover:text-action-text">
                                    <?= htmlspecialchars($request['code']) ?>
                                </a>
                                <p class="truncate text-[12px] text-ink-muted">
                                    <?= htmlspecialchars($request['cargo'] !== '' ? clip($request['cargo'], 42) : '—') ?>
                                </p>
                            </td>

                            <td class="px-4">
                                <p class="truncate text-[12px] text-ink-mid">
                                    <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                                    <i class="fa-solid fa-arrow-right mx-1 text-[8px] text-ink-faint" aria-hidden="true"></i>
                                    <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                                </p>
                                <p class="truncate text-[11px] text-ink-muted"><?= htmlspecialchars($request['service']) ?></p>
                            </td>

                            <td class="px-4">
                                <span class="badge" data-tone="<?= htmlspecialchars($request['status_tone']) ?>">
                                    <i class="fa-solid <?= htmlspecialchars($request['status_icon']) ?> text-[10px]" aria-hidden="true"></i>
                                    <?= htmlspecialchars($request['status_label']) ?>
                                </span>
                            </td>

                            <td class="px-4">
                                <?php if ($request['has_eta']): ?>
                                    <p class="flex items-center gap-1.5 truncate text-[12px] font-medium text-ink-mid tabular-nums">
                                        <span class="text-[10px] font-semibold uppercase tracking-wide text-ink-faint">ETA</span>
                                        <time datetime="<?= htmlspecialchars((string) $request['eta_raw']) ?>"><?= htmlspecialchars((string) $request['eta_display']) ?></time>
                                    </p>
                                    <p class="truncate text-[11px] text-ink-muted">Pickup <?= htmlspecialchars($request['pickup_date']) ?></p>
                                <?php else: ?>
                                    <p class="truncate text-[12px] font-medium tabular-nums <?= $request['pickup_passed']
                                        ? 'text-crit-fg'
                                        : 'text-ink-mid' ?>">
                                        <?= htmlspecialchars($request['pickup_date']) ?>
                                    </p>
                                    <p class="truncate text-[11px] <?= $request['pickup_passed'] ? 'font-medium text-crit-fg' : 'text-ink-muted' ?>">
                                        <?= $request['pickup_passed']
                                            ? htmlspecialchars(($request['overdue_days'] ?? 0) <= 0
                                                ? 'Overdue today'
                                                : ($request['overdue_days'] === 1 ? '1 day overdue' : $request['overdue_days'] . ' days overdue'))
                                            : 'Requested ' . htmlspecialchars($request['created_human']) ?>
                                    </p>
                                <?php endif; ?>
                            </td>

                            <td class="px-4 text-right">
                                <span class="text-[13px] font-semibold tabular-nums <?= $request['has_estimate'] ? 'text-ink' : 'text-ink-faint' ?>"
                                      <?= $request['has_estimate'] ? 'title="Estimate only — final invoice may differ"' : '' ?>>
                                    <?= htmlspecialchars($request['amount_short']) ?>
                                </span>
                            </td>

                            <td class="pr-3 text-right">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-faint transition-colors group-hover:text-action-text"
                                      aria-hidden="true">
                                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ============ Mobile cards ============ -->
        <div class="divide-y divide-line-subtle md:hidden">
            <?php foreach ($tableRequests as $request): ?>
                <a href="<?= htmlspecialchars($request['url']) ?>" class="block px-4 py-3.5 transition-colors hover:bg-inset">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[13px] font-semibold text-ink tabular-nums"><?= htmlspecialchars($request['code']) ?></p>
                            <p class="mt-0.5 truncate text-[12px] text-ink-muted">
                                <?= htmlspecialchars($request['cargo'] !== '' ? clip($request['cargo'], 36) : '—') ?>
                            </p>
                        </div>
                        <span class="badge shrink-0" data-tone="<?= htmlspecialchars($request['status_tone']) ?>">
                            <i class="fa-solid <?= htmlspecialchars($request['status_icon']) ?> text-[10px]" aria-hidden="true"></i>
                            <?= htmlspecialchars($request['status_label']) ?>
                        </span>
                    </div>

                    <div class="mt-2 flex items-center justify-between gap-3 text-[12px]">
                        <span class="truncate text-ink-mid">
                            <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                            <i class="fa-solid fa-arrow-right mx-1 text-[8px] text-ink-faint" aria-hidden="true"></i>
                            <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                        </span>
                        <span class="shrink-0 font-medium tabular-nums <?= $request['pickup_passed'] ? 'text-crit-fg' : 'text-ink-mid' ?>">
                            <?= htmlspecialchars($request['pickup_date']) ?>
                        </span>
                    </div>

                    <div class="mt-1 flex items-center justify-between gap-3 text-[11px] text-ink-muted">
                        <span class="truncate"><?= htmlspecialchars($request['service']) ?></span>
                        <span class="shrink-0 font-medium tabular-nums">
                            <?= $request['has_estimate'] ? 'PHP ' . htmlspecialchars($request['amount_short']) : 'No estimate' ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</section>