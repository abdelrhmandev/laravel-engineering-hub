import Sortable from 'sortablejs';

function initTestimonialsSortable() {
    document.querySelectorAll('[data-testimonials-sortable]').forEach((container) => {
        if (container._testimonialSortable) {
            return;
        }

        container._testimonialSortable = Sortable.create(container, {
            animation: 150,
            handle: '.drag-handle',

            onEnd() {
                const order = [...container.querySelectorAll(':scope > [data-testimonial-sortable-item]')]
                    .map(row => row.dataset.id);

                const wireId = container.closest('[wire\\:id]')?.getAttribute('wire:id');

                if (wireId) {
                    Livewire.find(wireId).reorder(order);
                }
            },
        });
    });
}

document.addEventListener('livewire:init', initTestimonialsSortable);
document.addEventListener('livewire:navigated', initTestimonialsSortable);

