<?php
$pageTitle = $pageTitle ?? $page_title ?? 'Dashboard';
$displayName = $displayName ?? 'Customer';
$initials = $initials ?? 'CU';
?>
<!-- TOP NAVIGATION HEADER -->
<header class="w-full bg-white border-b border-slate-200/80 px-6 py-3 mb-6 shadow-md shadow-slate-200/60 relative z-20 dark:bg-slate-900 dark:border-slate-700">
    <div class="flex items-center justify-between gap-4">

        <!-- LEFT: mobile toggle + page title -->
        <div class="flex items-center gap-4">
            <button
                type="button"
                onclick="toggleSidebar()"
                class="md:hidden text-slate-600 hover:text-slate-900 p-1.5 rounded-lg bg-slate-100 border border-slate-200 transition shrink-0 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700"
                aria-label="Toggle sidebar"
            >
                <i class="fa-solid fa-bars text-sm"></i>
            </button>

            <span class="text-sm font-bold text-slate-800 whitespace-nowrap dark:text-white">
                <?= htmlspecialchars($pageTitle) ?>
            </span>
        </div>

        <!-- RIGHT: search, theme, clock, avatar -->
        <div class="flex items-center gap-3 shrink-0">
            <form action="/src/views/customer/components/Overview/dashboard.php" method="get"
                  class="relative flex items-center" role="search">
                <input
                    type="text"
                    name="search"
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    placeholder="Search requests..."
                    aria-label="Search requests"
                    class="w-10 focus:w-48 sm:focus:w-64 transition-all duration-300 ease-in-out bg-slate-50 hover:bg-slate-100 focus:bg-white text-xs text-slate-800 placeholder-slate-400 pl-8 pr-3 py-1.5 rounded-full border border-slate-200 focus:outline-none focus:border-brand-blue focus:ring-2 focus:ring-blue-500/20 cursor-pointer focus:cursor-text dark:bg-slate-800 dark:text-white dark:border-slate-700"
                />
                <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3 pointer-events-none"></i>
            </form>

            <button
                type="button"
                onclick="toggleTheme()"
                class="theme-toggle shrink-0"
                title="Toggle dark mode"
                aria-label="Toggle dark mode"
            >
                <i class="fa-solid fa-moon text-[13px]" data-theme-icon></i>
            </button>

            <div class="flex items-center bg-slate-100 border border-slate-200/80 rounded-full p-0.5 sm:pl-3 sm:pr-1 sm:py-1 gap-2.5 text-xs font-semibold text-slate-700 shadow-xs dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                <div class="hidden sm:flex items-center gap-1.5 text-[11px] font-mono text-slate-600 dark:text-slate-400">
                    <i class="fa-regular fa-clock text-[10px] text-slate-400"></i>
                    <span id="headerClock">--:-- --</span>
                </div>

                <div class="w-6 h-6 rounded-full bg-slate-800 text-white text-[10px] font-bold flex items-center justify-center shrink-0 shadow-xs">
                    <?= htmlspecialchars($initials) ?>
                </div>
            </div>
        </div>
    </div>
</header>
