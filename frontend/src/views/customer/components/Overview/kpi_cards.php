<?php
/**
 * KPI strip. Expects $kpis from the dashboard controller:
 * ['label','value','note','icon','tone'].
 *
 * Colour policy: the tile stays neutral; only a tile that needs the customer
 * (tone = warning/critical) gets a left rail and a tinted label. Four pastel
 * icon chips would put four competing hues above the fold and none of them
 * would mean anything.
 */
?>
<div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
    <?php foreach ($kpis as $kpi): ?>
        <?php $tone = (string) ($kpi['tone'] ?? 'neutral'); ?>
        <div class="kpi" data-tone="<?= htmlspecialchars($tone) ?>">
            <div class="flex items-start justify-between gap-2">
                <p class="kpi-label text-[11px] font-semibold uppercase leading-tight tracking-[0.08em] text-ink-muted">
                    <?= htmlspecialchars($kpi['label']) ?>
                </p>
                <i class="fa-solid <?= htmlspecialchars($kpi['icon']) ?> mt-0.5 shrink-0 text-[12px] text-ink-faint"
                   aria-hidden="true"></i>
            </div>

            <p class="mt-1.5 text-[28px] font-bold leading-none text-ink tabular-nums">
                <?= htmlspecialchars($kpi['value']) ?>
            </p>

            <p class="mt-1.5 text-[12px] leading-snug text-ink-muted">
                <?= htmlspecialchars($kpi['note']) ?>
            </p>
        </div>
    <?php endforeach; ?>
</div>