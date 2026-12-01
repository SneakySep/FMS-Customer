<?php
/**
 * Closes the authenticated portal shell.
 * Pages must close their own </main> before including this file.
 */
?>

<!-- LOGOUT MODAL -->
<!-- Fixed dark surface in both themes, so it uses the chrome tokens directly
     rather than slate utilities that dark.css remaps. -->
<div id="logoutModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 opacity-0 pointer-events-none backdrop-blur-sm transition-opacity duration-200">
    <div class="w-full max-w-sm scale-95 rounded-2xl border border-white/10 bg-[var(--c-chrome-raised)] p-6 text-center shadow-2xl transition-all duration-200" id="logoutModalContainer">
        <div id="logoutConfirmState">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-red-500/20 bg-red-500/10 text-red-400">
                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
            </div>
            <h3 class="mb-1 text-base font-bold text-white">Confirm Logout</h3>
            <p class="mb-6 text-[13px] leading-relaxed text-[var(--c-chrome-muted)]">Are you sure you want to sign out of your account?</p>
            <div class="grid grid-cols-2 gap-3">
                <button id="cancelLogoutBtn" type="button" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-[12px] font-semibold text-[var(--c-chrome-text)] transition hover:bg-white/10 active:scale-95">Cancel</button>
                <button id="confirmLogoutBtn" type="button" class="rounded-xl bg-red-600 px-4 py-2.5 text-[12px] font-semibold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-500 active:scale-95">Yes, Logout</button>
            </div>
        </div>
        <div id="logoutLoadingState" class="hidden py-4">
            <div class="relative mx-auto mb-4 h-10 w-10">
                <div class="h-10 w-10 rounded-full border-2 border-blue-500/20"></div>
                <div class="absolute left-0 top-0 h-10 w-10 animate-spin rounded-full border-2 border-blue-500 border-t-transparent"></div>
            </div>
            <h4 class="text-[13px] font-semibold tracking-wide text-white" id="logoutStatusText">Logging out...</h4>
            <p class="mt-1 text-[11px] text-[var(--c-chrome-muted)]">Clearing secure session variables</p>
        </div>
    </div>
</div>

<script src="/assets/js/theme_toggle.js"></script>
<script src="/assets/js/portal.js"></script>
<script src="/assets/js/logout.js"></script>
<script src="/assets/js/auto_logout.js"></script>

</body>
</html>
