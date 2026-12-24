<?php
/** @var array $user */
include __DIR__ . '/_assets.php';
$hasPassword = $user['password_hash'] !== '';
$departments = Shipping::departments();
?>
<section class="section account-section">
  <div class="container">
    <div class="account-head">
      <h1><?= e(__('Mis datos')) ?></h1>
      <p><?= e(__('Guárdalos una vez y te los llenamos en cada compra.')) ?></p>
    </div>
    <div class="account-layout">
      <?= render_partial('account/nav', ['active' => 'datos']) ?>
      <form class="account-main" action="<?= e(url('/mi-cuenta/datos/')) ?>" method="post" data-municipios="<?= e(asset('data/colombia.json')) ?>">
        <?= csrf_field() ?>
        <?= render_partial('account/flash') ?>

        <div class="acct-card">
          <div class="acct-card-head"><h2><?= e(__('Datos personales')) ?></h2></div>
          <div class="form-grid">
            <div class="field full"><label for="pf-nombre"><?= e(__('Nombre completo')) ?></label><input id="pf-nombre" type="text" name="nombre" value="<?= e($user['name']) ?>" required autocomplete="name" autocapitalize="words"></div>
            <div class="field"><label for="pf-email"><?= e(__('Correo electrónico')) ?></label><input id="pf-email" type="email" value="<?= e($user['email']) ?>" disabled><span class="hint"><?= e(__('El correo no se puede cambiar.')) ?></span></div>
            <div class="field"><label for="pf-tel"><?= e(__('Celular')) ?></label><input id="pf-tel" type="tel" name="telefono" value="<?= e($user['phone']) ?>" autocomplete="tel" inputmode="tel"></div>
            <div class="field"><label for="pf-doc"><?= e(__('Cédula / NIT')) ?></label><input id="pf-doc" type="text" name="documento" value="<?= e($user['document']) ?>" autocomplete="off"></div>
          </div>
        </div>

        <div class="acct-card">
          <div class="acct-card-head"><h2><?= e(__('Dirección de envío')) ?></h2></div>
          <p class="sub"><?= e(__('La usamos para calcular tu envío y prellenar el pago.')) ?></p>
          <div class="form-grid">
            <div class="field full"><label for="pf-dir"><?= e(__('Dirección')) ?></label><input id="pf-dir" type="text" name="direccion" value="<?= e($user['address']) ?>" autocomplete="street-address" placeholder="<?= e(__('Calle, número, barrio, apartamento')) ?>"></div>
            <div class="field">
              <label for="pf-depto"><?= e(__('Departamento')) ?></label>
              <select id="pf-depto" name="departamento" autocomplete="address-level1">
                <option value=""><?= e(__('Selecciona…')) ?></option>
                <?php foreach ($departments as $d): ?><option value="<?= e($d) ?>" <?= $user['department'] === $d ? 'selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="pf-ciudad"><?= e(__('Municipio')) ?></label>
              <input id="pf-ciudad" type="text" name="ciudad" value="<?= e($user['city']) ?>" list="pf-municipios" autocomplete="address-level2">
              <datalist id="pf-municipios"></datalist>
              <span class="hint"><?= e(__('Si vives en una vereda, escribe el municipio y pon la vereda en la dirección.')) ?></span>
            </div>
          </div>
        </div>

        <div class="acct-card">
          <div class="acct-card-head"><h2><?= e(__('Comunicaciones')) ?></h2></div>
          <label class="check">
            <input type="checkbox" name="ofertas" value="1" <?= !empty($user['marketing_opt_in']) ? 'checked' : '' ?>>
            <span><?= e(__('Quiero recibir ofertas y novedades por correo')) ?>
              <?php if (!empty($user['marketing_opt_in']) && $user['marketing_opt_in_at']): ?><br><span class="hint" style="color:var(--gris);font-size:12.5px"><?= e(__('Aceptado el')) ?> <?= e(format_date($user['marketing_opt_in_at'])) ?>. <?= e(__('Puedes desmarcarlo cuando quieras.')) ?></span><?php endif; ?>
            </span>
          </label>
        </div>

        <div class="acct-actions" style="margin-top:0"><button class="btn" type="submit"><?= e(__('Guardar cambios')) ?></button></div>

        <div class="acct-card pwd-card">
          <div class="acct-card-head"><h2><?= $hasPassword ? e(__('Cambiar contraseña')) : e(__('Crear una contraseña (opcional)')) ?></h2></div>
          <?php if (!$hasPassword): ?><p class="sub"><?= e(GoogleLogin::configured() ? __('Ingresas con Google o con un código por correo. Si quieres, también puedes crear una contraseña.') : __('Ingresas con un código por correo. Si quieres, también puedes crear una contraseña.')) ?></p>
          <?php else: ?><p class="sub"><?= e(__('Déjalo en blanco si no quieres cambiarla.')) ?></p><?php endif; ?>
          <div class="form-grid">
            <?php if ($hasPassword): ?>
              <div class="field full"><label for="pf-pa"><?= e(__('Contraseña actual')) ?></label><?= render_partial('account/password-field', ['id' => 'pf-pa', 'name' => 'password_actual', 'autocomplete' => 'current-password']) ?></div>
            <?php endif; ?>
            <div class="field full"><label for="pf-pn"><?= e(__('Nueva contraseña')) ?></label><?= render_partial('account/password-field', ['id' => 'pf-pn', 'name' => 'password_nueva', 'autocomplete' => 'new-password', 'minlength' => 8]) ?><span class="hint"><?= e(__('Mínimo 8 caracteres.')) ?></span></div>
          </div>
          <div class="acct-actions"><button class="btn btn-outline" type="submit"><?= $hasPassword ? e(__('Guardar contraseña')) : e(__('Crear contraseña')) ?></button></div>
        </div>
      </form>

      <form class="acct-card" action="<?= e(url('/mi-cuenta/cerrar-sesiones/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="acct-card-head"><h2><?= e(__('Sesiones abiertas')) ?></h2></div>
        <p class="sub"><?= e(__('¿Entraste desde un equipo que no es tuyo o perdiste el celular? Cierra tu sesión en todos los demás dispositivos.')) ?></p>
        <div class="acct-actions"><button class="btn btn-outline" type="submit"><?= e(__('Cerrar las demás sesiones')) ?></button></div>
      </form>
    </div>
  </div>
</section>
