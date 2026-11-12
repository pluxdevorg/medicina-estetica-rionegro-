<?php
// Mensajes (errores, avisos) en línea, junto al formulario, en vez del aviso flotante.
$flashes = take_flashes();
if ($flashes): ?>
  <div class="inline-alerts">
    <?php foreach ($flashes as $f): $t = in_array($f['type'], ['error', 'success'], true) ? $f['type'] : 'info'; ?>
      <div class="inline-alert inline-alert-<?= e($t) ?>" role="<?= $t === 'error' ? 'alert' : 'status' ?>">
        <?= icon($t === 'success' ? 'check-circle' : ($t === 'error' ? 'alert' : 'sparkle')) ?>
        <span><?= e($f['message']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
