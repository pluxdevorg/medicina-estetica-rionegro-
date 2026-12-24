/* ==========================================================================
   Medicina Estética Rionegro · interacción del sitio (sin dependencias)
   ========================================================================== */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  // Textos traducidos que envía el servidor (español / inglés)
  var T = (window.APP && window.APP.t) || {};
  var t = function (key, fallback) { return T[key] || fallback; };

  /* ------------------------------------------------------------ Avisos */
  function toast(message, type) {
    var box = $('.alerts');
    if (!box) {
      box = document.createElement('div');
      box.className = 'alerts';
      box.setAttribute('role', 'status');
      box.setAttribute('aria-live', 'polite');
      document.body.appendChild(box);
    }
    var el = document.createElement('div');
    el.className = 'alert alert-' + (type || 'success');
    el.setAttribute('data-alert', '');
    var span = document.createElement('span');
    span.textContent = message;
    var close = document.createElement('button');
    close.type = 'button';
    close.setAttribute('aria-label', t('close', 'Cerrar'));
    close.setAttribute('data-alert-close', '');
    close.innerHTML = '&times;';
    el.appendChild(span);
    el.appendChild(close);
    box.appendChild(el);
    autoDismiss(el);
  }

  function autoDismiss(el) {
    setTimeout(function () {
      el.style.transition = 'opacity .4s ease, transform .4s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-8px)';
      setTimeout(function () { el.remove(); }, 450);
    }, 6000);
  }

  $$('[data-alert]').forEach(autoDismiss);
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-alert-close]');
    if (btn) { btn.closest('[data-alert]').remove(); }
  });

  /* ------------------------------------------------------------ Header fijo */
  var header = $('[data-header]');
  var spacer = null;
  var transparent = document.body.classList.contains('has-transparent-header');
  var backTop = $('[data-back-to-top]');

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) {
      var stuck = y > 180;
      if (stuck && !header.classList.contains('is-stuck')) {
        if (!transparent) {
          spacer = spacer || document.createElement('div');
          spacer.style.height = header.offsetHeight + 'px';
          header.parentNode.insertBefore(spacer, header);
        }
        header.classList.add('is-stuck');
      } else if (!stuck && header.classList.contains('is-stuck')) {
        header.classList.remove('is-stuck');
        if (spacer && spacer.parentNode) { spacer.parentNode.removeChild(spacer); }
      }
    }
    if (backTop) { backTop.classList.toggle('is-visible', y > 700); }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (backTop) {
    backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  /* ------------------------------------------------------------ Menú móvil */
  var nav = $('[data-nav]');
  var backdrop = $('.nav-backdrop');
  function toggleNav(open) {
    if (!nav) { return; }
    var wasOpen = nav.classList.contains('is-open');
    nav.classList.toggle('is-open', open);
    if (backdrop) { backdrop.classList.toggle('is-open', open); }
    document.body.style.overflow = open ? 'hidden' : '';
    $$('[data-nav-open]').forEach(function (b) { b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
    // Foco al botón de cerrar al abrir, y de vuelta al botón del menú al cerrar
    if (open) {
      var closeBtn = $('.nav-close', nav);
      if (closeBtn) { setTimeout(function () { closeBtn.focus(); }, 50); }
    } else if (wasOpen) {
      var toggle = $('[data-nav-open]');
      if (toggle) { toggle.focus(); }
    }
  }
  $$('[data-nav-open]').forEach(function (b) { b.addEventListener('click', function () { toggleNav(true); }); });
  $$('[data-nav-close]').forEach(function (b) { b.addEventListener('click', function () { toggleNav(false); }); });
  // Submenú de servicios en el menú móvil: plegado por defecto (el menú quedaba muy largo)
  $$('[data-submenu-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var li = b.closest('li');
      var open = !li.classList.contains('is-open');
      li.classList.toggle('is-open', open);
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  /* ------------------------------------------------------------ Buscador */
  var searchPanel = $('[data-search-panel]');
  function toggleSearch(open) {
    if (!searchPanel) { return; }
    searchPanel.classList.toggle('is-open', open);
    document.body.style.overflow = open ? 'hidden' : '';
    if (open) { setTimeout(function () { var i = $('input', searchPanel); if (i) { i.focus(); } }, 100); }
  }
  $$('[data-search-open]').forEach(function (b) { b.addEventListener('click', function () { toggleSearch(true); }); });
  $$('[data-search-close]').forEach(function (b) { b.addEventListener('click', function () { toggleSearch(false); }); });
  if (searchPanel) {
    searchPanel.addEventListener('click', function (e) { if (e.target === searchPanel) { toggleSearch(false); } });
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { toggleSearch(false); toggleNav(false); }
  });

  /* ------------------------------------------------------------ Animaciones al hacer scroll */
  var animateOnce = function (selector, cb, root) {
    var items = $$(selector, root);
    if (!items.length) { return; }
    if (!('IntersectionObserver' in window)) { items.forEach(cb); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { cb(entry.target); io.unobserve(entry.target); }
      });
    // Se activa cuando el borde superior entra al 88 % de la pantalla. Con un umbral en porcentaje
    // los bloques muy altos (textos largos en celular) nunca llegaban a mostrarse.
    }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });
    items.forEach(function (el) { io.observe(el); });
  };

  // Se puede volver a llamar con un contenedor nuevo (contenido reemplazado por AJAX)
  function initAnimations(root) {
  animateOnce('.reveal', function (el) { el.classList.add('is-visible'); }, root);

  animateOnce('[data-count-to]', function (el) {
    var target = parseInt(el.getAttribute('data-count-to'), 10) || 0;
    var start = null;
    var duration = 1800;
    el.textContent = '0';
    function step(ts) {
      if (!start) { start = ts; }
      var p = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased).toLocaleString(window.APP && window.APP.lang === 'en' ? 'en-US' : 'es-CO');
      if (p < 1) { requestAnimationFrame(step); }
    }
    requestAnimationFrame(step);
  }, root);

  animateOnce('[data-width]', function (el) {
    el.style.width = el.getAttribute('data-width') + '%';
  }, root);
  }
  initAnimations(document);

  /* ------------------------------------------------------------ Pestañas */
  $$('[data-tabs]').forEach(function (wrap) {
    $$('[data-tab]', wrap).forEach(function (btn) {
      btn.addEventListener('click', function () {
        var name = btn.getAttribute('data-tab');
        $$('[data-tab]', wrap).forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        $$('[data-panel]', wrap).forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-panel') === name); });
      });
    });
  });

  /* ------------------------------------------------------------ Testimonios */
  $$('[data-slider]').forEach(function (slider) {
    var slides = $$('[data-slide]', slider);
    var dots = $$('[data-dot]', slider);
    if (slides.length < 2) { return; }
    var current = 0;
    var timer;
    function go(i) {
      current = (i + slides.length) % slides.length;
      slides.forEach(function (s, n) { s.classList.toggle('is-active', n === current); });
      dots.forEach(function (d, n) { d.classList.toggle('is-active', n === current); });
    }
    function play() { timer = setInterval(function () { go(current + 1); }, 7000); }
    dots.forEach(function (d) {
      d.addEventListener('click', function () { clearInterval(timer); go(parseInt(d.getAttribute('data-dot'), 10)); play(); });
    });
    play();
  });

  /* ------------------------------------------------------------ Reseñas de Google */
  // Se piden solo cuando el visitante se acerca a la sección: cada consulta cuenta
  // en el cupo mensual de Google. Si no llegan, se quedan los testimonios del panel.
  $$('[data-google-reviews]').forEach(function (section) {
    var load = function () {
      if (!window.fetch) { return; }
      fetch(section.getAttribute('data-google-reviews'), {
        headers: { 'Accept': 'application/json', 'X-CSRF-Token': (window.APP && window.APP.csrf) || '' },
        credentials: 'same-origin'
      }).then(function (res) { return res.json(); }).then(function (res) {
        if (!res || !res.ok || !res.html) { return; }
        $('[data-reviews-body]', section).innerHTML = res.html;
        section.classList.remove('is-pending');
        section.classList.add('has-google');
      }).catch(function () {});
    };
    if (!('IntersectionObserver' in window)) { load(); return; }
    var io = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) { io.disconnect(); load(); }
    }, { rootMargin: '400px 0px' });
    io.observe(section);
  });

  /* ------------------------------------------------------------ Buscador en vivo de servicios */
  $$('[data-live-search]').forEach(function (form) {
    var input = $('input[type=search]', form);
    var grid = $('[data-search-grid]');
    var empty = $('[data-search-empty]');
    if (!input || !grid) { return; }
    var normalize = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
    input.addEventListener('input', function () {
      var q = normalize(input.value.trim());
      var visible = 0;
      $$('[data-search-item]', grid).forEach(function (card) {
        var match = !q || normalize(card.getAttribute('data-search-item')).indexOf(q) !== -1;
        card.style.display = match ? '' : 'none';
        if (match) { visible++; card.classList.add('is-visible'); }
      });
      if (empty) { empty.classList.toggle('hidden', visible > 0); }
    });
  });

  /* ------------------------------------------------------------ Envío de formularios por AJAX */
  function postForm(form, extra) {
    var data = new FormData(form);
    if (extra) { Object.keys(extra).forEach(function (k) { data.append(k, extra[k]); }); }
    return fetch(form.action, {
      method: 'POST',
      body: data,
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    }).then(function (res) {
      return res.json().catch(function () { return { ok: false, message: t('genericError', 'Ocurrió un error. Intenta de nuevo.') }; });
    });
  }

  $$('[data-ajax-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.fetch || !window.FormData) { return; }
      e.preventDefault();
      var btn = $('button[type=submit]', form);
      var msg = $('[data-form-message]', form);
      if (btn) { btn.classList.add('is-loading'); btn.disabled = true; }
      postForm(form).then(function (res) {
        if (msg) {
          msg.textContent = res.message || '';
          msg.className = 'form-message ' + (res.ok ? 'is-ok' : 'is-error');
        }
        if (res.ok) { form.reset(); }
      }).catch(function () {
        if (msg) { msg.textContent = t('networkError', 'No pudimos enviar tu mensaje. Revisa tu conexión o escríbenos por WhatsApp.'); msg.className = 'form-message is-error'; }
      }).finally(function () {
        if (btn) { btn.classList.remove('is-loading'); btn.disabled = false; }
      });
    });
  });

  /* ------------------------------------------------------------ Carrito */
  function updateCartCount(count) {
    $$('[data-cart-count]').forEach(function (el) {
      el.textContent = count > 0 ? count : '';
      el.setAttribute('data-count', count);
      el.classList.remove('bump');
      void el.offsetWidth;
      el.classList.add('bump');
    });
  }

  // Helpers reutilizables desde otros scripts de página (p. ej. el mapa corporal)
  window.APP = window.APP || {};
  window.APP.toast = toast;
  window.APP.updateCartCount = updateCartCount;

  // "Agregar al carrito" ([data-add-to-cart]), el mini-carrito y los favoritos: assets/js/shop-core.js
  // (lo carga el layout en todas las páginas). Sin JS el formulario hace POST normal.

  // Botones +/- de cantidad
  document.addEventListener('click', function (e) {
    var minus = e.target.closest('[data-qty-minus]');
    var plus = e.target.closest('[data-qty-plus]');
    if (!minus && !plus) { return; }
    var input = $('input', (minus || plus).closest('[data-qty]'));
    if (!input) { return; }
    var min = parseInt(input.min || '0', 10);
    var max = parseInt(input.max || '99', 10);
    var val = parseInt(input.value || '0', 10) + (plus ? 1 : -1);
    input.value = Math.max(min, Math.min(max, val));
    input.dispatchEvent(new Event('change', { bubbles: true }));
  });

  // Carrito, checkout, galería de producto y filtros del catálogo: assets/js/shop.js (solo páginas de tienda).

  /* ------------------------------------------------------------ Varios */
  // Select que envía su formulario al cambiar (filtros de listados)
  document.addEventListener('change', function (e) {
    var sel = e.target;
    if (!sel.matches || !sel.matches('[data-autosubmit]') || !sel.form) { return; }
    sel.form.submit();
  });

  $$('[data-print]').forEach(function (btn) { btn.addEventListener('click', function () { window.print(); }); });

  $$('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = $('[data-copy-text]', btn.parentNode);
      if (!text || !navigator.clipboard) { return; }
      navigator.clipboard.writeText(text.textContent.trim()).then(function () { toast(t('couponCopied', 'Cupón copiado:') + ' ' + text.textContent.trim()); });
    });
  });
})();
