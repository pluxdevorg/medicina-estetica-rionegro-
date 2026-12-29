/* Panel → Imágenes estáticas: marca las imágenes de la página y abre la ventana para cambiarlas.
   Los elementos llevan data-img-slot (SiteImages::attr) y los datos vienen en #ie-data (partials/image-editor.php). */
(function () {
  'use strict';
  var data = JSON.parse(document.getElementById('ie-data').textContent);
  var dialog = document.querySelector('[data-ie-dialog]');
  var q = function (name) { return dialog.querySelector('[data-ie-' + name + ']'); };
  var stage = q('stage'), frame = q('frame'), img = q('img'), file = q('file'), zoom = q('zoom'), msg = q('msg');
  var btnSave = q('save'), btnOther = q('other'), btnRestore = q('restore');
  var EDIT_ICON = '<svg class="icon" aria-hidden="true"><use href="' + document.querySelector('.ie-x use').getAttribute('href').split('#')[0] + '#edit"></use></svg>';

  /* ---------------------------------------------------------------- Marcas sobre la página */
  var layer = document.createElement('div');
  layer.className = 'ie-layer';
  document.body.appendChild(layer);
  var marks = [];
  document.querySelectorAll('[data-img-slot]').forEach(function (el) {
    var slot = data.slots[el.getAttribute('data-img-slot')];
    if (!slot) { return; }
    var mark = document.createElement('div');
    mark.className = 'ie-mark';
    var b = document.createElement('button');
    b.type = 'button';
    b.innerHTML = EDIT_ICON + '<span>Cambiar</span>';
    b.title = slot.label;
    b.setAttribute('aria-label', 'Cambiar: ' + slot.label);
    b.addEventListener('click', function () { open(el.getAttribute('data-img-slot'), b); });
    mark.appendChild(b);
    layer.appendChild(mark);
    marks.push({ el: el, mark: mark });
  });
  function place() {
    marks.forEach(function (m) {
      var r = m.el.getBoundingClientRect(), w = Math.min(r.right, innerWidth) - Math.max(r.left, 0);
      m.mark.hidden = r.width < 5 || r.height < 5;
      m.mark.style.cssText = 'left:' + Math.max(r.left, 0) + 'px;top:' + (r.top + scrollY) + 'px;width:' + w + 'px;height:' + r.height + 'px;' + (m.mark.hidden ? 'display:none' : '');
      m.mark.classList.toggle('is-small', w < 170 || r.height < 90);
      m.mark.classList.toggle('is-big', w > innerWidth * 0.9);
      m.mark.classList.toggle('is-top', r.top + scrollY < 20 && w > innerWidth * 0.9);
    });
  }
  place();
  addEventListener('resize', place);
  addEventListener('load', place);
  if ('ResizeObserver' in window) { new ResizeObserver(place).observe(document.body); }
  // Las imágenes entran con una animación al bajar: se recalcula cuando termina
  document.addEventListener('transitionend', place);
  document.addEventListener('load', place, true);

  var page = document.querySelector('[data-ie-page]');
  page.addEventListener('change', function () { if (page.value) { location.href = page.value; } });

  /* ---------------------------------------------------------------- Ventana: acomodar la imagen */
  var key = null, slot = null, opener = null, source = null, sourceUrl = '', busy = false;
  var fw = 0, fh = 0, s = 1, min = 1, max = 1, x = 0, y = 0;

  function say(text, error) { msg.textContent = text || ''; msg.classList.toggle('is-error', !!error); }

  function sizeFrame() {
    var ratio = slot.w / slot.h;
    var room = stage.clientWidth, tall = Math.max(170, innerHeight - (innerWidth < 760 ? 400 : 370));
    fw = Math.round(Math.min(room, tall * ratio, slot.kind === 'logo' ? 420 : room));
    fh = Math.round(fw / ratio);
    // El recuadro para elegir la foto necesita un alto mínimo
    stage.style.minHeight = Math.max(fh, 160) + 'px';
    frame.style.width = fw + 'px';
    frame.style.height = fh + 'px';
  }

  function current(k) {
    var el = document.querySelector('[data-img-slot="' + k + '"]');
    return el.tagName === 'IMG' ? el.currentSrc || el.src : getComputedStyle(el).backgroundImage.replace(/^url\(["']?|["']?\)$/g, '');
  }

  function clear() {
    if (sourceUrl) { URL.revokeObjectURL(sourceUrl); }
    source = null; sourceUrl = ''; file.value = '';
    dialog.classList.remove('has-file');
    img.style.cssText = '';
    if (key) { img.src = current(key); }
    btnSave.hidden = btnOther.hidden = true;
    btnRestore.hidden = !(slot && slot.custom);
  }

  function open(k, button) {
    key = k; slot = data.slots[k]; opener = button;
    q('title').textContent = slot.label;
    q('help').textContent = (slot.help ? slot.help + ' ' : '') + (slot.kind === 'logo' ? 'Mejor en PNG con fondo transparente.' : 'Tamaño ideal: ' + slot.w + ' × ' + slot.h + ' píxeles o más.');
    frame.classList.toggle('is-logo', slot.kind === 'logo');
    say('');
    dialog.showModal();
    document.body.style.overflow = 'hidden';
    clear();
    sizeFrame();
  }
  function close() { if (!busy) { dialog.close(); } }
  dialog.addEventListener('cancel', function (e) { if (busy) { e.preventDefault(); } });
  dialog.addEventListener('close', function () {
    document.body.style.overflow = '';
    clear();
    if (opener) { opener.focus({ preventScroll: true }); }
  });
  q('close').addEventListener('click', close);

  function draw() {
    var w = source.naturalWidth * s, h = source.naturalHeight * s;
    // La foto nunca deja huecos; un logo más pequeño que el recuadro se puede mover dentro de él
    x = w >= fw ? Math.min(0, Math.max(fw - w, x)) : Math.min(fw - w, Math.max(0, x));
    y = h >= fh ? Math.min(0, Math.max(fh - h, y)) : Math.min(fh - h, Math.max(0, y));
    img.style.cssText = 'width:' + source.naturalWidth + 'px;height:' + source.naturalHeight + 'px;transform:translate(' + x + 'px,' + y + 'px) scale(' + s + ')';
    zoom.value = max > min ? Math.round(Math.log(s / min) / Math.log(max / min) * 100) : 0;
    var need = slot.w / fw * s;
    say(slot.kind === 'foto' && need > 1.6 ? 'La foto queda pequeña para este espacio y puede verse borrosa. Aléjala o elige otra.' : 'Arrastra la imagen para acomodarla.');
  }
  function limits() {
    var a = fw / source.naturalWidth, b = fh / source.naturalHeight;
    min = slot.kind === 'logo' ? Math.min(a, b) * 0.5 : Math.max(a, b);
    max = Math.max(a, b) * 5;
  }
  function center(scale) {
    s = scale;
    x = (fw - source.naturalWidth * s) / 2;
    y = (fh - source.naturalHeight * s) / 2;
    draw();
  }
  function zoomTo(next, cx, cy) {
    next = Math.min(max, Math.max(min, next));
    cx = cx === undefined ? fw / 2 : cx; cy = cy === undefined ? fh / 2 : cy;
    x = cx - (cx - x) * next / s; y = cy - (cy - y) * next / s; s = next;
    draw();
  }

  function load(f) {
    if (!f || busy) { return; }
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) { say('Ese archivo no sirve. Usa una foto JPG, PNG o WEBP.', true); return; }
    var url = URL.createObjectURL(f), im = new Image();
    im.onload = function () {
      if (sourceUrl) { URL.revokeObjectURL(sourceUrl); }
      source = im; sourceUrl = url; img.src = url;
      dialog.classList.add('has-file');
      btnSave.hidden = btnOther.hidden = false; btnRestore.hidden = true;
      sizeFrame(); limits();
      center(slot.kind === 'logo' ? min * 2 : min);
      frame.focus({ preventScroll: true });
    };
    im.onerror = function () { URL.revokeObjectURL(url); say('No se pudo abrir esa foto. Prueba con otra.', true); };
    im.src = url;
  }
  file.addEventListener('change', function () { load(file.files[0]); });
  btnOther.addEventListener('click', function () { file.value = ''; file.click(); });
  ['dragover', 'drop', 'dragleave'].forEach(function (type) {
    dialog.addEventListener(type, function (e) {
      e.preventDefault();
      stage.classList.toggle('is-over', type === 'dragover');
      if (type === 'drop') { load(e.dataTransfer.files[0]); }
    });
  });

  // Arrastrar con el mouse o un dedo; con dos dedos se acerca y se aleja
  var points = {}, last = null;
  function spread() {
    var p = Object.keys(points).map(function (k) { return points[k]; });
    return p.length < 2 ? { x: p[0].x, y: p[0].y, d: 0 } : { x: (p[0].x + p[1].x) / 2, y: (p[0].y + p[1].y) / 2, d: Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y) };
  }
  frame.addEventListener('pointerdown', function (e) {
    if (!source || busy) { return; }
    frame.setPointerCapture(e.pointerId);
    points[e.pointerId] = { x: e.clientX, y: e.clientY };
    last = spread();
  });
  frame.addEventListener('pointermove', function (e) {
    if (!points[e.pointerId] || !source) { return; }
    points[e.pointerId] = { x: e.clientX, y: e.clientY };
    var now = spread(), r = frame.getBoundingClientRect();
    x += now.x - last.x; y += now.y - last.y;
    if (now.d && last.d) { zoomTo(s * now.d / last.d, now.x - r.left, now.y - r.top); } else { draw(); }
    last = now;
  });
  ['pointerup', 'pointercancel'].forEach(function (type) {
    frame.addEventListener(type, function (e) { delete points[e.pointerId]; if (Object.keys(points).length) { last = spread(); } });
  });
  frame.addEventListener('wheel', function (e) {
    if (!source || busy) { return; }
    e.preventDefault();
    var r = frame.getBoundingClientRect();
    zoomTo(s * Math.exp(-e.deltaY * 0.0015), e.clientX - r.left, e.clientY - r.top);
  }, { passive: false });
  frame.addEventListener('keydown', function (e) {
    if (!source || busy) { return; }
    var move = { ArrowLeft: [-12, 0], ArrowRight: [12, 0], ArrowUp: [0, -12], ArrowDown: [0, 12] }[e.key];
    if (move) { x += move[0]; y += move[1]; draw(); } else if (e.key === '+' || e.key === '=') { zoomTo(s * 1.12); } else if (e.key === '-') { zoomTo(s / 1.12); } else { return; }
    e.preventDefault();
  });
  zoom.addEventListener('input', function () { if (source) { zoomTo(min * Math.pow(max / min, zoom.value / 100)); } });
  q('in').addEventListener('click', function () { if (source) { zoomTo(s * 1.2); } });
  q('out').addEventListener('click', function () { if (source) { zoomTo(s / 1.2); } });
  addEventListener('resize', function () {
    if (!dialog.open) { return; }
    var old = fw;
    sizeFrame();
    if (source && old) { var k = fw / old; limits(); s = Math.min(max, Math.max(min, s * k)); x *= k; y *= k; draw(); }
  });

  /* ---------------------------------------------------------------- Guardar */
  function setBusy(on) {
    busy = on;
    [btnSave, btnOther, btnRestore, q('close'), zoom].forEach(function (b) { b.disabled = on; });
    btnSave.textContent = on ? 'Guardando…' : 'Guardar';
  }
  function send(url, body) {
    body.append('_token', data.token);
    body.append('slot', key);
    setBusy(true);
    say('');
    fetch(url, { method: 'POST', body: body, credentials: 'same-origin', headers: { Accept: 'application/json' } }).then(function (r) {
      if (!/json/.test(r.headers.get('Content-Type') || '')) {
        throw new Error(r.redirected ? 'Tu sesión se cerró. Recarga la página e ingresa de nuevo.' : 'No se pudo guardar. Inténtalo de nuevo en un momento.');
      }
      return r.json();
    }).then(function (res) {
      if (!res.ok) { throw new Error(res.message); }
      setBusy(false);
      slot.custom = url === data.save;
      document.querySelectorAll('[data-img-slot="' + key + '"]').forEach(function (el) {
        if (el.tagName === 'IMG') { el.removeAttribute('srcset'); el.src = res.url; } else { el.style.backgroundImage = 'url("' + res.url + '")'; }
        el.classList.toggle('is-custom', slot.custom);
      });
      dialog.close();
      setTimeout(place, 60);
      toast(res.message);
    }).catch(function (e) {
      setBusy(false);
      say(e instanceof TypeError ? 'Sin conexión. Revisa internet e inténtalo de nuevo.' : e.message, true);
    });
  }
  function toast(text) {
    document.querySelectorAll('.ie-toast').forEach(function (old) { old.remove(); });
    var t = document.createElement('div');
    t.className = 'ie-toast'; t.setAttribute('role', 'status'); t.textContent = text;
    document.body.appendChild(t);
    setTimeout(function () { t.remove(); }, 3500);
  }
  btnSave.addEventListener('click', function () {
    if (!source || busy) { return; }
    // Se recorta aquí: sube solo lo que se ve, ya liviano y sin los datos ocultos de la cámara (ubicación, fecha…)
    var logo = slot.kind === 'logo', w = logo ? slot.w : Math.min(slot.w, Math.round(fw / s)), k = w / fw;
    var canvas = document.createElement('canvas');
    canvas.width = w; canvas.height = Math.round(w * slot.h / slot.w);
    var c = canvas.getContext('2d');
    c.imageSmoothingQuality = 'high';
    if (!logo) { c.fillStyle = '#fff'; c.fillRect(0, 0, canvas.width, canvas.height); }
    c.drawImage(source, x * k, y * k, source.naturalWidth * s * k, source.naturalHeight * s * k);
    setBusy(true);
    canvas.toBlob(function (blob) {
      if (!blob) { setBusy(false); say('No se pudo preparar la foto. Prueba con una más pequeña.', true); return; }
      var body = new FormData();
      body.append('image', blob, key.replace(/_/g, '-') + (logo ? '.png' : '.jpg'));
      send(data.save, body);
    }, logo ? 'image/png' : 'image/jpeg', 0.88);
  });
  btnRestore.addEventListener('click', function () { if (!busy) { send(data.restore, new FormData()); } });
})();
