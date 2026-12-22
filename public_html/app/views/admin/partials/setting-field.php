<?php
/**
 * Un campo de Ajustes (lo usan /admin/ajustes/ y /admin/envios/).
 * @var string $name
 * @var array $f
 */
$type = $f['type'] ?? 'text';
$value = (string) setting($name, '');
$envName = Wompi::envName($name); // definido como variable de entorno: no se edita aquí
?>
<div class="field <?= $type === 'textarea' ? 'w-full' : 'w-half' ?>">
  <?php if ($envName): ?>
    <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
    <input type="text" id="s-<?= e($name) ?>" value="Definido en la variable de entorno <?= e($envName) ?>" disabled>
  <?php elseif ($type === 'checkbox'): ?>
    <label class="switch"><input type="checkbox" name="<?= e($name) ?>" value="1" <?= $value === '1' ? 'checked' : '' ?>><span></span><?= e($f['label']) ?></label>
  <?php elseif ($type === 'textarea'): ?>
    <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
    <textarea id="s-<?= e($name) ?>" name="<?= e($name) ?>" rows="5"><?= e($value) ?></textarea>
  <?php elseif ($type === 'secret'): ?>
    <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
    <input type="password" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="" placeholder="<?= $value !== '' ? '•••••••• (guardado; escribe para reemplazarlo)' : 'Sin configurar' ?>" autocomplete="off">
  <?php elseif ($type === 'money'): ?>
    <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
    <div class="input-prefix"><span>$</span><input type="text" inputmode="numeric" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value !== '' ? number_format((float) $value, 0, ',', '.') : '') ?>" data-money></div>
  <?php else: ?>
    <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
    <input type="<?= $type === 'email' ? 'email' : ($type === 'number' ? 'number' : 'text') ?>" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>">
  <?php endif; ?>
  <?php if (!empty($f['help'])): ?><small class="help"><?= e($f['help']) ?></small><?php endif; ?>
</div>
