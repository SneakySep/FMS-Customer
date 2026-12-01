<?php
/**
 * Promotions strip. Expects $campaigns from the dashboard controller.
 *
 * The API already filters to published, non-expired rows, so every card here
 * is live by definition. Deliberately a slim strip rather than a hero: this is
 * secondary to the customer's own requests.
 */
?>
<section class="card overflow-hidden">

    <div class="flex items-center justify-between gap-3 border-b border-line-subtle px-5 py-3.5">
        <div>
            <h2 class="text-[15px] font-semibold text-ink">Promotions</h2>
            <p class="mt-0.5 text-[12px] text-ink-muted">Offers for your account</p>
        </div>
        <?php if (!empty($campaigns)): ?>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-[0.06em] text-ok-fg">
                <span class="h-1.5 w-1.5 rounded-full bg-ok-dot" aria-hidden="true"></span>
                <?= count($campaigns) ?> live
            </span>
        <?php endif; ?>
    </div>

    <?php if (empty($campaigns)): ?>
        <div class="px-5 py-8 text-center">
            <p class="text-[13px] font-semibold text-ink">No live promotions</p>
            <p class="mt-1 text-[12px] text-ink-muted">Offers will show up here when they launch.</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-line-subtle">
            <?php foreach ($campaigns as $campaign): ?>
                <?php
                    $title       = trim((string) ($campaign['title'] ?? ''));
                    $description = trim((string) ($campaign['description'] ?? ''));
                    $imageUrl    = trim((string) ($campaign['image_url'] ?? ''));
                    $isPermanent = !empty($campaign['is_permanent']);
                    $expiresAt   = $campaign['expires_at'] ?? null;
                ?>
                <article class="group flex flex-col sm:flex-row">
                    <div class="relative h-36 w-full shrink-0 overflow-hidden bg-[var(--c-chrome)] sm:h-auto sm:min-h-[7.5rem] sm:w-44">
                        <?php if ($imageUrl !== ''): ?>
                            <img
                                src="<?= htmlspecialchars($imageUrl) ?>"
                                alt=""
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                onerror="this.remove()"
                            >
                        <?php endif; ?>
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        <span class="absolute left-2.5 top-2.5 inline-flex items-center gap-1 rounded-full border border-white/15 bg-black/45 px-2 py-0.5 text-[9px] font-semibold uppercase tracking-wider text-white backdrop-blur-sm">
                            <i class="fa-solid fa-tag text-[7px] text-white/80" aria-hidden="true"></i> Promo
                        </span>
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col justify-center p-4 sm:p-5">
                        <h3 class="text-[13px] font-semibold leading-snug text-ink">
                            <?= htmlspecialchars($title !== '' ? $title : 'Untitled promotion') ?>
                        </h3>

                        <?php if ($description !== ''): ?>
                            <p class="mt-1.5 line-clamp-2 text-[12px] leading-relaxed text-ink-muted">
                                <?= htmlspecialchars($description) ?>
                            </p>
                        <?php endif; ?>

                        <p class="mt-2.5 inline-flex items-center gap-1.5 text-[11px] text-ink-muted">
                            <i class="fa-regular fa-clock text-[9px]" aria-hidden="true"></i>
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