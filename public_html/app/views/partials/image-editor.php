<?php
/** Barra y ventana para cambiar las imágenes fijas (panel → Imágenes estáticas). Solo la ve quien administra. */
$here = request_path();
?>
<div class="ie-bar" role="region" aria-label="Edición de imágenes">
  <div class="ie-bar-text"><strong>Cambiando imágenes</strong><span>Toca <b>Cambiar</b> sobre cualquier imagen marcada. Las fotos de tratamientos, productos, blog y equipo se cambian en su sección del panel.</span></div>
  <label class="ie-bar-page"><span class="sr-only">Página</span>
    <select data-ie-page>
      <?php $pages = SiteImages::pages(); if (!isset($pages[$here])): ?><option value="" selected>Otra página</option><?php endif; ?>
      <?php foreach ($pages as $path => $name): ?><option value="<?= e(url($path)) ?>"<?= $path === $here ? ' selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
    </select></label>
  <a class="btn btn-sm" href="<?= e(url('/admin/imagenes/salir/')) ?>">Terminar</a>
</div>

<dialog class="ie-dialog" data-ie-dialog aria-labelledby="ie-title">
  <div class="ie-head"><h2 id="ie-title" data-ie-title></h2><button class="ie-x" type="button" data-ie-close aria-label="Cerrar"><?= icon('close') ?></button></div>
  <p class="ie-help" data-ie-help></p>

  <div class="ie-stage" data-ie-stage>
    <div class="ie-frame" data-ie-frame tabindex="0" role="application" aria-label="Acomodar la imagen: arrástrala o usa las flechas del teclado; + y − acercan y alejan"><img data-ie-img alt="" draggable="false"></div>
    <label class="ie-drop" data-ie-drop><?= icon('image') ?><strong>Elegir una foto</strong><span>o arrástrala aquí</span><input type="file" accept="image/jpeg,image/png,image/webp" data-ie-file></label>
  </div>

  <div class="ie-zoom" data-ie-zoom-row><button type="button" data-ie-out aria-label="Alejar"><?= icon('minus') ?></button><input type="range" min="0" max="100" value="0" step="1" data-ie-zoom aria-label="Tamaño de la imagen"><button type="button" data-ie-in aria-label="Acercar"><?= icon('plus') ?></button></div>
  <p class="ie-msg" data-ie-msg role="status" aria-live="polite"></p>

  <div class="ie-actions">
    <button class="ie-link" type="button" data-ie-restore>Volver a la original</button>
    <button class="btn btn-outline btn-sm" type="button" data-ie-other>Elegir otra foto</button>
    <button class="btn btn-sm" type="button" data-ie-save>Guardar</button>
  </div>
</dialog>
<script type="application/json" id="ie-data"><?= json_encode(SiteImages::editorData(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<script src="<?= asset('js/image-editor.js') ?>" defer></script>
