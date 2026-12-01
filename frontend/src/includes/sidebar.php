<?php
require_once __DIR__ . '/../services/SidebarService.php';

use App\Services\SidebarService;

$sidebarService = new SidebarService();
$sidebar = $sidebarService->getSidebarData();

$displayName = $sidebar['displayName'];
$initials    = $sidebar['initials'];
$activePage  = $sidebar['activePage'];
$portalLabel = $sidebar['portalLabel'];
$navSections = $sidebar['navSections'];
?>
<!-- MOBILE OVERLAY BACKDROP -->
<div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-sm transition-opacity md:hidden"></div>

<!-- SIDEBAR NAVIGATION CONTAINER -->
<!-- Width is owned by portal.css: 16rem by default, an icon rail between
     768-1023px that expands on hover, and a permanent 16rem column >=1024px.
     Labels therefore never depend on discovering a hover. -->
<aside id="sidebar" class="fixed z-40 flex min-h-screen shrink-0 -translate-x-full flex-col justify-between overflow-x-hidden border-r border-[var(--c-chrome-line)] bg-[var(--c-chrome)] p-4 text-[var(--c-chrome-text)] transition-all duration-300 ease-in-out md:relative md:translate-x-0">
    <div class="space-y-6">

        <!-- Brand Logo & Portal Badge -->
        <div class="flex items-center gap-3 px-1.5 py-2">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-white/10 bg-white/5">
                <img src="/assets/image/new_logo.png" alt="Priority Handling" class="h-full w-full object-contain p-1">
            </div>
            <div class="sidebar-label min-w-0 leading-none">
                <div class="whitespace-nowrap text-[12px] font-black uppercase tracking-wider text-white">PRIORITY <span class="text-[var(--c-chrome-accent)]">HANDLING</span></div>
                <span class="mt-1 block whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.12em] text-[var(--c-chrome-muted)]"><?= htmlspecialchars($portalLabel) ?></span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="space-y-4 text-[13px] font-medium">
            <?php foreach ($navSections as $sectionTitle => $items): ?>
                <div>
                    <span class="sidebar-label mb-2 block whitespace-nowrap px-2 text-[11px] font-semibold uppercase tracking-[0.08em] text-[var(--c-chrome-muted)]">
                        <?= htmlspecialchars($sectionTitle) ?>
                    </span>
                    <ul class="space-y-1">
                        <?php foreach ($items as $key => $item):
                            $isActive = ($activePage === $key);
                            $isDisabled = !empty($item['disabled']);
                            // Active state is a flat plate plus a brand rule, not
                            // a tinted capsule. A rule reads editorial; the
                            // capsule read like every dashboard template.
                            $linkClass = $isActive
                                ? 'bg-white/[0.06] text-white rounded-lg font-semibold'
                                : 'text-[var(--c-chrome-muted)] hover:text-white hover:bg-white/5 rounded-lg';
                            $iconClass = $isActive ? 'text-[var(--c-chrome-accent)]' : 'text-[var(--c-chrome-muted)]';
                        ?>
                            <li>
                                <?php if ($isDisabled): ?>
                                    <span class="flex cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-[var(--c-chrome-muted)] opacity-60"
                                          title="<?= htmlspecialchars($item['label']) ?> — coming soon">
                                        <span class="flex shrink-0 items-center gap-3">
                                            <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> w-5 text-center text-sm" aria-hidden="true"></i>
                                            <span class="sidebar-label whitespace-nowrap"><?= htmlspecialchars($item['label']) ?></span>
                                        </span>
                                        <span class="sidebar-label whitespace-nowrap rounded bg-white/[0.06] px-1.5 py-0.5 text-[10px] font-medium text-[var(--c-chrome-muted)] opacity-70">Soon</span>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES) ?>"
                                       class="relative flex items-center justify-between px-3 py-2 transition-colors <?= $linkClass ?>"
                                       <?= $isActive ? 'aria-current="page"' : '' ?>>
                                        <?php if ($isActive): ?>
                                            <span class="absolute bottom-1.5 left-0 top-1.5 w-0.5 rounded-full bg-[var(--c-action)]" aria-hidden="true"></span>
                                        <?php endif; ?>
                                        <span class="flex shrink-0 items-center gap-3">
                                            <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> w-5 text-center text-sm <?= $iconClass ?>" aria-hidden="true"></i>
                                            <span class="sidebar-label whitespace-nowrap"><?= htmlspecialchars($item['label']) ?></span>
                                        </span>
                                    </a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </nav>
    </div>

    <!-- Sidebar Footer: profile plate + logout -->
    <div class="space-y-4 border-t border-[var(--c-chrome-line)] pt-4">
        <div class="flex items-center justify-between gap-2 rounded-xl border border-white/10 bg-white/5 p-2">
            <div class="flex min-w-0 items-center gap-2.5">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/10 text-[12px] font-bold text-[var(--c-chrome-text)]">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <div class="sidebar-label min-w-0 leading-tight">
                    <p class="truncate text-[12px] font-semibold text-white"><?= htmlspecialchars($displayName) ?></p>
                    <span class="block truncate text-[11px] text-[var(--c-chrome-muted)]"><?= htmlspecialchars($sessionEmail ?? '') ?></span>
                </div>
            </div>
            <a href="/logout.php" id="logoutBtn" title="Log out"
               class="sidebar-label shrink-0 p-1.5 text-[var(--c-chrome-muted)] transition-colors hover:text-red-400">
                <i class="fa-solid fa-arrow-right-from-bracket text-sm" aria-hidden="true"></i>
                <span class="sr-only">Log out</span>
            </a>
        </div>
    </div>
</aside>