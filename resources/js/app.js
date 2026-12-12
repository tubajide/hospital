/**
 * Alderbrook HMS UI Controller
 * Handles responsive mobile sidebar drawer and slide-over popout drawers.
 */
(function () {
    const body = document.body;

    // --- Mobile Sidebar Drawer ---
    const sidebar = document.getElementById('app-sidebar');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');

    window.openMobileSidebar = function () {
        if (!sidebar || !sidebarBackdrop) return;
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        sidebarBackdrop.classList.remove('hidden');
        requestAnimationFrame(() => {
            sidebarBackdrop.classList.remove('opacity-0');
            sidebarBackdrop.classList.add('opacity-100');
        });
        body.classList.add('overflow-hidden');
    };

    window.closeMobileSidebar = function () {
        if (!sidebar || !sidebarBackdrop) return;
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        sidebarBackdrop.classList.remove('opacity-100');
        sidebarBackdrop.classList.add('opacity-0');
        setTimeout(() => {
            sidebarBackdrop.classList.add('hidden');
        }, 220);
        if (!document.querySelector('[data-popout].is-open')) {
            body.classList.remove('overflow-hidden');
        }
    };

    // --- Slide-Over Popout Drawers ---
    window.openPopout = function (id) {
        const root = document.getElementById(id);
        if (!root) return;

        // Close any other open popout first
        document.querySelectorAll('[data-popout].is-open').forEach((el) => {
            if (el.id !== id) window.closePopout(el.id);
        });

        const backdrop = root.querySelector('[data-popout-backdrop]');
        const panel = root.querySelector('[data-popout-panel]');

        root.classList.remove('hidden');
        root.classList.add('is-open');
        body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            if (backdrop) {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
            }
            if (panel) {
                panel.classList.remove('translate-x-full');
                panel.classList.add('translate-x-0');
            }
        });
    };

    window.closePopout = function (id) {
        const root = document.getElementById(id);
        if (!root) return;

        const backdrop = root.querySelector('[data-popout-backdrop]');
        const panel = root.querySelector('[data-popout-panel]');

        root.classList.remove('is-open');
        if (backdrop) {
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
        }
        if (panel) {
            panel.classList.remove('translate-x-0');
            panel.classList.add('translate-x-full');
        }

        setTimeout(() => {
            if (!root.classList.contains('is-open')) {
                root.classList.add('hidden');
            }
            if (!document.querySelector('[data-popout].is-open')) {
                body.classList.remove('overflow-hidden');
            }
        }, 260);
    };

    window.closeAllPopouts = function () {
        document.querySelectorAll('[data-popout].is-open').forEach((el) => {
            window.closePopout(el.id);
        });
    };

    // Escape key closes popouts and mobile sidebar
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            window.closeAllPopouts();
            window.closeMobileSidebar();
        }
    });

    // Declarative triggers: data-open-popout="popout-id" & data-close-popout="popout-id"
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-open-popout]');
        if (openBtn) {
            const targetId = openBtn.getAttribute('data-open-popout');
            const preselectField = openBtn.getAttribute('data-preselect-field');
            const preselectValue = openBtn.getAttribute('data-preselect-value');
            if (preselectField && preselectValue) {
                const popout = document.getElementById(targetId);
                const field = popout?.querySelector(`[name="${preselectField}"]`);
                if (field) field.value = preselectValue;
            }
            window.openPopout(targetId);
            return;
        }

        const closeBtn = e.target.closest('[data-close-popout]');
        if (closeBtn) {
            const targetId = closeBtn.getAttribute('data-close-popout');
            window.closePopout(targetId);
        }
    });
})();
