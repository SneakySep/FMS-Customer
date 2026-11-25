/**
 * Customer portal shell behaviour.
 *
 * Three small jobs, no framework:
 *   1. mobile sidebar toggle (+ overlay / Escape close)
 *   2. header clock
 *   3. keep the sidebar rail in sync
 *
 * Everything else (theme, alerts, logout modal) has its own file.
 */
(function (window, document) {
    'use strict';

    // ---- Sidebar ----------------------------------------------------------
    var SIDEBAR_ID = 'sidebar';
    var OVERLAY_ID = 'sidebarOverlay';
    var CLOSED_CLASS = '-translate-x-full';

    function sidebarEl() {
        return document.getElementById(SIDEBAR_ID);
    }

    function overlayEl() {
        return document.getElementById(OVERLAY_ID);
    }

    function isOpen() {
        var sidebar = sidebarEl();
        return !!sidebar && !sidebar.classList.contains(CLOSED_CLASS);
    }

    function openSidebar() {
        var sidebar = sidebarEl();
        var overlay = overlayEl();

        if (sidebar) sidebar.classList.remove(CLOSED_CLASS);
        if (overlay) overlay.classList.remove('hidden');
    }

    function closeSidebar() {
        var sidebar = sidebarEl();
        var overlay = overlayEl();

        if (sidebar) sidebar.classList.add(CLOSED_CLASS);
        if (overlay) overlay.classList.add('hidden');
    }

    window.toggleSidebar = function () {
        if (isOpen()) {
            closeSidebar();
        } else {
            openSidebar();
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        var overlay = overlayEl();
        var sidebar = sidebarEl();

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Tapping a nav link on mobile should not leave the drawer open.
        if (sidebar) {
            sidebar.querySelectorAll('nav a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.matchMedia('(max-width: 767px)').matches) {
                        closeSidebar();
                    }
                });
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && window.matchMedia('(max-width: 767px)').matches) {
                closeSidebar();
            }
        });

        document.addEventListener('click', function (event) {
            if (!window.matchMedia('(max-width: 767px)').matches) return;

            var target = event.target;
            var sidebar = sidebarEl();

            if (!sidebar) return;
            if (sidebar.contains(target)) return;
            if (target.closest && target.closest('[onclick="toggleSidebar()"]')) return;

            if (isOpen()) closeSidebar();
        });
    });

    // ---- Header clock -----------------------------------------------------
    function paintClock() {
        var el = document.getElementById('headerClock');
        if (!el) return;

        el.textContent = new Date().toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!document.getElementById('headerClock')) return;

        paintClock();
        window.setInterval(paintClock, 1000 * 30);
    });

    // ---- Clickable table rows ---------------------------------------------
    // The row carries data-row-href. Real links and buttons inside the row keep
    // their own behaviour, and selecting text does not trigger navigation.
    document.addEventListener('click', function (event) {
        var row = event.target.closest ? event.target.closest('[data-row-href]') : null;
        if (!row) return;
        if (event.target.closest('a, button')) return;

        var selection = window.getSelection ? String(window.getSelection()) : '';
        if (selection.length > 0) return;

        window.location.href = row.getAttribute('data-row-href');
    });

    // ---- Dashboard refresh ------------------------------------------------
    document.addEventListener('DOMContentLoaded', function () {
        var button = document.getElementById('refreshDashboard');
        if (!button) return;

        button.addEventListener('click', function () {
            var icon = button.querySelector('[data-refresh-icon]');
            if (icon) icon.classList.add('fa-spin');
            window.location.reload();
        });
    });

    // ---- Copy to clipboard ------------------------------------------------
    function copyText(value) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(value);
        }

        // Fallback for non-secure contexts (e.g. plain http on a LAN IP).
        return new Promise(function (resolve, reject) {
            var input = document.createElement('textarea');
            input.value = value;
            input.setAttribute('readonly', '');
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();

            try {
                document.execCommand('copy') ? resolve() : reject(new Error('copy failed'));
            } catch (e) {
                reject(e);
            } finally {
                document.body.removeChild(input);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-copy]').forEach(function (button) {
            button.addEventListener('click', function () {
                var value = button.getAttribute('data-copy') || '';

                copyText(value).then(function () {
                    if (window.showToast) {
                        window.showToast('Copied ' + value, 'success');
                    }
                }).catch(function () {
                    if (window.showError) {
                        window.showError('Could not copy to the clipboard.');
                    }
                });
            });
        });
    });

})(window, document);
