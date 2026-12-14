import Sortable from 'sortablejs';

function initTestimonialsSortable() {
    document.querySelectorAll('[data-testimonials-sortable]').forEach((tbody) => {
        if (tbody._testimonialSortable) {
            return;
        }

        tbody._testimonialSortable = Sortable.create(tbody, {
            animation: 150,
            handle: '.drag-handle',

            onEnd() {
                const order = [...tbody.querySelectorAll('tr[data-id]')]
                    .map(row => row.dataset.id);

                const wireId = tbody.closest('[wire\\:id]')?.getAttribute('wire:id');

                if (wireId) {
                    Livewire.find(wireId).reorder(order);
                }
            },
        });
    });
}

document.addEventListener('livewire:init', initTestimonialsSortable);
document.addEventListener('livewire:navigated', initTestimonialsSortable);

