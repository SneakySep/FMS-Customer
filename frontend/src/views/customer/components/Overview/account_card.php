<?php
/**
 * Account bar. Expects $firstName, $sessionEmail, $sessionRole, $accountAgent,
 * $tokenExpiresAt from the dashboard controller.
 *
 * A slim identity bar, not a card with forms: the account manager is the piece
 * a customer actually needs, and it comes from assigned_agent_name on their own
 * requests.
 */
$initials = initials_from($sessionEmail);
?>
<section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-4 sm:p-5">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">

        <!-- Identity -->
        <div class="flex items-center gap-3 min-w-0 flex-1">
            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center text-xs font-extrabold shrink-0 dark:bg-slate-500/15 dark:text-slate-300 dark:border-slate-500/30">
                <?= htmlspecialchars($initials) ?>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <p class="text-xs font-bold text-slate-800 truncate"><?= htmlspecialchars($firstName) ?></p>
                    <span class="text-[8px] font-bold uppercase tracking-wider text-slate-500 bg-slate-100 border border-slate-200 rounded px-1.5 py-0.5 shrink-0">
                        <?= htmlspecialchars($sessionRole) ?>
                    </span>
                </div>
                <p class="text-[10px] text-slate-500 truncate mt-0.5"><?= htmlspecialchars($sessionEmail) ?></p>
            </div>
        </div>

        <div class="hidden sm:block w-px h-9 bg-slate-100 shrink-0"></div>

        <!-- Freight contact -->
        <div class="min-w-0 sm:w-56">
            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Your freight contact</p>
            <?php if ($accountAgent !== ''): ?>
                <p class="mt-1 text-xs font-bold text-slate-800 truncate"><?= htmlspecialchars($accountAgent) ?></p>
            <?php else: ?>
                <p class="mt-1 text-xs font-semibold text-slate-500">Assigned per request</p>
            <?php endif; ?>
        </div>

        <?php if (DEV_LOGIN_ENABLED): ?>
            <div class="hidden sm:block w-px h-9 bg-slate-100 shrink-0"></div>

            <div class="min-w-0 sm:w-44">
                <p class="text-[9px] font-bold uppercase tracking-wider text-amber-600">Preview session</p>
                <p class="mt-1 text-[11px] font-semibold text-slate-600">
                    <?= $tokenExpiresAt
                        ? 'Token expires ' . htmlspecialchars(format_date(date('c', (int) $tokenExpiresAt), 'M j'))
                        : 'Dev token' ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>