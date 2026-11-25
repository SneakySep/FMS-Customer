<?php
/**
 * Closes the authenticated portal shell.
 * Pages must close their own </main> before including this file.
 */
?>

<!-- LOGOUT MODAL -->
<div id="logoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-200">
    <div class="w-full max-w-sm bg-[#1A1A1C] border border-white/10 rounded-2xl shadow-2xl p-6 text-center transform scale-95 transition-all duration-200" id="logoutModalContainer">
        <div id="logoutConfirmState">
            <div class="w-12 h-12 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </div>
            <h3 class="text-base font-bold text-white mb-1">Confirm Logout</h3>
            <p class="text-xs text-slate-400 mb-6 leading-relaxed">Are you sure you want to sign out of your account?</p>
            <div class="grid grid-cols-2 gap-3">
                <button id="cancelLogoutBtn" type="button" class="py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold rounded-xl border border-slate-700 transition active:scale-95">Cancel</button>
                <button id="confirmLogoutBtn" type="button" class="py-2.5 px-4 bg-red-600 hover:bg-red-500 text-white text-xs font-semibold rounded-xl shadow-lg shadow-red-600/20 transition active:scale-95">Yes, Logout</button>
            </div>
        </div>
        <div id="logoutLoadingState" class="hidden py-4">
            <div class="relative w-10 h-10 mx-auto mb-4">
                <div class="w-10 h-10 rounded-full border-2 border-blue-500/20"></div>
                <div class="w-10 h-10 rounded-full border-2 border-blue-500 border-t-transparent animate-spin absolute top-0 left-0"></div>
            </div>
            <h4 class="text-xs font-semibold text-white tracking-wide" id="logoutStatusText">Logging out...</h4>
            <p class="text-[10px] text-slate-400 mt-1">Clearing secure session variables</p>
        </div>
    </div>
</div>

<script src="/assets/js/theme_toggle.js"></script>
<script src="/assets/js/portal.js"></script>
<script src="/assets/js/logout.js"></script>
<script src="/assets/js/auto_logout.js"></script>

</body>
</html>
