<?php /** @var string $email @var string $token */ ?>
<section class="section section-crema">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Nueva contraseña')) ?></h1>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/restablecer/')) ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="email" value="<?= e($email) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <div class="field">
          <label for="rs-pass"><?= e(__('Nueva contraseña')) ?></label>
          <input id="rs-pass" type="password" name="password" required minlength="8" autocomplete="new-password" autofocus>
        </div>
        <div class="field">
          <label for="rs-pass2"><?= e(__('Confirmar contraseña')) ?></label>
          <input id="rs-pass2" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Guardar contraseña')) ?></button>
      </form>
    </div>
  </div>
</section>
