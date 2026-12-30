<?php
/**
 * Panel → Nuestra clínica: texto y fotos de la página /nuestra-clinica/. Las fotos se suben al elegirlas; lo demás, con Guardar.
 * @var array $clinic  Clinic::data()
 */
$live = Clinic::visible();
$photoRow = function (array $p): void { ?>
  <li class="clinic-photo" data-photo>
    <input type="hidden" name="photo[]" value="<?= e($p['path']) ?>">
    <img src="<?= $p['path'] !== '' ? e(media($p['path'])) : 'data:,' ?>" alt="">
    <div class="clinic-photo-fields">
      <input type="text" name="caption[]" value="<?= e($p['caption']) ?>" maxlength="80" aria-label="Descripción" placeholder="Descripción. Ej: Sala de espera">
      <input type="text" name="caption_en[]" value="<?= e($p['caption_en']) ?>" maxlength="80" aria-label="Descripción en inglés" placeholder="En inglés. Ej: Waiting room">
    </div>
    <div class="clinic-photo-tools">
      <button class="icon-btn" type="button" data-up title="Subir un puesto" aria-label="Subir un puesto"><?= icon('chevron-down') ?></button>
      <button class="icon-btn" type="button" data-down title="Bajar un puesto" aria-label="Bajar un puesto"><?= icon('chevron-down') ?></button>
      <button class="icon-btn danger" type="button" data-remove title="Quitar foto" aria-label="Quitar foto"><?= icon('trash') ?></button>
    </div>
  </li>
<?php };
?>
<form class="crud-form" action="<?= e(url('/admin/nuestra-clinica/')) ?>" method="post" data-crud-form data-clinic data-upload="<?= e(url('/admin/nuestra-clinica/foto/')) ?>" data-max="<?= Clinic::MAX_PHOTOS ?>" novalidate>
  <?= csrf_field() ?>
  <div class="form-top">
    <p class="page-note"><?= $live ? 'La página está publicada y sale en el menú, dentro de Nosotros.' : 'La página está oculta. Sube las fotos, mírala en la vista previa y publícala cuando esté lista.' ?></p>
    <div class="form-actions">
      <a class="btn btn-light btn-sm" href="<?= e(url(Clinic::PATH . ($live ? '' : '?previa=1'))) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> <?= $live ? 'Ver en el sitio' : 'Vista previa' ?></a>
    </div>
  </div>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Fotos</h2><p class="section-help">La primera foto es la que más se destaca. Mejor si son horizontales.</p></header>
    <ul class="clinic-photos" data-photos><?php foreach ($clinic['photos'] as $p) { $photoRow($p); } ?></ul>
    <label class="clinic-drop" data-drop>
      <input type="file" accept="image/jpeg,image/png,image/webp" multiple data-files>
      <?= icon('image') ?><strong>Agregar fotos</strong><span>Elige una o varias, o arrástralas aquí.</span>
    </label>
    <p class="clinic-status" data-status role="status"></p>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Texto y publicación</h2></header>
    <div class="fields">
      <div class="field w-half"><label for="f-text">Texto</label>
        <textarea id="f-text" name="text" rows="4" maxlength="600"><?= e($clinic['text']) ?></textarea></div>
      <div class="field w-half"><label for="f-text_en">Texto en inglés</label>
        <textarea id="f-text_en" name="text_en" rows="4" maxlength="600" placeholder="<?= e(I18n::with('en', fn () => __($clinic['text']))) ?>"><?= e($clinic['text_en']) ?></textarea>
        <small class="help">Vacío = se usa el texto gris.</small></div>
      <div class="field w-half">
        <label class="switch"><input type="checkbox" name="active" value="1"<?= $clinic['active'] ? ' checked' : '' ?>><span></span>Mostrar en el sitio</label>
        <small class="help">Necesita al menos una foto.</small></div>
    </div>
  </section>

  <div class="savebar">
    <span class="savebar-status" data-dirty-label>Nuestra clínica</span>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar</button>
  </div>
</form>
<template data-photo-template><?php $photoRow(['path' => '', 'caption' => '', 'caption_en' => '']); ?></template>
<script src="<?= asset('js/clinic-admin.js') ?>" defer></script>
