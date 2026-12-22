<?php /** @var array $groups */ ?>
<form class="crud-form" action="<?= e(url('/admin/ajustes/')) ?>" method="post" enctype="multipart/form-data" data-settings>
  <?= csrf_field() ?>
  <input type="hidden" name="_tab" value="" data-tab-input>
  <div class="tabs" role="tablist" aria-label="Secciones de ajustes">
    <?php $first = true; foreach ($groups as $key => $g): ?>
      <button type="button" class="<?= $first ? 'is-active' : '' ?>" data-settings-tab="<?= e($key) ?>"><?= e($g['title']) ?></button>
    <?php $first = false; endforeach; ?>
  </div>

  <?php $first = true; foreach ($groups as $key => $g): ?>
    <section class="panel settings-panel <?= $first ? 'is-active' : '' ?>" data-settings-panel="<?= e($key) ?>" id="<?= e($key) ?>">
      <h2 class="panel-title"><?= e($g['title']) ?></h2>
      <?php if (!empty($g['intro'])): ?>
        <div class="notice"><?= icon('alert') ?><div><?= e($g['intro']) ?><?php if (!empty($g['intro_link'])): ?> <a href="<?= e(url($g['intro_link'][1])) ?>"><?= e($g['intro_link'][0]) ?> →</a><?php endif; ?></div></div>
      <?php endif; ?>
      <?php if ($key === 'pagos'): ?>
        <div class="notice"><?= icon('credit-card') ?><div>
          <strong>Cómo activar Wompi:</strong>
          <ol style="margin:8px 0 8px 18px">
            <li>En <a href="https://comercios.wompi.co" target="_blank" rel="noopener">comercios.wompi.co</a> → <em>Desarrolladores</em> copia la llave pública, la llave privada, el secreto de integridad y el secreto de eventos.</li>
            <li>Escríbelos en el archivo <code>.env</code>, que está <strong>fuera</strong> de <code>public_html</code> (en Hostinger, junto a esa carpeta), en las variables <code>WOMPI_PUBLIC_KEY</code>, <code>WOMPI_PRIVATE_KEY</code>, <code>WOMPI_INTEGRITY_SECRET</code> y <code>WOMPI_EVENTS_SECRET</code>.</li>
            <li>En Wompi registra esta URL de eventos: <code><?= e(absolute_url('/pago/wompi/eventos/')) ?></code> (una vez para Pruebas y otra para Producción).</li>
            <li>Marca la casilla de abajo y guarda. Usa primero las llaves de pruebas.</li>
          </ol>
          <?php $wompiProblems = Wompi::problems(); ?>
          <?php if (Wompi::enabled()): ?><span class="badge badge-success">Wompi activo · <?= Wompi::isSandbox() ? 'modo PRUEBAS' : 'modo PRODUCCIÓN' ?></span>
          <?php elseif ($wompiProblems): ?><span class="badge badge-warning">Sin activar</span> <?= e(ucfirst(implode('; ', $wompiProblems))) ?>.
          <?php else: ?><span class="badge badge-info">Credenciales completas · <?= Wompi::isSandbox() ? 'pruebas' : 'producción' ?></span> Falta marcar la casilla.<?php endif; ?>
          <?php $lastCron = (string) setting('last_cron_run', ''); ?>
          <br><small>Revisión automática de pagos pendientes: <?= $lastCron !== '' ? 'última vez el ' . e(format_date($lastCron, true)) : 'todavía no se ha ejecutado (tarea programada app/cron.php)' ?>.</small>
        </div></div>
      <?php endif; ?>
      <?php if ($key === 'google'): ?>
        <div class="notice"><?= icon('user') ?><div>
          <strong>Cómo activar "Continuar con Google":</strong>
          <ol style="margin:8px 0 8px 18px">
            <li>Entra a <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">Google Cloud Console</a> y crea un proyecto (o usa uno existente).</li>
            <li>Ve a <em>APIs y servicios → Pantalla de consentimiento de OAuth</em>: tipo <em>Externo</em>, nombre de la app, correo de soporte y publícala (<em>En producción</em>) para que cualquier persona pueda entrar.</li>
            <li>Ve a <em>APIs y servicios → Credenciales → Crear credenciales → ID de cliente de OAuth</em> y elige <em>Aplicación web</em>.</li>
            <li>En <em>URI de redireccionamiento autorizados</em> agrega EXACTAMENTE esta URL: <code><?= e(GoogleLogin::redirectUri()) ?></code><br>
              (para pruebas locales agrega también <code>http://localhost:8000/mi-cuenta/ingresar/google/callback/</code>).</li>
            <li>Copia el <em>ID de cliente</em> y el <em>Secreto de cliente</em> en los campos de abajo y guarda.</li>
          </ol>
          Al entrar con Google se usa el correo verificado de Google: si ya existe una cuenta con ese correo se vincula, y si no, se crea. Las cuentas de administrador nunca pueden entrar por esta vía.
          <br>
          <?php if (GoogleLogin::configured()): ?><span class="badge badge-success">Activo · el botón aparece en la página de ingreso</span>
          <?php else: ?><span class="badge badge-muted">Sin configurar · el botón está oculto</span><?php endif; ?>
        </div></div>
      <?php endif; ?>
      <?php if ($key === 'resenas'): ?>
        <div class="notice"><?= icon('star') ?><div>
          <strong>Cómo conectar las reseñas de Google:</strong>
          en <a href="https://console.cloud.google.com/" target="_blank" rel="noopener">Google Cloud</a> crea un proyecto, activa la
          <em>Places API (New)</em> y crea una llave de API (restríngela a esa API). Google pide una tarjeta, pero las primeras
          1.000 consultas de cada mes son gratis. Luego busca el consultorio en el
          <a href="https://developers.google.com/maps/documentation/places/web-service/place-id" target="_blank" rel="noopener">Place ID Finder</a>
          y copia su ID.
          <br>Google entrega como máximo 5 reseñas (las más relevantes), además de la calificación promedio y el total.
          No permite guardarlas, así que se consultan cuando un visitante llega a la sección.
          <br>
          <?php if (GoogleReviews::enabled()): ?><span class="badge badge-success">Activas</span>
          <?php elseif (GoogleReviews::configured()): ?><span class="badge badge-warning">Configuradas pero ocultas</span>
          <?php else: ?><span class="badge badge-muted">Sin configurar · se muestran los testimonios del panel</span><?php endif; ?>
          <span class="badge badge-info">Consultas este mes: <?= GoogleReviews::usage() ?> de <?= GoogleReviews::monthlyLimit() ?></span>
          <div style="margin-top:12px">
            <button class="btn btn-sm" type="submit" formaction="<?= e(url('/admin/ajustes/probar-resenas/')) ?>">Guardar y probar conexión</button>
          </div>
        </div></div>
      <?php endif; ?>
      <div class="fields">
        <?php foreach ($g['fields'] as $name => $f): ?>
          <?= render_partial('admin/partials/setting-field', ['name' => $name, 'f' => $f]) ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php $first = false; endforeach; ?>

  <div class="savebar">
    <span class="savebar-status">Los cambios de todas las pestañas se guardan juntos.</span>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar ajustes</button>
  </div>
</form>
