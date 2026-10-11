<?php /** @var array $user */ ?>
<section class="section" style="padding-top:60px">
  <div class="container">
    <h1 style="font-size:clamp(2rem,4vw,3rem)"><?= e(__('Mis datos')) ?></h1>
    <div class="account-layout mt-2">
      <?= render_partial('account/nav', ['active' => 'datos']) ?>
      <form class="checkout-block" action="<?= e(url('/mi-cuenta/datos/')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="field full"><label for="pf-nombre"><?= e(__('Nombre completo')) ?></label><input id="pf-nombre" type="text" name="nombre" value="<?= e($user['name']) ?>" required></div>
          <div class="field"><label><?= e(__('Correo electrónico')) ?></label><input type="email" value="<?= e($user['email']) ?>" disabled></div>
          <div class="field"><label for="pf-tel"><?= e(__('Celular')) ?></label><input id="pf-tel" type="tel" name="telefono" value="<?= e($user['phone']) ?>"></div>
          <div class="field"><label for="pf-doc"><?= e(__('Cédula / NIT')) ?></label><input id="pf-doc" type="text" name="documento" value="<?= e($user['document']) ?>"></div>
          <div class="field"><label for="pf-dir"><?= e(__('Dirección')) ?></label><input id="pf-dir" type="text" name="direccion" value="<?= e($user['address']) ?>"></div>
          <div class="field"><label for="pf-ciudad"><?= e(__('Ciudad')) ?></label><input id="pf-ciudad" type="text" name="ciudad" value="<?= e($user['city']) ?>"></div>
          <div class="field">
            <label for="pf-depto"><?= e(__('Departamento')) ?></label>
            <select id="pf-depto" name="departamento">
              <option value=""><?= e(__('Selecciona…')) ?></option>
              <?php foreach (colombia_departments() as $d): ?><option <?= $user['department'] === $d ? 'selected' : '' ?>><?= e($d) ?></option><?php endforeach; ?>
            </select>
          </div>
        </div>
        <h3 class="mt-4" style="font-size:1.3rem"><?= e(__('Cambiar contraseña')) ?></h3>
        <div class="form-grid">
          <div class="field"><label for="pf-pa"><?= e(__('Contraseña actual')) ?></label><input id="pf-pa" type="password" name="password_actual" autocomplete="current-password"></div>
          <div class="field"><label for="pf-pn"><?= e(__('Nueva contraseña')) ?></label><input id="pf-pn" type="password" name="password_nueva" minlength="8" autocomplete="new-password"></div>
        </div>
        <button class="btn mt-2" type="submit"><?= e(__('Guardar cambios')) ?></button>
      </form>
    </div>
  </div>
</section>
