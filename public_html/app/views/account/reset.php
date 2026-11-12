<?php
/** @var string $email @var string $token */
include __DIR__ . '/_assets.php';
?>
<section class="section section-crema auth-section">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Nueva contraseña')) ?></h1>
      <p class="auth-lead"><?= e(__('Elige una contraseña de al menos 8 caracteres.')) ?></p>
      <?= render_partial('account/flash') ?>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/restablecer/')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="email" value="<?= e($email) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div class="field">
          <label for="rs-pass"><?= e(__('Nueva contraseña')) ?></label>
          <?= render_partial('account/password-field', ['id' => 'rs-pass', 'name' => 'password', 'autocomplete' => 'new-password', 'required' => true, 'minlength' => 8, 'autofocus' => true]) ?>
          <span class="hint"><?= e(__('Mínimo 8 caracteres.')) ?></span>
        </div>
        <div class="field">
          <label for="rs-pass2"><?= e(__('Confirmar contraseña')) ?></label>
          <?= render_partial('account/password-field', ['id' => 'rs-pass2', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'required' => true, 'minlength' => 8]) ?>
          <span class="field-msg" data-match-msg="<?= e(__('Las contraseñas no coinciden.')) ?>" role="alert"></span>
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Guardar contraseña')) ?></button>
      </form>
    </div>
  </div>
</section>
