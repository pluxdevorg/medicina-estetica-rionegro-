<div class="card">
  <h1>Panel administrativo</h1>
  <form class="form" action="<?= e(url('/admin/ingresar/')) ?>" method="post">
    <?= csrf_field() ?>
    <label class="field"><span>Correo</span><input type="email" name="email" value="<?= e(old('email')) ?>" required autofocus autocomplete="username"></label>
    <label class="field"><span>Contraseña</span><input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn btn-block" type="submit">Ingresar</button>
  </form>
  <p class="muted small" style="margin-top:16px"><a href="<?= e(url('/mi-cuenta/recuperar/')) ?>">¿Olvidaste tu contraseña?</a></p>
</div>
