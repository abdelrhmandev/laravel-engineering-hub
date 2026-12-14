/**
 * Accordion — FAQ expand/collapse.
 * Usage:
 *   <div data-accordion>
 *     <button data-accordion-trigger="item-1">Question</button>
 *     <div data-accordion-panel="item-1">Answer</div>
 *   </div>
 * Only one item open at a time (design behaviour).
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-accordion]').forEach(container => {
        const triggers = container.querySelectorAll('[data-accordion-trigger]');

        triggers.forEach(trigger => {
            trigger.addEventListener('click', () => {
                const id        = trigger.dataset.accordionTrigger;
                const panel     = container.querySelector(`[data-accordion-panel="${id}"]`);
                const isOpen    = !panel.classList.contains('hidden');

                // Close all
                container.querySelectorAll('[data-accordion-panel]').forEach(p => p.classList.add('hidden'));
                triggers.forEach(t => {
                    t.setAttribute('aria-expanded', 'false');
                    t.classList.remove('open');
                });

                // Toggle clicked
                if (!isOpen) {
                    panel.classList.remove('hidden');
                    trigger.setAttribute('aria-expanded', 'true');
                    trigger.classList.add('open');
                }
            });
        });

        // Open first by default
        if (triggers.length) triggers[0].click();
    });
});
