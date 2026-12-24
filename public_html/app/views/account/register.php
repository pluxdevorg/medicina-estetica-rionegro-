<?php include __DIR__ . '/_assets.php'; ?>
<section class="section section-crema auth-section">
  <div class="container">
    <div class="auth-card">
      <?= render_partial('account/auth-head', ['active' => 'registro']) ?>
      <h1><?= e(__('Crear cuenta')) ?></h1>
      <p class="auth-lead"><?= e(__('Solo te toma un minuto.')) ?></p>
      <?= render_partial('account/auth-benefits') ?>
      <?= render_partial('account/flash') ?>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/registro/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="rg-nombre"><?= e(__('Nombre completo')) ?></label>
          <input id="rg-nombre" type="text" name="nombre" value="<?= e(old('nombre')) ?>" required autocomplete="name" autocapitalize="words">
        </div>
        <div class="field">
          <label for="rg-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="rg-email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false">
        </div>
        <div class="field">
          <label for="rg-tel"><?= e(__('Celular (opcional)')) ?></label>
          <input id="rg-tel" type="tel" name="telefono" value="<?= e(old('telefono')) ?>" autocomplete="tel" inputmode="tel">
        </div>
        <div class="field">
          <label for="rg-pass"><?= e(__('Contraseña')) ?></label>
          <?= render_partial('account/password-field', ['id' => 'rg-pass', 'name' => 'password', 'autocomplete' => 'new-password', 'required' => true, 'minlength' => 8]) ?>
          <span class="hint"><?= e(__('Mínimo 8 caracteres.')) ?></span>
        </div>
        <div class="field">
          <label for="rg-pass2"><?= e(__('Confirmar contraseña')) ?></label>
          <?= render_partial('account/password-field', ['id' => 'rg-pass2', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'required' => true, 'minlength' => 8]) ?>
          <span class="field-msg" data-match-msg="<?= e(__('Las contraseñas no coinciden.')) ?>" role="alert"></span>
        </div>
        <label class="check">
          <input type="checkbox" name="terminos" value="1" required>
          <span><?= e(__('Acepto la')) ?> <a href="<?= e(url('/politica-de-privacidad/')) ?>" target="_blank" rel="noopener"><?= e(__('política de tratamiento de datos')) ?></a>.</span>
        </label>
        <label class="check">
          <input type="checkbox" name="ofertas" value="1">
          <span><?= e(__('Quiero recibir ofertas y novedades por correo (opcional).')) ?></span>
        </label>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Crear cuenta')) ?></button>
      </form>
      <p class="auth-fineprint"><?= e(GoogleLogin::configured() ? __('¿Prefieres no usar contraseña? Entra con Google o con un código por correo.') : __('¿Prefieres no usar contraseña? Entra con un código que te enviamos al correo.')) ?> <a href="<?= e(url('/mi-cuenta/ingresar/')) ?>"><?= e(__('Ver opciones')) ?></a></p>
    </div>
  </div>
</section>
