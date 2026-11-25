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
<div id="sidebarOverlay" class="fixed inset-0 bg-slate-950/60 z-30 hidden md:hidden backdrop-blur-sm transition-opacity"></div>

<!-- SIDEBAR NAVIGATION CONTAINER -->
<aside id="sidebar" class="group w-20 hover:w-64 bg-[#08080A] text-slate-300 min-h-screen flex flex-col justify-between p-4 border-r border-slate-800 shrink-0 z-40 transition-all duration-300 ease-in-out -translate-x-full md:translate-x-0 fixed md:relative overflow-x-hidden">
    <div class="space-y-6">

        <!-- Brand Logo & Portal Badge -->
        <div class="flex items-center gap-3 px-1.5 py-2">
            <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center bg-white/5 border border-white/10 shrink-0">
                <img src="/assets/image/new_logo.png" alt="Company Logo" class="w-full h-full object-contain p-1">
            </div>
            <div class="leading-none opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                <div class="text-[12px] font-black tracking-wider text-white uppercase">PRIORITY <span class="text-brand-blue">HANDLING</span></div>
                <span class="text-[9px] text-slate-400 uppercase tracking-widest font-bold"><?= htmlspecialchars($portalLabel) ?></span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="space-y-4 text-xs font-medium">
            <?php foreach ($navSections as $sectionTitle => $items): ?>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider px-2 block mb-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 whitespace-nowrap overflow-hidden">
                        <?= htmlspecialchars($sectionTitle) ?>
                    </span>
                    <ul class="space-y-1">
                        <?php foreach ($items as $key => $item):
                            $isActive = ($activePage === $key);
                            $isDisabled = !empty($item['disabled']);
                            // Active state is a flat plate plus a 2px brand rule,
                            // not a tinted capsule. A rule reads editorial; the
                            // capsule read like every dashboard template.
                            $linkClass = $isActive
                                ? 'bg-white/[0.06] text-white rounded-lg font-semibold'
                                : 'text-slate-400 hover:text-white hover:bg-white/5 rounded-lg';
                            $iconClass = $isActive ? 'text-brand-blue' : 'text-slate-400';
                        ?>
                            <li>
                                <?php if ($isDisabled): ?>
                                    <span class="flex items-center justify-between px-3 py-2 text-slate-500 rounded-lg opacity-50 cursor-not-allowed"
                                          title="<?= htmlspecialchars($item['label']) ?> — coming soon">
                                        <span class="flex items-center gap-3 shrink-0">
                                            <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> text-sm w-5 text-center"></i>
                                            <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                                                <?= htmlspecialchars($item['label']) ?>
                                            </span>
                                        </span>
                                        <span class="text-[9px] font-bold uppercase tracking-wide bg-white/10 text-slate-400 px-1.5 py-0.5 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300">Soon</span>
                                    </span>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES) ?>" class="relative flex items-center justify-between px-3 py-2 <?= $linkClass ?> transition-colors">
                                        <?php if ($isActive): ?>
                                            <span class="absolute left-0 top-1.5 bottom-1.5 w-0.5 rounded-full bg-brand-blue"></span>
                                        <?php endif; ?>
                                        <span class="flex items-center gap-3 shrink-0">
                                            <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> text-sm <?= $iconClass ?> w-5 text-center"></i>
                                            <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                                                <?= htmlspecialchars($item['label']) ?>
                                            </span>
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

    <!-- Sidebar Footer: profile card + logout -->
    <div class="space-y-4 pt-4 border-t border-slate-800/80">
        <div class="flex items-center justify-between p-2 bg-white/5 border border-white/10 rounded-xl">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 bg-white/10 text-slate-300 font-bold rounded-lg flex items-center justify-center text-xs border border-white/10 shrink-0">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <div class="leading-tight min-w-0 flex-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap overflow-hidden">
                    <h4 class="text-xs font-bold text-white truncate"><?= htmlspecialchars($displayName) ?></h4>
                    <span class="text-[10px] text-slate-400 block truncate"><?= htmlspecialchars($sessionEmail ?? '') ?></span>
                </div>
            </div>
            <a href="/logout.php" id="logoutBtn" title="Logout" class="text-slate-400 hover:text-red-400 p-1.5 transition-colors shrink-0 opacity-0 group-hover:opacity-100">
                <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
            </a>
        </div>
    </div>
</aside>
