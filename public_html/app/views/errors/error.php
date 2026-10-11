<?php /** @var int $code @var string $message */ ?>
<?php partial('page-hero', ['title' => __('Algo salió mal'), 'variant' => 'morado', 'small' => true]); ?>
<section class="section">
  <div class="container container-sm text-center">
    <h2><?= e(__('Lo sentimos, ocurrió un error')) ?></h2>
    <p><?= e($message ?: __('Estamos trabajando para solucionarlo. Por favor intenta de nuevo en unos minutos o escríbenos por WhatsApp.')) ?></p>
    <div class="btn-row" style="justify-content:center">
      <a class="btn" href="<?= e(url('/')) ?>"><?= e(__('Ir al inicio')) ?></a>
      <a class="btn btn-whatsapp" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('WhatsApp')) ?></a>
    </div>
  </div>
</section>
