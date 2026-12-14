/**
 * Services showcase carousel.
 * Usage: <section data-showcase>
 *   <div data-showcase-track>
 *     <a data-showcase-card>...</a>
 *   </div>
 *   <button data-showcase-prev>
 *   <button data-showcase-next>
 *   <span data-showcase-counter>
 *   <div data-showcase-progress>
 */
document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('[data-showcase]');
    if (!section) return;

    const track    = section.querySelector('[data-showcase-track]');
    const cards    = section.querySelectorAll('[data-showcase-card]');
    const prevBtn  = section.querySelector('[data-showcase-prev]');
    const nextBtn  = section.querySelector('[data-showcase-next]');
    const counter  = section.querySelector('[data-showcase-counter]');
    const progress = section.querySelector('[data-showcase-progress]');
    const total    = cards.length;
    if (!total) return;

    let index = 0;
    let timer = null;

    function getCardStep() {
        // Width of one card + gap (26px) — computed from actual rendered size
        return cards[0].offsetWidth + 26;
    }

    function pad(n) { return String(n).padStart(2, '0'); }

    function goto(i) {
        index = ((i % total) + total) % total;  // wrap around
        track.style.transform = `translateX(-${index * getCardStep()}px)`;
        if (counter)  counter.textContent = `${pad(index + 1)} / ${pad(total)}`;
        if (progress) progress.style.width = `${((index + 1) / total) * 100}%`;
    }

    function next() { goto(index + 1); }
    function prev() { goto(index - 1); }

    function startTimer() {
        stopTimer();
        timer = setInterval(next, 5000);
    }
    function stopTimer() {
        clearInterval(timer);
        timer = null;
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { stopTimer(); prev(); startTimer(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { stopTimer(); next(); startTimer(); });

    // Pause on hover/focus
    section.addEventListener('mouseenter', stopTimer);
    section.addEventListener('mouseleave', startTimer);
    section.addEventListener('focusin',    stopTimer);
    section.addEventListener('focusout',   startTimer);

    // Keyboard navigation when focused inside section
    section.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  { stopTimer(); prev(); startTimer(); }
        if (e.key === 'ArrowRight') { stopTimer(); next(); startTimer(); }
    });

    // Recalculate on resize (card widths change)
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => goto(index), 100);
    });

    goto(0);
    startTimer();
});
