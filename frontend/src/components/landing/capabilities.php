<?php
/**
 * Landing: capability grid for the public sign-in page.
 *
 * Included by login.php. Every card maps to a screen that already exists in the
 * portal — nothing here is aspirational. The icons stay monochrome blue on
 * purpose: amber is reserved for the attention surface in walkthrough.php, so a
 * row of competing hues never appears above the real content.
 */
$capabilities = [
    [
        'icon'  => 'fa-gauge-high',
        'title' => 'Every request in one view',
        'text'  => 'Active, in-progress and delivered counts, plus your next pickup, assembled the moment you sign in.',
    ],
    [
        'icon'  => 'fa-bell',
        'title' => 'Nothing slips through',
        'text'  => 'The portal flags a quote waiting on you, or a pickup date that has passed — and only when it is true.',
    ],
    [
        'icon'  => 'fa-magnifying-glass',
        'title' => 'Find any request fast',
        'text'  => 'Filter by status, or search a reference, route or cargo description and jump straight to it.',
    ],
    [
        'icon'  => 'fa-route',
        'title' => 'Track every step',
        'text'  => 'A five-step timeline from submitted to delivered, with the route, service and schedule on the same page.',
    ],
    [
        'icon'  => 'fa-file-invoice-dollar',
        'title' => 'Know the cost early',
        'text'  => 'See the estimate and the agent handling your freight, long before the final invoice reaches you.',
    ],
    [
        'icon'  => 'fa-tags',
        'title' => 'Offers for your account',
        'text'  => 'Live promotions appear in your dashboard as they launch, scoped to the account you sign in with.',
    ],
];
?>
<section id="capabilities" class="scroll-mt-16 border-t lp-hairline lp-panel">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-16 sm:py-20">

        <div class="max-w-2xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] lp-muted">The portal</p>
            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold lp-heading tracking-tight leading-tight">
                Everything your account can do.
            </h2>
            <p class="mt-3 text-sm lp-text leading-relaxed">
                No email thread, no phone tag. The portal answers the questions you would
                otherwise have to ask.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($capabilities as $cap): ?>
                <article class="rounded-2xl border lp-card lp-card-interactive p-5 sm:p-6">
                    <span class="w-10 h-10 rounded-xl lp-card border flex items-center justify-center lp-accent">
                        <i class="fa-solid <?= htmlspecialchars($cap['icon']) ?> text-sm"></i>
                    </span>
                    <h3 class="mt-4 text-sm font-bold lp-heading"><?= htmlspecialchars($cap['title']) ?></h3>
                    <p class="mt-2 text-[12px] lp-text leading-relaxed"><?= htmlspecialchars($cap['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
