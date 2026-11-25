<?php
/**
 * Request detail.
 *
 * Markup only — src/controllers/customer/request_detail_controller.php owns the
 * guard, the fetch and every variable used below.
 *
 * This is where a customer's real questions are answered: where it is, when it
 * moves, who is handling it, and what it costs.
 */

require_once dirname(__DIR__, 4) . '/bootstrap.php';
require_once SRC_ROOT . '/controllers/customer/request_detail_controller.php';

$page_title = $request ? 'Request ' . $request['code'] : 'Request details';
$pageTitle  = 'Request details';

include_once SRC_ROOT . '/includes/header.php';
include_once SRC_ROOT . '/includes/sidebar.php';
?>
<main class="flex-1 overflow-y-auto h-screen custom-scrollbar">

    <?php include SRC_ROOT . '/components/top_header.php'; ?>

    <div class="px-6 pb-8">

        <a href="/src/views/customer/components/Overview/dashboard.php"
           class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-500 hover:text-brand-blue transition mb-5">
            <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to dashboard
        </a>

        <?php if ($notFound): ?>

            <div class="max-w-md mx-auto text-center py-16">
                <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 shadow-sm flex items-center justify-center mx-auto mb-4">
                    <i class="fa-regular fa-circle-question text-slate-300 text-lg"></i>
                </div>
                <h1 class="text-lg font-extrabold text-slate-800">Request not found</h1>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                    This request doesn't exist, or it isn't available to your account.
                </p>
                <a href="/src/views/customer/components/Overview/dashboard.php"
                   class="inline-flex items-center gap-2 mt-6 px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-xs font-semibold shadow-sm transition">
                    <i class="fa-solid fa-gauge-high text-[10px]"></i> Back to dashboard
                </a>
            </div>

        <?php elseif ($apiError): ?>

            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 flex items-start gap-3 dark:bg-rose-500/10 dark:border-rose-500/30">
                <i class="fa-solid fa-plug-circle-xmark text-rose-500 mt-0.5 shrink-0"></i>
                <div class="min-w-0 text-xs">
                    <p class="font-bold text-rose-700 dark:text-rose-300">This request couldn't load</p>
                    <p class="mt-1 text-rose-600/90 dark:text-rose-300/80 break-words"><?= htmlspecialchars($apiError) ?></p>
                </div>
            </div>

        <?php else: ?>

            <!-- ================= HEADER ================= -->
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
                <div class="min-w-0">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                            <?= htmlspecialchars($request['code']) ?>
                        </h1>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10px] font-bold <?= $request['status_class'] ?>">
                            <span class="w-1.5 h-1.5 rounded-full <?= $request['status_dot'] ?>"></span>
                            <?= htmlspecialchars($request['status_label']) ?>
                        </span>
                        <?php if ($request['pickup_passed']): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border border-amber-200 bg-amber-50 text-[10px] font-bold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30">
                                <i class="fa-solid fa-triangle-exclamation text-[9px]"></i> Pickup date passed
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="mt-1.5 text-xs text-slate-500">
                        Requested <?= htmlspecialchars($request['created_date']) ?>
                        <?php if ($request['company'] !== ''): ?>
                            · <?= htmlspecialchars($request['company']) ?>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="shrink-0 text-[10px] text-slate-500 sm:text-right">
                    <p class="font-semibold text-slate-500">Reference</p>
                    <p class="font-mono mt-0.5"><?= htmlspecialchars($request['id']) ?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <!-- ================= LEFT ================= -->
                <div class="xl:col-span-2 space-y-6 min-w-0">

                    <!-- Progress -->
                    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h2 class="text-sm font-bold text-slate-800">Progress</h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">
                                Where this request is in the process
                            </p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['terminal']): ?>
                                <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                                    <span class="w-9 h-9 rounded-xl bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-ban text-slate-500 text-xs"></i>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-700">
                                            <?= htmlspecialchars($request['status_label']) ?>
                                        </p>
                                        <p class="text-[10px] text-slate-500 mt-0.5">
                                            This request is no longer active. Contact your agent if you need it reopened.
                                        </p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <ol class="flex items-start">
                                    <?php foreach ($journey as $number => $stage): ?>
                                        <?php
                                            $isDone    = $number < $request['progress_step'];
                                            $isCurrent = $number === $request['progress_step'];
                                            $circle    = $isDone
                                                ? 'bg-brand-blue border-brand-blue text-white'
                                                : ($isCurrent
                                                    ? 'bg-white border-brand-blue text-brand-blue ring-4 ring-blue-500/15'
                                                    : 'bg-white border-slate-200 text-slate-500');
                                            $labelTone = ($isDone || $isCurrent) ? 'text-slate-700' : 'text-slate-500';
                                            $lineTone  = $number <= $request['progress_step'] ? 'bg-brand-blue' : 'bg-slate-200';
                                        ?>
                                        <li class="flex-1 flex flex-col items-center relative">
                                            <?php if ($number > 1): ?>
                                                <span class="absolute top-4 left-[-50%] w-full h-0.5 <?= $lineTone ?>"></span>
                                            <?php endif; ?>

                                            <span class="relative z-10 w-8 h-8 rounded-full border-2 flex items-center justify-center <?= $circle ?>">
                                                <?php if ($isDone): ?>
                                                    <i class="fa-solid fa-check text-[10px]"></i>
                                                <?php else: ?>
                                                    <i class="fa-solid <?= $stage['icon'] ?> text-[10px]"></i>
                                                <?php endif; ?>
                                            </span>

                                            <span class="mt-2 text-[9px] sm:text-[10px] font-bold text-center leading-tight px-1 <?= $labelTone ?>">
                                                <?= htmlspecialchars($stage['label']) ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>

                                <p class="mt-6 pt-5 border-t border-slate-100 text-[11px] text-slate-500">
                                    <i class="fa-solid fa-circle-info text-[10px] text-slate-300 mr-1"></i>
                                    <?php if ($request['is_delivered']): ?>
                                        This request is complete. Contact your agent if you need anything else moved.
                                    <?php else: ?>
                                        Currently <span class="font-semibold text-slate-700"><?= htmlspecialchars($request['progress_label']) ?></span>.
                                        You'll get an email whenever this changes.
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Route and cargo -->
                    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h2 class="text-sm font-bold text-slate-800">Shipment</h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">Route, schedule and contents</p>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3 sm:gap-6">
                                <div class="flex-1 min-w-0">
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">From</p>
                                    <p class="mt-1 text-sm font-extrabold text-slate-800 truncate">
                                        <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                                    </p>
                                </div>

                                <div class="flex flex-col items-center gap-1 shrink-0 px-1">
                                    <i class="fa-solid fa-arrow-right-long text-slate-300"></i>
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">
                                        <?= htmlspecialchars($request['service']) ?>
                                    </span>
                                </div>

                                <div class="flex-1 min-w-0 text-right">
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">To</p>
                                    <p class="mt-1 text-sm font-extrabold text-slate-800 truncate">
                                        <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                                    </p>
                                </div>
                            </div>

                            <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6 pt-5 border-t border-slate-100">
                                <div>
                                    <dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Service</dt>
                                    <dd class="mt-1 text-[11px] font-semibold text-slate-700">
                                        <?= htmlspecialchars($request['service']) ?>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Pickup</dt>
                                    <dd class="mt-1 text-[11px] font-semibold <?= $request['pickup_passed'] ? 'text-amber-700 dark:text-amber-300' : 'text-slate-700' ?>">
                                        <?= htmlspecialchars($request['pickup_date']) ?>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Requested</dt>
                                    <dd class="mt-1 text-[11px] font-semibold text-slate-700">
                                        <?= htmlspecialchars($request['created_date']) ?>
                                    </dd>
                                </div>
                            </dl>

                            <?php if ($request['cargo'] !== ''): ?>
                                <div class="mt-5 pt-5 border-t border-slate-100">
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Cargo</p>
                                    <p class="mt-1.5 text-[11px] text-slate-600 leading-relaxed">
                                        <?= htmlspecialchars($request['cargo']) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Estimate -->
                    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h2 class="text-sm font-bold text-slate-800">Estimate</h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">Indicative cost for this request</p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['has_estimate']): ?>
                                <div class="flex items-baseline gap-3">
                                    <p class="text-3xl font-extrabold text-slate-800 tabular-nums tracking-tight">
                                        <?= htmlspecialchars($request['amount_display']) ?>
                                    </p>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Estimated</span>
                                </div>
                                <p class="mt-3 text-[10px] text-slate-500 leading-relaxed">
                                    An estimate, not a final invoice. Actual charges depend on the confirmed weight,
                                    dimensions and any customs duties.
                                </p>
                            <?php else: ?>
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-hourglass-half text-slate-500 text-xs"></i>
                                    </span>
                                    <div>
                                        <p class="text-xs font-bold text-slate-700">No estimate yet</p>
                                        <p class="text-[10px] text-slate-500 mt-0.5">
                                            Your agent will send a quote once this request has been reviewed.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

                <!-- ================= RIGHT ================= -->
                <div class="space-y-6 min-w-0">

                    <!-- Handled by -->
                    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h2 class="text-sm font-bold text-slate-800">Handled by</h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">Your point of contact</p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['agent'] !== ''): ?>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center text-xs font-extrabold shrink-0 dark:bg-slate-500/15 dark:text-slate-300 dark:border-slate-500/30">
                                        <?= htmlspecialchars(initials_from($request['agent'])) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate"><?= htmlspecialchars($request['agent']) ?></p>
                                        <p class="text-[10px] text-slate-500">Freight agent</p>
                                    </div>
                                </div>
                                <p class="mt-4 text-[10px] text-slate-500 leading-relaxed">
                                    Assigned to this request. Reply to any email from them and it reaches the same thread.
                                </p>
                            <?php else: ?>
                                <p class="text-xs text-slate-500">
                                    No agent assigned yet. One will be attached as soon as your request is picked up.
                                </p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Request details -->
                    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200">
                            <h2 class="text-sm font-bold text-slate-800">Request details</h2>
                            <p class="text-[10px] text-slate-500 mt-0.5">What we have on file</p>
                        </div>

                        <div class="p-5 space-y-3.5 text-[11px]">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500 shrink-0">Reference</span>
                                <span class="flex items-center gap-2 min-w-0">
                                    <span class="font-mono text-[10px] text-slate-600 truncate"><?= htmlspecialchars($request['code']) ?></span>
                                    <button
                                        type="button"
                                        data-copy="<?= htmlspecialchars($request['code']) ?>"
                                        class="text-slate-500 hover:text-brand-blue transition shrink-0"
                                        title="Copy reference"
                                        aria-label="Copy request reference"
                                    >
                                        <i class="fa-regular fa-copy text-[11px]"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500 shrink-0">Submitted</span>
                                <span class="font-semibold text-slate-700 text-right"><?= htmlspecialchars($request['created_date']) ?></span>
                            </div>

                            <?php if ($request['contact'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-slate-500 shrink-0">Contact</span>
                                    <span class="font-semibold text-slate-700 text-right truncate min-w-0"><?= htmlspecialchars($request['contact']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($request['email'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-slate-500 shrink-0">Email</span>
                                    <span class="font-semibold text-slate-700 text-right truncate min-w-0"><?= htmlspecialchars($request['email']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($request['phone'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-slate-500 shrink-0">Phone</span>
                                    <span class="font-semibold text-slate-700 text-right"><?= htmlspecialchars($request['phone']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60">
                            <p class="text-[10px] text-slate-500 leading-relaxed">
                                <i class="fa-solid fa-pen-to-square text-[9px] text-slate-400 mr-1"></i>
                                Something wrong? Ask your agent to update these details.
                            </p>
                        </div>
                    </section>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <?php include SRC_ROOT . '/components/footer.php'; ?>
</main>

<?php include_once SRC_ROOT . '/includes/footer.php'; ?>
