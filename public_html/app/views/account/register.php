<section class="section section-crema">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Crear cuenta')) ?></h1>
      <p class="text-center"><?= e(__('Guarda tus datos y revisa el estado de tus pedidos.')) ?></p>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/registro/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="rg-nombre"><?= e(__('Nombre completo')) ?></label>
          <input id="rg-nombre" type="text" name="nombre" value="<?= e(old('nombre')) ?>" required autocomplete="name">
        </div>
        <div class="field">
          <label for="rg-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="rg-email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email">
        </div>
        <div class="field">
          <label for="rg-tel"><?= e(__('Celular (opcional)')) ?></label>
          <input id="rg-tel" type="tel" name="telefono" value="<?= e(old('telefono')) ?>" autocomplete="tel">
        </div>
        <div class="field">
          <label for="rg-pass"><?= e(__('Contraseña')) ?></label>
          <input id="rg-pass" type="password" name="password" required minlength="8" autocomplete="new-password">
          <span class="hint"><?= e(__('Mínimo 8 caracteres.')) ?></span>
        </div>
        <div class="field">
          <label for="rg-pass2"><?= e(__('Confirmar contraseña')) ?></label>
          <input id="rg-pass2" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </div>
        <label class="check">
          <input type="checkbox" name="terminos" value="1" required>
          <span><?= e(__('Acepto la')) ?> <a href="<?= e(url('/politica-de-privacidad/')) ?>" target="_blank"><?= e(__('política de tratamiento de datos')) ?></a>.</span>
        </label>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Crear cuenta')) ?></button>
      </form>
      <div class="auth-links"><span><?= e(__('¿Ya tienes cuenta?')) ?></span><a href="<?= e(url('/mi-cuenta/ingresar/')) ?>"><?= e(__('Ingresar')) ?></a></div>
    </div>
  </div>
</section>
