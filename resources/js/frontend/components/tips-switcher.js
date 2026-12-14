/**
 * HR Tips · Shorts sidebar — tip switcher
 * Reads tip data from a JSON script tag (#csb-tips-data) and
 * switches the active tip on dot / list-item / arrow clicks.
 */
(function () {
    var dataEl = document.getElementById('csb-tips-data');
    if (!dataEl) return;

    var data    = JSON.parse(dataEl.textContent);
    var titles  = data.titles;
    var urls    = data.urls;
    var current = 0;
    var items   = document.querySelectorAll('[data-csb-idx]');
    var dots    = document.querySelectorAll('.csb-tips__nav-dot');
    var titleEl = document.getElementById('csb-active-title');
    var linkEl  = document.getElementById('csb-active-link');

    function activate(idx) {
        current = (idx + titles.length) % titles.length;
        items.forEach(function (el) {
            if (el.classList.contains('csb-tips__nav-dot')) return;
            var i = parseInt(el.getAttribute('data-csb-idx'), 10);
            el.classList.toggle('csb-tips__list-item--active', i === current);
        });
        dots.forEach(function (d) {
            var i = parseInt(d.getAttribute('data-csb-idx'), 10);
            d.classList.toggle('csb-tips__nav-dot--active', i === current);
        });
        if (titleEl) titleEl.textContent = titles[current];
        if (linkEl)  linkEl.href = urls[current];
    }

    items.forEach(function (el) {
        el.addEventListener('click', function () {
            activate(parseInt(el.getAttribute('data-csb-idx'), 10));
        });
    });

    var prev = document.getElementById('csb-prev');
    var next = document.getElementById('csb-next');
    if (prev) prev.addEventListener('click', function () { activate(current - 1); });
    if (next) next.addEventListener('click', function () { activate(current + 1); });
}());
