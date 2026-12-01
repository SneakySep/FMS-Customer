<?php
/**
 * Customer dashboard.
 *
 * Markup only — the controller (src/controllers/customer/dashboard_controller.php)
 * owns the guard, the API calls and every variable used below.
 *
 * Order is deliberate: exception first, then the numbers, then the requests
 * themselves. Promotions and account details are demoted to slim strips.
 */

$page_title = 'Dashboard';
$pageTitle  = 'Dashboard';

require_once dirname(__DIR__, 4) . '/bootstrap.php';
require_once SRC_ROOT . '/controllers/customer/dashboard_controller.php';

include_once SRC_ROOT . '/includes/header.php';
include_once SRC_ROOT . '/includes/sidebar.php';
?>
<main class="h-screen flex-1 overflow-y-auto custom-scrollbar">

    <?php include SRC_ROOT . '/components/top_header.php'; ?>

    <div class="px-4 pb-8 sm:px-6">

        <!-- ================= GREETING ================= -->
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                    <?= date('l, F j, Y') ?>
                </p>
                <h1 class="mt-1 text-[22px] font-bold tracking-tight text-ink">
                    <?= htmlspecialchars($greeting) ?>, <?= htmlspecialchars($firstName) ?>.
                </h1>
                <p class="mt-1 text-[13px] text-ink-muted">
                    Here's where your freight stands today.
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <span class="text-[11px] text-ink-muted">Updated <?= htmlspecialchars($renderedAt) ?></span>
                <button
                    type="button"
                    id="refreshDashboard"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink-muted transition-colors hover:border-line-strong hover:text-action-text"
                    title="Refresh data"
                    aria-label="Refresh data"
                >
                    <i class="fa-solid fa-rotate text-[11px]" data-refresh-icon aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <!-- ================= API ERRORS ================= -->
        <?php if (!empty($apiErrors)): ?>
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-crit-bd bg-crit-bg px-4 py-3.5">
                <i class="fa-solid fa-plug-circle-xmark mt-0.5 shrink-0 text-crit-fg" aria-hidden="true"></i>
                <div class="min-w-0 text-[12px]">
                    <p class="font-semibold text-crit-fg">Some data couldn't load</p>
                    <ul class="mt-1 space-y-0.5 text-crit-fg">
                        <?php foreach ($apiErrors as $message): ?>
                            <li class="break-words"><?= htmlspecialchars($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="mt-1.5 text-[11px] text-crit-fg">
                        The portal reads from <code class="font-mono"><?= htmlspecialchars(INTERNAL_API_URL) ?></code>.
                        Check that the FastAPI server is running.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- ================= ACTION QUEUE ================= -->
        <?php include __DIR__ . '/attention_banner.php'; ?>

        <!-- ================= KPI STRIP ================= -->
        <?php include __DIR__ . '/kpi_cards.php'; ?>

        <!-- ================= REQUESTS ================= -->
        <div class="mt-6">
            <?php include __DIR__ . '/recent_requests.php'; ?>
        </div>

        <!-- ================= SECONDARY ================= -->
        <div class="mt-6 space-y-6">
            <?php include __DIR__ . '/campaign_carousel.php'; ?>
            <?php include __DIR__ . '/account_card.php'; ?>
        </div>
    </div>

    <?php include SRC_ROOT . '/components/footer.php'; ?>
</main>

<?php include_once SRC_ROOT . '/includes/footer.php'; ?>