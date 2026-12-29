<?php
/** Contador de logros (Nosotros y Servicios). Los valores se editan en el panel → Sitio web → Logros. */
?>
<div class="container counters" id="logros" data-counters>
  <?php foreach (Content::achievements() as $i => $a): ?>
    <div class="counter reveal">
      <img src="<?= e(SiteImages::url('logro_icono_' . ($i + 1))) ?>"<?= SiteImages::attr('logro_icono_' . ($i + 1)) ?> alt="" loading="lazy" width="64" height="64">
      <div class="num"><?= $a['plus'] ? '+' : '' ?><span data-count-to="<?= $a['number'] ?>"><?= number_format($a['number'], 0, '', is_en() ? ',' : '.') ?></span></div>
      <div class="label"><?= e(is_en() && $a['label_en'] !== '' ? $a['label_en'] : __($a['label'])) ?></div>
    </div>
  <?php endforeach; ?>
</div>
