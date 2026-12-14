/**
 * Scroll-to-top button
 * Shows a floating button after scrolling 400px; smoothly scrolls to top on click.
 */
(function () {
    var btn = document.getElementById('scroll-top');
    if (!btn) return;

    window.addEventListener('scroll', function () {
        btn.classList.toggle('scroll-top--visible', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}());
