<?php /** @var array $groups */ ?>
<form class="crud-form" action="<?= e(url('/admin/ajustes/')) ?>" method="post" enctype="multipart/form-data" data-settings>
  <?= csrf_field() ?>
  <input type="hidden" name="_tab" value="" data-tab-input>
  <div class="tabs" role="tablist">
    <?php $first = true; foreach ($groups as $key => $g): ?>
      <button type="button" class="<?= $first ? 'is-active' : '' ?>" data-settings-tab="<?= e($key) ?>"><?= e($g['title']) ?></button>
    <?php $first = false; endforeach; ?>
  </div>

  <?php $first = true; foreach ($groups as $key => $g): ?>
    <section class="panel settings-panel <?= $first ? 'is-active' : '' ?>" data-settings-panel="<?= e($key) ?>" id="<?= e($key) ?>">
      <h2 class="panel-title"><?= e($g['title']) ?></h2>
      <?php if ($key === 'pagos'): ?>
        <div class="notice"><?= icon('credit-card') ?><div>
          <strong>Cómo activar Wompi:</strong> crea tu cuenta en <a href="https://comercios.wompi.co" target="_blank" rel="noopener">comercios.wompi.co</a>, ve a <em>Desarrolladores</em> y copia la llave pública, el secreto de integridad y el secreto de eventos.
          En la sección de eventos registra esta URL: <code><?= e(absolute_url('/pago/wompi/eventos/')) ?></code>.
          Usa primero las llaves de pruebas (<code>pub_test_…</code>) para hacer una compra de prueba.
          <?php if (Wompi::enabled()): ?><br><span class="badge badge-success">Wompi activo · <?= Wompi::isSandbox() ? 'modo PRUEBAS' : 'modo PRODUCCIÓN' ?></span><?php endif; ?>
        </div></div>
      <?php endif; ?>
      <div class="fields">
        <?php foreach ($g['fields'] as $name => $f): $type = $f['type'] ?? 'text'; $value = (string) setting($name, ''); ?>
          <div class="field <?= in_array($type, ['textarea'], true) ? 'w-full' : 'w-half' ?>">
            <?php if ($type === 'checkbox'): ?>
              <label class="switch"><input type="checkbox" name="<?= e($name) ?>" value="1" <?= $value === '1' ? 'checked' : '' ?>><span></span><?= e($f['label']) ?></label>
            <?php elseif ($type === 'textarea'): ?>
              <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
              <textarea id="s-<?= e($name) ?>" name="<?= e($name) ?>" rows="5"><?= e($value) ?></textarea>
            <?php elseif ($type === 'secret'): ?>
              <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
              <input type="password" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="" placeholder="<?= $value !== '' ? '•••••••• (guardado; escribe para reemplazarlo)' : 'Sin configurar' ?>" autocomplete="off">
            <?php elseif ($type === 'money'): ?>
              <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
              <div class="input-prefix"><span>$</span><input type="text" inputmode="numeric" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value !== '' ? number_format((float) $value, 0, ',', '.') : '') ?>" data-money></div>
            <?php else: ?>
              <label for="s-<?= e($name) ?>"><?= e($f['label']) ?></label>
              <input type="<?= $type === 'email' ? 'email' : ($type === 'number' ? 'number' : 'text') ?>" id="s-<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>">
            <?php endif; ?>
            <?php if (!empty($f['help'])): ?><small class="help"><?= e($f['help']) ?></small><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php $first = false; endforeach; ?>

  <div class="form-bottom">
    <button class="btn" type="submit">Guardar ajustes</button>
  </div>
</form>
