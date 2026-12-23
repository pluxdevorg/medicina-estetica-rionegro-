<?php
include __DIR__ . '/_assets.php';
$google = GoogleLogin::configured();
$byCode = Mailer::ready(); // sin correo configurado no se ofrece el código: nunca llegaría
$flashHtml = render_partial('account/flash');
?>
<section class="section section-crema auth-section">
  <div class="container">
    <div class="auth-card">
      <?= render_partial('account/auth-head', ['active' => 'ingresar']) ?>
      <h1><?= e(__('Ingresar')) ?></h1>
      <p class="auth-lead"><?= e(__('Elige cómo quieres entrar.')) ?></p>
      <?= render_partial('account/auth-benefits') ?>
      <?= $flashHtml ?>

      <?php if ($google): ?>
        <form action="<?= e(url('/mi-cuenta/ingresar/google/')) ?>" method="post" class="auth-method">
          <?= csrf_field() ?>
          <button class="btn-google" type="submit">
            <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
            <span><?= e(__('Continuar con Google')) ?></span>
          </button>
        </form>
        <div class="auth-divider"><span><?= e(__('o')) ?></span></div>
      <?php endif; ?>

      <?php if ($byCode): ?>
      <form class="form-grid auth-method" action="<?= e(url('/mi-cuenta/ingresar/codigo/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="li-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="li-email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false" placeholder="<?= e(__('tucorreo@ejemplo.com')) ?>">
          <span class="hint"><?= e(__('Funciona con cualquier correo (Gmail, Outlook, iCloud…). Si no tienes cuenta, la creamos por ti.')) ?></span>
        </div>
        <label class="check">
          <input type="checkbox" name="ofertas" value="1">
          <span><?= e(__('Quiero recibir ofertas y novedades por correo (opcional).')) ?></span>
        </label>
        <button class="btn btn-block btn-lg" type="submit"><?= icon('mail') ?> <?= e(__('Recibir un código en mi correo')) ?></button>
      </form>
      <?php endif; ?>

      <details class="auth-password" <?= !$byCode || ($flashHtml !== '' && old('email')) ? 'open' : '' ?>>
        <summary><?= e(__('Entrar con contraseña')) ?></summary>
        <form class="form-grid" action="<?= e(url('/mi-cuenta/ingresar/')) ?>" method="post">
          <?= csrf_field() ?>
          <div class="field">
            <label for="lp-email"><?= e(__('Correo electrónico')) ?></label>
            <input id="lp-email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false">
          </div>
          <div class="field">
            <label for="lp-pass"><?= e(__('Contraseña')) ?></label>
            <?= render_partial('account/password-field', ['id' => 'lp-pass', 'name' => 'password', 'autocomplete' => 'current-password', 'required' => true]) ?>
          </div>
          <button class="btn btn-outline btn-block" type="submit"><?= e(__('Ingresar')) ?></button>
          <div class="auth-links"><a href="<?= e(url('/mi-cuenta/recuperar/')) ?>"><?= e(__('¿Olvidaste tu contraseña?')) ?></a></div>
        </form>
      </details>

      <p class="auth-fineprint"><?= e($byCode ? __('¿Primera vez? Con el código creamos tu cuenta automáticamente, o puedes') : __('¿Primera vez? Puedes')) ?> <a href="<?= e(url('/mi-cuenta/registro/')) ?>"><?= e(__('crear una cuenta con contraseña')) ?></a>.</p>
    </div>
  </div>
</section>
