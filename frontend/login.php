<?php
/**
 * Dev login shim.
 *
 * Dark, single-purpose screen: paste a JWT, the backend verifies it, the
 * portal stores it in the session. No password field because no customer
 * accounts exist yet.
 *
 * Replace with a real login flow once POST /api/v1/auth/login exists.
 */

$page_title = 'Sign in';

require_once __DIR__ . '/src/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/controllers/auth/login_controller.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <?php include SRC_ROOT . '/components/head.php'; ?>
</head>
<body class="min-h-full bg-[#08080A] text-slate-200 font-sans antialiased">

<div class="min-h-screen grid lg:grid-cols-2">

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
            <div class="leading-none">
                <h1 class="text-sm font-black tracking-wider text-white uppercase">PRIORITY <span class="text-brand-blue">HANDLING</span></h1>
                <span class="text-[9px] text-blue-400 uppercase tracking-[0.18em] font-bold">Customer Portal</span>
            </div>
        </div>

        <div class="relative max-w-md">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-400 mb-4">Freight, without the guesswork</p>
            <h2 class="text-4xl font-extrabold text-white leading-[1.1] tracking-tight">
                Every request,<br>every route,<br><span class="text-blue-400">one place.</span>
            </h2>
            <p class="mt-5 text-sm text-slate-400 leading-relaxed">
                Follow your shipments, revisit past requests, and see the offers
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
                        <i class="fa-solid fa-file-lines text-[11px]"></i>
                    </span>
                    Documents and history in one timeline
                </li>
                <li class="flex items-center gap-3">
                    <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-blue-400 shrink-0">
                        <i class="fa-solid fa-tags text-[11px]"></i>
                    </span>
                    Rates and promotions for your account
                </li>
            </ul>
        </div>

        <p class="relative text-[10px] text-slate-600 tracking-wide">
            &copy; <?= date('Y') ?> Priority Handling Logistics Inc.
        </p>
    </section>

    <!-- ================= FORM PANEL ================= -->
    <section class="relative flex items-center justify-center p-6 sm:p-10 bg-[#08080A]">
        <div class="relative w-full max-w-sm">

            <!-- Compact brand mark for mobile -->
            <div class="flex lg:hidden items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl overflow-hidden bg-white/5 border border-white/10 flex items-center justify-center">
                    <img src="/assets/image/new_logo.png" alt="Priority Handling" class="w-full h-full object-contain p-1">
                </div>
                <div class="leading-none">
                    <h1 class="text-xs font-black tracking-wider text-white uppercase">PRIORITY <span class="text-brand-blue">HANDLING</span></h1>
                    <span class="text-[9px] text-blue-400 uppercase tracking-[0.18em] font-bold">Customer Portal</span>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-white tracking-tight">Sign in</h2>
            <p class="mt-1.5 text-xs text-slate-400 leading-relaxed">
                Customer accounts aren't live yet. For now, this portal accepts a
                development access token.
            </p>

            <div class="mt-6">
                <?php include SRC_ROOT . '/components/auth/error_handling.php'; ?>
            </div>

            <?php if (!DEV_LOGIN_ENABLED): ?>
                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs leading-relaxed">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    Dev login is disabled. Set <code class="font-mono text-amber-200">DEV_LOGIN_ENABLED=true</code>
                    in <code class="font-mono text-amber-200">frontend/.env</code> to use this screen.
                </div>
            <?php else: ?>
                <form method="post" action="/login.php" class="space-y-4" autocomplete="off">
                    <div>
                        <label for="access_token" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Access token
                        </label>
                        <textarea
                            id="access_token"
                            name="access_token"
                            rows="5"
                            required
                            spellcheck="false"
                            placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-3.5 py-3 text-[11px] leading-relaxed font-mono text-slate-200 placeholder-slate-600 focus:outline-none focus:border-blue-500/60 focus:ring-2 focus:ring-blue-500/20 transition resize-none break-all"
                        ><?= htmlspecialchars($_POST['access_token'] ?? '') ?></textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99] flex items-center justify-center gap-2"
                    >
                        <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                        Open portal
                    </button>
                </form>

                <div class="mt-6 p-4 rounded-xl bg-white/[0.03] border border-white/10">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">
                        <i class="fa-solid fa-key mr-1"></i> Mint a token
                    </p>
                    <p class="text-[11px] text-slate-400 leading-relaxed">
                        From the repo root, with the venv active:
                    </p>
                    <code class="mt-2 block font-mono text-[10.5px] text-blue-300 bg-black/40 border border-white/10 rounded-lg px-3 py-2 overflow-x-auto whitespace-nowrap">
                        python scripts/mint_dev_token.py
                    </code>
                    <p class="mt-2 text-[10px] text-slate-600 leading-relaxed">
                        Tokens are signed with the API's secret and last 7 days by default.
                    </p>
                </div>
            <?php endif; ?>

            <p class="mt-6 text-[10px] text-slate-600 leading-relaxed text-center">
                Local development only. This screen is disabled in production builds.
            </p>
        </div>
    </section>
</div>

</body>
</html>
