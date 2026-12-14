/**
 * Navbar behaviours:
 * 1. Adds `.scrolled` to #site-header when page scrolls past 10px
 *    (triggers box-shadow via CSS)
 * 2. Mobile hamburger toggle — shows/hides #mobile-menu
 * 3. Animates hamburger into an X via CSS class .navbar__hamburger--open
 * 4. Keeps the mobile menu's max-height equal to the visible space below
 *    the header bar, so the last item (Contact Us) is always reachable
 */
document.addEventListener('DOMContentLoaded', () => {
    const header     = document.getElementById('site-header');
    const toggle     = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const inner      = header?.querySelector('.navbar__inner');

    // ── 1. Scroll shadow ─────────────────────────────────────
    if (header) {
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 10);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ── 2. Mobile toggle ─────────────────────────────────────
    if (toggle && mobileMenu) {
        // Available height = visible viewport - where the menu starts
        const updateMenuHeight = () => {
            if (!inner || mobileMenu.classList.contains('hidden')) return;

            const menuTop = inner.getBoundingClientRect().bottom;
            const viewportH = window.visualViewport
                ? window.visualViewport.height
                : window.innerHeight;

            mobileMenu.style.maxHeight = Math.max(viewportH - menuTop, 160) + 'px';
        };

        const openMenu = () => {
            mobileMenu.classList.remove('hidden');
            toggle.classList.add('navbar__hamburger--open');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Close menu');
            updateMenuHeight();
        };

        const closeMenu = () => {
            mobileMenu.classList.add('hidden');
            mobileMenu.style.maxHeight = '';
            toggle.classList.remove('navbar__hamburger--open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
        };

        toggle.addEventListener('click', () => {
            if (mobileMenu.classList.contains('hidden')) {
                openMenu();
            } else {
                closeMenu();
            }
        });

        // Close on outside click
        document.addEventListener('click', e => {
            if (!header?.contains(e.target) && !mobileMenu.classList.contains('hidden')) {
                closeMenu();
            }
        });

        // Close on Escape
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                closeMenu();
                toggle.focus();
            }
        });

        // Keep height correct while the page scrolls / resizes
        window.addEventListener('scroll', updateMenuHeight, { passive: true });
        window.addEventListener('resize', updateMenuHeight);
        window.visualViewport?.addEventListener('resize', updateMenuHeight);

        // Close the mobile menu if the viewport grows to desktop size
        window.matchMedia('(min-width: 901px)').addEventListener('change', e => {
            if (e.matches) closeMenu();
        });
    }
});
