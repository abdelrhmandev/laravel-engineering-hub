/**
 * Marquee — pauses the client-logo scroll on hover.
 * The CSS animation is defined in app.css (.tb-marquee-track).
 * This file handles the pause-on-hover for any tb-logo-wrap
 * that contains a tb-marquee-track.
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.tb-logo-wrap').forEach(wrap => {
        const tracks = wrap.querySelectorAll('.tb-marquee-track');
        if (!tracks.length) return;
        wrap.addEventListener('mouseenter', () => tracks.forEach(t => t.style.animationPlayState = 'paused'));
        wrap.addEventListener('mouseleave', () => tracks.forEach(t => t.style.animationPlayState = ''));
    });
});
