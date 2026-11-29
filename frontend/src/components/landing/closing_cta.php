<?php
/**
 * Landing: closing call to action.
 *
 * Included by login.php after the roadmap so the scroll ends on a next step
 * rather than a bare footer. The button returns the visitor to the sign-in card
 * (#signin) at the top of the page.
 */
?>
<section class="border-t lp-hairline lp-panel">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 py-16 sm:py-20">
        <div class="lp-cta rounded-3xl border p-8 sm:p-12 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="max-w-xl">
                <h2 class="text-xl sm:text-2xl font-extrabold lp-heading tracking-tight leading-tight">
                    Ready when you are.
                </h2>
                <p class="mt-2.5 text-sm lp-text leading-relaxed">
                    Sign in to see where every request stands — or start with a development
                    token if you are testing locally.
                </p>
            </div>

            <a href="#signin"
               class="shrink-0 inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99]">
                <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                Sign in
            </a>
        </div>
    </div>
</section>
