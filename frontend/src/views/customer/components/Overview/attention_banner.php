<?php
/**
 * Attention banner. Expects $attention from the dashboard controller.
 *
 * Renders nothing when every request is on track — this is an exception
 * surface, not decoration. Every item is derived from real request data:
 * either a quote waiting on the customer, or a pickup date that has passed
 * while the request is still open.
 */

if (empty($attention)) {
    return;
}

$attentionCount = count($attention);
?>
<section class="mb-6 rounded-2xl border border-amber-200 border-l-[3px] border-l-amber-400 bg-amber-50 overflow-hidden dark:bg-amber-500/10 dark:border-amber-500/30 dark:border-l-amber-400">
    <div class="p-4 sm:p-5">
        <p class="flex items-center gap-2 text-xs font-bold text-amber-900 dark:text-amber-200">
            <i class="fa-solid fa-bell text-amber-600 dark:text-amber-300"></i>
            <?= $attentionCount === 1
                ? '1 thing needs your attention'
                : $attentionCount . ' things need your attention' ?>
        </p>

        <ul class="mt-3 space-y-3">
            <?php foreach ($attention as $item): ?>
                <li class="flex items-start gap-2.5">
                    <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> text-[10px] text-amber-600 dark:text-amber-300 mt-1 w-3.5 text-center shrink-0"></i>

                    <div class="min-w-0 flex-1">
                        <p class="text-[11px] font-semibold text-amber-900 dark:text-amber-200">
                            <?= htmlspecialchars($item['title']) ?>
                        </p>
                        <p class="text-[10px] text-amber-700 leading-relaxed mt-0.5">
                            <?= htmlspecialchars($item['text']) ?>
                        </p>
                    </div>

                    <a href="<?= htmlspecialchars($item['url']) ?>"
                       class="shrink-0 inline-flex items-center gap-1 text-[10px] font-bold text-amber-800 hover:text-amber-950 dark:text-amber-200 dark:hover:text-white transition mt-1">
                        View <i class="fa-solid fa-arrow-right text-[9px]"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>