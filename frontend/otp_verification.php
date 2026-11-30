<?php
/**
 * One-time-code verification screen.
 *
 * Reached only after a correct email + password (see login_controller.php).
 * Keeps the public landing aesthetic: same nav, card treatment and theme.
 */

$page_title = 'Verify your email';
$default_theme = 'dark';

require_once __DIR__ . '/src/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';
require_once SRC_ROOT . '/controllers/auth/otp_controller.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <?php include SRC_ROOT . '/components/head.php'; ?>
</head>
<body class="min-h-full lp-page font-sans antialiased flex flex-col">

<?php include SRC_ROOT . '/components/landing/top_nav.php'; ?>

<main class="flex-1 flex items-center justify-center p-6 sm:p-10">
    <div class="w-full max-w-md">
        <div class="lp-signin-card rounded-2xl border p-6 sm:p-8">

            <div class="text-center mb-6">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-blue-400 text-xl mx-auto mb-3"
                     style="background-color: rgba(37, 99, 235, 0.12); border: 1px solid rgba(37, 99, 235, 0.3);">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h1 class="text-2xl font-bold lp-heading tracking-tight">Verify your email</h1>
                <p class="mt-1.5 text-xs lp-text leading-relaxed">
                    Enter the 6-digit code we sent to
                    <span class="font-semibold lp-heading"><?= htmlspecialchars($email ?? '') ?></span>.
                    The code expires in 2 minutes.
                </p>
            </div>

            <?php if (!empty($notice)): ?>
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-start gap-3 text-emerald-500 text-sm break-words">
                    <i class="fa-solid fa-circle-check mt-0.5 shrink-0"></i>
                    <span><?= htmlspecialchars($notice) ?></span>
                </div>
            <?php endif; ?>

            <?php include SRC_ROOT . '/components/auth/error_handling.php'; ?>

            <form id="otpForm" method="post" action="/otp_verification.php" class="space-y-4" autocomplete="off">
                <div>
                    <label for="otp_code" class="block text-[10px] font-bold uppercase tracking-wider lp-muted mb-2 text-center">
                        Verification code
                    </label>
                    <input
                        type="text"
                        id="otp_code"
                        name="otp_code"
                        required
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="one-time-code"
                        autofocus
                        placeholder="000000"
                        class="w-full lp-input border rounded-xl px-4 py-3 text-center text-2xl tracking-[0.4em] font-mono lp-heading focus:outline-none focus:border-blue-500/60 focus:ring-2 focus:ring-blue-500/20 transition placeholder:tracking-normal"
                    >
                </div>

                <button
                    type="submit"
                    id="otpSubmit"
                    class="w-full py-3 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99] flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <i class="fa-solid fa-check-circle text-xs" aria-hidden="true"></i>
                    Verify code
                </button>
            </form>

            <div class="mt-6 pt-5 border-t lp-hairline flex items-center justify-between gap-3 text-xs">
                <a href="/login.php" class="lp-link inline-flex items-center gap-1.5 font-semibold">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to sign in
                </a>

                <form method="post" action="/otp_verification.php">
                    <input type="hidden" name="action" value="resend">
                    <button type="submit" id="resendBtn" class="lp-tool font-semibold" data-cooldown="30">
                        Resend code
                    </button>
                </form>
            </div>

            <div class="mt-5 p-3 rounded-xl lp-attention flex gap-2.5 items-start">
                <i class="fa-solid fa-circle-info lp-attention-text text-sm shrink-0 mt-0.5"></i>
                <p class="text-[11px] lp-attention-text leading-relaxed">
                    Didn't get the code? Check your spam folder, or use <strong>Resend code</strong>.
                </p>
            </div>
        </div>
    </div>
</main>

<?php include SRC_ROOT . '/components/footer.php'; ?>

<script src="/assets/js/theme_toggle.js"></script>
<script src="/assets/js/otp.js"></script>

</body>
</html>