/* Panel administrativo · interacción (sin JS todo sigue funcionando con envíos normales) */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  document.documentElement.classList.add('js');

  // Aviso breve en la parte inferior
  var toastEl = $('[data-toast]');
  var toastTimer;
  function toast(msg, isError) {
    if (!toastEl) { return; }
    toastEl.textContent = msg;
    toastEl.classList.toggle('is-error', !!isError);
    toastEl.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.hidden = true; }, 3200);
  }

  // Menú lateral en móvil (cajón)
  var sidebar = $('[data-sidebar]');
  var openBtn = $('[data-sidebar-open]');
  function toggleNav(open) {
    if (!sidebar) { return; }
    sidebar.classList.toggle('is-open', open);
    document.body.classList.toggle('nav-open', open);
    $$('.sidebar-backdrop').forEach(function (b) { b.classList.toggle('is-open', open); });
    if (openBtn) { openBtn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
    if (open) {
      var active = $('.sidebar-nav a.is-active', sidebar) || $('.sidebar-nav a', sidebar);
      if (active) { active.focus(); }
    } else if (openBtn && sidebar.contains(document.activeElement)) {
      openBtn.focus();
    }
  }
  if (openBtn) { openBtn.addEventListener('click', function () { toggleNav(true); }); }
  $$('[data-sidebar-close]').forEach(function (b) { b.addEventListener('click', function () { toggleNav(false); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) { toggleNav(false); }
  });
  // Mantiene visible el enlace activo cuando el menú tiene desplazamiento
  var activeLink = $('.sidebar-nav a.is-active');
  if (activeLink && activeLink.scrollIntoView) { activeLink.scrollIntoView({ block: 'nearest' }); }

  // Confirmación antes de acciones delicadas
  $$('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });

  // Copiar el enlace de pago de un pedido
  $$('[data-copy-link]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = $('[data-copy-value]', btn.parentNode);
      var done = function () { toast('Enlace copiado'); };
      input.select();
      if (navigator.clipboard) {
        navigator.clipboard.writeText(input.value).then(done, function () { toast('No se pudo copiar. Selecciona el enlace y cópialo.', true); });
      } else if (document.execCommand('copy')) { done(); }
    });
  });

  // Filtros que se envían solos
  $$('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

  // Filas completas clicables (sin interferir con enlaces, botones ni casillas)
  $$('tr[data-href]').forEach(function (tr) {
    tr.addEventListener('click', function (e) {
      if (e.target.closest('a, button, input, select, label, form')) { return; }
      if (window.getSelection && String(window.getSelection())) { return; }
      window.location.href = tr.getAttribute('data-href');
    });
  });

  // Interruptores sí/no en el listado: POST con CSRF sin recargar
  $$('form[data-toggle]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.fetch || !window.FormData) { return; }
      e.preventDefault();
      var btn = $('button', form);
      if (btn.classList.contains('is-busy')) { return; }
      btn.classList.add('is-busy');
      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      }).then(function (r) {
        return r.json().catch(function () { return { ok: false }; });
      }).then(function (data) {
        btn.classList.remove('is-busy');
        if (!data || !data.ok) { toast((data && data.message) || 'No se pudo cambiar. Recarga la página e intenta de nuevo.', true); return; }
        var on = data.value === 1;
        btn.classList.toggle('is-on', on);
        btn.setAttribute('aria-checked', on ? 'true' : 'false');
        btn.title = btn.title.replace(/: (sí|no) /, ': ' + (on ? 'sí' : 'no') + ' ');
        toast(data.message);
      }).catch(function () {
        btn.classList.remove('is-busy');
        toast('Sin conexión. Intenta de nuevo.', true);
      });
    });
  });

  // Selección múltiple y acciones en lote
  var bulk = $('[data-bulk]');
  if (bulk) {
    var all = $('[data-check-all]', bulk);
    var rows = $$('[data-check-row]');
    var countEl = $('[data-bulk-count]', bulk);
    var update = function () {
      var n = rows.filter(function (r) { return r.checked; }).length;
      bulk.classList.toggle('has-selection', n > 0);
      if (countEl) { countEl.textContent = n ? (n === 1 ? '1 seleccionado' : n + ' seleccionados') : 'Seleccionar todos'; }
      if (all) {
        all.checked = n > 0 && n === rows.length;
        all.indeterminate = n > 0 && n < rows.length;
      }
      rows.forEach(function (r) { var row = r.closest('tr, li'); if (row) { row.classList.toggle('is-selected', r.checked); } });
    };
    if (all) { all.addEventListener('change', function () { rows.forEach(function (r) { r.checked = all.checked; }); update(); }); }
    var offerBox = $('[data-bulk-offer]', bulk), actionSel = $('[data-bulk-action]', bulk);
    if (offerBox && actionSel) {
      var syncOffer = function () { offerBox.hidden = actionSel.value !== 'oferta'; };
      actionSel.addEventListener('change', syncOffer);
      syncOffer();
    }
    rows.forEach(function (r) { r.addEventListener('change', update); });
    bulk.addEventListener('submit', function (e) {
      var n = rows.filter(function (r) { return r.checked; }).length;
      var action = $('[data-bulk-action]', bulk);
      if (!n) { e.preventDefault(); toast('Selecciona al menos un registro.', true); return; }
      if (!action.value) { e.preventDefault(); toast('Elige qué hacer con los seleccionados.', true); action.focus(); return; }
      if (action.value === 'oferta') {
        var pct = $('input[name=oferta_pct]', bulk);
        if (!pct.value || pct.value < 1 || pct.value > 90) { e.preventDefault(); toast('Escribe el porcentaje de descuento (1 a 90).', true); pct.focus(); return; }
      }
      if (action.value === 'eliminar' && !window.confirm('¿Eliminar ' + (n === 1 ? 'el registro seleccionado' : 'los ' + n + ' registros seleccionados') + '? Esta acción no se puede deshacer.')) { e.preventDefault(); }
    });
    update();
  }

  // URL amigable automática a partir del nombre/título
  function slugify(text) {
    return text.toString().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/ñ/g, 'n').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }
  $$('[data-slug-source]').forEach(function (slug) {
    var source = document.getElementById(slug.getAttribute('data-slug-source'));
    if (!source) { return; }
    var touched = slug.value !== '';
    slug.addEventListener('input', function () { touched = slug.value !== ''; });
    source.addEventListener('input', function () { if (!touched) { slug.value = slugify(source.value); } });
  });

  // Las fotos de celular pesan más de lo que acepta el servidor: se reducen aquí, antes de enviarlas
  function lighten(file) {
    return new Promise(function (done) {
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { done(file); return; }
      var url = URL.createObjectURL(file), im = new Image();
      im.onerror = function () { URL.revokeObjectURL(url); done(file); };
      im.onload = function () {
        var k = Math.min(1, 2000 / Math.max(im.naturalWidth, im.naturalHeight));
        if (k === 1 && file.size < 2e6) { URL.revokeObjectURL(url); done(file); return; }
        var canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(im.naturalWidth * k)); canvas.height = Math.max(1, Math.round(im.naturalHeight * k));
        var c = canvas.getContext('2d');
        c.imageSmoothingQuality = 'high';
        c.drawImage(im, 0, 0, canvas.width, canvas.height);
        URL.revokeObjectURL(url);
        // PNG y WEBP pueden tener fondo transparente: pasan a WEBP, que lo conserva
        canvas.toBlob(function (blob) {
          done(blob && blob.size < file.size ? new File([blob], file.name.replace(/\.[^.]*$/, '') + '.' + blob.type.split('/')[1].replace('jpeg', 'jpg'), { type: blob.type }) : file);
        }, file.type === 'image/jpeg' ? 'image/jpeg' : 'image/webp', 0.88);
      };
      im.src = url;
    });
  }
  $$('.crud-form input[type="file"][name]').forEach(function (input) {
    input.addEventListener('change', function () {
      var field = input.closest('.image-field'), status = field && $('[data-image-status]', field), preview = field && $('[data-image-preview]', field);
      var files = Array.prototype.slice.call(input.files || []);
      if (!files.length) { if (status) { status.textContent = ''; } return; }
      var buttons = $$('button[type="submit"]', input.form).filter(function (b) { return !b.disabled; });
      buttons.forEach(function (b) { b.disabled = true; });
      if (status) { status.textContent = 'Preparando la foto…'; }
      Promise.all(files.map(lighten)).then(function (ready) {
        try {
          var dt = new DataTransfer();
          ready.forEach(function (f) { dt.items.add(f); });
          input.files = dt.files;
        } catch (e) { /* Navegador antiguo: se envía la original */ }
        buttons.forEach(function (b) { b.disabled = false; });
        if (preview) {
          var img = document.createElement('img');
          img.alt = '';
          img.src = URL.createObjectURL(ready[0]);
          preview.innerHTML = '';
          preview.appendChild(img);
        }
        var off = field && $('input[type="checkbox"]', field);
        if (off) { off.checked = false; }
        if (status) { status.textContent = 'Foto lista. Toca Guardar para publicarla.'; }
      });
    });
  });

  // Dinero: lectura y formato de miles colombiano
  function parseMoney(raw) {
    var v = String(raw || '').replace(/[^\d.,]/g, '');
    if (!v) { return NaN; }
    if (v.indexOf(',') !== -1) { v = v.replace(/\./g, '').replace(',', '.'); } else if (/^\d{1,3}(\.\d{3})+$/.test(v)) { v = v.replace(/\./g, ''); }
    return parseFloat(v);
  }
  function moneyInput(input) {
    input.addEventListener('blur', function () {
      var raw = input.value.trim();
      if (raw === '' || raw.indexOf(',') !== -1) { return; }
      var digits = raw.replace(/\./g, '');
      if (/^\d+$/.test(digits)) { input.value = Number(digits).toLocaleString('es-CO'); }
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }
  $$('[data-money]').forEach(moneyInput);

  // Opciones y paquetes de un servicio
  $$('[data-variants]').forEach(function (box) {
    var body = box.querySelector('[data-variant-body]');
    var next = 0;
    box.addEventListener('click', function (e) {
      var remove = e.target.closest('[data-variant-remove]');
      if (remove) {
        remove.closest('[data-variant-row]').remove();
        body.dispatchEvent(new Event('change', { bubbles: true }));
        return;
      }
      if (e.target.closest('[data-variant-add]')) {
        next += 1;
        body.insertAdjacentHTML('beforeend', box.querySelector('[data-variant-template]').innerHTML.replace(/__N__/g, 'n' + next));
        var row = body.lastElementChild;
        $$('[data-money]', row).forEach(moneyInput);
        row.querySelector('input').focus();
        return;
      }
      if (e.target.closest('[data-variant-fill]')) {
        $$('[data-variant-row]', body).forEach(function (r) {
          var unit = parseMoney((r.querySelector('[data-unit]') || document.getElementById('f-price')).value);
          if (isNaN(unit) || unit <= 0) { return; }
          $$('[data-pack]', r).forEach(function (input) {
            if (input.value.trim() !== '') { return; }
            var value = Math.round(unit * Number(input.getAttribute('data-pack')) * (100 - Number(input.getAttribute('data-off'))) / 100);
            input.value = value.toLocaleString('es-CO');
          });
        });
        body.dispatchEvent(new Event('change', { bubbles: true }));
      }
    });
  });

  // Porcentaje de descuento que verá el cliente: "precio antes" vs. precio, o precio de oferta vs. precio
  $$('[data-discount-hint]').forEach(function (hint) {
    var price = document.getElementById(hint.getAttribute('data-price'));     // el valor menor
    var compare = document.getElementById(hint.getAttribute('data-compare')); // el valor mayor
    var label = hint.getAttribute('data-label') || 'El cliente verá';
    if (!price || !compare) { return; }
    var render = function () {
      var p = parseMoney(price.value), c = parseMoney(compare.value);
      hint.classList.remove('is-bad');
      if (price.value.trim() === '' || compare.value.trim() === '') { hint.textContent = ''; return; }
      if (isNaN(p) || isNaN(c) || c <= p) {
        hint.textContent = hint.getAttribute('data-compare') === 'f-price' ? 'Debe ser menor que el precio de venta.' : 'Debe ser mayor que el precio de venta.';
        hint.classList.add('is-bad');
        return;
      }
      hint.textContent = label + ' ' + Math.round((1 - p / c) * 100) + ' % de descuento.';
    };
    ['input', 'change'].forEach(function (ev) { price.addEventListener(ev, render); compare.addEventListener(ev, render); });
    render();
  });

  // Campos que dependen del valor de un select (p. ej. "tope" solo con porcentaje; categorías o productos del cupón)
  var whenRules = [];
  $$('[data-show-when], [data-hide-when]').forEach(function (el) {
    var showId = el.getAttribute('data-show-when'), hideId = el.getAttribute('data-hide-when');
    var src = document.getElementById(showId || hideId);
    if (!src) { return; }
    var sync = function () {
      var visible = showId ? src.value === el.getAttribute('data-show-value') : src.value !== el.getAttribute('data-hide-value');
      el.classList.toggle('is-hidden', !visible);
      el.hidden = !visible;
    };
    src.addEventListener('change', sync);
    whenRules.push(sync);
    sync();
  });

  // Listas de casillas con buscador y contador (cupón: categorías o productos)
  $$('fieldset.idlist').forEach(function (fs) {
    var count = $('[data-idlist-count]', fs);
    var boxes = $$('input[type=checkbox]', fs);
    var upd = function () {
      var n = boxes.filter(function (b) { return b.checked; }).length;
      if (count) { count.textContent = n ? '(' + n + ' marcados)' : ''; }
    };
    fs.addEventListener('change', upd);
    upd();
    var search = $('[data-idlist-search]', fs);
    if (search) {
      search.addEventListener('input', function () {
        var q = slugify(search.value);
        $$('.check-inline', fs).forEach(function (l) { l.hidden = q !== '' && slugify(l.textContent).indexOf(q) === -1; });
      });
    }
  });

  // Enlaces que llevan a un campo y lo enfocan (p. ej. "Registrar guía")
  $$('[data-focus]').forEach(function (a) {
    a.addEventListener('click', function () {
      var target = document.getElementById(a.getAttribute('data-focus'));
      if (target) {
        var box = target.closest('details');
        if (box) { box.open = true; }
        setTimeout(function () { target.focus(); }, 300);
      }
    });
  });

  // Guía de envío: transportadora "otra" y enlace de rastreo sugerido
  $$('[data-ship-form]').forEach(function (form) {
    var templates = {};
    try { templates = JSON.parse(form.getAttribute('data-templates') || '{}'); } catch (e) { templates = {}; }
    var sel = $('[data-ship-carrier]', form), guide = $('[data-ship-guide]', form), url = $('[data-ship-url]', form);
    var other = $('[data-ship-other]', form), hint = $('[data-ship-hint]', form);
    var sync = function () {
      if (other) { other.hidden = sel.value !== 'otra'; }
      var tpl = templates[sel.value];
      if (!tpl) { url.placeholder = sel.value === 'otra' ? 'https://… (opcional)' : 'Se completa solo según la transportadora'; return; }
      var g = guide.value.trim();
      var auto = tpl.indexOf('{guia}') !== -1 ? (g ? tpl.replace('{guia}', encodeURIComponent(g)) : '') : tpl;
      url.placeholder = auto || 'Escribe la guía para ver el enlace';
      if (hint) { hint.textContent = auto ? 'Enlace que recibirá el cliente: ' + auto + ' (si lo dejas vacío se usa este).' : 'Escribe la guía para generar el enlace.'; }
    };
    sel.addEventListener('change', sync);
    guide.addEventListener('input', sync);
    sync();
  });

  // Datos de Colombia (departamentos y municipios) para el selector de lugares y el probador
  var colombia = null;
  function loadColombia(src, done) {
    if (colombia) { done(colombia); return; }
    fetch(src, { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (data) {
      colombia = {};
      data.forEach(function (d) { colombia[d.c] = { name: d.n, cities: d.m }; });
      done(colombia);
    }).catch(function () { toast('No se pudo cargar la lista de municipios. Puedes escribirlos separados por coma.', true); });
  }
  var jsonSrc = (window.APP && window.APP.base || '') + '/assets/data/colombia.json';

  // Probador de envíos: autocompleta los municipios del departamento elegido
  $$('[data-ship-tester]').forEach(function (form) {
    var dept = $('[data-dept-select]', form), list = $('datalist', form), city = $('[data-city-input]', form);
    dept.addEventListener('change', function () {
      city.value = '';
      loadColombia(jsonSrc, function (co) {
        var d = co[dept.value];
        list.innerHTML = '';
        (d ? d.cities : []).forEach(function (c) { var o = document.createElement('option'); o.value = c[1]; list.appendChild(o); });
      });
    });
  });

  // Selector de lugares de una zona de envío: chips removibles + municipios con buscador
  $$('[data-place-picker]').forEach(function (picker) {
    var form = picker.closest('form');
    var chips = $('[data-place-chips]', form), empty = $('[data-place-empty]', form);
    var dept = $('[data-picker-dept]', picker), whole = $('[data-picker-whole]', picker);
    var box = $('[data-picker-cities]', picker), listEl = $('[data-picker-list]', picker), search = $('[data-picker-search]', picker);
    var taken = {};
    try { taken = JSON.parse(picker.getAttribute('data-taken') || '{}'); } catch (e) { taken = {}; }
    var src = picker.getAttribute('data-json') || jsonSrc;
    var has = function (code) { return !!chips.querySelector('[data-chip="' + code + '"] input:checked'); };
    var refreshEmpty = function () { empty.hidden = !!chips.querySelector('[data-chip]'); };
    var removeChip = function (code) { var c = chips.querySelector('[data-chip="' + code + '"]'); if (c) { c.remove(); } refreshEmpty(); };
    var addChip = function (code, label, isDept) {
      if (has(code)) { return; }
      removeChip(code);
      var l = document.createElement('label');
      l.className = 'chip' + (isDept ? ' chip-dept' : '');
      l.setAttribute('data-chip', code);
      var i = document.createElement('input'); i.type = 'checkbox'; i.name = 'lugares[]'; i.value = code; i.checked = true;
      var sp = document.createElement('span'); sp.textContent = label;
      var x = document.createElement('button'); x.type = 'button'; x.className = 'chip-x'; x.textContent = '×'; x.setAttribute('aria-label', 'Quitar ' + label); x.setAttribute('data-chip-remove', '');
      l.appendChild(i); l.appendChild(document.createTextNode(' ')); l.appendChild(sp); l.appendChild(x);
      chips.insertBefore(l, empty);
      refreshEmpty();
      form.dispatchEvent(new Event('change'));
    };
    chips.addEventListener('click', function (e) {
      var x = e.target.closest('[data-chip-remove]');
      if (!x) { return; }
      e.preventDefault();
      var code = x.closest('[data-chip]').getAttribute('data-chip');
      removeChip(code);
      var cb = listEl.querySelector('input[value="' + code + '"]');
      if (cb) { cb.checked = false; }
      if (whole && dept.value === code) { whole.checked = false; }
      form.dispatchEvent(new Event('change'));
    });
    $$('[data-chip-remove]', chips).forEach(function (b) { b.hidden = false; });
    var render = function () {
      listEl.innerHTML = '';
      var d = colombia && colombia[dept.value];
      box.hidden = !d;
      if (!d) { return; }
      whole.checked = has(dept.value);
      d.cities.forEach(function (c) {
        var lab = document.createElement('label');
        lab.className = 'check-inline';
        var cb = document.createElement('input'); cb.type = 'checkbox'; cb.value = c[0]; cb.checked = has(c[0]);
        var txt = c[1] + (taken[c[0]] ? ' — en “' + taken[c[0]] + '”' : '');
        if (taken[c[0]]) { cb.disabled = true; lab.classList.add('is-taken'); }
        cb.addEventListener('change', function () { cb.checked ? addChip(c[0], c[1] + ' (' + d.name + ')', false) : removeChip(c[0]); });
        lab.appendChild(cb); lab.appendChild(document.createTextNode(' ' + txt));
        lab.setAttribute('data-name', slugify(c[1]));
        listEl.appendChild(lab);
      });
      search.value = '';
    };
    dept.addEventListener('change', function () { loadColombia(src, render); });
    whole.addEventListener('change', function () {
      if (!dept.value) { whole.checked = false; toast('Primero elige el departamento.', true); return; }
      if (taken[dept.value] && whole.checked) { toast('Todo ' + dept.options[dept.selectedIndex].text + ' ya está en la zona “' + taken[dept.value] + '”.', true); }
      whole.checked ? addChip(dept.value, 'Todo ' + (colombia && colombia[dept.value] ? colombia[dept.value].name : dept.options[dept.selectedIndex].text), true) : removeChip(dept.value);
    });
    search.addEventListener('input', function () {
      var q = slugify(search.value);
      $$('label', listEl).forEach(function (l) { l.hidden = q !== '' && l.getAttribute('data-name').indexOf(q) === -1; });
    });
    loadColombia(src, function () { if (dept.value) { render(); } });
  });

  // Campos que dependen de una casilla (p. ej. existencias solo si se controla el inventario)
  $$('[data-show-if]').forEach(function (field) {
    var box = document.getElementById(field.getAttribute('data-show-if'));
    if (!box) { return; }
    var sync = function () { field.classList.toggle('is-hidden', !box.checked); };
    box.addEventListener('change', sync);
    sync();
  });

  // Editor de texto enriquecido (sin dependencias)
  $$('[data-editor]').forEach(function (editor) {
    var area = $('.editor-area', editor);
    var source = $('.editor-source', editor);
    var sync = function () {
      if (!editor.classList.contains('is-source')) { source.value = area.innerHTML.trim(); }
    };
    area.addEventListener('input', sync);
    area.addEventListener('blur', sync);
    area.addEventListener('paste', function (e) {
      // Pegar como texto limpio para no arrastrar estilos de Word/Google Docs
      var text = (e.clipboardData || window.clipboardData).getData('text/plain');
      if (text) {
        e.preventDefault();
        var html = text.split(/\n{2,}/).map(function (p) {
          return '<p>' + p.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/\n/g, '<br>') + '</p>';
        }).join('');
        document.execCommand('insertHTML', false, html);
        sync();
      }
    });
    $$('[data-cmd]', editor).forEach(function (btn) {
      btn.addEventListener('mousedown', function (e) { e.preventDefault(); });
      btn.addEventListener('click', function () {
        var cmd = btn.getAttribute('data-cmd');
        if (cmd === 'source') {
          if (editor.classList.contains('is-source')) {
            area.innerHTML = source.value;
            editor.classList.remove('is-source');
            btn.classList.remove('is-active');
          } else {
            source.value = area.innerHTML.trim();
            editor.classList.add('is-source');
            btn.classList.add('is-active');
          }
          return;
        }
        area.focus();
        if (cmd === 'createLink') {
          var url = window.prompt('Escribe la dirección del enlace (https://…)');
          if (url) { document.execCommand('createLink', false, url); }
        } else if (cmd === 'formatBlock') {
          document.execCommand('formatBlock', false, '<' + btn.getAttribute('data-value') + '>');
        } else {
          document.execCommand(cmd, false, null);
        }
        sync();
      });
    });
    var form = editor.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        if (editor.classList.contains('is-source')) { area.innerHTML = source.value; }
        source.value = editor.classList.contains('is-source') ? source.value : area.innerHTML.trim();
      });
    }
  });

  // Pestañas de ajustes (recuerda la pestaña al guardar)
  var settings = $('[data-settings]');
  if (settings) {
    var tabInput = $('[data-tab-input]', settings);
    var show = function (name) {
      var found = false;
      $$('[data-settings-tab]', settings).forEach(function (b) {
        var on = b.getAttribute('data-settings-tab') === name;
        b.classList.toggle('is-active', on);
        if (on && b.scrollIntoView) { b.scrollIntoView({ block: 'nearest', inline: 'nearest' }); }
        found = found || on;
      });
      if (!found) { return; }
      $$('[data-settings-panel]', settings).forEach(function (p) { p.classList.toggle('is-active', p.getAttribute('data-settings-panel') === name); });
      if (tabInput) { tabInput.value = name; }
    };
    $$('[data-settings-tab]', settings).forEach(function (b) {
      b.addEventListener('click', function () {
        show(b.getAttribute('data-settings-tab'));
        history.replaceState(null, '', '#' + b.getAttribute('data-settings-tab'));
      });
    });
    if (location.hash) { show(location.hash.slice(1)); }
  }

  // Inventario: resalta lo modificado, cuenta los cambios y botones +/- en celulares
  var inv = $('[data-inventory]');
  if (inv) {
    var status = $('[data-inv-status]', inv);
    var baseText = status ? status.textContent : '';
    var refresh = function () {
      var changed = 0;
      $$('[data-inv-row]', inv).forEach(function (tr) {
        var rowChanged = false;
        $$('.inv-input', tr).forEach(function (input) {
          var isPrice = input.classList.contains('inv-price');
          var same = isPrice ? parseMoney(input.value) === parseMoney(input.getAttribute('data-orig')) : String(parseInt(input.value, 10)) === input.getAttribute('data-orig');
          input.classList.toggle('is-changed', !same);
          rowChanged = rowChanged || !same;
        });
        tr.classList.toggle('is-changed', rowChanged);
        if (rowChanged) { changed++; }
      });
      if (status) {
        status.textContent = changed ? (changed === 1 ? '1 producto con cambios sin guardar' : changed + ' productos con cambios sin guardar') : baseText;
        status.classList.toggle('is-dirty', changed > 0);
      }
      inv.setAttribute('data-dirty', changed ? '1' : '');
    };
    inv.addEventListener('input', refresh);
    inv.addEventListener('change', refresh);
    $$('.stepper-btn', inv).forEach(function (b) {
      b.hidden = false;
      b.addEventListener('click', function () {
        var input = $('input', b.parentNode);
        var v = parseInt(input.value, 10) || 0;
        input.value = Math.max(0, v + parseInt(b.getAttribute('data-step'), 10));
        refresh();
      });
    });
    refresh();
  }

  // Formularios: lleva al resumen de errores y avisa si se sale con cambios sin guardar
  var summary = $('[data-error-summary]');
  if (summary) { summary.focus(); }
  $$('[data-crud-form], [data-settings], [data-inventory]').forEach(function (form) {
    var dirty = false;
    var label = $('[data-dirty-label]', form);
    var mark = function () {
      if (form.hasAttribute('data-inventory')) { dirty = form.getAttribute('data-dirty') === '1'; return; }
      dirty = true;
      if (label && !label.classList.contains('is-dirty')) { label.textContent = 'Cambios sin guardar'; label.classList.add('is-dirty'); }
    };
    form.addEventListener('input', mark);
    form.addEventListener('change', mark);
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) {
      if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
  });
})();
