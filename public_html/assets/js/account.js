/* Área de cliente: cuenta regresiva de "Reenviar código", mostrar/ocultar contraseña,
   aviso de contraseñas distintas y sugerencias de municipio. Todo es mejora: sin JS los formularios funcionan igual. */
(function () {
  'use strict';

  // --- Reenviar código con cuenta regresiva
  var btn = document.querySelector('[data-cooldown]');
  if (btn) {
    var left = parseInt(btn.getAttribute('data-cooldown'), 10) || 0;
    var label = btn.getAttribute('data-label');
    var wait = btn.getAttribute('data-wait') || '{s}';
    var tick = function () {
      if (left <= 0) {
        btn.disabled = false;
        btn.textContent = label;
        return;
      }
      btn.disabled = true;
      btn.textContent = wait.replace('{s}', String(left));
      left -= 1;
      window.setTimeout(tick, 1000);
    };
    tick();
  }

  // --- Código de 6 dígitos: solo números
  var code = document.querySelector('.code-input');
  if (code) {
    code.addEventListener('input', function () {
      code.value = code.value.replace(/[^0-9 ]/g, '');
    });
  }

  // --- Mostrar / ocultar contraseña
  document.querySelectorAll('[data-pass-toggle]').forEach(function (toggle) {
    var input = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!input) { return; }
    toggle.hidden = false;
    toggle.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
      toggle.setAttribute('aria-label', toggle.getAttribute(show ? 'data-hide' : 'data-show'));
      toggle.classList.toggle('is-on', show);
    });
  });

  // --- Confirmación de contraseña: avisa si no coinciden
  document.querySelectorAll('[data-match-msg]').forEach(function (msg) {
    var form = msg.closest('form');
    if (!form) { return; }
    var pass = form.querySelector('input[name="password"]');
    var conf = form.querySelector('input[name="password_confirmation"]');
    if (!pass || !conf) { return; }
    var text = msg.getAttribute('data-match-msg') || '';
    var check = function () {
      var bad = conf.value !== '' && conf.value !== pass.value;
      msg.textContent = bad ? text : '';
      conf.setAttribute('aria-invalid', bad ? 'true' : 'false');
    };
    pass.addEventListener('input', check);
    conf.addEventListener('input', check);
    form.addEventListener('submit', function (ev) {
      if (conf.value !== pass.value) {
        ev.preventDefault();
        check();
        conf.focus();
      }
    });
  });

  // --- Municipios sugeridos según el departamento (assets/data/colombia.json)
  var form = document.querySelector('form[data-municipios]');
  var depto = document.getElementById('pf-depto');
  var list = document.getElementById('pf-municipios');
  if (form && depto && list && window.fetch) {
    var norm = function (t) {
      return String(t || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();
    };
    var data = null;
    var fill = function () {
      list.innerHTML = '';
      if (!data) { return; }
      var key = norm(depto.value);
      var dep = data.filter(function (d) { return norm(d.n) === key; })[0];
      if (!dep) { return; }
      dep.m.forEach(function (m) {
        var o = document.createElement('option');
        o.value = m[1];
        list.appendChild(o);
      });
    };
    depto.addEventListener('change', fill);
    fetch(form.getAttribute('data-municipios'), { credentials: 'same-origin' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (j) { data = j; fill(); })
      .catch(function () { /* sin sugerencias: el municipio queda como texto libre */ });
  }
})();
