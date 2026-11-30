<?php
/**
 * Shown after too many consecutive failed sign-in attempts (HTTP 403 from the
 * backend). The lockout window is 15 minutes; login_controller.php stores the
 * email so the message can name the account.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = 'Account locked';
$default_theme = 'dark';

require_once __DIR__ . '/src/bootstrap.php';
require_once SRC_ROOT . '/config/config.php';

$lockout_email = $_SESSION['lockout_email'] ?? 'your account';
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
        <div class="lp-signin-card rounded-2xl border p-6 sm:p-8 text-center">

            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-rose-400 text-2xl mx-auto mb-4 animate-pulse"
                 style="background-color: rgba(244, 63, 94, 0.12); border: 1px solid rgba(244, 63, 94, 0.35);">
                <i class="fa-solid fa-lock"></i>
            </div>

            <h1 class="text-2xl font-bold lp-heading tracking-tight">Account temporarily locked</h1>
            <p class="mt-2 text-xs lp-text leading-relaxed">
                Due to multiple consecutive incorrect password entries, access for
                <span class="font-semibold text-rose-400"><?= htmlspecialchars($lockout_email) ?></span>
                has been temporarily locked.
            </p>

            <div class="mt-6 p-4 rounded-xl text-left"
                 style="background-color: rgba(244, 63, 94, 0.08); border: 1px solid rgba(244, 63, 94, 0.25);">
                <div class="flex gap-2.5 items-start">
                    <i class="fa-solid fa-triangle-exclamation text-rose-400 text-sm shrink-0 mt-0.5"></i>
                    <p class="text-[11px] text-rose-300/90 leading-relaxed">
                        Try again after <strong>15 minutes</strong>, or contact your Priority
                        Handling representative to reset the login restriction.
                    </p>
                </div>
            </div>

            <a href="/login.php"
               class="mt-8 w-full py-3 rounded-xl bg-brand-blue hover:bg-brand-darkblue text-white text-sm font-semibold shadow-lg shadow-blue-600/25 transition active:scale-[0.99] flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i>
                Return to sign in
            </a>
        </div>
    </div>
</main>

<?php include SRC_ROOT . '/components/footer.php'; ?>

<script src="/assets/js/theme_toggle.js"></script>

</body>
</html>