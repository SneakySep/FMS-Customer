<?php
$pageTitle = $pageTitle ?? $page_title ?? 'Dashboard';
$displayName = $displayName ?? 'Customer';
$initials = $initials ?? 'CU';
?>
<!-- TOP NAVIGATION HEADER -->
<header class="relative z-20 mb-6 w-full border-b border-line bg-surface px-4 py-3 sm:px-6">
    <div class="flex items-center justify-between gap-4">

        <!-- LEFT: mobile toggle + page title -->
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                onclick="toggleSidebar()"
                class="shrink-0 rounded-lg border border-line bg-inset p-1.5 text-ink-mid transition-colors hover:bg-surface hover:text-ink md:hidden"
                aria-label="Toggle sidebar"
            >
                <i class="fa-solid fa-bars text-sm" aria-hidden="true"></i>
            </button>

            <h2 class="truncate text-[13px] font-semibold text-ink">
                <?= htmlspecialchars($pageTitle) ?>
            </h2>
        </div>

        <!-- RIGHT: theme, clock, avatar -->
        <div class="flex shrink-0 items-center gap-2">

            <button
                type="button"
                onclick="toggleTheme()"
                class="theme-toggle shrink-0"
                title="Toggle dark mode"
                aria-label="Toggle dark mode"
            >
                <i class="fa-solid fa-moon text-[13px]" data-theme-icon aria-hidden="true"></i>
            </button>

            <div class="hidden items-center gap-2.5 rounded-full border border-line bg-inset p-0.5 pl-3 pr-1 py-1 text-[11px] font-medium text-ink-mid sm:flex">
                <span class="flex items-center gap-1.5 font-mono tabular-nums">
                    <i class="fa-regular fa-clock text-[10px] text-ink-faint" aria-hidden="true"></i>
                    <span id="headerClock">--:-- --</span>
                </span>

                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[var(--c-chrome)] text-[10px] font-bold text-white"
                      title="<?= htmlspecialchars($displayName) ?>">
                    <?= htmlspecialchars($initials) ?>
                </span>
            </div>

            <!-- Compact avatar when the clock is hidden on small screens -->
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[var(--c-chrome)] text-[10px] font-bold text-white sm:hidden"
                  title="<?= htmlspecialchars($displayName) ?>">
                <?= htmlspecialchars($initials) ?>
            </span>
        </div>
    </div>
</header>