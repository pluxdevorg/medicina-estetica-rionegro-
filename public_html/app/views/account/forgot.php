<?php include __DIR__ . '/_assets.php'; ?>
<section class="section section-crema auth-section">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Recuperar contraseña')) ?></h1>
      <p class="auth-lead"><?= e(__('Escribe tu correo y te enviaremos un enlace para crear una nueva contraseña.')) ?></p>
      <?= render_partial('account/flash') ?>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/recuperar/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="fg-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="fg-email" type="email" name="email" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false" autofocus>
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Enviar enlace')) ?></button>
      </form>
      <div class="auth-links auth-links-center"><a href="<?= e(url('/mi-cuenta/ingresar/')) ?>"><?= e(__('← Volver a ingresar')) ?></a></div>
    </div>
  </div>
</section>
