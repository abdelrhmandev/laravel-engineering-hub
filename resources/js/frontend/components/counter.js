/**
 * Counter — animates numeric stat counters when they scroll into view.
 * Usage: <span data-counter="500" data-counter-suffix="+">0</span>
 */
document.addEventListener('DOMContentLoaded', () => {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const easeOut = t => 1 - Math.pow(1 - t, 3);

    const animate = (el) => {
        const target   = parseInt(el.dataset.counter, 10);
        const suffix   = el.dataset.counterSuffix || '';
        const duration = parseInt(el.dataset.counterDuration || '1800', 10);
        const start    = performance.now();

        const step = (now) => {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            el.textContent = Math.round(easeOut(progress) * target) + suffix;
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animate(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    counters.forEach(el => observer.observe(el));
});
