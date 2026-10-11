<section class="section section-crema">
  <div class="container">
    <div class="auth-card">
      <h1><?= e(__('Recuperar contraseña')) ?></h1>
      <p class="text-center"><?= e(__('Escribe tu correo y te enviaremos un enlace para crear una nueva contraseña.')) ?></p>
      <form class="form-grid" action="<?= e(url('/mi-cuenta/recuperar/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="fg-email"><?= e(__('Correo electrónico')) ?></label>
          <input id="fg-email" type="email" name="email" required autocomplete="email" autofocus>
        </div>
        <button class="btn btn-block btn-lg" type="submit"><?= e(__('Enviar enlace')) ?></button>
      </form>
      <div class="auth-links"><a href="<?= e(url('/mi-cuenta/ingresar/')) ?>"><?= e(__('← Volver a ingresar')) ?></a></div>
    </div>
  </div>
</section>
