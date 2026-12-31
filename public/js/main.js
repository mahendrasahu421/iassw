/* =====================================================
   IASSW AIETS – main.js
   Place in: public/js/main.js
   ===================================================== */
(function () {
  'use strict';

  var MOBILE_BP = 1180;
  var isMobile = function () { return window.innerWidth <= MOBILE_BP; };

  var nav      = document.getElementById('nav');
  var burger   = document.getElementById('burger');
  var items    = document.querySelectorAll('.nav__item.has-sub');
  var drawer   = document.getElementById('drawer');
  var overlay  = document.getElementById('drawerOverlay');
  var dBody    = document.getElementById('drawerBody');
  var dClose   = document.getElementById('drawerClose');

  /* ---------- 1. Desktop: hover handled by CSS, JS only adds a tiny close-delay
                    so the submenu doesn't flicker when mouse crosses the gap ---------- */
  var timers = new WeakMap();
  items.forEach(function (li) {
    li.addEventListener('mouseenter', function () {
      if (isMobile()) return;
      clearTimeout(timers.get(li));
      items.forEach(function (o) { if (o !== li) o.classList.remove('open'); });
      li.classList.add('open');
    });
    li.addEventListener('mouseleave', function () {
      if (isMobile()) return;
      timers.set(li, setTimeout(function () { li.classList.remove('open'); }, 120));
    });

    /* ---------- 2. Mobile: tap parent link to open/close its submenu ---------- */
    li.querySelector(':scope > a').addEventListener('click', function (e) {
      if (!isMobile()) return;
      var href = this.getAttribute('href');
      if (!li.classList.contains('open')) {          // 1st tap -> open
        e.preventDefault();
        items.forEach(function (o) { o.classList.remove('open'); });
        li.classList.add('open');
      } else if (!href || href === '#') {            // dummy link -> toggle close
        e.preventDefault();
        li.classList.remove('open');
      }                                              // real link, 2nd tap -> go to page
    });

    /* keyboard: Esc closes submenu */
    li.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { li.classList.remove('open'); li.querySelector('a').focus(); }
    });
  });

  /* ---------- 3. Burger ---------- */
  function openDrawer() {
    drawer.classList.add('open'); overlay.classList.add('open');
    drawer.setAttribute('aria-hidden', 'false');
    burger.setAttribute('aria-expanded', 'true');
    document.body.classList.add('lock');
  }
  function closeDrawer() {
    drawer.classList.remove('open'); overlay.classList.remove('open');
    drawer.setAttribute('aria-hidden', 'true');
    burger.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('lock');
  }

  if (burger) {
    burger.addEventListener('click', function () {
      if (isMobile()) {                       // mobile -> slide-down nav
        var open = nav.classList.toggle('open');
        burger.setAttribute('aria-expanded', open);
        burger.textContent = open ? '✕' : '☰';
      } else if (drawer) {                    // desktop -> side drawer
        drawer.classList.contains('open') ? closeDrawer() : openDrawer();
      }
    });
  }
  if (dClose)  dClose.addEventListener('click', closeDrawer);
  if (overlay) overlay.addEventListener('click', closeDrawer);

  /* ---------- 4. Build drawer accordion from the main menu (single source of truth) ---------- */
  if (dBody) {
    items.forEach(function (li) {
      var title = li.querySelector(':scope > a').textContent.trim();
      var wrap = document.createElement('div');
      wrap.className = 'dr-item';

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = title;

      var sub = document.createElement('div');
      sub.className = 'dr-sub';
      li.querySelectorAll('.sub a').forEach(function (a) {
        var c = document.createElement('a');
        c.href = a.getAttribute('href');
        c.innerHTML = a.innerHTML;
        sub.appendChild(c);
      });

      btn.addEventListener('click', function () {
        var isOpen = wrap.classList.contains('open');
        dBody.querySelectorAll('.dr-item.open').forEach(function (o) {
          o.classList.remove('open'); o.querySelector('.dr-sub').style.maxHeight = 0;
        });
        if (!isOpen) { wrap.classList.add('open'); sub.style.maxHeight = sub.scrollHeight + 'px'; }
      });

      wrap.appendChild(btn); wrap.appendChild(sub); dBody.appendChild(wrap);
    });
  }

  /* ---------- 5. Close everything on outside click / Esc / resize ---------- */
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.nav__item')) items.forEach(function (o) { o.classList.remove('open'); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeDrawer(); });
  window.addEventListener('resize', function () {
    if (!isMobile()) {                        // back to desktop: reset mobile state
      nav.classList.remove('open');
      if (burger) burger.textContent = '☰';
    } else { closeDrawer(); }
    items.forEach(function (o) { o.classList.remove('open'); });
  });

  /* ---------- 6. Header shadow on scroll (small touch) ---------- */
  var header = document.getElementById('header');
  window.addEventListener('scroll', function () {
    header.style.boxShadow = window.scrollY > 10 ? '0 4px 14px rgba(0,0,0,.14)' : '';
  }, { passive: true });
})();

/* ===== page widgets (filters, FAQ accordion) ===== */
(function () {
  document.querySelectorAll('[data-filter]').forEach(function (g) {
    var box = document.querySelector(g.dataset.filter);
    g.addEventListener('click', function (e) {
      var b = e.target.closest('button'); if (!b || !box) return;
      g.querySelectorAll('button').forEach(function (x) { x.classList.toggle('on', x === b); });
      box.querySelectorAll('[data-t]').forEach(function (c) {
        c.style.display = (b.dataset.f === 'all' || c.dataset.t === b.dataset.f) ? '' : 'none';
      });
    });
  });
  document.querySelectorAll('.fq button').forEach(function (b) {
    b.addEventListener('click', function () {
      var li = b.parentElement, was = li.classList.contains('open');
      li.parentElement.querySelectorAll('.fq.open').forEach(function (o) { o.classList.remove('open'); });
      if (!was) li.classList.add('open');
    });
  });

  /* ---------- News cards multi-image switcher ---------- */
  document.querySelectorAll('.feat .img[data-images]').forEach(function (el) {
    var raw = el.getAttribute('data-images') || '';
    var list = raw.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
    if (list.length <= 1) return;
    var idx = 0;
    setInterval(function () {
      idx = (idx + 1) % list.length;
      el.style.backgroundImage = "url('" + list[idx] + "')";
    }, 4500);
  });
})();
