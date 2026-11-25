<?php
/**
 * Promotions strip. Expects $campaigns from the dashboard controller.
 *
 * The API already filters to published, non-expired rows, so every card here
 * is live by definition. Deliberately a slim strip rather than a hero: this is
 * secondary to the customer's own requests.
 */
?>
<section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

    <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-bold text-slate-800">Promotions</h2>
            <p class="text-[10px] text-slate-500 mt-0.5">Offers for your account</p>
        </div>
        <?php if (!empty($campaigns)): ?>
            <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <?= count($campaigns) ?> live
            </span>
        <?php endif; ?>
    </div>

    <?php if (empty($campaigns)): ?>
        <div class="px-5 py-8 text-center">
            <p class="text-xs font-semibold text-slate-600">No live promotions</p>
            <p class="mt-1 text-[10px] text-slate-500">Offers will show up here when they launch.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-slate-100">
            <?php foreach ($campaigns as $campaign): ?>
                <?php
                    $title       = trim((string) ($campaign['title'] ?? ''));
                    $description = trim((string) ($campaign['description'] ?? ''));
                    $imageUrl    = trim((string) ($campaign['image_url'] ?? ''));
                    $isPermanent = !empty($campaign['is_permanent']);
                    $expiresAt   = $campaign['expires_at'] ?? null;
                ?>
                <article class="group flex flex-col sm:flex-row">
                    <div class="relative w-full sm:w-48 h-36 sm:h-auto min-h-[8rem] shrink-0 overflow-hidden bg-[#121213]">
                        <?php if ($imageUrl !== ''): ?>
                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt=""
                                loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-[1.03] transition duration-500"
                                onerror="this.remove()"
                            >
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
                        <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-black/45 backdrop-blur-sm border border-white/15 text-[8px] font-bold uppercase tracking-wider text-white">
                            <i class="fa-solid fa-tag text-[7px] text-white/80"></i> Promo
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 p-4 sm:p-5 flex flex-col justify-center">
                        <h3 class="text-[12px] font-bold text-slate-800 leading-snug">
                            <?= htmlspecialchars($title !== '' ? $title : 'Untitled promotion') ?>
                        </h3>

                        <?php if ($description !== ''): ?>
                            <p class="mt-1.5 text-[11px] text-slate-500 leading-relaxed line-clamp-2">
                                <?= htmlspecialchars($description) ?>
                            </p>
                        <?php endif; ?>

                        <p class="mt-2.5 inline-flex items-center gap-1.5 text-[10px] text-slate-500">
                            <i class="fa-regular fa-clock text-[9px]"></i>
                            <?php if ($isPermanent || empty($expiresAt)): ?>
                                No end date
                            <?php else: ?>
                                Ends <?= htmlspecialchars(format_date($expiresAt)) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>