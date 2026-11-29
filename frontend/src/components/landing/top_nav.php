<?php
/**
 * Landing: sticky top navigation for the public sign-in page.
 *
 * Included by login.php, which has no portal header of its own. Carries the
 * brand lockup, in-page anchors, the shared theme switch and a Sign-in
 * shortcut. The theme button reuses the portal's [data-theme-icon] hook, so
 * theme_toggle.js keeps its icon and aria state in sync.
 */
?>
<header id="top" class="lp-nav sticky top-0 z-40 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 h-14 flex items-center justify-between gap-4">

        <!-- Brand -->
        <a href="#top" class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded-lg overflow-hidden lp-card border flex items-center justify-center shrink-0">
                <img src="/assets/image/new_logo.png" alt="" class="w-full h-full object-contain p-0.5">
            </span>
            <span class="leading-none min-w-0">
                <span class="block text-[11px] font-black tracking-wider lp-heading uppercase truncate">PRIORITY <span class="text-brand-blue">HANDLING</span></span>
                <span class="block text-[8px] lp-accent uppercase tracking-[0.18em] font-bold">Customer Portal</span>
            </span>
        </a>

        <!-- Actions -->
        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            <nav class="hidden sm:flex items-center gap-1 text-[11px] font-semibold">
                <a href="#capabilities" class="lp-navlink px-3 py-1.5 rounded-lg">Capabilities</a>
                <a href="#roadmap" class="lp-navlink px-3 py-1.5 rounded-lg">Roadmap</a>
            </nav>

            <button
                type="button"
                onclick="toggleTheme()"
                class="theme-toggle lp-toggle shrink-0"
                aria-label="Toggle theme"
                title="Toggle theme"
            >
                <i class="fa-solid fa-moon text-[13px]" data-theme-icon></i>
            </button>

            <a href="#signin"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-[11px] font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99]">
                Sign in
                <i class="fa-solid fa-arrow-down text-[9px]"></i>
            </a>
        </div>
    </div>
</header>
