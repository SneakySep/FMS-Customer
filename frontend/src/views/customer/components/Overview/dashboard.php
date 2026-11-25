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
<main class="flex-1 overflow-y-auto h-screen custom-scrollbar">

    <?php include SRC_ROOT . '/components/top_header.php'; ?>

    <div class="px-6 pb-8">

        <!-- ================= GREETING ================= -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">
                    <?= date('l, F j, Y') ?>
                </p>
                <h1 class="mt-1.5 text-2xl font-extrabold text-slate-800 tracking-tight">
                    <?= htmlspecialchars($greeting) ?>, <?= htmlspecialchars($firstName) ?>.
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Here's where your freight stands today.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="text-[10px] text-slate-500">Updated <?= htmlspecialchars($renderedAt) ?></span>
                <button
                    type="button"
                    id="refreshDashboard"
                    class="w-8 h-8 rounded-full border border-slate-200 bg-white text-slate-500 hover:text-brand-blue hover:border-blue-300 transition flex items-center justify-center"
                    title="Refresh data"
                    aria-label="Refresh data"
                >
                    <i class="fa-solid fa-rotate text-[11px]" data-refresh-icon></i>
                </button>
            </div>
        </div>

        <!-- ================= API ERRORS ================= -->
        <?php if (!empty($apiErrors)): ?>
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 flex items-start gap-3 dark:bg-rose-500/10 dark:border-rose-500/30">
                <i class="fa-solid fa-plug-circle-xmark text-rose-500 mt-0.5 shrink-0"></i>
                <div class="min-w-0 text-xs">
                    <p class="font-bold text-rose-700 dark:text-rose-300">Some data couldn't load</p>
                    <ul class="mt-1 space-y-0.5 text-rose-600/90 dark:text-rose-300/80">
                        <?php foreach ($apiErrors as $message): ?>
                            <li class="break-words"><?= htmlspecialchars($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="mt-1.5 text-[10px] text-rose-500/80">
                        The portal reads from <code class="font-mono"><?= htmlspecialchars(INTERNAL_API_URL) ?></code>.
                        Check that the FastAPI server is running.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- ================= NEEDS ATTENTION ================= -->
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