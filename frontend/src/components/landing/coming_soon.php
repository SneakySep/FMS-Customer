<?php
/**
 * Landing: "coming soon" strip for the public sign-in page.
 *
 * Included by login.php. These mirror the sidebar's disabled entries
 * (src/services/SidebarService.php) so the landing page and the product tell the
 * same story: what works now, and what is still on the way. "Soon" is a neutral
 * chip, never amber — amber means state, not category.
 */
$soon = [
    ['icon' => 'fa-truck-fast',           'label' => 'My Shipments'],
    ['icon' => 'fa-box-archive',          'label' => 'Book a Shipment'],
    ['icon' => 'fa-file-invoice-dollar',  'label' => 'Rates & Quotes'],
    ['icon' => 'fa-folder-open',          'label' => 'Documents'],
    ['icon' => 'fa-user',                 'label' => 'Profile'],
    ['icon' => 'fa-headset',              'label' => 'Support'],
];
?>
<section id="roadmap" class="scroll-mt-16 border-t lp-hairline lp-panel">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-14 sm:py-16">

        <div class="max-w-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] lp-muted">On the roadmap</p>
            <h2 class="mt-3 text-xl sm:text-2xl font-extrabold lp-heading tracking-tight leading-tight">
                More is on the way.
            </h2>
            <p class="mt-3 text-[12px] lp-text leading-relaxed">
                These sit in the sidebar today marked <span class="lp-heading font-semibold">Soon</span>.
                They switch on as the matching backend endpoints land — no placeholder links, ever.
            </p>
        </div>

        <ul class="mt-8 flex flex-wrap gap-2.5">
            <?php foreach ($soon as $item): ?>
                <li class="inline-flex items-center gap-2.5 pl-3.5 pr-3 py-2 rounded-xl border lp-card">
                    <i class="fa-solid <?= htmlspecialchars($item['icon']) ?> text-[11px] lp-faint"></i>
                    <span class="text-[11px] font-semibold lp-text"><?= htmlspecialchars($item['label']) ?></span>
                    <span class="text-[8px] font-bold uppercase tracking-wider lp-muted border lp-hairline rounded px-1.5 py-0.5">
                        Soon
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
