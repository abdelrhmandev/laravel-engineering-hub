
function initTestimonialsLoadMore() {
    document.querySelectorAll('.testimonials-block').forEach((section) => {
        if (section.dataset.loadMoreInitialized === 'true') {
            return;
        }

        section.dataset.loadMoreInitialized = 'true';

        section.addEventListener('click', (event) => {
            const button = event.target.closest(
                '[data-testimonials-load-more]'
            );

            if (!button || !section.contains(button)) {
                return;
            }

            const hiddenItems = section.querySelectorAll(
                '[data-testimonial-item][hidden]'
            );

            const batchSize = 6;

            Array.from(hiddenItems)
                .slice(0, batchSize)
                .forEach((item) => {
                    item.hidden = false;
                });

            if (
                !section.querySelector(
                    '[data-testimonial-item][hidden]'
                )
            ) {
                button.remove();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', initTestimonialsLoadMore);
document.addEventListener('livewire:navigated', initTestimonialsLoadMore);
