/* ==========================================================================
   Tienda · núcleo (se carga en TODAS las páginas desde el layout)
   - Mini-carrito lateral (fuente: /carrito/resumen/ y el objeto "cart" de las respuestas)
   - Agregar al carrito por AJAX desde cualquier página (abre el mini-carrito)
   - Favoritos (corazón) sin recargar y contador del encabezado
   - Ícono del carrito del encabezado: abre el mini-carrito (sin JS va a /carrito/)
   Los textos llegan traducidos en <script id="shop-texts"> (JSON); el contenido del
   servidor se inserta siempre con textContent. Expone window.SHOP para shop.js.
   ========================================================================== */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var T = {};
  try { T = JSON.parse(($('#shop-texts') || {}).textContent || '{}'); } catch (err) { T = {}; }
  var URLS = T.urls || {};
  function t(key, vars) {
    var s = T[key] || (window.APP && window.APP.t && window.APP.t[key]) || '';
    if (vars) { Object.keys(vars).forEach(function (k) { s = s.split('{' + k + '}').join(vars[k]); }); }
    return s;
  }
  function csrf() { return (window.APP && window.APP.csrf) || (($('input[name=_token]') || {}).value) || ''; }
  function toast(msg, type) { if (msg && window.APP && window.APP.toast) { window.APP.toast(msg, type || 'success'); } }
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canFetch = !!(window.fetch && window.FormData);

  /** POST con respuesta JSON. Resuelve {status, data}; rechaza si no hay red o la respuesta no es JSON. */
  function post(url, body) {
    if (!(body instanceof FormData)) {
      var fd = new FormData();
      Object.keys(body || {}).forEach(function (k) { fd.append(k, body[k]); });
      body = fd;
    }
    if (!body.has('_token')) { body.append('_token', csrf()); }
    return fetch(url, {
      method: 'POST', body: body, credentials: 'same-origin',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-Token': csrf() }
    }).then(function (res) {
      return res.json().then(function (data) { return { status: res.status, data: data || {} }; });
    });
  }
  function getJson(url) {
    return fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); });
  }

  function setLoading(btn, on) {
    if (!btn) { return; }
    btn.classList.toggle('is-loading', on);
    btn.disabled = on;
    if (on) { btn.setAttribute('aria-busy', 'true'); } else { btn.removeAttribute('aria-busy'); }
  }

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) { n.className = cls; }
    if (text !== undefined && text !== null) { n.textContent = text; }
    return n;
  }
  function svgIcon(name) {
    var ns = 'http://www.w3.org/2000/svg';
    var svg = document.createElementNS(ns, 'svg');
    svg.setAttribute('class', 'icon');
    svg.setAttribute('aria-hidden', 'true');
    var use = document.createElementNS(ns, 'use');
    use.setAttribute('href', (URLS.icons || '') + '#' + name);
    svg.appendChild(use);
    return svg;
  }

  function updateCartCount(n) { if (window.APP && window.APP.updateCartCount) { window.APP.updateCartCount(n); } }
  function updateWishCount(n) {
    $$('[data-wish-count]').forEach(function (c) {
      c.textContent = n > 0 ? n : '';
      c.setAttribute('data-count', n);
      c.classList.remove('bump'); void c.offsetWidth; c.classList.add('bump');
    });
  }

  /* -------------------------------------------------------------- Foco atrapado en paneles */
  var FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type=hidden]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
  function trapFocus(panel, e) {
    if (e.key !== 'Tab') { return; }
    var items = $$(FOCUSABLE, panel).filter(function (n) { return n.offsetParent !== null || n === document.activeElement; });
    if (!items.length) { e.preventDefault(); return; }
    var first = items[0], last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  }
  var openPanels = 0;
  function lockScroll(on) {
    openPanels = Math.max(0, openPanels + (on ? 1 : -1));
    document.documentElement.style.overflow = openPanels ? 'hidden' : '';
  }

  /* ================================================================ Mini-carrito */
  var MiniCart = (function () {
    var panel = null, backdrop = null, opener = null, timers = {}, isOpen = false;
    var refs = {};

    function build() {
      if (panel) { return; }
      backdrop = el('div', 'mc-backdrop');
      backdrop.hidden = true;
      backdrop.addEventListener('click', close);
      panel = el('aside', 'mc');
      panel.id = 'mini-carrito';
      panel.hidden = true;
      panel.setAttribute('role', 'dialog');
      panel.setAttribute('aria-modal', 'true');
      panel.setAttribute('aria-labelledby', 'mc-title');
      panel.tabIndex = -1;

      var head = el('div', 'mc-head');
      var h = el('h2', null, t('cartTitle'));
      h.id = 'mc-title';
      refs.count = el('small');
      h.appendChild(refs.count);
      var x = el('button', 'icon-btn mc-close');
      x.type = 'button';
      x.setAttribute('aria-label', t('closeCart'));
      x.appendChild(svgIcon('close'));
      x.addEventListener('click', close);
      head.appendChild(h); head.appendChild(x);

      refs.free = el('div', 'mc-free');
      refs.free.hidden = true;
      refs.freeText = el('p');
      var bar = el('div', 'free-ship-bar');
      bar.setAttribute('role', 'progressbar');
      bar.setAttribute('aria-valuemin', '0');
      bar.setAttribute('aria-valuemax', '100');
      refs.freeBar = bar;
      refs.freeFill = el('span');
      bar.appendChild(refs.freeFill);
      refs.free.appendChild(refs.freeText); refs.free.appendChild(bar);

      refs.body = el('div', 'mc-body');
      refs.msg = el('p', 'mc-msg');
      refs.msg.hidden = true;
      refs.msg.setAttribute('role', 'status');
      refs.lines = el('ul', 'mc-lines');
      refs.empty = el('div', 'mc-empty');
      refs.empty.hidden = true;
      refs.empty.appendChild(svgIcon('bag'));
      refs.empty.appendChild(el('h3', null, t('emptyCart')));
      refs.empty.appendChild(el('p', 'small', t('emptyCartText')));
      var go = el('a', 'btn', t('goShop'));
      go.href = URLS.shop || '/tienda/';
      refs.empty.appendChild(go);
      refs.loading = el('p', 'mc-loading', t('loading'));
      refs.body.appendChild(refs.msg); refs.body.appendChild(refs.loading); refs.body.appendChild(refs.lines); refs.body.appendChild(refs.empty);

      refs.foot = el('div', 'mc-foot');
      refs.foot.hidden = true; // hasta tener los datos del carrito
      var rowSub = el('div', 'summary-row');
      rowSub.appendChild(el('span', null, t('subtotal')));
      refs.subtotal = el('strong');
      rowSub.appendChild(refs.subtotal);
      refs.savingsRow = el('div', 'summary-row small');
      refs.savingsRow.appendChild(el('span', null, t('savings')));
      refs.savings = el('span', 'discount');
      refs.savingsRow.appendChild(refs.savings);
      var note = el('p', 'mc-note', t('cartNote'));
      var actions = el('div', 'mc-actions');
      var view = el('a', 'btn btn-outline', t('viewCart'));
      view.href = URLS.cart || '/carrito/';
      var pay = el('a', 'btn', t('checkout'));
      pay.href = URLS.checkout || '/finalizar-compra/';
      actions.appendChild(view); actions.appendChild(pay);
      refs.foot.appendChild(rowSub); refs.foot.appendChild(refs.savingsRow); refs.foot.appendChild(note); refs.foot.appendChild(actions);

      panel.appendChild(head); panel.appendChild(refs.free); panel.appendChild(refs.body); panel.appendChild(refs.foot);
      document.body.appendChild(backdrop);
      document.body.appendChild(panel);

      panel.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { e.stopPropagation(); close(); return; }
        trapFocus(panel, e);
      });
      panel.addEventListener('click', onClick);
      panel.addEventListener('change', onChange);
    }

    function lineNode(l) {
      var li = el('li', 'mc-line');
      li.setAttribute('data-id', l.id);
      var a = el('a');
      a.href = l.url;
      a.tabIndex = -1;
      a.setAttribute('aria-hidden', 'true');
      var img = el('img');
      img.src = l.image; img.alt = ''; img.width = 72; img.height = 72; img.loading = 'lazy';
      a.appendChild(img);
      var info = el('div', 'mc-line-info');
      var name = el('a', 'mc-line-name', l.name);
      name.href = l.url;
      var price = el('span', 'mc-line-price', l.price);
      if (l.on_sale && l.compare_price) { price.appendChild(el('s', null, l.compare_price)); }
      if (l.type === 'servicio') { price.appendChild(document.createTextNode(' · ' + t('package'))); }
      var row = el('div', 'mc-line-row');
      var qty = el('div', 'qty qty-sm');
      var minus = el('button'); minus.type = 'button'; minus.setAttribute('data-mc-step', '-1'); minus.setAttribute('aria-label', t('decrease')); minus.appendChild(svgIcon('minus'));
      var input = el('input'); input.type = 'number'; input.min = '1'; input.max = String(l.max); input.value = String(l.quantity);
      input.setAttribute('inputmode', 'numeric'); input.setAttribute('aria-label', t('qty') + ': ' + l.name); input.setAttribute('data-mc-qty', l.id);
      var plus = el('button'); plus.type = 'button'; plus.setAttribute('data-mc-step', '1'); plus.setAttribute('aria-label', t('increase')); plus.appendChild(svgIcon('plus'));
      qty.appendChild(minus); qty.appendChild(input); qty.appendChild(plus);
      var total = el('span', 'mc-line-total', l.line_total);
      var rm = el('button', 'mc-remove'); rm.type = 'button'; rm.setAttribute('data-mc-remove', l.id);
      rm.setAttribute('aria-label', t('removeItem', { producto: l.name })); rm.appendChild(svgIcon('trash'));
      row.appendChild(qty); row.appendChild(total); row.appendChild(rm);
      info.appendChild(name); info.appendChild(price); info.appendChild(row);
      li.appendChild(a); li.appendChild(info);
      return li;
    }

    function render(cart) {
      build();
      if (!cart) { return; }
      refs.loading.hidden = true;
      refs.count.textContent = cart.count ? '(' + (cart.count === 1 ? t('itemsOne') : t('itemsMany', { n: cart.count })) + ')' : '';
      var focusedId = document.activeElement && panel.contains(document.activeElement) ? document.activeElement.getAttribute('data-mc-qty') : null;
      refs.lines.textContent = '';
      (cart.lines || []).forEach(function (l) { refs.lines.appendChild(lineNode(l)); });
      if (focusedId) { var again = $('[data-mc-qty="' + focusedId + '"]', panel); if (again) { again.focus(); } }
      var empty = !cart.lines || !cart.lines.length;
      refs.empty.hidden = !empty;
      refs.foot.hidden = empty;
      refs.subtotal.textContent = cart.subtotal || '';
      refs.savingsRow.hidden = !(cart.savings_value > 0);
      refs.savings.textContent = cart.savings || '';
      var fs = cart.free_shipping;
      refs.free.hidden = !fs || empty;
      if (fs) {
        refs.freeText.textContent = fs.message;
        refs.freeFill.style.width = Math.max(0, Math.min(100, fs.percent)) + '%';
        refs.freeBar.setAttribute('aria-valuenow', fs.percent);
      }
      updateCartCount(cart.count);
    }

    function message(text, ok) {
      if (!refs.msg) { return; }
      refs.msg.textContent = text || '';
      refs.msg.className = 'mc-msg' + (ok ? ' is-ok' : '');
      refs.msg.hidden = !text;
    }

    function open(from) {
      build();
      opener = from || document.activeElement;
      if (isOpen) { return; }
      isOpen = true;
      backdrop.hidden = false; panel.hidden = false;
      lockScroll(true);
      requestAnimationFrame(function () { backdrop.classList.add('is-open'); panel.classList.add('is-open'); });
      setTimeout(function () { var c = $('.mc-close', panel); if (c) { c.focus(); } }, reduceMotion ? 0 : 60);
    }
    function close() {
      if (!isOpen) { return; }
      isOpen = false;
      backdrop.classList.remove('is-open'); panel.classList.remove('is-open');
      lockScroll(false);
      setTimeout(function () { if (!isOpen) { backdrop.hidden = true; panel.hidden = true; } }, reduceMotion ? 0 : 320);
      message('');
      if (opener && document.body.contains(opener) && opener.focus) { opener.focus(); }
    }

    function sendQty(id, qty) {
      refs.body.setAttribute('aria-busy', 'true');
      var body = {}; body['cantidades[' + id + ']'] = qty;
      post(URLS.cartUpdate, body).then(function (r) {
        if (r.data.cart) { render(r.data.cart); }
        if (!r.data.ok) { message(r.data.message || t('genericError'), false); }
      }).catch(function () { message(t('networkError'), false); })
        .then(function () { refs.body.removeAttribute('aria-busy'); });
    }
    function onChange(e) {
      var input = e.target.closest('[data-mc-qty]');
      if (!input) { return; }
      var id = input.getAttribute('data-mc-qty');
      var max = parseInt(input.max, 10) || 99;
      var v = Math.max(1, Math.min(max, parseInt(input.value, 10) || 1));
      input.value = v;
      clearTimeout(timers[id]);
      timers[id] = setTimeout(function () { sendQty(id, v); }, 450);
    }
    function onClick(e) {
      var step = e.target.closest('[data-mc-step]');
      if (step) {
        var input = $('input', step.parentNode);
        var max = parseInt(input.max, 10) || 99;
        var v = (parseInt(input.value, 10) || 1) + parseInt(step.getAttribute('data-mc-step'), 10);
        if (v > max) { message(t('maxReached', { n: max }), false); return; }
        if (v < 1) { return; }
        input.value = v;
        input.dispatchEvent(new Event('change', { bubbles: true }));
        return;
      }
      var rm = e.target.closest('[data-mc-remove]');
      if (rm) {
        var li = rm.closest('.mc-line');
        if (li) { li.style.opacity = '.4'; }
        post(URLS.cartRemove, { producto: rm.getAttribute('data-mc-remove') }).then(function (r) {
          if (r.data.cart) { render(r.data.cart); }
          var focusTarget = $('[data-mc-remove]', panel) || $('.mc-close', panel);
          if (focusTarget) { focusTarget.focus(); }
        }).catch(function () { if (li) { li.style.opacity = ''; } message(t('networkError'), false); });
      }
    }

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen) { close(); } });

    return {
      render: render, open: open, close: close, message: message,
      load: function () { return getJson(URLS.cartSummary).then(function (d) { if (d && d.cart) { render(d.cart); } return d; }); }
    };
  })();
  window.APP = window.APP || {};
  window.APP.miniCart = MiniCart;

  /* ================================================================ Agregar al carrito */
  // En captura: se adelanta al manejador de main.js (que respeta defaultPrevented) y lo reemplaza
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('[data-add-to-cart]') || !canFetch || !URLS.cart) { return; }
    var sub = e.submitter || null;
    if ((sub && sub.hasAttribute('data-buy-now')) || form.hasAttribute('data-buying')) { return; } // "Comprar ahora": POST normal
    e.preventDefault();
    var btn = sub && sub.tagName === 'BUTTON' ? sub : $('button[type=submit]:not([data-buy-now])', form);
    setLoading(btn, true);
    post(form.action, new FormData(form)).then(function (r) {
      var d = r.data;
      if (d.cart) { MiniCart.render(d.cart); } else if (typeof d.count !== 'undefined') { updateCartCount(d.count); }
      if (d.ok) {
        MiniCart.open(btn);
        MiniCart.message(d.message || t('added'), true);
        if (typeof window.fbq === 'function') { window.fbq('track', 'AddToCart'); }
      } else {
        toast(d.message || t('addError'), 'error');
      }
    }).catch(function () {
      form.submit();
    }).then(function () { setLoading(btn, false); });
  }, true);

  /* ================================================================ Favoritos */
  function syncWish(productId, active) {
    $$('[data-wish] input[name=producto][value="' + productId + '"]').forEach(function (inp) {
      var b = $('button', inp.form);
      if (!b) { return; }
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
      b.setAttribute('aria-label', b.getAttribute(active ? 'data-label-on' : 'data-label-off'));
      b.setAttribute('title', b.getAttribute(active ? 'data-title-on' : 'data-title-off'));
    });
  }
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('[data-wish]') || !canFetch) { return; }
    e.preventDefault();
    var btn = $('button', form);
    var id = (form.elements.producto || {}).value;
    if (btn.classList.contains('is-busy')) { return; }
    btn.classList.add('is-busy');
    post(form.action, new FormData(form)).then(function (r) {
      var d = r.data;
      if (!d.ok) { toast(d.message || t('genericError'), 'error'); return; }
      syncWish(id, d.active);
      updateWishCount(d.count);
      if (!reduceMotion) { btn.classList.remove('pop'); void btn.offsetWidth; btn.classList.add('pop'); }
      toast(d.message, 'success');
      var page = $('[data-wish-page]');
      if (page && !d.active) {
        var card = form.closest('.product-card');
        if (card) {
          card.classList.add('is-removing');
          setTimeout(function () {
            card.remove();
            var left = $$('.product-card', page).length;
            var count = $('[data-wish-page-count]', page);
            if (count) { count.textContent = left === 1 ? t('savedOne') : t('savedMany', { n: left }); count.hidden = !left; }
            var empty = $('[data-wish-empty]', page);
            if (empty) { empty.hidden = left > 0; }
            var grid = $('.wish-grid', page);
            if (grid && !left) { grid.remove(); }
          }, reduceMotion ? 0 : 300);
        }
      }
    }).catch(function () { form.submit(); })
      .then(function () { btn.classList.remove('is-busy'); });
  });

  /* ================================================================ Botones con indicador al enviar (POST normales) */
  document.addEventListener('submit', function (e) {
    if (e.defaultPrevented) { return; }
    var sub = e.submitter;
    if (sub && sub.hasAttribute('data-submit-loading')) {
      setTimeout(function () { sub.classList.add('is-loading'); sub.setAttribute('aria-busy', 'true'); }, 0);
    }
  });
  // Al volver con el botón "atrás" (bfcache) los botones no deben quedar cargando
  window.addEventListener('pageshow', function () {
    $$('.is-loading[aria-busy]').forEach(function (b) { b.classList.remove('is-loading'); b.removeAttribute('aria-busy'); b.disabled = false; });
  });

  /* ================================================================ Compra directa y encabezado */
  // "Comprar ahora" hace POST normal (va al checkout): se marca el formulario para no interceptarlo
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-add-to-cart] [data-buy-now]');
    if (b) { b.closest('[data-add-to-cart]').setAttribute('data-buying', '1'); }
  });
  document.addEventListener('invalid', function (e) {
    var f = e.target && e.target.form;
    if (f && f.hasAttribute('data-buying')) { f.removeAttribute('data-buying'); }
  }, true);
  // El ícono del carrito abre el panel (en carrito y checkout sigue siendo un enlace normal)
  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-minicart-toggle]');
    if (!a || !canFetch || !URLS.cartSummary || document.body.classList.contains('is-checkout')) { return; }
    if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
    e.preventDefault();
    MiniCart.open(a);
    MiniCart.load().catch(function () { window.location.href = a.href; });
  });

  /* ================================================================ Volver a comprar (pedido y "Mis pedidos") */
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.matches || !form.matches('[data-reorder]') || !canFetch || !URLS.cart) { return; }
    e.preventDefault();
    var btn = $('button[type=submit]', form);
    setLoading(btn, true);
    post(form.action, new FormData(form)).then(function (r) {
      var d = r.data;
      if (d.cart) { MiniCart.render(d.cart); }
      if (d.ok) { MiniCart.open(btn); MiniCart.message(d.message, true); }
      else { toast(d.message || t('genericError'), 'error'); }
    }).catch(function () { form.submit(); })
      .then(function () { setLoading(btn, false); });
  });

  window.SHOP = {
    $: $, $$: $$, t: t, toast: toast, post: post, getJson: getJson, setLoading: setLoading, el: el, svgIcon: svgIcon,
    updateCartCount: updateCartCount, trapFocus: trapFocus, lockScroll: lockScroll, MiniCart: MiniCart,
    URLS: URLS, reduceMotion: reduceMotion, canFetch: canFetch
  };
})();
