<?php
/**
 * KPI strip. Expects $kpis from the dashboard controller:
 * ['label','value','note','icon','alert'] — value is pre-formatted so
 * "Next pickup" can show a date instead of a number.
 *
 * Colour policy: the icons are monochrome by design. Four pastel icon chips
 * would put four competing hues above the fold and none of them would mean
 * anything. The amber ring on the attention card is the only colour signal
 * here, which is what makes it work.
 */
?>
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
    <?php foreach ($kpis as $kpi): ?>
        <?php $isAlert = !empty($kpi['alert']); ?>
        <div class="bg-white border rounded-2xl shadow-sm p-4 sm:p-5 hover:shadow-md transition-shadow <?= $isAlert
            ? 'border-amber-300 ring-1 ring-amber-300/40'
            : 'border-slate-200' ?>">
            <div class="flex items-start justify-between gap-2 sm:gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider leading-tight <?= $isAlert
                        ? 'text-amber-600'
                        : 'text-slate-500' ?>">
                        <?= htmlspecialchars($kpi['label']) ?>
                    </p>
                    <p class="mt-2 text-xl sm:text-2xl font-extrabold text-slate-800 tabular-nums leading-none">
                        <?= htmlspecialchars($kpi['value']) ?>
                    </p>
                    <p class="mt-2 text-[10px] leading-snug <?= $isAlert
                        ? 'text-amber-600/90'
                        : 'text-slate-500' ?>">
                        <?= htmlspecialchars($kpi['note']) ?>
                    </p>
                </div>

                <i class="fa-solid <?= htmlspecialchars($kpi['icon']) ?> text-[13px] sm:text-sm shrink-0 mt-0.5 <?= $isAlert
                    ? 'text-amber-500'
                    : 'text-slate-300' ?>"></i>
            </div>
        </div>
    <?php endforeach; ?>
</div>