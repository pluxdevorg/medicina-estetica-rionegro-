<?php /** @var bool $locked */ ?>
<div class="card">
  <h1>Configuración inicial</h1>
  <?php if ($locked): ?>
    <p class="muted">Para crear el primer administrador, abre el archivo <code>app/config.php</code> en el Administrador de archivos de Hostinger y escribe una clave temporal en <code>'setup_key'</code> (mínimo 12 caracteres). Luego recarga esta página.</p>
  <?php else: ?>
    <p class="muted">Crea el usuario administrador del sitio. Esta pantalla solo está disponible mientras no exista ningún administrador.</p>
    <form class="form" action="<?= e(url('/admin/configuracion-inicial/')) ?>" method="post">
      <?= csrf_field() ?>
      <label class="field"><span>Clave de instalación (la de app/config.php)</span><input type="password" name="clave_instalacion" required autocomplete="off"></label>
      <label class="field"><span>Nombre</span><input type="text" name="nombre" value="<?= e(old('nombre', 'Natalia Elejalde')) ?>" required></label>
      <label class="field"><span>Correo (será tu usuario)</span><input type="email" name="email" value="<?= e(old('email')) ?>" required autocomplete="username"></label>
      <label class="field"><span>Contraseña (mínimo 10 caracteres)</span><input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
      <label class="field"><span>Confirmar contraseña</span><input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password"></label>
      <button class="btn btn-block" type="submit">Crear administrador</button>
    </form>
  <?php endif; ?>
</div>
