function initFaqs() {
    const list = document.querySelector('#faq-list');
    const heading = document.querySelector('[data-faq-heading]');
    const count = document.querySelector('[data-faq-count]');

    if (!list) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | FAQ Accordion
    |--------------------------------------------------------------------------
    */

    list.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-accordion-trigger]');

        if (!trigger) {
            return;
        }

        const panelId = trigger.dataset.accordionTrigger;

        const panel = list.querySelector(
            `[data-accordion-panel="${CSS.escape(panelId)}"]`
        );

        if (!panel) {
            return;
        }

        const isOpen = !panel.classList.contains('hidden');

        // Close all panels
        list.querySelectorAll('[data-accordion-panel]').forEach((item) => {
            item.classList.add('hidden');
            item.setAttribute('aria-hidden', 'true');
        });

        // Reset all triggers
        list.querySelectorAll('[data-accordion-trigger]').forEach((item) => {
            item.setAttribute('aria-expanded', 'false');
            item.classList.remove('open');
        });

        // Open clicked panel
        if (!isOpen) {
            panel.classList.remove('hidden');
            panel.setAttribute('aria-hidden', 'false');

            trigger.setAttribute('aria-expanded', 'true');
            trigger.classList.add('open');
        }
    });


    /*
    |--------------------------------------------------------------------------
    | FAQ Categories
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', async (event) => {
        const tab = event.target.closest('[data-faq-category]');

        if (!tab) {
            return;
        }

        event.preventDefault();

        const tabs = document.querySelectorAll('[data-faq-category]');
        const pageId = tab.dataset.faqCategory;

        // Active category
        tabs.forEach((item) => {
            item.classList.remove('faq-cat-tab--active');
        });

        tab.classList.add('faq-cat-tab--active');

        // Loading
        list.classList.add('is-loading');

        try {
            const url = new URL(
                '/faqs/filter',
                window.location.origin
            );

            if (pageId !== 'all') {
                url.searchParams.set('page_id', pageId);
            }

            // AJAX request
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Failed to load FAQs');
            }

            const data = await response.json();

            // Replace FAQ items
            list.innerHTML = data.html;

            // Update heading
            if (heading) {
                heading.textContent = data.title;
            }

            // Update counter
            if (count) {
                count.textContent =
                    `${data.count} ${
                        data.count === 1 ? 'question' : 'questions'
                    }`;
            }

            // Open first question
            const firstTrigger = list.querySelector(
                '[data-accordion-trigger]'
            );

            if (firstTrigger) {
                firstTrigger.click();
            }

        } catch (error) {
            console.error('FAQ Error:', error);

        } finally {
            list.classList.remove('is-loading');
        }
    });
}


/*
|--------------------------------------------------------------------------
| Initialize
|--------------------------------------------------------------------------
*/

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFaqs);
} else {
    initFaqs();
}
