/**
 * Theme toggle + shared chart theme API (window.AppTheme).
 *
 * The <html>.dark class is applied before paint by src/includes/theme_boot.php,
 * which reads the same 'ph-theme' key. This file flips it, keeps the button icon
 * in sync, and tells anything that draws with colour that the theme changed.
 *
 * Consumers:
 *   - window.toggleTheme()        the header button
 *   - AppTheme.isDark()           boolean
 *   - AppTheme.tones()            { text, muted, grid, surface, border, theme }
 *   - AppTheme.onChange(fn)       fn(dark) after every flip; re-render charts here
 *   - document 'themechange' event (detail.dark) for non-AppTheme listeners
 */
(function (window, document) {
    'use strict';

    var KEY = 'ph-theme';
    var listeners = [];

    function isDark() {
        return document.documentElement.classList.contains('dark');
    }

    function tones() {
        var dark = isDark();
        return {
            dark:    dark,
            text:    dark ? '#E7E7E9' : '#334155',
            muted:   dark ? '#909095' : '#64748B',
            grid:    dark ? 'rgba(255, 255, 255, 0.06)' : '#F1F5F9',
            surface: dark ? '#1A1A1C' : '#FFFFFF',
            border:  dark ? 'rgba(255, 255, 255, 0.11)' : '#E2E8F0',
            theme:   dark ? 'dark' : 'light'
        };
    }

    function paintIcon() {
        var icons = document.querySelectorAll('[data-theme-icon]');
        var dark = isDark();

        for (var i = 0; i < icons.length; i++) {
            var icon = icons[i];
            icon.className = dark ? 'fa-solid fa-sun text-[13px]' : 'fa-solid fa-moon text-[13px]';

            // Keep the containing control honest for screen readers: expose the
            // current state and describe the action the click will take.
            var btn = icon.closest('button');
            if (btn) {
                btn.setAttribute('aria-pressed', dark ? 'true' : 'false');
                var label = dark ? 'Switch to light theme' : 'Switch to dark theme';
                btn.setAttribute('aria-label', label);
                btn.setAttribute('title', label);
            }
        }
    }

    function notify() {
        var dark = isDark();
        for (var i = 0; i < listeners.length; i++) {
            try { listeners[i](dark); } catch (e) { /* one bad listener must not block the rest */ }
        }
        try {
            document.dispatchEvent(new window.CustomEvent('themechange', { detail: { dark: dark } }));
        } catch (e) { /* very old browser: listeners above still ran */ }
    }

    function apply(dark) {
        document.documentElement.classList.toggle('dark', dark);
        document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        try {
            localStorage.setItem(KEY, dark ? 'dark' : 'light');
        } catch (e) { /* private mode: session-only toggle */ }
        paintIcon();
        notify();
    }

    window.toggleTheme = function () {
        apply(!isDark());
    };

    window.AppTheme = {
        isDark: isDark,
        tones: tones,
        apply: apply,
        onChange: function (fn) {
            if (typeof fn === 'function') listeners.push(fn);
        }
    };

    function boot() {
        paintIcon();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})(window, document);