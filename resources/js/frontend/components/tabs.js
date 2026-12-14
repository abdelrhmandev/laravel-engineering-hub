/**
 * Tabs — used on Solutions (service tabs) and FAQ (category tabs).
 * Usage:
 *   <div data-tabs="group-name">
 *     <button data-tab="panel-id">Label</button>
 *     ...
 *   </div>
 *   <div data-tab-panel="panel-id">...</div>
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-tabs]').forEach(container => {
        const triggers = container.querySelectorAll('[data-tab]');

        triggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                const targetId = trigger.dataset.tab;

                // Deactivate all triggers in this group
                triggers.forEach(t => {
                    t.classList.remove('active');
                    t.setAttribute('aria-selected', 'false');
                });

                // Activate clicked trigger
                trigger.classList.add('active');
                trigger.setAttribute('aria-selected', 'true');

                // Show matching panel, hide others
                const group = container.dataset.tabs;
                document.querySelectorAll(`[data-tab-panel]`).forEach(panel => {
                    if (panel.dataset.tabGroup === group) {
                        panel.classList.toggle('hidden', panel.dataset.tabPanel !== targetId);
                    }
                });
            });
        });

        // Activate first tab by default
        if (triggers.length) triggers[0].click();
    });
});
