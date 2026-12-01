<?php
/**
 * Action queue. Expects $attention from the dashboard controller:
 * ['tone','icon','title','meta','cta','url'].
 *
 * Renders nothing when every request is on track — this is an exception
 * surface, not decoration. Every item is derived from real request data:
 * either a quote waiting on the customer, or a pickup date that has passed
 * while the request is still open.
 *
 * Critical first: a missed pickup is a cost event, a quote review is not.
 */

if (empty($attention)) {
    return;
}

$critical = array_values(array_filter($attention, static fn($item) => ($item['tone'] ?? '') === 'critical'));
$waiting  = array_values(array_filter($attention, static fn($item) => ($item['tone'] ?? '') !== 'critical'));
$counts   = [];

if ($critical !== []) {
    $counts[] = count($critical) . ' overdue';
}

if ($waiting !== []) {
    $counts[] = count($waiting) . ' waiting on you';
}
?>
<section id="attention" class="card mb-6 overflow-hidden" aria-labelledby="attention-heading">
    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line-subtle px-4 py-3">
        <h2 id="attention-heading" class="text-[13px] font-semibold text-ink">
            <?= htmlspecialchars(implode(' · ', $counts)) ?>
        </h2>

        <?php if ($critical !== []): ?>
            <span class="badge" data-tone="critical">
                <i class="fa-solid fa-triangle-exclamation text-[10px]" aria-hidden="true"></i>
                Action needed
            </span>
        <?php else: ?>
            <span class="badge" data-tone="warning">
                <i class="fa-regular fa-clock text-[10px]" aria-hidden="true"></i>
                Waiting on you
            </span>
        <?php endif; ?>
    </header>

    <ul class="divide-y divide-line-subtle">
        <?php foreach ($attention as $item): ?>
            <?php $tone = ($item['tone'] ?? '') === 'critical' ? 'critical' : 'warning'; ?>
            <li class="queue-item flex flex-col gap-3 px-4 py-3 sm:flex-row sm:items-center" data-tone="<?= $tone ?>">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg
                             <?= $tone === 'critical' ? 'bg-crit-bg text-crit-fg' : 'bg-warn-bg text-warn-fg' ?>">
                    <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> text-[12px]" aria-hidden="true"></i>
                </span>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold text-ink">
                        <?= htmlspecialchars($item['title']) ?>
                    </p>
                    <p class="mt-0.5 text-[12px] text-ink-muted">
                        <?= htmlspecialchars($item['meta']) ?>
                    </p>
                </div>

                <a href="<?= htmlspecialchars($item['url']) ?>"
                   class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-action px-3 py-1.5
                          text-[12px] font-semibold text-white transition-colors hover:bg-action-hover">
                    <?= htmlspecialchars($item['cta']) ?>
                    <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>