<?php
/**
 * Sección "Realiza tu Consulta" + horario de atención.
 * @var string $source  ruta de la página donde se muestra (para volver tras enviar)
 */
$source = $source ?? request_path();
?>
<section class="section consult" id="consulta">
  <div class="container">
    <div class="consult-grid">
      <div class="consult-title reveal">
        <span class="eyebrow"><?= e(__('Agenda tu valoración')) ?></span>
        <h2><?= e(__('Realiza tu Consulta')) ?></h2>
        <p><?= e(__('Cuéntanos qué te gustaría mejorar y te asesoramos sin compromiso. Si prefieres una respuesta inmediata, escríbenos por WhatsApp.')) ?></p>
        <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escribir por WhatsApp')) ?></a>
      </div>
      <div class="reveal">
        <form class="form-grid" action="<?= e(url('/contacto/enviar/')) ?>" method="post" data-ajax-form novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="origen" value="<?= e($source) ?>">
          <div class="hp-field" aria-hidden="true"><label>Sitio web <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>
          <div class="field full">
            <label for="cf-nombre"><?= e(__('Nombre')) ?></label>
            <input id="cf-nombre" type="text" name="nombre" placeholder="<?= e(__('Nombre')) ?>" value="<?= e(old('nombre')) ?>" required autocomplete="name">
          </div>
          <div class="field">
            <label for="cf-celular"><?= e(__('Celular')) ?></label>
            <input id="cf-celular" type="tel" name="celular" placeholder="<?= e(__('Celular')) ?>" value="<?= e(old('celular')) ?>" autocomplete="tel">
          </div>
          <div class="field">
            <label for="cf-email"><?= e(__('Email')) ?></label>
            <input id="cf-email" type="email" name="email" placeholder="<?= e(__('Email')) ?>" value="<?= e(old('email')) ?>" autocomplete="email">
          </div>
          <div class="field full">
            <label for="cf-mensaje"><?= e(__('Mensaje')) ?></label>
            <textarea id="cf-mensaje" name="mensaje" placeholder="<?= e(__('Mensaje')) ?>" required><?= e(old('mensaje')) ?></textarea>
          </div>
          <label class="check full">
            <input type="checkbox" name="acepto" value="1" required>
            <span><?= e(__('Autorizo el tratamiento de mis datos según la')) ?> <a href="<?= e(url('/politica-de-privacidad/')) ?>" target="_blank"><?= e(__('política de datos')) ?></a>.</span>
          </label>
          <div class="full">
            <button class="btn btn-block" type="submit"><?= e(__('Enviar')) ?></button>
            <div class="form-message" data-form-message role="status"></div>
          </div>
        </form>

        <?php partial('schedule'); ?>
      </div>
    </div>
  </div>
</section>
