/**
 * Typewriter — animates hero headings character-by-character.
 *
 * Markup contract (set by hero.blade.php):
 *
 *   <span class="hero__heading-plain"
 *         data-tw-plain="Human resources,"
 *         data-tw-accent="reimagined as a craft.">
 *   </span>
 *   <span class="hero__caret"></span>
 *
 * Behaviour (mirrors design's DCLogic):
 *   TYPE_SPEED   62 ms / char
 *   HOLD_BLINKS  6 full blink cycles after finishing
 *   BLINK_MS     420 ms per half-blink
 *   GAP_MS       12 000 ms pause before restarting
 *
 * The plain segment is typed in its own span (no serif).
 * The accent segment, if present, is typed in an <em> (serif italic).
 * A line-break is inserted between plain and accent segments when
 * the plain segment ends with a comma (matching the homepage design).
 */
document.addEventListener('DOMContentLoaded', () => {
    const TYPE_SPEED  = 62;
    const HOLD_BLINKS = 6;
    const BLINK_MS    = 420;
    const GAP_MS      = 12000;

    document.querySelectorAll('[data-tw-plain]').forEach(el => {
        const plain  = el.dataset.twPlain  || '';
        const accent = el.dataset.twAccent || '';
        const full   = plain + (accent ? ' ' + accent : '');
        const total  = full.length;

        // Build DOM: two child spans so we can style each segment
        const plainSpan  = document.createElement('span');
        const accentSpan = accent ? document.createElement('em')  : null;
        const brEl       = plain.trimEnd().endsWith(',') ? document.createElement('br') : null;

        plainSpan.className = 'hero__tw-plain';
        if (accentSpan) accentSpan.className = 'hero__tw-accent';

        el.innerHTML = '';
        el.appendChild(plainSpan);
        if (brEl)      el.appendChild(brEl);
        if (accentSpan) el.appendChild(accentSpan);

        const caret = el.parentElement?.querySelector('.hero__caret');

        let typed  = 0;
        let timer  = null;

        const render = () => {
            const chars = full.slice(0, typed);
            if (chars.length <= plain.length) {
                plainSpan.textContent  = chars;
                if (accentSpan) accentSpan.textContent = '';
            } else {
                plainSpan.textContent  = plain;
                if (accentSpan) accentSpan.textContent = chars.slice(plain.length + 1); // +1 for space
            }
        };

        const showCaret = (on) => {
            if (caret) caret.style.opacity = on ? '1' : '0';
        };

        const tick = () => {
            if (typed < total) {
                typed++;
                render();
                showCaret(true);
                timer = setTimeout(tick, TYPE_SPEED);
            } else {
                // Finished typing — blink then restart
                let blinks = 0;
                const blink = () => {
                    showCaret(blinks % 2 === 0 ? false : true);
                    blinks++;
                    if (blinks < HOLD_BLINKS * 2) {
                        timer = setTimeout(blink, BLINK_MS);
                    } else {
                        timer = setTimeout(() => {
                            typed = 0;
                            render();
                            showCaret(true);
                            timer = setTimeout(tick, TYPE_SPEED);
                        }, GAP_MS);
                    }
                };
                timer = setTimeout(blink, BLINK_MS);
            }
        };

        // Start after a short delay so page paint is complete
        timer = setTimeout(tick, 400);
    });
});
