<?php
/**
 * Landing: feature walkthrough for the public sign-in page.
 *
 * Included by login.php. Two alternating rows pair copy with a mock of the real
 * UI, built from the same tokens as the product (no screenshots, nothing that
 * cannot be reproduced from the markup). Amber appears once, on the attention
 * banner mock, because that is the only place the live product uses it.
 *
 * Surfaces and text use the lp-* tokens (assets/css/landing.css) so the whole
 * section flips with the theme.
 */
$mockKpis = [
    ['label' => 'Active',           'value' => '3',        'icon' => 'fa-truck-fast',    'alert' => false],
    ['label' => 'Needs your input', 'value' => '1',        'icon' => 'fa-bell',          'alert' => true],
    ['label' => 'Delivered',        'value' => '12',       'icon' => 'fa-circle-check',  'alert' => false],
    ['label' => 'Next pickup',      'value' => 'Aug 4',    'icon' => 'fa-calendar-day',  'alert' => false],
];

$mockSteps = ['Submitted', 'Quoted', 'Booked', 'In transit', 'Delivered'];
$mockCurrent = 4; // 1-based: "In transit" is the current step.
?>
<section class="border-t lp-hairline lp-page">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-16 sm:py-20 space-y-16 sm:space-y-24">

        <!-- ============ SECTION HEADER ============ -->
        <div class="max-w-2xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] lp-muted">How it works</p>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold lp-heading tracking-tight leading-tight">
                Built around your requests.
            </h2>
        </div>

        <!-- ============ ROW A: overview ============ -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div class="order-2 lg:order-1">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] lp-muted">At a glance</p>
                <h3 class="mt-3 text-xl sm:text-2xl font-extrabold lp-heading tracking-tight leading-tight">
                    Your whole account, exception-first.
                </h3>
                <p class="mt-3 text-sm lp-text leading-relaxed">
                    The dashboard leads with what needs you — a quote waiting on approval, or a
                    pickup date that has passed. The totals and the request list follow behind it.
                </p>
                <ul class="mt-6 space-y-2.5 text-[12px] lp-text">
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        Live KPIs for active, delivered and next pickup
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        An attention banner that only appears when it should
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        Refresh on demand, from one button
                    </li>
                </ul>
            </div>

            <div class="order-1 lg:order-2">
                <div class="rounded-2xl border lp-mock p-4 sm:p-5">
                    <p class="mb-3 text-[9px] font-bold uppercase tracking-[0.16em] lp-faint">
                        <?= date('l, F j') ?>
                    </p>

                    <div class="rounded-xl border lp-attention border-l-[3px] border-l-amber-400 px-4 py-3">
                        <p class="flex items-center gap-2 text-[11px] font-bold lp-attention-text">
                            <i class="fa-solid fa-bell text-[10px]"></i>
                            1 thing needs your attention
                        </p>
                        <p class="mt-1.5 text-[10px] lp-attention-soft leading-relaxed">
                            Quote PH-2041 is waiting on your approval.
                        </p>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <?php foreach ($mockKpis as $kpi): ?>
                            <?php $isAlert = $kpi['alert']; ?>
                            <div class="rounded-xl border p-3.5 <?= $isAlert
                                ? 'lp-attention ring-1 ring-amber-300/30'
                                : 'lp-card' ?>">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-[8.5px] font-bold uppercase tracking-wider <?= $isAlert
                                            ? 'lp-attention-text'
                                            : 'lp-muted' ?>">
                                            <?= htmlspecialchars($kpi['label']) ?>
                                        </p>
                                        <p class="mt-1.5 text-lg font-extrabold lp-heading tabular-nums leading-none">
                                            <?= htmlspecialchars($kpi['value']) ?>
                                        </p>
                                    </div>
                                    <i class="fa-solid <?= htmlspecialchars($kpi['icon']) ?> text-[11px] shrink-0 mt-0.5 <?= $isAlert
                                        ? 'lp-attention-text'
                                        : 'lp-faint' ?>"></i>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ ROW B: request detail ============ -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <div>
                <div class="rounded-2xl border lp-mock p-4 sm:p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[12px] font-bold lp-heading">PH-2041</p>
                            <p class="mt-0.5 text-[10px] lp-muted">Manila → Cebu · Sea freight</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full border lp-chip lp-text text-[9px] font-bold whitespace-nowrap shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-blue"></span>
                            In transit
                        </span>
                    </div>

                    <ol class="mt-6 flex items-start">
                        <?php foreach ($mockSteps as $index => $label): ?>
                            <?php
                                $number    = $index + 1;
                                $isDone    = $number < $mockCurrent;
                                $isCurrent = $number === $mockCurrent;
                                $circle    = $isDone
                                    ? 'lp-step-done'
                                    : ($isCurrent ? 'lp-step-current' : 'lp-step-todo');
                                $lineTone  = $number <= $mockCurrent ? 'bg-brand-blue' : 'lp-line';
                                $labelTone = ($isDone || $isCurrent) ? 'lp-text' : 'lp-muted';
                            ?>
                            <li class="flex-1 flex flex-col items-center relative">
                                <?php if ($number > 1): ?>
                                    <span class="absolute top-3 left-[-50%] w-full h-0.5 <?= $lineTone ?>"></span>
                                <?php endif; ?>

                                <span class="relative z-10 w-6 h-6 rounded-full border-2 flex items-center justify-center <?= $circle ?>">
                                    <?php if ($isDone): ?>
                                        <i class="fa-solid fa-check text-[8px]"></i>
                                    <?php else: ?>
                                        <span class="text-[9px] font-bold tabular-nums"><?= $number ?></span>
                                    <?php endif; ?>
                                </span>

                                <span class="mt-2 text-[8.5px] font-bold text-center leading-tight px-0.5 <?= $labelTone ?>">
                                    <?= htmlspecialchars($label) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>

                    <div class="mt-6 flex items-center justify-between border-t lp-hairline pt-4">
                        <span class="text-[9px] font-bold uppercase tracking-wider lp-muted">Estimate</span>
                        <span class="text-sm font-extrabold lp-heading tabular-nums">&#8369; 48,500</span>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] lp-muted">Request detail</p>
                <h3 class="mt-3 text-xl sm:text-2xl font-extrabold lp-heading tracking-tight leading-tight">
                    Open a request, get the answers.
                </h3>
                <p class="mt-3 text-sm lp-text leading-relaxed">
                    Where it is, when it moves, who is handling it and what it costs — on one page,
                    with a reference you can copy into any email.
                </p>
                <ul class="mt-6 space-y-2.5 text-[12px] lp-text">
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        Five-step progress with the current stage marked
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        Route, service, schedule and cargo contents
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-[10px] lp-accent w-3.5 text-center"></i>
                        The assigned agent and how to reach them
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
