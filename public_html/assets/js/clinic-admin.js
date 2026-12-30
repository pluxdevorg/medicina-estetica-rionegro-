/* Panel → Nuestra clínica: sube las fotos una por una (ya livianas), y las ordena o quita antes de guardar. */
(function () {
  'use strict';
  var form = document.querySelector('[data-clinic]');
  if (!form) { return; }
  var list = form.querySelector('[data-photos]'), files = form.querySelector('[data-files]');
  var drop = form.querySelector('[data-drop]'), status = form.querySelector('[data-status]');
  var template = document.querySelector('[data-photo-template]');
  var submit = form.querySelector('[type="submit"]');
  var max = parseInt(form.getAttribute('data-max'), 10), busy = false, SIDE = 2000;

  function say(text, error) { status.textContent = text; status.classList.toggle('is-error', !!error); }
  function changed() { list.dispatchEvent(new Event('input', { bubbles: true })); }

  // Reduce la foto en el navegador: sube rápido, derecha y sin los datos ocultos de la cámara (ubicación, fecha…)
  function shrink(file) {
    return new Promise(function (ok, fail) {
      if (!/^image\/(jpeg|png|webp)$/.test(file.type)) { fail(new Error('no es una foto JPG, PNG o WEBP.')); return; }
      var url = URL.createObjectURL(file), im = new Image();
      im.onerror = function () { URL.revokeObjectURL(url); fail(new Error('no se pudo abrir.')); };
      im.onload = function () {
        var k = Math.min(1, SIDE / Math.max(im.naturalWidth, im.naturalHeight)), canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(im.naturalWidth * k)); canvas.height = Math.max(1, Math.round(im.naturalHeight * k));
        var c = canvas.getContext('2d');
        c.imageSmoothingQuality = 'high';
        c.fillStyle = '#fff'; c.fillRect(0, 0, canvas.width, canvas.height);
        c.drawImage(im, 0, 0, canvas.width, canvas.height);
        URL.revokeObjectURL(url);
        canvas.toBlob(function (blob) { if (blob) { ok(blob); } else { fail(new Error('no se pudo preparar.')); } }, 'image/jpeg', 0.86);
      };
      im.src = url;
    });
  }
  function upload(file) {
    return shrink(file).then(function (blob) {
      var body = new FormData();
      body.append('_token', form.querySelector('[name="_token"]').value);
      body.append('image', blob, file.name.replace(/\.[^.]*$/, '') + '.jpg');
      return fetch(form.getAttribute('data-upload'), { method: 'POST', body: body, credentials: 'same-origin', headers: { Accept: 'application/json' } });
    }).then(function (r) {
      if (!/json/.test(r.headers.get('Content-Type') || '')) {
        throw new Error(r.redirected ? 'tu sesión se cerró. Recarga la página e ingresa de nuevo.' : 'no se pudo guardar. Inténtalo de nuevo.');
      }
      return r.json();
    }).then(function (res) {
      if (!res.ok) { throw new Error(res.message); }
      var li = template.content.firstElementChild.cloneNode(true);
      li.querySelector('[name="photo[]"]').value = res.path;
      li.querySelector('img').src = res.url;
      list.appendChild(li);
    });
  }
  function add(all) {
    all = Array.prototype.slice.call(all);
    if (!all.length || busy) { return; }
    var room = max - list.children.length;
    if (all.length > room) { say(room > 0 ? 'Solo caben ' + room + ' fotos más. Elige menos.' : 'Ya hay ' + max + ' fotos, que es el máximo.', true); return; }
    var done = 0, errors = [];
    busy = true; files.disabled = submit.disabled = true; drop.classList.add('is-busy');
    all.reduce(function (before, file, i) {
      return before.then(function () {
        say('Subiendo foto ' + (i + 1) + ' de ' + all.length + '…');
        return upload(file).then(function () { done++; }).catch(function (e) {
          errors.push('“' + file.name + '”: ' + (e instanceof TypeError ? 'sin conexión. Revisa internet e inténtalo de nuevo.' : e.message));
        });
      });
    }, Promise.resolve()).then(function () {
      busy = false; files.disabled = submit.disabled = false; files.value = ''; drop.classList.remove('is-busy');
      var ok = done ? (done === 1 ? 'Foto subida.' : done + ' fotos subidas.') + ' Escribe su descripción, si quieres, y guarda.' : '';
      say(errors.length ? (ok + ' No subió ' + errors.join(' ')).trim() : ok, errors.length > 0);
    });
  }
  files.addEventListener('change', function () { add(files.files); });
  ['dragover', 'dragleave', 'drop'].forEach(function (type) {
    drop.addEventListener(type, function (e) {
      e.preventDefault();
      drop.classList.toggle('is-over', type === 'dragover');
      if (type === 'drop') { add(e.dataTransfer.files); }
    });
  });

  list.addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) { return; }
    var li = b.closest('[data-photo]');
    if (b.hasAttribute('data-remove')) {
      var gone = document.createElement('input');
      gone.type = 'hidden'; gone.name = 'removed[]'; gone.value = li.querySelector('[name="photo[]"]').value;
      form.appendChild(gone);
      li.remove();
      say('Foto quitada. Se borra al guardar.');
      files.focus();
    } else if (b.hasAttribute('data-up') && li.previousElementSibling) {
      list.insertBefore(li, li.previousElementSibling); b.focus();
    } else if (b.hasAttribute('data-down') && li.nextElementSibling) {
      list.insertBefore(li.nextElementSibling, li); b.focus();
    } else { return; }
    changed();
  });
})();
