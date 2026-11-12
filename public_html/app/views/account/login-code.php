<?php
/**
 * @var string $email
 * @var int $cooldown
 */
include __DIR__ . '/_assets.php';
?>
<section class="section section-crema auth-section">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Escribe tu código')) ?></h1>
      <p class="auth-lead"><?= e(__('Enviamos un código de 6 dígitos a')) ?> <strong style="overflow-wrap:anywhere"><?= e($email) ?></strong>.</p>
      <?= render_partial('account/flash') ?>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/ingresar/codigo/verificar/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="lc-code"><?= e(__('Código')) ?></label>
          <input id="lc-code" class="code-input" type="text" name="codigo" inputmode="numeric" pattern="[0-9 ]*" maxlength="7" required autocomplete="one-time-code" autofocus placeholder="000000">
        </div>
        <div class="field">
          <label for="lc-name"><?= e(__('Tu nombre (solo si es tu primera vez)')) ?></label>
          <input id="lc-name" type="text" name="nombre" autocomplete="name" autocapitalize="words" maxlength="150">
          <span class="hint"><?= e(__('Puedes completarlo después en Mis datos.')) ?></span>
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Entrar')) ?></button>
      </form>
      <form action="<?= e(url('/mi-cuenta/ingresar/codigo/reenviar/')) ?>" method="post" class="auth-resend">
        <?= csrf_field() ?>
        <button class="btn-link" type="submit" data-cooldown="<?= (int) $cooldown ?>" data-label="<?= e(__('Reenviar código')) ?>" data-wait="<?= e(__('Reenviar en {s} s')) ?>" <?= $cooldown > 0 ? 'disabled' : '' ?>><?= e(__('Reenviar código')) ?></button>
      </form>
      <div class="auth-links auth-links-center">
        <a href="<?= e(url('/mi-cuenta/ingresar/')) ?>"><?= e(__('← Usar otro correo u otro método')) ?></a>
      </div>
      <p class="hint text-center mt-2"><?= e(__('El código vence en 10 minutos. Revisa también la carpeta de spam.')) ?></p>
    </div>
  </div>
</section>
