/**
 * Reveal — fades in elements with [data-hero-reveal] and [data-reveal]
 * as they enter the viewport, using IntersectionObserver.
 *
 * CSS contract:
 *   [data-hero-reveal], [data-reveal] { opacity:0; transform:translateY(20px); transition:... }
 *   .revealed                          { opacity:1; transform:translateY(0); }
 *
 * Staggered delay: each sibling within the same parent gets +100ms.
 */
document.addEventListener('DOMContentLoaded', () => {
    const els = document.querySelectorAll('[data-hero-reveal], [data-reveal]');
    if (!els.length) return;

    // Apply stagger delay to siblings
    els.forEach(el => {
        const siblings = Array.from(el.parentElement?.querySelectorAll('[data-hero-reveal],[data-reveal]') ?? []);
        const idx = siblings.indexOf(el);
        if (idx > 0) el.style.transitionDelay = `${idx * 120}ms`;
    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    els.forEach(el => observer.observe(el));
});
