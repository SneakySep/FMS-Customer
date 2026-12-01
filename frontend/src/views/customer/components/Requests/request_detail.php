<?php
/**
 * Request detail.
 *
 * Markup only — src/controllers/customer/request_detail_controller.php owns the
 * guard, the fetch and every variable used below.
 *
 * This is where a customer's real questions are answered: where it is, when it
 * moves, who is handling it, and what it costs. Money sits in the right column
 * so it is visible above the fold next to the agent, not buried under the
 * progress and route cards.
 */

require_once dirname(__DIR__, 4) . '/bootstrap.php';
require_once SRC_ROOT . '/controllers/customer/request_detail_controller.php';

$page_title = $request ? 'Request ' . $request['code'] : 'Request details';
$pageTitle  = 'Request details';

include_once SRC_ROOT . '/includes/header.php';
include_once SRC_ROOT . '/includes/sidebar.php';
?>
<main class="h-screen flex-1 overflow-y-auto custom-scrollbar">

    <?php include SRC_ROOT . '/components/top_header.php'; ?>

    <div class="px-4 pb-8 sm:px-6">

        <a href="/src/views/customer/components/Overview/dashboard.php"
           class="mb-5 inline-flex items-center gap-1.5 text-[12px] font-medium text-ink-muted transition-colors hover:text-action-text">
            <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Back to dashboard
        </a>

        <?php if ($notFound): ?>

            <div class="mx-auto max-w-md py-16 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl border border-line bg-surface shadow-[var(--shadow-card)]">
                    <i class="fa-regular fa-circle-question text-lg text-ink-faint" aria-hidden="true"></i>
                </div>
                <h1 class="text-[18px] font-bold text-ink">Request not found</h1>
                <p class="mt-2 text-[13px] leading-relaxed text-ink-muted">
                    This request doesn't exist, or it isn't available to your account.
                </p>
                <a href="/src/views/customer/components/Overview/dashboard.php"
                   class="mt-6 inline-flex items-center gap-2 rounded-lg bg-action px-4 py-2 text-[12px] font-semibold text-white transition-colors hover:bg-action-hover">
                    <i class="fa-solid fa-gauge-high text-[10px]" aria-hidden="true"></i> Back to dashboard
                </a>
            </div>

        <?php elseif ($apiError): ?>

            <div class="flex items-start gap-3 rounded-xl border border-crit-bd bg-crit-bg px-4 py-3.5">
                <i class="fa-solid fa-plug-circle-xmark mt-0.5 shrink-0 text-crit-fg" aria-hidden="true"></i>
                <div class="min-w-0 text-[12px]">
                    <p class="font-semibold text-crit-fg">This request couldn't load</p>
                    <p class="mt-1 break-words text-crit-fg"><?= htmlspecialchars($apiError) ?></p>
                </div>
            </div>

        <?php else: ?>

            <!-- ================= HEADER ================= -->
            <div class="mb-6 min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-[22px] font-bold tracking-tight text-ink tabular-nums">
                        <?= htmlspecialchars($request['code']) ?>
                    </h1>

                    <button
                        type="button"
                        data-copy="<?= htmlspecialchars($request['code']) ?>"
                        class="rounded p-1 text-ink-faint transition-colors hover:text-action-text"
                        title="Copy reference"
                        aria-label="Copy request reference"
                    >
                        <i class="fa-regular fa-copy text-[12px]" aria-hidden="true"></i>
                    </button>

                    <span class="badge" data-tone="<?= htmlspecialchars($request['status_tone']) ?>">
                        <i class="fa-solid <?= htmlspecialchars($request['status_icon']) ?> text-[10px]" aria-hidden="true"></i>
                        <?= htmlspecialchars($request['status_label']) ?>
                    </span>

                    <?php if ($request['pickup_passed']): ?>
                        <span class="badge" data-tone="critical">
                            <i class="fa-solid fa-triangle-exclamation text-[10px]" aria-hidden="true"></i>
                            Pickup overdue
                        </span>
                    <?php endif; ?>
                </div>

                <p class="mt-1.5 flex flex-wrap items-center gap-x-2 text-[13px] text-ink-muted">
                    <span>Requested <time datetime="<?= htmlspecialchars((string) $request['created_raw']) ?>"><?= htmlspecialchars($request['created_date']) ?></time></span>
                    <?php if ($request['company'] !== ''): ?>
                        <span aria-hidden="true">·</span>
                        <span><?= htmlspecialchars($request['company']) ?></span>
                    <?php endif; ?>
                    <span aria-hidden="true">·</span>
                    <span class="text-ink-mid">
                        <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                        <i class="fa-solid fa-arrow-right mx-1 text-[8px] text-ink-faint" aria-hidden="true"></i>
                        <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                    </span>
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

                <!-- ================= LEFT ================= -->
                <div class="min-w-0 space-y-6 xl:col-span-2">

                    <!-- Progress -->
                    <section class="card overflow-hidden">
                        <div class="border-b border-line-subtle px-5 py-4">
                            <h2 class="text-[15px] font-semibold text-ink">Progress</h2>
                            <p class="mt-0.5 text-[12px] text-ink-muted">Where this request is in the process</p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['terminal']): ?>
                                <div class="flex items-center gap-3 rounded-xl border border-line bg-inset p-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-line bg-surface">
                                        <i class="fa-solid fa-ban text-[12px] text-ink-muted" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <p class="text-[13px] font-semibold text-ink">
                                            <?= htmlspecialchars($request['status_label']) ?>
                                        </p>
                                        <p class="mt-0.5 text-[12px] text-ink-muted">
                                            This request is no longer active. Contact your agent if you need it reopened.
                                        </p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <ol class="flex items-start">
                                    <?php foreach ($journey as $number => $stage): ?>
                                        <?php
                                            // A delivered request is done at every step, including the last one.
                                            // Previously the final node rendered as "current",
                                            // which read as 80% complete.
                                            $isDone    = $request['is_delivered'] || $number < $request['progress_step'];
                                            $isCurrent = !$request['is_delivered'] && $number === $request['progress_step'];
                                            $circle    = $isDone
                                                ? 'bg-action border-action text-white'
                                                : ($isCurrent
                                                    ? 'bg-surface border-action text-action-text ring-4 ring-[hsl(var(--c-action-hsl)/.15)]'
                                                    : 'bg-surface border-line text-ink-faint');
                                            $labelTone = ($isDone || $isCurrent) ? 'text-ink-mid' : 'text-ink-faint';
                                            $lineTone  = $number <= $request['progress_step'] ? 'bg-action' : 'bg-line';
                                        ?>
                                        <li class="relative flex flex-1 flex-col items-center">
                                            <?php if ($number > 1): ?>
                                                <span class="absolute left-[-50%] top-4 h-0.5 w-full <?= $lineTone ?>" aria-hidden="true"></span>
                                            <?php endif; ?>

                                            <span class="relative z-10 flex h-8 w-8 items-center justify-center rounded-full border-2 <?= $circle ?>">
                                                <?php if ($isDone): ?>
                                                    <i class="fa-solid fa-check text-[10px]" aria-hidden="true"></i>
                                                <?php else: ?>
                                                    <i class="fa-solid <?= $stage['icon'] ?> text-[10px]" aria-hidden="true"></i>
                                                <?php endif; ?>
                                            </span>

                                            <span class="mt-2 px-1 text-center text-[11px] font-semibold leading-tight <?= $labelTone ?>">
                                                <?= htmlspecialchars($stage['label']) ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>

                                <p class="mt-6 border-t border-line-subtle pt-4 text-[12px] text-ink-muted">
                                    <i class="fa-solid fa-circle-info mr-1 text-[10px] text-ink-faint" aria-hidden="true"></i>
                                    <?php if ($request['is_delivered']): ?>
                                        This request is complete. Contact your agent if you need anything else moved.
                                    <?php else: ?>
                                        Currently <span class="font-semibold text-ink-mid"><?= htmlspecialchars($request['progress_label']) ?></span>.
                                        You'll get an email whenever this changes.
                                    <?php endif; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Route and cargo -->
                    <section class="card overflow-hidden">
                        <div class="border-b border-line-subtle px-5 py-4">
                            <h2 class="text-[15px] font-semibold text-ink">Shipment</h2>
                            <p class="mt-0.5 text-[12px] text-ink-muted">Route, schedule and contents</p>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3 sm:gap-6">
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">From</p>
                                    <p class="mt-1 truncate text-[15px] font-bold text-ink">
                                        <?= htmlspecialchars($request['origin'] !== '' ? $request['origin'] : '—') ?>
                                    </p>
                                </div>

                                <div class="flex shrink-0 flex-col items-center gap-1 px-1">
                                    <i class="fa-solid fa-arrow-right-long text-ink-faint" aria-hidden="true"></i>
                                    <span class="whitespace-nowrap text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">
                                        <?= htmlspecialchars($request['service']) ?>
                                    </span>
                                </div>

                                <div class="min-w-0 flex-1 text-right">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">To</p>
                                    <p class="mt-1 truncate text-[15px] font-bold text-ink">
                                        <?= htmlspecialchars($request['destination'] !== '' ? $request['destination'] : '—') ?>
                                    </p>
                                </div>
                            </div>

                            <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-line-subtle pt-4 sm:grid-cols-3">
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Service</dt>
                                    <dd class="mt-1 text-[13px] font-semibold text-ink-mid"><?= htmlspecialchars($request['service']) ?></dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Pickup</dt>
                                    <dd class="mt-1 text-[13px] font-semibold tabular-nums <?= $request['pickup_passed'] ? 'text-crit-fg' : 'text-ink-mid' ?>">
                                        <?= htmlspecialchars($request['pickup_date']) ?>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Requested</dt>
                                    <dd class="mt-1 text-[13px] font-semibold text-ink-mid"><?= htmlspecialchars($request['created_date']) ?></dd>
                                </div>
                            </dl>

                            <?php if ($request['cargo'] !== ''): ?>
                                <div class="mt-5 border-t border-line-subtle pt-4">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Cargo</p>
                                    <p class="mt-1.5 text-[13px] leading-relaxed text-ink-mid">
                                        <?= htmlspecialchars($request['cargo']) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>

                <!-- ================= RIGHT ================= -->
                <div class="min-w-0 space-y-6">

                    <!-- Estimate -->
                    <section class="card overflow-hidden">
                        <div class="border-b border-line-subtle px-5 py-4">
                            <h2 class="text-[15px] font-semibold text-ink">Estimate</h2>
                            <p class="mt-0.5 text-[12px] text-ink-muted">Indicative cost for this request</p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['has_estimate']): ?>
                                <div class="flex items-baseline gap-2.5">
                                    <p class="text-[26px] font-bold leading-none tracking-tight text-ink tabular-nums">
                                        <?= htmlspecialchars($request['amount_display']) ?>
                                    </p>
                                    <span class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Estimated</span>
                                </div>
                                <p class="mt-3 text-[12px] leading-relaxed text-ink-muted">
                                    An estimate, not a final invoice. Actual charges depend on the confirmed weight,
                                    dimensions and any customs duties.
                                </p>
                            <?php else: ?>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-line bg-inset">
                                        <i class="fa-solid fa-hourglass-half text-[12px] text-ink-muted" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <p class="text-[13px] font-semibold text-ink">No estimate yet</p>
                                        <p class="mt-0.5 text-[12px] text-ink-muted">
                                            Your agent will send a quote once this request has been reviewed.
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Handled by -->
                    <section class="card overflow-hidden">
                        <div class="border-b border-line-subtle px-5 py-4">
                            <h2 class="text-[15px] font-semibold text-ink">Handled by</h2>
                            <p class="mt-0.5 text-[12px] text-ink-muted">Your point of contact</p>
                        </div>

                        <div class="p-5">
                            <?php if ($request['agent'] !== ''): ?>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-line bg-inset text-[12px] font-bold text-ink-mid">
                                        <?= htmlspecialchars(initials_from($request['agent'])) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-[13px] font-semibold text-ink"><?= htmlspecialchars($request['agent']) ?></p>
                                        <p class="text-[12px] text-ink-muted">Freight agent</p>
                                    </div>
                                </div>
                                <p class="mt-4 text-[12px] leading-relaxed text-ink-muted">
                                    Assigned to this request. Reply to any email from them and it reaches the same thread.
                                </p>
                            <?php else: ?>
                                <p class="text-[13px] text-ink-muted">
                                    No agent assigned yet. One will be attached as soon as your request is picked up.
                                </p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- Request details -->
                    <section class="card overflow-hidden">
                        <div class="border-b border-line-subtle px-5 py-4">
                            <h2 class="text-[15px] font-semibold text-ink">Request details</h2>
                            <p class="mt-0.5 text-[12px] text-ink-muted">What we have on file</p>
                        </div>

                        <div class="space-y-3 px-5 py-4 text-[12px]">
                            <div class="flex items-center justify-between gap-3">
                                <span class="shrink-0 text-ink-muted">Submitted</span>
                                <span class="text-right font-semibold text-ink-mid"><?= htmlspecialchars($request['created_date']) ?></span>
                            </div>

                            <?php if ($request['contact'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-ink-muted">Contact</span>
                                    <span class="min-w-0 truncate text-right font-semibold text-ink-mid"><?= htmlspecialchars($request['contact']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($request['email'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-ink-muted">Email</span>
                                    <span class="min-w-0 truncate text-right font-semibold text-ink-mid"><?= htmlspecialchars($request['email']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($request['phone'] !== ''): ?>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-ink-muted">Phone</span>
                                    <span class="text-right font-semibold text-ink-mid tabular-nums"><?= htmlspecialchars($request['phone']) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="border-t border-line-subtle bg-inset px-5 py-3">
                            <p class="text-[11px] leading-relaxed text-ink-muted">
                                <i class="fa-solid fa-pen-to-square mr-1 text-[10px] text-ink-faint" aria-hidden="true"></i>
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