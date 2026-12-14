/**
 * Dropdown — Solutions mega-dropdown in the navbar.
 *
 * Markup contract:
 *   <div class="navbar__dropdown-wrap" data-dropdown="solutions-menu">
 *     <button ... aria-controls="solutions-menu" aria-expanded="false">
 *     <div id="solutions-menu" class="navbar__dropdown hidden">
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.navbar__dropdown-wrap').forEach(wrap => {
        const trigger = wrap.querySelector('[aria-controls]');
        const menuId  = trigger?.getAttribute('aria-controls');
        const menu    = menuId ? document.getElementById(menuId) : null;
        if (!trigger || !menu) return;

        let closeTimer;

        const open = () => {
            clearTimeout(closeTimer);
            menu.classList.remove('hidden');
            wrap.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');
        };

        const close = () => {
            closeTimer = setTimeout(() => {
                menu.classList.add('hidden');
                wrap.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }, 120);
        };

        wrap.addEventListener('mouseenter', open);
        wrap.addEventListener('mouseleave', close);
        menu.addEventListener('mouseenter', open);
        menu.addEventListener('mouseleave', close);

        // Keyboard accessibility
        trigger.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                menu.classList.contains('hidden') ? open() : close();
            }
            if (e.key === 'Escape') close();
        });

        // Close on outside click
        document.addEventListener('click', e => {
            if (!wrap.contains(e.target)) close();
        });
    });
});
