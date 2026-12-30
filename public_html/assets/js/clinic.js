/* Nuestra clínica: abre las fotos en grande. Sin JS, cada foto abre su imagen. */
(function () {
  'use strict';
  var links = Array.prototype.slice.call(document.querySelectorAll('[data-clinic-grid] a'));
  var box = document.querySelector('[data-clinic-box]');
  if (!links.length || !box || !box.showModal) { return; }
  var img = box.querySelector('img'), caption = box.querySelector('figcaption');
  var prev = box.querySelector('[data-prev]'), next = box.querySelector('[data-next]');
  var at = 0;
  function show(i) {
    at = (i + links.length) % links.length;
    img.src = links[at].href;
    img.alt = links[at].querySelector('img').alt;
    caption.textContent = [links[at].getAttribute('data-caption'), links.length > 1 ? (at + 1) + ' / ' + links.length : ''].filter(Boolean).join(' · ');
  }
  prev.hidden = next.hidden = links.length < 2;
  links.forEach(function (a, i) {
    a.addEventListener('click', function (e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey) { return; }
      e.preventDefault();
      show(i);
      box.showModal();
      document.body.style.overflow = 'hidden';
    });
  });
  prev.addEventListener('click', function () { show(at - 1); });
  next.addEventListener('click', function () { show(at + 1); });
  box.querySelector('[data-close]').addEventListener('click', function () { box.close(); });
  box.addEventListener('click', function (e) { if (e.target.tagName === 'FIGURE') { box.close(); } });
  box.addEventListener('close', function () { document.body.style.overflow = ''; links[at].focus({ preventScroll: true }); });
  box.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') { show(at - 1); } else if (e.key === 'ArrowRight') { show(at + 1); }
  });
  // Deslizar con un dedo
  var x0 = null;
  box.addEventListener('touchstart', function (e) { x0 = e.touches.length === 1 ? e.touches[0].clientX : null; }, { passive: true });
  box.addEventListener('touchend', function (e) {
    if (x0 === null || links.length < 2) { return; }
    var d = e.changedTouches[0].clientX - x0;
    x0 = null;
    if (Math.abs(d) > 50) { show(at + (d < 0 ? 1 : -1)); }
  });
})();
