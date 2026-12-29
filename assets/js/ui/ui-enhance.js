/**
 * Mejoras visuales sin dependencias (no toca la lógica de negocio):
 *  - Reveal con IntersectionObserver (fallback y prefers-reduced-motion).
 *  - Chips de categoría derivados de los productos ya cargados (filtro solo en el cliente).
 *  - Resaltado del método de pago elegido en checkout (fallback para navegadores sin :has()).
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var io = null;

    function show(el) {
        el.classList.add('is-visible');
    }

    function initReveal() {
        if (!('IntersectionObserver' in window) || reduceMotion) {
            return;
        }
        io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    show(e.target);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
    }

    function observe(el) {
        if (io) {
            io.observe(el);
        } else {
            show(el);
        }
    }

    function revealAll() {
        var nodes = document.querySelectorAll('.reveal');
        for (var i = 0; i < nodes.length; i++) {
            if (!nodes[i].classList.contains('is-visible')) {
                observe(nodes[i]);
            }
        }
    }

    /* Red de seguridad: nada debe quedar invisible si algo falla */
    function failSafe() {
        setTimeout(function () {
            var nodes = document.querySelectorAll('.reveal:not(.is-visible)');
            for (var i = 0; i < nodes.length; i++) {
                show(nodes[i]);
            }
        }, 2500);
    }

    /* ---------- Chips de categoría ---------- */
    var activeCat = '';

    function applyFilter(grid) {
        var cols = grid.children;
        for (var i = 0; i < cols.length; i++) {
            var cat = cols[i].getAttribute('data-cat') || '';
            if (!activeCat || cat === activeCat) {
                cols[i].removeAttribute('hidden');
            } else {
                cols[i].setAttribute('hidden', '');
            }
        }
    }

    function makeChip(label, value, pressed) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'cat-chip';
        b.setAttribute('data-value', value);
        b.setAttribute('aria-pressed', pressed ? 'true' : 'false');
        b.textContent = label;
        return b;
    }

    function buildChips(grid) {
        var host = document.getElementById('cat-chips');
        if (!host) { return; }
        var seen = {};
        var cats = [];
        for (var i = 0; i < grid.children.length; i++) {
            var c = grid.children[i].getAttribute('data-cat');
            if (c && !seen[c]) {
                seen[c] = true;
                cats.push(c);
            }
        }
        host.innerHTML = '';
        activeCat = '';
        if (cats.length < 2) {
            host.hidden = true;
            return;
        }
        host.hidden = false;
        host.appendChild(makeChip('Todas', '', true));
        cats.forEach(function (c) { host.appendChild(makeChip(c, c, false)); });
    }

    function initChips(grid) {
        var host = document.getElementById('cat-chips');
        if (!host) { return; }
        host.addEventListener('click', function (ev) {
            var chip = ev.target.closest ? ev.target.closest('.cat-chip') : null;
            if (!chip) { return; }
            activeCat = chip.getAttribute('data-value') || '';
            var chips = host.querySelectorAll('.cat-chip');
            for (var i = 0; i < chips.length; i++) {
                chips[i].setAttribute('aria-pressed', chips[i] === chip ? 'true' : 'false');
            }
            applyFilter(grid);
        });
    }

    function onGridRendered(grid) {
        var cols = grid.children;
        for (var i = 0; i < cols.length; i++) {
            if (!cols[i].classList.contains('reveal')) {
                cols[i].classList.add('reveal');
                cols[i].style.setProperty('--d', Math.min(i, 8) * 60 + 'ms');
                observe(cols[i]);
            }
        }
        buildChips(grid);
    }

    function initGrid() {
        var grid = document.getElementById('prods_availables');
        if (!grid) { return; }
        initChips(grid);
        if (grid.children.length) {
            onGridRendered(grid);
        }
        if ('MutationObserver' in window) {
            new MutationObserver(function () { onGridRendered(grid); }).observe(grid, { childList: true });
        }
    }

    /* ---------- Método de pago (checkout) ---------- */
    function initPayment() {
        var radios = document.querySelectorAll('input[name="metodo_pago"]');
        if (!radios.length) { return; }
        function sync() {
            for (var i = 0; i < radios.length; i++) {
                var item = radios[i].closest ? radios[i].closest('.payment-item') : null;
                if (item) { item.classList.toggle('is-selected', radios[i].checked); }
            }
        }
        for (var i = 0; i < radios.length; i++) {
            radios[i].addEventListener('change', sync);
        }
        sync();
    }

    function init() {
        initReveal();
        initGrid();
        revealAll();
        initPayment();
        failSafe();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
