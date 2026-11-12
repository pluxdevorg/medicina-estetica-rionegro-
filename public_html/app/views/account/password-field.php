<?php
/**
 * Campo de contraseña con botón mostrar/ocultar (el botón lo activa account.js; sin JS queda oculto).
 * @var string $id  @var string $name  @var string $autocomplete  @var bool $required  @var int $minlength  @var bool $autofocus
 */
?>
<div class="pass-wrap">
  <input id="<?= e($id) ?>" type="password" name="<?= e($name) ?>" autocomplete="<?= e($autocomplete) ?>"<?= !empty($required) ? ' required' : '' ?><?= !empty($minlength) ? ' minlength="' . (int) $minlength . '"' : '' ?><?= !empty($autofocus) ? ' autofocus' : '' ?>>
  <button type="button" class="pass-toggle" hidden data-pass-toggle aria-controls="<?= e($id) ?>" aria-pressed="false" aria-label="<?= e(__('Mostrar contraseña')) ?>" data-show="<?= e(__('Mostrar contraseña')) ?>" data-hide="<?= e(__('Ocultar contraseña')) ?>"><?= icon('eye') ?></button>
</div>
