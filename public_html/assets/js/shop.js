/* ==========================================================================
   Tienda · páginas de tienda (catálogo, ficha, carrito, checkout, envíos, pedido).
   Depende de shop-core.js (window.SHOP), que el layout carga en todas las páginas.
   Mejora progresiva: sin JS todo funciona con POST/GET normales.
   ========================================================================== */
(function () {
  'use strict';
  var S = window.SHOP;
  if (!S) { return; }
  var $ = S.$, $$ = S.$$, t = S.t, toast = S.toast, post = S.post, setLoading = S.setLoading, el = S.el, svgIcon = S.svgIcon;
  var updateCartCount = S.updateCartCount, trapFocus = S.trapFocus, lockScroll = S.lockScroll, MiniCart = S.MiniCart;
  var URLS = S.URLS, reduceMotion = S.reduceMotion, canFetch = S.canFetch;
  /* ================================================================ Catálogo: filtros y cambio de resultados en el lugar
     Los enlaces y formularios del catálogo (Todo / Servicios / Productos, categorías, filtros, orden,
     búsqueda, chips y paginación) cambian los resultados SIN recargar la página ni saltar: se pide la
     misma URL, se reemplaza el contenido de #catalogo y se actualiza la dirección (con historial, así
     "atrás" funciona). Sin JS, o si algo falla, siguen siendo enlaces y formularios GET normales. */
  (function () {
    var section = document.getElementById('catalogo');
    if (!section || !$('[data-filters]', section)) { return; }
    var mq = window.matchMedia('(max-width: 1024px)');
    var open = false;
    var seq = 0;
    var canSwap = !!(canFetch && window.DOMParser && window.URL && window.URLSearchParams && window.history && history.pushState);

    /* ---- Panel de filtros (móvil y tablet). Eventos delegados: el contenido de la sección se reemplaza. */
    function panel() { return $('[data-filters]', section); }
    function setOpen(on, silent) {
      if (on === open) { return; }
      open = on;
      var p = panel(), backdrop = $('.sf-backdrop', section), openBtn = $('[data-filters-open]', section);
      if (p) { p.classList.toggle('is-open', on); }
      if (backdrop) { backdrop.hidden = !on; }
      if (openBtn) { openBtn.setAttribute('aria-expanded', on ? 'true' : 'false'); }
      lockScroll(on);
      if (!p) { return; }
      if (on) {
        p.setAttribute('role', 'dialog');
        p.setAttribute('aria-modal', 'true');
        setTimeout(function () { var c = $('[data-filters-close]', p); if (c) { c.focus(); } }, 50);
      } else {
        p.removeAttribute('role');
        p.removeAttribute('aria-modal');
        if (openBtn && !silent) { openBtn.focus(); }
      }
    }
    (mq.addEventListener ? mq.addEventListener.bind(mq, 'change') : mq.addListener.bind(mq))(function () { if (!mq.matches) { setOpen(false); } });

    /* ---- Navegación en el lugar */
    function isCatalog(url) {
      return url.origin === window.location.origin && /\/tienda\/(categoria\/[^\/]+\/)?$/.test(url.pathname);
    }
    /** URL que produciría un formulario GET, sin campos vacíos (dirección más limpia). */
    function formUrl(form) {
      var url = new URL(form.getAttribute('action') || window.location.href, window.location.href);
      var params = new URLSearchParams();
      new FormData(form).forEach(function (v, k) { if (typeof v === 'string' && v !== '') { params.append(k, v); } });
      url.search = params.toString();
      url.hash = '';
      return url;
    }
    /** Qué control tenía el foco, para devolvérselo al equivalente del contenido nuevo. */
    function focusKey() {
      var a = document.activeElement;
      if (!a || !section.contains(a)) { return null; }
      if (a.classList.contains('shop-type')) { return '.shop-type.is-active'; }
      if (a.id && a.id !== 'shop-q') { return '#' + a.id; }
      return null;
    }
    function scrollToResults() {
      var top = section.getBoundingClientRect().top;
      if (top >= 0) { return; } // el inicio del catálogo ya está a la vista: nada se mueve
      var header = $('[data-header]');
      var offset = (header && header.classList.contains('is-stuck') ? header.offsetHeight : 0) + 16;
      window.scrollTo({ top: Math.max(0, top + window.pageYOffset - offset), behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    function swap(doc, fresh, key) {
      // HTML de nuestro propio servidor: es el mismo que pintaría una carga normal de la página
      section.innerHTML = fresh.innerHTML;
      var hero = $('.page-hero'), newHero = doc.querySelector('.page-hero');
      if (hero && newHero && hero.innerHTML !== newHero.innerHTML) {
        hero.parentNode.replaceChild(document.importNode(newHero, true), hero);
      }
      if (doc.title) { document.title = doc.title; }
      section.classList.remove('is-swapping');
      section.removeAttribute('aria-busy');
      var results = $('.shop-results', section);
      if (results && !reduceMotion) {
        results.classList.add('is-entering');
        setTimeout(function () { results.classList.remove('is-entering'); }, 420);
      }
      var target = key ? $(key, section) : null;
      if (target) { try { target.focus({ preventScroll: true }); } catch (err) { /* navegador antiguo */ } }
    }
    function go(href, opts) {
      opts = opts || {};
      var target = new URL(href, window.location.href);
      target.hash = '';
      if (!canSwap) { window.location.href = target.href + '#catalogo'; return; }
      var my = ++seq;
      var key = opts.blur ? null : focusKey();
      if (opts.blur && document.activeElement && document.activeElement.blur) { document.activeElement.blur(); }
      setOpen(false, true);
      section.classList.add('is-swapping');
      section.setAttribute('aria-busy', 'true');
      var finalUrl = target.href;
      fetch(target.href, { credentials: 'same-origin', headers: { 'Accept': 'text/html' } })
        .then(function (r) {
          if (!r.ok) { throw new Error('http ' + r.status); }
          if (r.url) { finalUrl = r.url.split('#')[0]; }
          return r.text();
        })
        .then(function (html) {
          if (my !== seq) { return; } // llegó una respuesta vieja: ya se pidió otra cosa
          var doc = new DOMParser().parseFromString(html, 'text/html');
          var fresh = doc.getElementById('catalogo');
          if (!fresh || !fresh.querySelector('[data-filters]')) { throw new Error('sin catálogo'); }
          swap(doc, fresh, key);
          if (opts.push !== false && finalUrl !== window.location.href.split('#')[0]) {
            history.pushState({ shopCatalog: true }, '', finalUrl);
          }
          scrollToResults();
        })
        .catch(function () {
          if (my === seq) { window.location.href = target.href + '#catalogo'; } // respaldo: carga normal
        });
    }
    function submitForm(form) {
      var url = formUrl(form);
      if (canSwap && isCatalog(url)) { go(url.href, { blur: form.classList.contains('shop-search') }); return; }
      if (form.requestSubmit) { form.requestSubmit(); } else { form.submit(); }
    }

    section.addEventListener('click', function (e) {
      if (e.target.closest('[data-filters-open]')) { setOpen(true); return; }
      if (e.target.closest('[data-filters-close]')) { setOpen(false); return; }
      var a = e.target.closest('a[href]');
      if (!a || !canSwap || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || a.target === '_blank') { return; }
      var url = new URL(a.href, window.location.href);
      if (!isCatalog(url)) { return; }
      e.preventDefault();
      if (a.classList.contains('shop-type')) {
        // La pestaña elegida se marca de inmediato (su transición corre mientras llegan los resultados)
        $$('.shop-type', section).forEach(function (tab) {
          tab.classList.toggle('is-active', tab === a);
          if (tab === a) { tab.setAttribute('aria-current', 'true'); } else { tab.removeAttribute('aria-current'); }
        });
      }
      go(url.href);
    });
    section.addEventListener('keydown', function (e) {
      if (!open) { return; }
      if (e.key === 'Escape') { setOpen(false); return; }
      var p = panel();
      if (p && p.contains(e.target)) { trapFocus(p, e); }
    });
    section.addEventListener('change', function (e) {
      var field = e.target;
      if (!field.matches) { return; }
      if (field.matches('[data-shop-autosubmit]') && field.form) { submitForm(field.form); return; }
      // En escritorio los filtros de opción se aplican al instante; en el panel móvil, con "Aplicar"
      var form = field.closest('[data-filters-form]');
      if (form && !mq.matches && field.matches('input[type=radio], input[type=checkbox]')) { submitForm(form); }
    });
    section.addEventListener('submit', function (e) {
      var form = e.target;
      if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') { return; } // "agregar al carrito" y favoritos van por POST
      var url = formUrl(form);
      if (canSwap && isCatalog(url)) {
        e.preventDefault();
        go(url.href, { blur: form.classList.contains('shop-search') });
        return;
      }
      // Sin cambio en el lugar: no enviar campos vacíos (URL más limpia)
      $$('input[type=number]', form).forEach(function (i) { if (i.value === '') { i.disabled = true; } });
      $$('input[type=radio]:checked', form).forEach(function (i) { if (i.value === '') { i.disabled = true; } });
    });
    window.addEventListener('popstate', function () {
      if (canSwap && isCatalog(new URL(window.location.href))) { go(window.location.href, { push: false }); }
    });
  })();

  /* ================================================================ Ficha: galería */
  $$('[data-pd-gallery]').forEach(function (g) {
    var track = $('[data-pd-track]', g);
    var slides = $$('[data-pd-slide]', g);
    var thumbs = $$('[data-pd-thumb]', g);
    var counter = $('[data-pd-current]', g);
    if (!track || slides.length < 2) { return; }
    var current = 0;
    function go(i) {
      i = (i + slides.length) % slides.length;
      track.scrollTo({ left: i * track.clientWidth, behavior: reduceMotion ? 'auto' : 'smooth' });
    }
    function mark(i) {
      if (i === current) { return; }
      current = i;
      if (counter) { counter.textContent = String(i + 1); }
      thumbs.forEach(function (b, n) {
        b.classList.toggle('is-active', n === i);
        if (n === i) { b.setAttribute('aria-current', 'true'); } else { b.removeAttribute('aria-current'); }
      });
    }
    var raf = 0;
    track.addEventListener('scroll', function () {
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(function () { mark(Math.round(track.scrollLeft / Math.max(1, track.clientWidth))); });
    }, { passive: true });
    thumbs.forEach(function (b) { b.addEventListener('click', function () { go(parseInt(b.getAttribute('data-pd-thumb'), 10)); }); });
    var prev = $('[data-pd-prev]', g), next = $('[data-pd-next]', g);
    if (prev) { prev.addEventListener('click', function () { go(current - 1); }); }
    if (next) { next.addEventListener('click', function () { go(current + 1); }); }
    track.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
    });
  });

  /* ================================================================ Ficha: opciones y paquetes de un servicio */
  $$('[data-pv]').forEach(function (pv) {
    var pick = $('[data-pv-option]', pv);
    var sets = $$('[data-pv-set]', pv);
    function put(sel, text) {
      $$(sel).forEach(function (el) { el.textContent = text; });
    }
    function price() {
      var r = $('input[name=producto]:checked', pv);
      if (!r) { return; }
      var before = r.getAttribute('data-before');
      put('[data-pv-now]', r.getAttribute('data-price'));
      put('[data-pv-before]', before);
      put('[data-pv-save]', r.getAttribute('data-save'));
      $$('[data-pv-before]').forEach(function (el) { el.closest('s').hidden = !before; });
      $$('[data-pv-save]').forEach(function (el) { el.hidden = !before; });
    }
    // Con varias opciones se muestra una a la vez; se conserva la cantidad de sesiones elegida
    function option(no) {
      var old = $('input[name=producto]:checked', pv);
      var index = old ? $$('input[name=producto]', old.closest('[data-pv-set]')).indexOf(old) : 0;
      sets.forEach(function (set) {
        var on = set.getAttribute('data-pv-set') === no;
        set.hidden = !on;
        if (on && (!old || old.closest('[data-pv-set]') !== set)) {
          var radios = $$('input[name=producto]', set);
          (radios[index] || radios[0]).checked = true;
        }
      });
      price();
    }
    if (pick) {
      $('[data-pv-pick]', pv).hidden = false;
      pick.addEventListener('change', function () { option(pick.value); });
      option(pick.value);
    }
    pv.addEventListener('change', function (e) { if (e.target.name === 'producto') { price(); } });
    price();
  });

  /* ================================================================ Ficha: barra fija de compra (móvil) */
  (function () {
    var bar = $('[data-pd-sticky]');
    var buy = $('[data-pd-buy]');
    if (!bar || !buy) { return; }
    var btn = $('button', bar);
    var shown = null, raf = 0;
    // Aparece cuando el bloque de compra ya quedó arriba de la pantalla
    function check() {
      var show = buy.getBoundingClientRect().bottom < 0;
      if (show === shown) { return; }
      shown = show;
      bar.classList.toggle('is-visible', show);
      bar.setAttribute('aria-hidden', show ? 'false' : 'true');
      if (btn) { btn.tabIndex = show ? 0 : -1; }
      document.body.classList.toggle('has-buybar', show);
    }
    window.addEventListener('scroll', function () { cancelAnimationFrame(raf); raf = requestAnimationFrame(check); }, { passive: true });
    window.addEventListener('resize', check);
    check();
  })();

  // Aviso al llegar al máximo de unidades con los botones +/- (el paso lo hace main.js)
  document.addEventListener('click', function (e) {
    var plus = e.target.closest('[data-qty-plus]');
    if (!plus) { return; }
    var input = $('input', plus.closest('[data-qty]'));
    if (input && input.max && parseInt(input.value, 10) >= parseInt(input.max, 10)) {
      toast(t('maxReached', { n: input.max }), 'info');
    }
  }, true);

  /* ================================================================ Reseñas */
  $$('[data-rv-form]').forEach(function (form) {
    var msg = $('[data-rv-message]', form);
    function fieldError(name, text) {
      var p = $('[data-error-for="' + name + '"]', form);
      if (!p) { return; }
      p.textContent = text || '';
      p.hidden = !text;
    }
    form.addEventListener('change', function (e) { if (e.target.name === 'calificacion') { fieldError('calificacion', ''); } });
    form.addEventListener('submit', function (e) {
      var rating = $('input[name=calificacion]:checked', form);
      var comment = form.elements.comentario;
      var bad = false;
      fieldError('calificacion', ''); fieldError('comentario', '');
      if (!rating) { fieldError('calificacion', t('chooseRating')); bad = true; }
      if (comment && comment.value.trim().length < 10) { fieldError('comentario', t('shortReview')); comment.setAttribute('aria-invalid', 'true'); bad = true; }
      else if (comment) { comment.removeAttribute('aria-invalid'); }
      if (bad) { e.preventDefault(); (rating ? comment : $('input[name=calificacion]', form)).focus(); return; }
      if (!canFetch) { return; }
      e.preventDefault();
      var btn = $('button[type=submit]', form);
      setLoading(btn, true);
      post(form.action, new FormData(form)).then(function (r) {
        var d = r.data;
        if (r.status === 401 && d.login) { window.location.href = d.login; return; }
        if (msg) { msg.textContent = d.message || ''; msg.className = 'form-message ' + (d.ok ? 'is-ok' : 'is-error'); }
        if (d.ok) {
          $$('.field, .rv-stars-input, button[type=submit], p.small', form).forEach(function (n) { n.hidden = true; });
          var cta = $('[data-rv-open]');
          if (cta) { cta.hidden = true; }
        }
      }).catch(function () {
        if (msg) { msg.textContent = t('networkError'); msg.className = 'form-message is-error'; }
      }).then(function () { setLoading(btn, false); });
    });
  });
  $$('[data-rv-open]').forEach(function (a) {
    a.addEventListener('click', function () {
      setTimeout(function () { var first = $('#escribir-opinion input[name=calificacion]'); if (first) { first.focus(); } }, 50);
    });
  });

  /* ================================================================ Municipios por departamento */
  var colombia = null, colombiaLoading = null;
  function loadColombia(url) {
    if (colombia) { return Promise.resolve(colombia); }
    if (!colombiaLoading) {
      colombiaLoading = fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.json(); })
        .then(function (j) { colombia = j; return j; }).catch(function () { colombiaLoading = null; return null; });
    }
    return colombiaLoading;
  }
  function fillCities(url, deptSelect, list) {
    if (!url || !deptSelect || !list) { return; }
    loadColombia(url).then(function (data) {
      if (!data) { return; }
      list.textContent = '';
      data.forEach(function (d) {
        if (d.n !== deptSelect.value) { return; }
        d.m.forEach(function (m) { var o = document.createElement('option'); o.value = m[1]; list.appendChild(o); });
      });
    });
  }

  /* ================================================================ Resumen del carrito en la página */
  function applyCartSummary(cart, root) {
    root = root || document;
    var set = function (key, val) { $$('[data-sum="' + key + '"]', root).forEach(function (n) { n.textContent = val; }); };
    set('subtotal', cart.subtotal);
    set('total', cart.total);
    set('shipping', cart.shipping_label);
    $$('[data-sum="shipping"]', root).forEach(function (n) { n.classList.toggle('small', !cart.shipping_known); n.classList.toggle('muted', !cart.shipping_known); });
    if (cart.destination && cart.shipping_known) { set('city', '(' + cart.destination.city + ')'); }
    if (cart.discount_value > 0) { set('discount', '−' + cart.discount); }
    set('savings', cart.savings);
    $$('[data-sum-row="savings"]', root).forEach(function (n) { n.hidden = !(cart.savings_value > 0); });
    set('count', '(' + (cart.count === 1 ? t('itemsOne') : t('itemsMany', { n: cart.count })) + ')');
    var fs = cart.free_shipping;
    $$('[data-free-ship]', root).forEach(function (box) {
      box.hidden = !fs;
      if (!fs) { return; }
      var txt = $('[data-free-ship-text]', box), fill = $('[data-free-ship-fill]', box), bar = $('[role=progressbar]', box);
      if (txt) { txt.textContent = fs.message; }
      if (fill) { fill.style.width = Math.max(0, Math.min(100, fs.percent)) + '%'; }
      if (bar) { bar.setAttribute('aria-valuenow', fs.percent); }
    });
    updateCartCount(cart.count);
  }

  /* ================================================================ Cotizador de envío */
  $$('[data-ship-quote]').forEach(function (form) {
    var dept = $('[data-sq-dept]', form), city = $('[data-sq-city]', form);
    var list = city && city.getAttribute('list') ? document.getElementById(city.getAttribute('list')) : null;
    var result = $('[data-sq-result]', form);
    var colUrl = form.getAttribute('data-colombia');
    var filled = false;
    function ensure() { if (!filled) { filled = true; fillCities(colUrl, dept, list); } }
    if (city) { city.addEventListener('focus', ensure); }
    if (dept) { dept.addEventListener('change', function () { fillCities(colUrl, dept, list); if (city) { city.value = ''; city.focus(); } }); }
    form.addEventListener('submit', function (e) {
      if (!canFetch) { return; }
      e.preventDefault();
      if (!city.value.trim()) { city.focus(); showResult(t('quoteNeedCity'), [], true); return; }
      var btn = $('button[type=submit]', form);
      setLoading(btn, true);
      post(form.action, new FormData(form)).then(function (r) {
        var d = r.data, q = d.quote || {};
        if (!d.ok || !q.known) { showResult(d.message || t('genericError'), [], true); return; }
        var notes = [];
        if (q.zone) { notes.push(t('quoteZone', { zona: q.zone })); }
        if (q.cod === false) { notes.push(t('quoteNoCod')); }
        if (q.missing_for_free_value > 0 && d.cart && d.cart.count > 0) { notes.push(t('quoteMissing', { monto: q.missing_for_free })); }
        showResult(d.message, notes, false);
        if (d.cart && $('[data-cart-page]')) { applyCartSummary(d.cart); }
      }).catch(function () { showResult(t('networkError'), [], true); })
        .then(function () { setLoading(btn, false); });
    });
    function showResult(main, notes, isError) {
      if (!result) { return; }
      result.textContent = '';
      var p = el('p', 'sq-main'); p.appendChild(el('strong', null, main)); result.appendChild(p);
      notes.forEach(function (n) { result.appendChild(el('p', 'sq-note', n)); });
      result.classList.toggle('is-error', !!isError);
      result.hidden = false;
    }
  });

  /* ================================================================ Carrito (página) */
  (function () {
    var page = $('[data-cart-page]');
    if (!page || !canFetch) { return; }
    var timers = {};
    function apply(cart) {
      if (!cart.count) { window.location.reload(); return; }
      var ids = {};
      (cart.lines || []).forEach(function (l) {
        ids[l.id] = true;
        var li = $('[data-line="' + l.id + '"]', page);
        if (!li) { return; }
        var total = $('[data-cl-total]', li);
        if (total) { total.textContent = l.line_total; }
        var input = $('[data-cl-qty]', li);
        if (input && document.activeElement !== input) { input.value = l.quantity; }
        if (input) { input.max = l.max; }
      });
      $$('[data-line]', page).forEach(function (li) { if (!ids[li.getAttribute('data-line')]) { li.remove(); } });
      applyCartSummary(cart);
    }
    page.addEventListener('change', function (e) {
      var input = e.target.closest('[data-cl-qty]');
      if (!input) { return; }
      var id = input.getAttribute('data-cl-qty');
      var max = parseInt(input.max, 10) || 99;
      var v = Math.max(1, Math.min(max, parseInt(input.value, 10) || 1));
      input.value = v;
      clearTimeout(timers[id]);
      timers[id] = setTimeout(function () {
        var li = input.closest('.cart-line');
        li.classList.add('is-busy');
        var body = {}; body['cantidades[' + id + ']'] = v;
        post(URLS.cartUpdate, body).then(function (r) {
          if (r.data.cart) { apply(r.data.cart); }
          if (!r.data.ok) { toast(r.data.message || t('genericError'), 'error'); }
        }).catch(function () { toast(t('networkError'), 'error'); })
          .then(function () { li.classList.remove('is-busy'); });
      }, 450);
    });
    // Quitar una línea (los formularios de quitar están fuera de la lista)
    document.addEventListener('submit', function (e) {
      var form = e.target;
      if (!form.id || form.id.indexOf('remove-') !== 0) { return; }
      e.preventDefault();
      var id = form.elements.producto.value;
      var li = $('[data-line="' + id + '"]', page);
      if (li) { li.classList.add('is-busy'); }
      post(form.action, new FormData(form)).then(function (r) {
        if (r.data.cart) { apply(r.data.cart); }
        toast(r.data.message, r.data.ok ? 'success' : 'error');
        var next = $('[data-cl-remove]', page);
        if (next) { next.focus(); }
      }).catch(function () { form.submit(); });
    });
  })();

  /* ================================================================ Checkout */
  (function () {
    var form = $('[data-co-form]');
    if (!form) { return; }
    var addressFields = $('[data-address-fields]', form);
    var shipLabels = $$('[data-shipping-label]');
    var totalLabels = $$('[data-total-label]');
    var submits = $$('[data-co-submit]');
    var dept = $('[data-ship-dept]', form), city = $('[data-ship-city]', form);
    var list = document.getElementById('co-ciudades');
    var hint = $('[data-ship-hint]', form);
    var codNote = $('[data-cod-note]', form);
    var freeNote = $('[data-free-ship-note]');
    var codBlocked = form.getAttribute('data-cod-blocked') === '1';
    var quoteUrl = form.getAttribute('data-quote-url');
    var colUrl = form.getAttribute('data-colombia');

    function delivery() { var c = $('[data-delivery]:checked', form); return c ? c.value : 'envio'; }
    function refreshDelivery() {
      var pickup = delivery() === 'recoger';
      if (addressFields) {
        addressFields.hidden = pickup;
        $$('input, select', addressFields).forEach(function (f) { f.required = !pickup; });
      }
      shipLabels.forEach(function (l) { l.textContent = l.getAttribute(pickup ? 'data-pickup' : 'data-ship'); });
      totalLabels.forEach(function (l) { l.textContent = l.getAttribute(pickup ? 'data-pickup' : 'data-ship'); });
      if (freeNote) { freeNote.hidden = pickup || !freeNote.textContent.trim(); }
      refreshCod();
    }
    function refreshCod() {
      var card = $('[data-method="contraentrega"]', form);
      if (!card) { return; }
      var block = codBlocked && delivery() === 'envio' && !!addressFields;
      var radio = $('input', card);
      card.hidden = block;
      radio.disabled = block;
      if (codNote) { codNote.hidden = !block; }
      if (block && radio.checked) {
        radio.checked = false;
        var first = $$('[data-payment]', form).filter(function (r) { return !r.disabled; })[0];
        if (first) { first.checked = true; }
      }
      refreshPayment();
    }
    function refreshPayment() {
      var c = $('[data-payment]:checked', form);
      var text = c ? ({ wompi: t('payWompi'), whatsapp: t('payWhatsapp') }[c.value] || t('confirm')) : t('confirm');
      $$('[data-co-submit-text]').forEach(function (s) { s.textContent = text; });
    }
    $$('[data-delivery]', form).forEach(function (r) { r.addEventListener('change', refreshDelivery); });
    $$('[data-payment]', form).forEach(function (r) { r.addEventListener('change', function () { refreshPayment(); clearError('pago'); }); });
    refreshDelivery();

    // Resumen plegable en móvil (abierto en escritorio)
    var sum = $('[data-co-summary]');
    var desk = window.matchMedia('(min-width: 1025px)');
    if (sum) {
      if (!desk.matches) { sum.open = false; }
      $('summary', sum).addEventListener('click', function (e) { if (desk.matches) { e.preventDefault(); } });
    }

    // Cotización al cambiar el municipio (antes era un script en línea en la vista)
    var timer = null, last = (dept ? dept.value : '') + '|' + (city ? city.value : '');
    function setHint(text, isError) {
      if (!hint) { return; }
      hint.textContent = '';
      hint.appendChild(svgIcon(isError ? 'alert' : 'truck'));
      hint.appendChild(el('span', null, text));
      hint.classList.toggle('is-error', !!isError);
      hint.hidden = !text;
    }
    function quote() {
      if (!dept || !city || !canFetch) { return; }
      var key = dept.value + '|' + city.value.trim();
      if (key === last || !dept.value || city.value.trim().length < 3) { return; }
      last = key;
      setHint(t('quoting'), false);
      post(quoteUrl, { departamento: dept.value, ciudad: city.value.trim(), entrega: delivery() }).then(function (r) {
        var d = r.data;
        if (!d.ok) {
          setHint((d.message || t('genericError')) + ' ' + t('quoteNeedCity'), true);
          showError('ciudad', d.message);
          return;
        }
        clearError('ciudad');
        setHint(d.message, false);
        var c = d.cart;
        if (!c) { return; }
        shipLabels.forEach(function (l) { l.setAttribute('data-ship', c.shipping_label); });
        if (d.totals) { totalLabels.forEach(function (l) { l.setAttribute('data-ship', d.totals.ship); l.setAttribute('data-pickup', d.totals.pickup); }); }
        var price = $('[data-ship-price]', form);
        if (price && c.shipping_known) { price.textContent = c.shipping_label; }
        var eta = $('[data-ship-eta]', form);
        if (eta && c.shipping_known && c.shipping_eta) { eta.textContent = c.shipping_eta + (c.destination ? ' · ' + c.destination.city : ''); }
        if (freeNote) { freeNote.textContent = c.free_shipping && c.free_shipping.missing_value > 0 ? c.free_shipping.message : ''; }
        codBlocked = !!(c.shipping_known && c.cod_available === false);
        refreshDelivery();
      }).catch(function () { last = ''; setHint(t('networkError'), true); });
    }
    function later() { clearTimeout(timer); timer = setTimeout(quote, 600); }
    if (dept && city) {
      fillCities(colUrl, dept, list);
      dept.addEventListener('change', function () { fillCities(colUrl, dept, list); clearError('departamento'); later(); });
      city.addEventListener('change', later);
      city.addEventListener('input', later);
    }

    // Validación con mensajes junto a cada campo
    function errBox(name) { return $('[data-error-for="' + name + '"]', form); }
    function showError(name, text) {
      var box = errBox(name);
      var field = form.elements[name];
      if (field && field.length && !field.tagName) { field = null; }
      if (field) { field.setAttribute('aria-invalid', 'true'); }
      if (!box) { return; }
      box.textContent = '';
      box.appendChild(svgIcon('alert'));
      box.appendChild(el('span', null, text));
      box.hidden = false;
    }
    function clearError(name) {
      var box = errBox(name);
      var field = form.elements[name];
      if (field && field.tagName) { field.removeAttribute('aria-invalid'); }
      if (box) { box.hidden = true; }
    }
    form.addEventListener('input', function (e) { if (e.target.name) { clearError(e.target.name); } });
    form.addEventListener('change', function (e) { if (e.target.name) { clearError(e.target.name); } });

    form.addEventListener('submit', function (e) {
      var errors = [];
      var v = function (n) { return form.elements[n] ? String(form.elements[n].value || '').trim() : ''; };
      if (v('nombre').length < 3) { errors.push(['nombre', t('required')]); }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v('email'))) { errors.push(['email', v('email') ? t('invalidEmail') : t('required')]); }
      if (v('telefono').replace(/\D+/g, '').length < 7) { errors.push(['telefono', v('telefono') ? t('invalidPhone') : t('required')]); }
      if (addressFields && delivery() === 'envio') {
        if (!v('departamento')) { errors.push(['departamento', t('required')]); }
        if (!v('ciudad')) { errors.push(['ciudad', t('required')]); }
        if (!v('direccion')) { errors.push(['direccion', t('required')]); }
      }
      if (!$('[data-payment]:checked', form) && $('[data-payment]', form)) { errors.push(['pago', t('choosePayment')]); }
      if (form.elements.terminos && !form.elements.terminos.checked) { errors.push(['terminos', t('acceptTerms')]); }
      if (errors.length) {
        e.preventDefault();
        errors.forEach(function (er) { showError(er[0], er[1]); });
        var first = form.elements[errors[0][0]];
        if (first && !first.tagName) { first = first[0]; }
        if (first && first.focus) { first.focus(); }
        toast(t('fixErrors'), 'error');
        return;
      }
      submits.forEach(function (b) {
        b.classList.add('is-loading');
        b.setAttribute('aria-busy', 'true');
        setTimeout(function () { b.disabled = true; }, 0);
      });
      if (typeof window.fbq === 'function') { window.fbq('track', 'InitiateCheckout'); }
    });

    var errorsBox = $('[data-co-errors]');
    if (errorsBox) { errorsBox.focus(); }
  })();

  /* ================================================================ Pedido */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy-btn]');
    if (!b) { return; }
    var src = $('[data-copy-source]', b.parentNode);
    if (!src || !navigator.clipboard) { return; }
    navigator.clipboard.writeText(src.textContent.trim()).then(function () { toast(t('copied') + ': ' + src.textContent.trim(), 'success'); });
  });
  // "Volver a comprar" ([data-reorder]): en shop-core.js (también lo usa "Mis pedidos")
})();
