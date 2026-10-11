<section class="section section-crema">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Ingresar')) ?></h1>
      <p class="text-center"><?= e(__('Consulta tus pedidos y compra más rápido.')) ?></p>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/ingresar/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="li-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="li-email" type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="email" autofocus>
        </div>
        <div class="field">
          <label for="li-pass"><?= e(__('Contraseña')) ?></label>
          <input id="li-pass" type="password" name="password" required autocomplete="current-password">
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Ingresar')) ?></button>
      </form>
      <div class="auth-links">
        <a href="<?= e(url('/mi-cuenta/recuperar/')) ?>"><?= e(__('¿Olvidaste tu contraseña?')) ?></a>
        <a href="<?= e(url('/mi-cuenta/registro/')) ?>"><?= e(__('Crear una cuenta')) ?></a>
      </div>
    </div>
  </div>
</section>
