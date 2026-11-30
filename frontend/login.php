<?php
/**
 * Sign-in page, doubling as the portal's landing page.
 *
 * Screen one is the sign-in card: the customer enters the email and password
 * from their account credentials, the backend verifies them and emails a
 * one-time code, and the session token is only granted after that code is
 * verified (see otp_controller.php). Below the fold the same scroll shows what
 * the portal can do — capabilities, a mock walkthrough, the roadmap and a
 * closing call to action.
 */

$page_title = 'Sign in';
$default_theme = 'dark'; // This page is dark-first; the shared toggle can flip it.

require_once __DIR__ . '/src/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/controllers/auth/login_controller.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <?php include SRC_ROOT . '/components/head.php'; ?>
</head>
<body class="min-h-full lp-page font-sans antialiased">

<?php include SRC_ROOT . '/components/landing/top_nav.php'; ?>

<div class="min-h-[calc(100vh-3.5rem)] grid lg:grid-cols-[3fr_2fr] border-b lp-hairline">

    <!-- ================= BRAND PANEL ================= -->
    <section class="relative hidden lg:flex flex-col justify-between p-12 overflow-hidden border-r border-white/5 bg-[#0C0C0D]">
        <!-- Depth from a photograph with a graphite-to-navy wash over it, the
             same treatment Freight's own login uses. A colour mesh on black
             would be the giveaway that this screen came out of a generator. -->
        <img
            src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 w-full h-full object-cover"
            onerror="this.remove()"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-slate-950/80 to-brand-darkblue/40"></div>

        <div class="relative flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center">
                <img src="/assets/image/new_logo.png" alt="Priority Handling" class="w-full h-full object-contain p-1">
            </div>
            <span class="leading-none">
                <span class="block text-sm font-black tracking-wider text-white uppercase">PRIORITY <span class="text-brand-blue">HANDLING</span></span>
                <span class="block text-[9px] text-blue-400 uppercase tracking-[0.18em] font-bold">Customer Portal</span>
            </span>
        </div>

        <div class="relative max-w-md">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-400 mb-4">Freight, without the guesswork</p>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white leading-[1.08] tracking-tight">
                Every request,<br>every route,<br><span class="text-blue-400">one place.</span>
            </h1>
            <p class="mt-5 text-sm text-slate-400 leading-relaxed">
                Follow every request, revisit past activity, and see the offers
                your account qualifies for — without emailing anyone.
            </p>

            <ul class="mt-8 space-y-3 text-sm text-slate-300">
                <li class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-blue-400 shrink-0">
                        <i class="fa-solid fa-location-crosshairs text-[11px]"></i>
                    </span>
                    Live status on every request
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-blue-400 shrink-0">
                        <i class="fa-solid fa-route text-[11px]"></i>
                    </span>
                    Route, schedule and history in one timeline
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-blue-400 shrink-0">
                        <i class="fa-solid fa-tags text-[11px]"></i>
                    </span>
                    Promotions and offers for your account
                </li>
            </ul>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#capabilities"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-xs font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99]">
                    See what's inside
                    <i class="fa-solid fa-arrow-down text-[10px]"></i>
                </a>
                <a href="#roadmap"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-white transition">
                    What's coming
                    <i class="fa-solid fa-arrow-right text-[10px] text-blue-400"></i>
                </a>
            </div>
        </div>

        <p class="relative text-[10px] text-slate-600 tracking-wide">
            &copy; <?= date('Y') ?> Priority Handling Logistics Inc.
        </p>
    </section>

    <!-- ================= FORM PANEL ================= -->
    <section class="relative flex items-center justify-center p-6 sm:p-10 lp-page">
        <div id="signin" class="relative w-full max-w-md scroll-mt-20">
            <div class="lp-signin-card rounded-2xl border p-6 sm:p-8">

                <!-- Compact pitch for mobile, where the brand panel is hidden. -->
                <div class="lg:hidden mb-6">
                    <h1 class="text-xl font-extrabold lp-heading leading-tight tracking-tight">
                        Every request,<br>every route,<br><span class="lp-accent">one place.</span>
                    </h1>
                    <p class="mt-2.5 text-xs lp-text leading-relaxed">
                        Track every request, revisit past activity and see the offers your
                        account qualifies for.
                    </p>
                    <a href="#capabilities"
                       class="mt-3.5 inline-flex items-center gap-1.5 text-xs font-semibold lp-link">
                        See what's inside <i class="fa-solid fa-arrow-down text-[10px]"></i>
                    </a>
                </div>

                <h2 class="text-2xl font-bold lp-heading tracking-tight">Sign in</h2>
                <p class="mt-1.5 text-xs lp-text leading-relaxed">
                    Use the email address and password from your account credentials.
                </p>

                <div class="mt-6">
                    <?php include SRC_ROOT . '/components/auth/error_handling.php'; ?>
                </div>

                <form id="loginForm" method="post" action="/login.php#signin" class="space-y-4" autocomplete="off">
                    <div>
                        <label for="email" class="block text-[10px] font-bold uppercase tracking-wider lp-muted mb-2">
                            Email address
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center lp-muted text-[11px]">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                autocomplete="username"
                                placeholder="name@company.com"
                                value="<?= htmlspecialchars($email ?? '') ?>"
                                class="w-full lp-input border rounded-xl pl-10 pr-3.5 py-3 text-xs focus:outline-none focus:border-blue-500/60 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-[10px] font-bold uppercase tracking-wider lp-muted mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center lp-muted text-[11px]">
                                <i class="fa-solid fa-key"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                                class="w-full lp-input border rounded-xl pl-10 pr-11 py-3 text-xs focus:outline-none focus:border-blue-500/60 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                            <button
                                type="button"
                                id="passwordToggle"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center lp-muted hover:text-blue-400 text-[11px] transition"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="fa-solid fa-eye" data-password-icon></i>
                            </button>
                        </div>
                    </div>

                    <button
                        id="loginSubmit"
                        type="submit"
                        class="w-full py-3 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99] flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <i class="fa-solid fa-arrow-right-to-bracket text-xs" aria-hidden="true"></i>
                        Sign in
                    </button>
                </form>

                <p class="mt-6 text-[10px] lp-muted leading-relaxed text-center">
                    Need an account? Contact your Priority Handling representative.
                </p>
            </div>
        </div>
    </section>
</div>

<?php include SRC_ROOT . '/components/landing/capabilities.php'; ?>
<?php include SRC_ROOT . '/components/landing/walkthrough.php'; ?>
<?php include SRC_ROOT . '/components/landing/coming_soon.php'; ?>
<?php include SRC_ROOT . '/components/landing/closing_cta.php'; ?>

<?php include SRC_ROOT . '/components/footer.php'; ?>

<script src="/assets/js/theme_toggle.js"></script>
<script src="/assets/js/login.js"></script>

</body>
</html>