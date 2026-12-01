<?php
/**
 * Account bar. Expects $firstName, $sessionEmail, $sessionRole and
 * $accountAgent from the dashboard controller.
 *
 * A slim identity bar, not a card with forms: the account manager is the piece
 * a customer actually needs, and it comes from assigned_agent_name on their own
 * requests.
 */
$initials = initials_from($sessionEmail);
?>
<section class="card p-4 sm:p-5">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:gap-6">

        <!-- Identity -->
        <div class="flex min-w-0 flex-1 items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-line bg-inset text-[12px] font-bold text-ink-mid">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <p class="truncate text-[13px] font-semibold text-ink"><?= htmlspecialchars($firstName) ?></p>
                    <span class="shrink-0 rounded border border-line bg-inset px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-ink-muted">
                        <?= htmlspecialchars($sessionRole) ?>
                    </span>
                </div>
                <p class="mt-0.5 truncate text-[12px] text-ink-muted"><?= htmlspecialchars($sessionEmail) ?></p>
            </div>
        </div>

        <div class="hidden h-9 w-px shrink-0 bg-line sm:block"></div>

        <!-- Freight contact -->
        <div class="min-w-0 sm:w-56">
            <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-muted">Your freight contact</p>
            <?php if ($accountAgent !== ''): ?>
                <p class="mt-1 truncate text-[13px] font-semibold text-ink"><?= htmlspecialchars($accountAgent) ?></p>
            <?php else: ?>
                <p class="mt-1 text-[13px] font-medium text-ink-muted">Assigned per request</p>
            <?php endif; ?>
        </div>
    </div>
</section>