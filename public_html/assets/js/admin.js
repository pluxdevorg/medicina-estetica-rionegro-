/* Panel administrativo · interacción */
(function () {
  'use strict';
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  // Menú lateral en móvil
  var sidebar = $('[data-sidebar]');
  var backdrop = $('[data-sidebar-close]');
  function toggle(open) {
    if (!sidebar) { return; }
    sidebar.classList.toggle('is-open', open);
    if (backdrop) { backdrop.classList.toggle('is-open', open); }
  }
  $$('[data-sidebar-open]').forEach(function (b) { b.addEventListener('click', function () { toggle(true); }); });
  if (backdrop) { backdrop.addEventListener('click', function () { toggle(false); }); }

  // Confirmación antes de eliminar
  $$('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });

  // Filtros que se envían solos
  $$('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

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

  // Vista previa de imagen al seleccionar archivo
  $$('[data-image-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var preview = $('[data-image-preview]', input.closest('.image-field'));
      if (!preview || !input.files || !input.files[0]) { return; }
      var url = URL.createObjectURL(input.files[0]);
      preview.innerHTML = '<img src="' + url + '" alt="">';
    });
  });

  // Formato de miles en campos de dinero
  $$('[data-money]').forEach(function (input) {
    input.addEventListener('blur', function () {
      var raw = input.value.trim();
      if (raw === '' || raw.indexOf(',') !== -1) { return; }
      var digits = raw.replace(/\./g, '');
      if (/^\d+$/.test(digits)) { input.value = Number(digits).toLocaleString('es-CO'); }
    });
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

  // Avisar si se sale de un formulario con cambios sin guardar
  $$('[data-crud-form], [data-settings]').forEach(function (form) {
    var dirty = false;
    form.addEventListener('input', function () { dirty = true; });
    form.addEventListener('change', function () { dirty = true; });
    form.addEventListener('submit', function () { dirty = false; });
    window.addEventListener('beforeunload', function (e) {
      if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });
  });
})();
