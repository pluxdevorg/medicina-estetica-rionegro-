/* ==========================================================================
   Mapa corporal interactivo · visor 360° (falso 3D) + plan de zonas
   --------------------------------------------------------------------------
   Todo vive dentro del contenedor [data-bodymap] de la vista mapa-corporal.php.
   El servidor entrega:
     · data-frames    URL base de los fotogramas (…/bodymap/frames)
     · data-whatsapp  número de WhatsApp (solo dígitos)
     · data-cart-url / data-cart-page / data-shop   carrito (opcional)
     · <script type="application/json" data-bodymap-i18n>   textos de la interfaz
     · paneles de zona con sus tratamientos y paquetes ya renderizados (SEO)
   Aquí solo se gestiona el visor, la selección y el plan.
   Los fotogramas (72, uno cada 5°) se cargan cuando el visor entra en pantalla.
   ========================================================================== */
(function () {
  'use strict';

  var N = 72;                    // fotogramas por vuelta (cada 5°)
  var W = 540, H = 960;          // tamaño nativo de los fotogramas
  var SENSIBILIDAD = 0.55;       // grados por píxel arrastrado
  var FRICCION = 0.9;
  var SNAPS = [0, 90, 180, 270];
  var VISTAS = { front: 0, side: 90, back: 180 };
  var NS = 'http://www.w3.org/2000/svg';
  var STORE_KEY = 'bm-plan-v1';

  /* ------------------------------------------------------------------------
     Geometría de las zonas (sin nombres: vienen del servidor).
     Coordenadas en % del lienzo 9:16, figura centrada en x = 50.
       y : altura · u : lateral (+ = lado izquierdo de la persona)
       v : profundidad (+ vientre, − espalda) · n : normal [nu, nv]
       min : profundidad mínima para mostrar el punto (def. 0.08)
       lado : "c" central · "bi" bilateral (se crea el espejo)
       rx, ry : radios del halo en % del ancho / alto
     Giro theta (0 = frente): x = 50 + u·cos + v·sin ; prof = nv·cos − nu·sin
     ------------------------------------------------------------------------ */
  var ZONAS = {
    mujer: [
      { id: 1,  lado: 'c',  y: 16.5, u: 0,    v: 5.5,  rx: 3.5, ry: 1.6 },
      { id: 2,  lado: 'bi', y: 27.5, u: 16,   v: 5,    n: [0.7, 0.7],  rx: 2.6, ry: 2.4 },
      { id: 3,  lado: 'bi', y: 31,   u: 6.5,  v: -6,   n: [0.3, -1],   rx: 3.2, ry: 2.6 },
      { id: 4,  lado: 'bi', y: 38.5, u: 6.5,  v: -6,   n: [0.2, -1],   rx: 3.2, ry: 2.4 },
      { id: 5,  lado: 'bi', y: 43.5, u: 15.5, v: 0,    n: [1, 0],      min: -0.35, rx: 2.4, ry: 2.4 },
      { id: 6,  lado: 'c',  y: 36.5, u: 0,    v: 8,    rx: 8,   ry: 2.2 },
      { id: 7,  lado: 'c',  y: 46,   u: 0,    v: 8.5,  rx: 8,   ry: 2.4 },
      { id: 8,  lado: 'bi', y: 40,   u: 11.5, v: 6,    n: [0.6, 0.8],  rx: 2.6, ry: 2.2 },
      { id: 9,  lado: 'bi', y: 48.5, u: 16,   v: 0.5,  n: [1, 0.3],    rx: 2.6, ry: 2.4 },
      { id: 10, lado: 'bi', y: 57,   u: 7,    v: 4,    n: [0, 1],      rx: 3.2, ry: 5 },
      { id: 11, lado: 'bi', y: 67.5, u: 5.5,  v: 3,    n: [0, 1],      rx: 2.4, ry: 3 },
      { id: 12, lado: 'bi', y: 49,   u: 7.5,  v: -8,   n: [0.3, -1],   rx: 6,   ry: 4 },
      { id: 13, lado: 'bi', y: 59,   u: 7,    v: -5,   n: [0, -1],     rx: 3.6, ry: 4.4 },
      { id: 14, lado: 'c',  y: 52,   u: 0,    v: 5,    min: 0.35, rx: 2.8, ry: 1.7 }
    ],
    hombre: [
      { id: 1,  lado: 'c',  y: 17,   u: 0,    v: 6,    rx: 3.5, ry: 1.6 },
      { id: 2,  lado: 'bi', y: 28,   u: 13,   v: 6,    n: [0.7, 0.7],  rx: 2.6, ry: 2.8 },
      { id: 3,  lado: 'bi', y: 29,   u: 15,   v: -4,   n: [0.7, -0.7], rx: 2.6, ry: 2.8 },
      { id: 4,  lado: 'bi', y: 38,   u: 8.5,  v: -6,   n: [0.2, -1],   rx: 3.2, ry: 2.6 },
      { id: 5,  lado: 'bi', y: 43,   u: 12,   v: -1,   n: [1, 0],      min: -0.35, rx: 2.4, ry: 2.4 },
      { id: 6,  lado: 'c',  y: 35,   u: 0,    v: 9,    rx: 7,   ry: 2.6 },
      { id: 7,  lado: 'c',  y: 45,   u: 0,    v: 9,    rx: 7.5, ry: 2.8 },
      { id: 8,  lado: 'bi', y: 40,   u: 9,    v: 7,    n: [0.6, 0.8],  rx: 2.4, ry: 2 },
      { id: 9,  lado: 'bi', y: 46.5, u: 11,   v: 1,    n: [1, 0.3],    rx: 2.4, ry: 2.4 },
      { id: 10, lado: 'bi', y: 57,   u: 5.5,  v: 4,    n: [0, 1],      rx: 3,   ry: 5 },
      { id: 11, lado: 'bi', y: 68,   u: 4.5,  v: 3,    n: [0, 1],      rx: 2.2, ry: 3 },
      { id: 12, lado: 'bi', y: 47.5, u: 7.5,  v: -8,   n: [0.3, -1],   rx: 5,   ry: 4 },
      { id: 13, lado: 'bi', y: 59,   u: 7.5,  v: -5,   n: [0, -1],     rx: 3.6, ry: 4.8 }
    ]
  };

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  function iniciar(root) {
    var visor = $('[data-bm="visor"]', root);
    var lienzo = $('[data-bm="canvas"]', root);
    var capa = $('[data-bm="layer"]', root);
    var barra = $('[data-bm="progress"]', root);
    var tip = $('[data-bm="tip"]', root);
    var tipNum = tip && $('.bm-tip-num', tip), tipNombre = tip && $('.bm-tip-name', tip);
    var btnAuto = $('[data-bm="auto"]', root);
    var leyenda = $('[data-bm="legend"]', root);
    var vacio = $('[data-bm="zone-empty"]', root);
    var plan = $('[data-bm="plan"]', root);
    if (!visor || !lienzo || !capa) { return; }
    var ctx = lienzo.getContext('2d');
    lienzo.width = W; lienzo.height = H;
    ctx.imageSmoothingQuality = 'high';

    // Textos de la interfaz (generados con __() en la vista)
    var T = {};
    try { T = JSON.parse(($('[data-bodymap-i18n]', root) || {}).textContent || '{}'); } catch (e) { T = {}; }
    var tx = function (k, f) { return T[k] || f || ''; };
    var fmt = function (s, o) { return String(s).replace(/\{(\w+)\}/g, function (m, k) { return o[k] != null ? o[k] : m; }); };

    var framesBase = root.getAttribute('data-frames') || '';
    var framesQuery = '';
    if (framesBase.indexOf('?') > -1) { framesQuery = framesBase.slice(framesBase.indexOf('?')); framesBase = framesBase.slice(0, framesBase.indexOf('?')); }
    framesBase = framesBase.replace(/\/+$/, '');
    var waNumber = (root.getAttribute('data-whatsapp') || '').replace(/\D+/g, '');
    var cartUrl = root.getAttribute('data-cart-url') || '';
    var cartPage = root.getAttribute('data-cart-page') || '';
    var shop = root.getAttribute('data-shop') === '1' && cartUrl !== '';
    var reducido = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    var estado = {
      sexo: 'mujer',
      theta: 0,
      velocidad: 0,
      arrastrando: false,
      auto: false,
      objetivo: null,
      activa: null,        // zona cuyo panel está abierto
      hover: null,
      visible: false,
      escala: 1,           // píxeles de pantalla por unidad del lienzo
      frames: { mujer: [], hombre: [] },
      cargados: { mujer: 0, hombre: 0 }
    };

    /* ---------------------------------------------------------- Catálogo leído del DOM */
    var catalogo = {};     // id de zona -> {id, nombre:{mujer,hombre}, vista, trat:{id:{id,titulo,compra}}}
    var paneles = {};
    $$('[data-zone]', root).forEach(function (art) {
      var id = Number(art.getAttribute('data-zone'));
      var z = { id: id, nombre: {}, vista: art.getAttribute('data-view') || 'front', trat: {} };
      $$('[data-name]', art).slice(0, 2).forEach(function (s) {
        z.nombre[s.getAttribute('data-name')] = s.textContent.trim();
      });
      // data-name="all": el nombre es el mismo para ambos sexos
      if (z.nombre.all) { z.nombre.mujer = z.nombre.hombre = z.nombre.all; }
      z.nombre.hombre = z.nombre.hombre || z.nombre.mujer;
      z.nombre.mujer = z.nombre.mujer || z.nombre.hombre;
      $$('[data-treat]', art).forEach(function (el) {
        var tid = Number(el.getAttribute('data-treat'));
        z.trat[tid] = { id: tid, titulo: el.getAttribute('data-title') || '', compra: Number(el.getAttribute('data-buy')) || 0 };
      });
      catalogo[id] = z;
      paneles[id] = art;
    });
    var nombreZona = function (id) { var z = catalogo[id]; return z ? (z.nombre[estado.sexo] || z.nombre.mujer) : ''; };

    /* ---------------------------------------------------------- Plan (zonas + tratamientos) */
    var miPlan = { zonas: [], trat: {} };    // trat: { idZona: [idTrat, …] }

    function guardar() {
      try { sessionStorage.setItem(STORE_KEY, JSON.stringify({ sexo: estado.sexo, zonas: miPlan.zonas, trat: miPlan.trat })); } catch (e) { /* sin almacenamiento */ }
    }
    function restaurar() {
      try {
        var raw = JSON.parse(sessionStorage.getItem(STORE_KEY) || 'null');
        if (!raw || !Array.isArray(raw.zonas)) { return; }
        raw.zonas.forEach(function (id) {
          id = Number(id);
          if (!catalogo[id] || miPlan.zonas.indexOf(id) > -1) { return; }
          miPlan.zonas.push(id);
          miPlan.trat[id] = ((raw.trat && raw.trat[id]) || []).map(Number).filter(function (t) { return catalogo[id].trat[t]; });
        });
        if (raw.sexo === 'hombre') { estado.sexo = 'hombre'; }
      } catch (e) { /* plan corrupto: se ignora */ }
    }

    function enPlan(id) { return miPlan.zonas.indexOf(id) > -1; }
    // Zonas del plan que existen en el modelo elegido (la íntima solo está en la mujer); las demás se conservan sin mostrarse
    function zonasActivas() {
      return miPlan.zonas.filter(function (id) { return ZONAS[estado.sexo].some(function (z) { return z.id === id; }); });
    }
    function marcado(zid, tid) { return (miPlan.trat[zid] || []).indexOf(tid) > -1; }

    function alternarZona(id) {
      var i = miPlan.zonas.indexOf(id);
      if (i > -1) { miPlan.zonas.splice(i, 1); delete miPlan.trat[id]; }
      else { miPlan.zonas.push(id); miPlan.trat[id] = []; }
      refrescar();
    }
    function alternarTrat(zid, tid) {
      if (!enPlan(zid)) { miPlan.zonas.push(zid); miPlan.trat[zid] = []; }
      var l = miPlan.trat[zid], i = l.indexOf(tid);
      if (i > -1) { l.splice(i, 1); } else { l.push(tid); }
      refrescar();
    }
    function limpiar() { miPlan.zonas = []; miPlan.trat = {}; refrescar(); }

    /* ---------------------------------------------------------- Carga de fotogramas */
    function cargar(sexo) {
      if (estado.frames[sexo].length) { return; }
      var lista = new Array(N).fill(null);
      estado.frames[sexo] = lista;
      var orden = [], i;                                  // primero cada 15° (vista rápida), luego el resto
      for (i = 0; i < N; i += 3) { orden.push(i); }
      for (i = 0; i < N; i++) { if (i % 3) { orden.push(i); } }
      orden.forEach(function (n) {
        var img = new Image();
        img.decoding = 'async';
        img.onload = function () {
          lista[n] = img;
          estado.cargados[sexo]++;
          if (sexo === estado.sexo) { progreso(); pintar(); }
        };
        img.src = framesBase + '/' + sexo + '/f_' + String(n).padStart(3, '0') + '.webp' + framesQuery;
      });
    }
    function progreso() {
      if (!barra) { return; }
      var c = estado.cargados[estado.sexo];
      barra.style.width = c >= N ? '0' : (100 * c / N) + '%';
      root.classList.toggle('bm-loading', c < N && estado.frames[estado.sexo].length > 0);
    }
    function frameCercano() {
      var lista = estado.frames[estado.sexo];
      if (!lista.length) { return null; }
      var i = Math.round((((estado.theta % 360) + 360) % 360) / (360 / N)) % N;
      if (lista[i]) { return lista[i]; }
      for (var d = 1; d < N; d++) {                       // el cargado más próximo
        if (lista[(i + d) % N]) { return lista[(i + d) % N]; }
        if (lista[(i - d + N) % N]) { return lista[(i - d + N) % N]; }
      }
      return null;
    }

    /* ---------------------------------------------------------- Geometría pseudo-3D */
    function puntos() {
      var out = [];
      ZONAS[estado.sexo].forEach(function (z) {
        var n = z.n || [z.u, z.v];
        var base = { id: z.id, y: z.y, v: z.v, min: z.min, rx: z.rx, ry: z.ry };
        if (z.lado === 'bi') {
          out.push(Object.assign({ u: z.u, nu: n[0], nv: n[1] }, base));
          out.push(Object.assign({ u: -z.u, nu: -n[0], nv: n[1] }, base));
        } else {
          out.push(Object.assign({ u: z.u, nu: n[0], nv: n[1] }, base));
        }
      });
      return out;
    }
    function proyectar(p, theta) {
      var t = theta * Math.PI / 180, c = Math.cos(t), s = Math.sin(t);
      var x = 50 + p.u * c + p.v * s;
      var ln = Math.hypot(p.nu, p.nv) || 1;
      return { x: x * W / 100, y: p.y * H / 100, prof: (p.nv * c - p.nu * s) / ln };   // prof > 0: mira a cámara
    }
    function visibleEn(p, theta) { return proyectar(p, theta).prof > (p.min != null ? p.min : 0.08); }

    /* ---------------------------------------------------------- Capa SVG (halos + pines) */
    var nodos = [];
    function el(tag, attrs) {
      var n = document.createElementNS(NS, tag);
      for (var k in attrs) { n.setAttribute(k, attrs[k]); }
      return n;
    }
    function construirCapa() {
      capa.textContent = '';
      nodos = [];
      var gHalos = el('g', {}), gPins = el('g', {});
      capa.appendChild(gHalos); capa.appendChild(gPins);
      puntos().forEach(function (p) {
        var halo = el('ellipse', { 'class': 'bm-halo' });
        gHalos.appendChild(halo);
        // Los pines son un atajo visual: la leyenda es la alternativa accesible (teclado / lector)
        var g = el('g', { 'class': 'bm-pin', 'aria-hidden': 'true' });
        // Hotspot discreto: área táctil grande + <g> interior que escala (anillo, ping y núcleo)
        var hit = el('circle', { 'class': 'bm-pin-hit', r: 20 });
        var inner = el('g', { 'class': 'bm-pin-in' });
        inner.appendChild(el('circle', { 'class': 'bm-pin-ping', r: 10 }));
        inner.appendChild(el('circle', { 'class': 'bm-pin-ring', r: 10 }));
        inner.appendChild(el('circle', { 'class': 'bm-pin-dot', r: 3.5 }));
        g.appendChild(hit); g.appendChild(inner);
        g.addEventListener('click', function (e) { e.stopPropagation(); seleccionar(p.id, { desplazar: true }); });
        g.addEventListener('pointerenter', function () { estado.hover = p.id; pintar(); });
        g.addEventListener('pointerleave', function () { estado.hover = null; pintar(); });
        gPins.appendChild(g);
        nodos.push({ g: g, halo: halo, p: p });
      });
    }
    function actualizarCapa() {
      var s = 1 / (estado.escala || 1);                   // pin de tamaño constante en pantalla
      nodos.forEach(function (n) {
        var p = n.p, q = proyectar(p, estado.theta);
        var vis = q.prof > (p.min != null ? p.min : 0.08);
        var sel = enPlan(p.id), act = estado.activa === p.id, hov = estado.hover === p.id;
        n.g.style.opacity = vis ? Math.min(1, 0.35 + q.prof) : 0;
        n.g.style.pointerEvents = vis ? 'auto' : 'none';
        n.g.setAttribute('transform', 'translate(' + q.x.toFixed(1) + ' ' + q.y.toFixed(1) + ') scale(' + s.toFixed(3) + ')');
        n.g.classList.toggle('is-plan', sel);
        n.g.classList.toggle('is-active', act);
        n.g.classList.toggle('is-hover', hov);
        n.halo.setAttribute('cx', q.x.toFixed(1));
        n.halo.setAttribute('cy', q.y.toFixed(1));
        n.halo.setAttribute('rx', (p.rx * W / 100 * Math.max(0.2, q.prof)).toFixed(1));
        n.halo.setAttribute('ry', (p.ry * H / 100).toFixed(1));
        n.halo.classList.toggle('is-plan', sel && vis);
        n.halo.classList.toggle('is-active', act && !sel && vis);
        n.halo.classList.toggle('is-hover', hov && !sel && !act && vis);
      });
      actualizarTip();
    }

    // Etiqueta de la zona en hover (o la activa), sobre su punto más cercano a la cámara
    function actualizarTip() {
      if (!tip) { return; }
      var id = estado.hover != null ? estado.hover : estado.activa, mejor = null, qm = null;
      if (id != null) {
        nodos.forEach(function (n) {
          if (n.p.id !== id) { return; }
          var q = proyectar(n.p, estado.theta);
          if (q.prof > (n.p.min != null ? n.p.min : 0.08) && (!qm || q.prof > qm.prof)) { mejor = n; qm = q; }
        });
      }
      if (!mejor) { tip.classList.remove('is-on'); return; }
      tipNum.textContent = id;
      tipNombre.textContent = nombreZona(id);
      var vw = visor.clientWidth || 1, tw = tip.offsetWidth;
      var px = qm.x / W * vw, mitad = tw / 2 + 8;
      var cx = Math.max(mitad, Math.min(vw - mitad, px));      // sin salirse del visor
      tip.style.left = (cx / vw * 100).toFixed(2) + '%';
      tip.style.top = (qm.y / H * 100).toFixed(2) + '%';
      tip.style.setProperty('--bm-arrow', (px - cx).toFixed(1) + 'px');   // la flecha sigue señalando al punto
      tip.classList.add('is-on');
    }

    /* ---------------------------------------------------------- Pintado */
    var pendiente = false;
    function pintar() {
      if (pendiente) { return; }
      pendiente = true;
      requestAnimationFrame(function () {
        pendiente = false;
        var img = frameCercano();
        ctx.clearRect(0, 0, W, H);
        if (img) { ctx.drawImage(img, 0, 0, W, H); }
        actualizarCapa();
      });
    }
    function setTheta(v) {
      estado.theta = ((v % 360) + 360) % 360;
      pintar();
    }

    /* ---------------------------------------------------------- Animación (solo cuando hace falta) */
    var raf = 0;
    function kick() { if (!raf) { raf = requestAnimationFrame(tick); } }
    function tick() { raf = 0; if (paso()) { kick(); } }
    function paso() {
      if (estado.auto && !estado.arrastrando) {
        if (!estado.visible || document.hidden) { return false; }
        setTheta(estado.theta + 0.6);
        return true;
      }
      if (estado.objetivo !== null) {
        var d = estado.objetivo - estado.theta;
        d = ((d + 540) % 360) - 180;
        if (Math.abs(d) < 0.3) { setTheta(estado.objetivo); estado.objetivo = null; return false; }
        setTheta(estado.theta + d * 0.18);
        return true;
      }
      if (!estado.arrastrando && Math.abs(estado.velocidad) > 0.05) {
        setTheta(estado.theta + estado.velocidad);
        estado.velocidad *= FRICCION;
        if (Math.abs(estado.velocidad) <= 0.05) {
          estado.velocidad = 0;
          var cerca = SNAPS.filter(function (s) { return Math.abs(((estado.theta - s + 540) % 360) - 180) < 12; })[0];
          if (cerca !== undefined) { estado.objetivo = cerca; return true; }
          return false;
        }
        return true;
      }
      return false;
    }
    function irA(angulo) {
      root.classList.add('bm-used');
      estado.auto = false;
      if (btnAuto) { btnAuto.classList.remove('is-active'); btnAuto.setAttribute('aria-pressed', 'false'); }
      estado.velocidad = 0;
      if (reducido) { estado.objetivo = null; setTheta(angulo); return; }
      estado.objetivo = angulo;
      kick();
    }

    /* ---------------------------------------------------------- Arrastre y teclado (solo con el visor enfocado) */
    var ultimoX = 0, ultimoT = 0;
    visor.addEventListener('pointerdown', function (e) {
      if (e.target.closest('.bm-pin')) { return; }
      root.classList.add('bm-used');                         // la pista de giro no vuelve a salir
      estado.arrastrando = true; estado.objetivo = null; estado.velocidad = 0;
      ultimoX = e.clientX; ultimoT = performance.now();
      visor.classList.add('is-dragging');
      try { visor.setPointerCapture(e.pointerId); } catch (err) { /* puntero ya liberado */ }
    });
    visor.addEventListener('pointermove', function (e) {
      if (!estado.arrastrando) { return; }
      var esc = visor.getBoundingClientRect().width / W;     // compensar el tamaño en pantalla
      var dx = (e.clientX - ultimoX) / esc;
      var dt = Math.max(1, performance.now() - ultimoT);
      estado.velocidad = reducido ? 0 : Math.max(-6, Math.min(6, dx * SENSIBILIDAD * (16 / dt)));
      setTheta(estado.theta + dx * SENSIBILIDAD);
      ultimoX = e.clientX; ultimoT = performance.now();
    });
    function soltar() {
      if (!estado.arrastrando) { return; }
      estado.arrastrando = false;
      visor.classList.remove('is-dragging');
      kick();
    }
    visor.addEventListener('pointerup', soltar);
    visor.addEventListener('pointercancel', soltar);
    visor.addEventListener('wheel', function (e) {
      if (!e.shiftKey) { return; }
      e.preventDefault(); estado.objetivo = null;
      setTheta(estado.theta + e.deltaY * 0.2);
    }, { passive: false });
    visor.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') { return; }
      e.preventDefault(); estado.objetivo = null; root.classList.add('bm-used');
      setTheta(estado.theta + (e.key === 'ArrowLeft' ? -5 : 5));
    });

    /* ---------------------------------------------------------- Controles del visor */
    $$('[data-bm-go]', root).forEach(function (b) {
      b.addEventListener('click', function () { irA(Number(b.getAttribute('data-bm-go'))); });
    });
    if (btnAuto) {
      if (reducido) { btnAuto.hidden = true; }
      btnAuto.addEventListener('click', function () {
        estado.auto = !estado.auto; estado.objetivo = null; root.classList.add('bm-used');
        btnAuto.classList.toggle('is-active', estado.auto);
        btnAuto.setAttribute('aria-pressed', estado.auto ? 'true' : 'false');
        kick();
      });
    }
    document.addEventListener('visibilitychange', kick);

    /* ---------------------------------------------------------- Sexo */
    $$('[data-bm-sex]', root).forEach(function (b) {
      b.addEventListener('click', function () { cambiarSexo(b.getAttribute('data-bm-sex')); });
      // El hombre solo se descarga al elegirlo; al acercar el puntero se adelanta la carga
      b.addEventListener('pointerenter', function () { if (estado.visible) { cargar(b.getAttribute('data-bm-sex')); } });
      b.addEventListener('focus', function () { if (estado.visible) { cargar(b.getAttribute('data-bm-sex')); } });
    });
    function cambiarSexo(sexo) {
      if (sexo !== 'mujer' && sexo !== 'hombre') { return; }
      estado.sexo = sexo;
      root.setAttribute('data-sexo', sexo);
      $$('[data-bm-sex]', root).forEach(function (b) {
        var on = b.getAttribute('data-bm-sex') === sexo;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      cargar(sexo);
      progreso();
      if (estado.activa !== null && !ZONAS[sexo].some(function (z) { return z.id === estado.activa; })) { estado.activa = null; }
      construirCapa();
      filtrarTratamientos();
      refrescar();
    }

    /* ---------------------------------------------------------- Zonas: selección y panel */
    // Filtra los tratamientos del panel activo según el sexo; si queda vacío se muestran todos.
    function filtrarTratamientos() {
      Object.keys(paneles).forEach(function (id) {
        var items = $$('[data-treat]', paneles[id]);
        var attr = estado.sexo === 'hombre' ? 'data-men' : 'data-women';
        var coinciden = items.filter(function (i) { return i.getAttribute(attr) === '1'; }).length;
        items.forEach(function (i) { i.hidden = coinciden > 0 && i.getAttribute(attr) !== '1'; });
      });
    }

    function seleccionar(id, opc) {
      opc = opc || {};
      if (!paneles[id]) { return; }
      estado.activa = id;
      // Desde la leyenda: girar el modelo hasta la vista donde se ve la zona
      if (opc.girar) {
        var algunaVisible = nodos.some(function (n) { return n.p.id === id && visibleEn(n.p, estado.theta); });
        if (!algunaVisible) { irA(VISTAS[catalogo[id].vista] != null ? VISTAS[catalogo[id].vista] : 0); }
      }
      refrescar();
      // En móvil el panel queda bajo el visor; en escritorio solo si quedó fuera de la vista
      if (opc.desplazar) {
        var movil = window.matchMedia && window.matchMedia('(max-width: 1023px)').matches;
        if (movil || paneles[id].getBoundingClientRect().top > window.innerHeight * 0.7) {
          paneles[id].scrollIntoView({ behavior: reducido ? 'auto' : 'smooth', block: 'start' });
        }
      }
    }

    if (leyenda) {
      $$('[data-bm-zone-btn]', leyenda).forEach(function (b) {
        var id = Number(b.getAttribute('data-bm-zone-btn'));
        b.addEventListener('click', function () { seleccionar(id, { girar: true, desplazar: true }); });
        b.addEventListener('pointerenter', function () { estado.hover = id; pintar(); });
        b.addEventListener('pointerleave', function () { estado.hover = null; pintar(); });
      });
    }

    // Botones dentro de los paneles (delegación)
    root.addEventListener('click', function (e) {
      var b = e.target.closest('[data-bm-toggle-zone]');
      if (b) { alternarZona(Number(b.getAttribute('data-bm-toggle-zone'))); return; }
      b = e.target.closest('[data-bm-interest]');
      if (b) { alternarTrat(Number(b.getAttribute('data-zone-id')), Number(b.getAttribute('data-bm-interest'))); return; }
      b = e.target.closest('[data-bm-remove-zone]');
      if (b) { alternarZona(Number(b.getAttribute('data-bm-remove-zone'))); return; }
      b = e.target.closest('[data-bm-remove-treat]');
      if (b) { alternarTrat(Number(b.getAttribute('data-zone-id')), Number(b.getAttribute('data-bm-remove-treat'))); }
    });

    /* ---------------------------------------------------------- Plan: pintado, WhatsApp y compra */
    // Tratamientos del plan que aplican al sexo elegido (los ocultos por el filtro se conservan
    // en el plan, para recuperarlos al volver a cambiar de sexo, pero no se muestran, compran ni envían)
    function tratsActivos(zid) {
      return (miPlan.trat[zid] || []).filter(function (tid) {
        var el = paneles[zid] && paneles[zid].querySelector('[data-treat="' + tid + '"]');
        return !(el && el.hidden);
      });
    }
    function tratamientosCompra() {
      // Un paquete por tratamiento marcado (el primero disponible), sin repetir productos
      var ids = [];
      zonasActivas().forEach(function (zid) {
        tratsActivos(zid).forEach(function (tid) {
          var p = catalogo[zid].trat[tid].compra;
          if (p && ids.indexOf(p) === -1) { ids.push(p); }
        });
      });
      return ids;
    }
    function totalTratamientos() {
      return zonasActivas().reduce(function (n, z) { return n + tratsActivos(z).length; }, 0);
    }
    function mensajeWhatsApp() {
      var etiqueta = (T.sex && T.sex[estado.sexo]) || estado.sexo;
      var lineas = zonasActivas().sort(function (a, b) { return a - b; }).map(function (zid) {
        var titulos = tratsActivos(zid).map(function (tid) { return catalogo[zid].trat[tid].titulo; });
        return '• ' + nombreZona(zid) + ': ' + (titulos.length ? titulos.join(', ') : tx('waZoneOnly', '(valoración de la zona)'));
      });
      return fmt(tx('waGreeting', 'Hola, quiero agendar una valoración. Mi plan ({sexo}):'), { sexo: etiqueta }) + '\n' + lineas.join('\n');
    }

    function pintarPlan() {
      if (!plan) { return; }
      var lista = $('[data-bm="plan-list"]', plan);
      var nz = zonasActivas().length, nt = totalTratamientos();
      var compra = shop ? tratamientosCompra() : [];
      plan.classList.toggle('is-visible', nz > 0);
      if (nz === 0) { plan.classList.remove('is-open'); }
      var toggle = $('[data-bm="plan-toggle"]', plan);
      if (toggle) { toggle.setAttribute('aria-expanded', plan.classList.contains('is-open') ? 'true' : 'false'); }

      $$('[data-bm="plan-badge"]', plan).forEach(function (b) { b.textContent = nz; });
      var resumen = $('[data-bm="plan-count"]', plan);
      if (resumen) {
        resumen.textContent = nz === 0 ? '' :
          fmt(nz === 1 ? tx('zoneOne', '{n} zona') : tx('zoneMany', '{n} zonas'), { n: nz }) + ' · ' +
          fmt(nt === 1 ? tx('treatOne', '{n} tratamiento') : tx('treatMany', '{n} tratamientos'), { n: nt });
      }
      var vacioEl = $('[data-bm="plan-empty"]', plan);
      if (vacioEl) { vacioEl.hidden = nz > 0; }
      var acciones = $('[data-bm="plan-actions"]', plan);
      if (acciones) { acciones.hidden = nz === 0; }

      if (lista) {
        lista.textContent = '';
        zonasActivas().sort(function (a, b) { return a - b; }).forEach(function (zid) {
          var li = document.createElement('li');
          li.className = 'bm-plan-zone';
          var cab = document.createElement('div');
          cab.className = 'bm-plan-zone-head';
          var num = document.createElement('span');
          num.className = 'bm-num'; num.textContent = zid;
          var nom = document.createElement('strong');
          nom.textContent = nombreZona(zid);
          var quitar = document.createElement('button');
          quitar.type = 'button'; quitar.className = 'bm-x';
          quitar.setAttribute('data-bm-remove-zone', zid);
          quitar.setAttribute('aria-label', fmt(tx('removeZone', 'Quitar {nombre} del plan'), { nombre: nombreZona(zid) }));
          quitar.innerHTML = '&times;';
          cab.appendChild(num); cab.appendChild(nom); cab.appendChild(quitar);
          li.appendChild(cab);
          var ul = document.createElement('ul');
          ul.className = 'bm-plan-treats';
          var ts = tratsActivos(zid);
          if (!ts.length) {
            var vi = document.createElement('li');
            vi.className = 'is-note';
            vi.textContent = tx('waZoneOnly', '(valoración de la zona)');
            ul.appendChild(vi);
          }
          ts.forEach(function (tid) {
            var ti = document.createElement('li');
            var span = document.createElement('span');
            span.textContent = catalogo[zid].trat[tid].titulo;
            var q = document.createElement('button');
            q.type = 'button'; q.className = 'bm-x';
            q.setAttribute('data-bm-remove-treat', tid);
            q.setAttribute('data-zone-id', zid);
            q.setAttribute('aria-label', fmt(tx('removeTreat', 'Quitar {nombre}'), { nombre: catalogo[zid].trat[tid].titulo }));
            q.innerHTML = '&times;';
            ti.appendChild(span); ti.appendChild(q);
            ul.appendChild(ti);
          });
          li.appendChild(ul);
          lista.appendChild(li);
        });
      }

      var wa = $('[data-bm="plan-wa"]', plan);
      if (wa && nz > 0 && waNumber) {
        wa.href = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(mensajeWhatsApp());
      }
      var buy = $('[data-bm="plan-buy"]', plan);
      if (buy) {
        buy.hidden = compra.length === 0;
        var lbl = $('[data-bm="plan-buy-label"]', buy);
        if (lbl) { lbl.textContent = fmt(tx('buy', 'Comprar paquetes ({n})'), { n: compra.length }); }
      }
    }

    var comprando = false;
    function comprar() {
      var ids = tratamientosCompra();
      if (comprando || !ids.length || !window.fetch) { return; }
      comprando = true;
      var buy = $('[data-bm="plan-buy"]', plan);
      if (buy) { buy.classList.add('is-loading'); }
      var csrf = (window.APP && window.APP.csrf) || '';
      var ok = 0, ultimo = null, i = 0;
      // Evitar duplicar cantidades: los paquetes que ya están en el carrito no se vuelven a agregar
      var yaEnCarrito = function () {
        if (!cartPage) { return Promise.resolve([]); }
        return fetch(cartPage, { credentials: 'same-origin', headers: { 'Accept': 'text/html' } })
          .then(function (r) { return r.ok ? r.text() : ''; })
          .then(function (html) {
            var enc = [], re = /name="cantidades\[(\d+)\]"/g, m;
            while ((m = re.exec(html))) { enc.push(Number(m[1])); }
            return enc;
          }).catch(function () { return []; });
      };
      yaEnCarrito().then(function (enc) {
        var nuevos = ids.filter(function (id) { return enc.indexOf(id) === -1; });
        ok = ids.length - nuevos.length;   // ya presentes: cuentan como logrados
        ids = nuevos;
        siguiente();
      });
      // Una petición tras otra: la sesión del carrito se actualiza de forma ordenada
      function siguiente() {
        if (i >= ids.length) { return fin(); }
        var datos = new FormData();
        datos.append('_token', csrf);
        datos.append('producto', ids[i++]);
        datos.append('cantidad', 1);
        fetch(cartUrl, {
          method: 'POST', body: datos, credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) { return r.json(); })
          .then(function (res) { if (res && res.ok) { ok++; ultimo = res; } })
          .catch(function () { /* se cuenta como fallido */ })
          .then(siguiente);
      }
      function fin() {
        comprando = false;
        if (buy) { buy.classList.remove('is-loading'); }
        if (ok > 0) {
          if (ultimo && window.APP && window.APP.updateCartCount) { window.APP.updateCartCount(ultimo.count); }
          if (typeof window.fbq === 'function') { window.fbq('track', 'AddToCart'); }
          // Con el mini-carrito (shop-core.js) se muestra el panel lateral; si no, se va al carrito
          var mini = window.APP && window.APP.miniCart;
          if (mini) {
            mini.load().then(function () { mini.open(buy); }).catch(function () { if (cartPage) { window.location.href = cartPage; } });
          } else if (cartPage) { window.location.href = cartPage; }
        } else if (window.APP && window.APP.toast) {
          window.APP.toast(tx('buyError', 'No se pudieron agregar los paquetes. Intenta de nuevo.'), 'error');
        }
      }
    }
    if (plan) {
      var bBuy = $('[data-bm="plan-buy"]', plan);
      if (bBuy) { bBuy.addEventListener('click', comprar); }
      var bClear = $('[data-bm="plan-clear"]', plan);
      if (bClear) { bClear.addEventListener('click', limpiar); }
      var bWa = $('[data-bm="plan-wa"]', plan);
      if (bWa) { bWa.addEventListener('click', function () { if (typeof window.fbq === 'function') { window.fbq('track', 'Lead'); } }); }
      var bToggle = $('[data-bm="plan-toggle"]', plan);
      if (bToggle) { bToggle.addEventListener('click', function () { plan.classList.toggle('is-open'); pintarPlan(); }); }
    }

    /* ---------------------------------------------------------- Refresco general de la interfaz */
    function refrescar() {
      // Panel activo
      Object.keys(paneles).forEach(function (id) { paneles[id].hidden = Number(id) !== estado.activa; });
      if (vacio) { vacio.hidden = estado.activa !== null; }
      // Leyenda
      if (leyenda) {
        $$('[data-bm-zone-btn]', leyenda).forEach(function (b) {
          var id = Number(b.getAttribute('data-bm-zone-btn'));
          b.classList.toggle('is-plan', enPlan(id));
          b.classList.toggle('is-active', estado.activa === id);
          b.setAttribute('aria-pressed', estado.activa === id ? 'true' : 'false');
        });
      }
      // Botones de cada panel
      Object.keys(paneles).forEach(function (id) {
        var zid = Number(id), on = enPlan(zid);
        var bz = $('[data-bm-toggle-zone]', paneles[id]);
        if (bz) {
          bz.classList.toggle('is-on', on);
          bz.setAttribute('aria-pressed', on ? 'true' : 'false');
          var l = $('[data-bm-label]', bz);
          if (l) { l.textContent = on ? tx('zoneRemove', 'Quitar zona de mi plan') : tx('zoneAdd', 'Agregar zona a mi plan'); }
        }
        $$('[data-bm-interest]', paneles[id]).forEach(function (bi) {
          var m = marcado(zid, Number(bi.getAttribute('data-bm-interest')));
          bi.classList.toggle('is-on', m);
          bi.setAttribute('aria-pressed', m ? 'true' : 'false');
          var li = $('[data-bm-label]', bi);
          if (li) { li.textContent = m ? tx('interestOn', 'Me interesa ✓') : tx('interestOff', 'Me interesa'); }
        });
      });
      pintarPlan();
      guardar();
      pintar();
    }

    /* ---------------------------------------------------------- Arranque */
    // Tamaño en pantalla del visor (para que los pines mantengan un tamaño táctil)
    function medir() { estado.escala = (visor.clientWidth || W) / W; pintar(); }
    if (window.ResizeObserver) { new ResizeObserver(medir).observe(visor); } else { window.addEventListener('resize', medir); }
    medir();

    restaurar();
    root.setAttribute('data-sexo', estado.sexo);
    $$('[data-bm-sex]', root).forEach(function (b) {
      var on = b.getAttribute('data-bm-sex') === estado.sexo;
      b.classList.toggle('is-active', on);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
    construirCapa();
    filtrarTratamientos();
    refrescar();

    // Los fotogramas solo se piden cuando el visor se acerca a la pantalla
    function alVer() {
      estado.visible = true;
      cargar(estado.sexo);
      progreso();
      kick();
    }
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        var v = entries[0].isIntersecting;
        if (v && !estado.visible) { alVer(); } else { estado.visible = v; if (v) { kick(); } }
      }, { rootMargin: '250px 0px' }).observe(visor);
    } else {
      alVer();
    }
  }

  function arrancar() { $$('[data-bodymap]').forEach(iniciar); }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', arrancar); } else { arrancar(); }
})();
