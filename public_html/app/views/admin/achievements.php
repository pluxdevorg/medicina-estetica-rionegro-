<?php
/**
 * Panel → Logros: los números del contador de Nosotros y Servicios.
 * @var array $items   Content::achievements() (con 'raw' = lo que se escribió, si hubo un error)
 * @var array $errors  campo => mensaje
 */
$err = fn (string $k) => isset($errors[$k]) ? '<small class="field-error">' . icon('alert') . e($errors[$k]) . '</small>' : '';
$inv = fn (string $k) => isset($errors[$k]) ? ' is-invalid' : '';
?>
<form class="crud-form" action="<?= e(url('/admin/logros/')) ?>" method="post" data-crud-form novalidate>
  <?= csrf_field() ?>
  <div class="form-top">
    <p class="page-note">Es el contador que se ve en las páginas Nosotros y Servicios. Un cambio aquí actualiza las dos.</p>
    <div class="form-actions">
      <a class="btn btn-light btn-sm" href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>#logros" target="_blank" rel="noopener"><?= icon('eye') ?> Ver en el sitio</a>
    </div>
  </div>

  <?php foreach ($items as $i => $a): ?>
    <section class="panel form-section">
      <header class="section-head"><h2 class="section-title"><?= e(Content::ACHIEVEMENTS[$i][3]) ?></h2></header>
      <div class="fields">
        <div class="field w-third<?= $inv("number_$i") ?>"><label for="f-number_<?= $i ?>">Número</label>
          <input type="text" inputmode="numeric" id="f-number_<?= $i ?>" name="number_<?= $i ?>" value="<?= e($a['raw'] ?? number_format($a['number'], 0, '', '.')) ?>" maxlength="12" data-money autocomplete="off" required><?= $err("number_$i") ?></div>
        <div class="field w-two-thirds"><span class="field-label">Signo</span>
          <label class="switch"><input type="checkbox" name="plus_<?= $i ?>" value="1"<?= $a['plus'] ? ' checked' : '' ?>><span></span>Mostrar “+” antes del número</label></div>
        <div class="field w-half<?= $inv("label_$i") ?>"><label for="f-label_<?= $i ?>">Texto</label>
          <input type="text" id="f-label_<?= $i ?>" name="label_<?= $i ?>" value="<?= e($a['label']) ?>" maxlength="40" required><?= $err("label_$i") ?></div>
        <div class="field w-half"><label for="f-label_en_<?= $i ?>">Texto en inglés</label>
          <input type="text" id="f-label_en_<?= $i ?>" name="label_en_<?= $i ?>" value="<?= e($a['label_en']) ?>" maxlength="40" placeholder="<?= e(I18n::with('en', fn () => __($a['label']))) ?>">
          <small class="help">Vacío = se usa el texto gris.</small></div>
      </div>
    </section>
  <?php endforeach; ?>

  <div class="savebar">
    <span class="savebar-status" data-dirty-label>Logros</span>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar</button>
  </div>
</form>
