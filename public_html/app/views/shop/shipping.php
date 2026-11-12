<?php
/**
 * Envíos y entregas: cotizador por ciudad, zonas con costos/tiempos y condiciones.
 * @var array $zones        Shipping::zonesForDisplay()
 * @var array $departments  [código => nombre]
 * @var ?array $destination Shipping::destination()
 * @var ?array $quote       Shipping::quote() para el destino guardado
 * @var array $summary      Cart::summary('envio')
 * @var array $carriers     Shipping::CARRIERS
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$globalFree = (float) setting('free_shipping_threshold', 0);
$pickup = setting('pickup_enabled', '1') === '1';
?>
<?= shop_texts() ?>
<?php partial('page-hero', [
    'title' => __('Envíos y entregas'),
    'subtitle' => __('Enviamos desde Rionegro, Antioquia, a toda Colombia. Calcula el costo y el tiempo de entrega a tu ciudad.'),
    'image' => '2025/10/home-2-scaled.jpg',
    'variant' => 'lila',
    'crumbs' => [[__('Inicio'), '/'], [__('Tienda'), '/tienda/'], [__('Envíos y entregas')]],
]); ?>

<section class="section ship-section">
  <div class="container">
    <div class="ship-top">
      <div class="ship-card ship-quoter">
        <span class="ship-card-ico"><?= icon('truck') ?></span>
        <h2><?= e(__('Calcula el envío a tu ciudad')) ?></h2>
        <p class="small muted"><?= e($summary['lines'] ? __('Calculamos con los productos que tienes en el carrito.') : __('El costo final depende del total y el peso de tu pedido.')) ?></p>
        <?php echo render_partial('shop/_quote', ['qid' => 'env-sq', 'dest' => $destination, 'quote' => $quote, 'compact' => false]); ?>
      </div>
      <ul class="ship-facts">
        <?php if ($globalFree > 0): ?>
          <li><span class="ship-fact-ico"><?= icon('gift') ?></span><span><strong><?= e(__('Envío gratis desde {monto}', ['monto' => money($globalFree)])) ?></strong><?= e(__('Según la zona de destino (mira la tabla).')) ?></span></li>
        <?php endif; ?>
        <li><span class="ship-fact-ico"><?= icon('clock') ?></span><span><strong><?= e(__('Tiempos en días hábiles')) ?></strong><?= e(__('Se cuentan desde que confirmamos tu pago.')) ?></span></li>
        <li><span class="ship-fact-ico"><?= icon('search') ?></span><span><strong><?= e(__('Número de guía por correo')) ?></strong><?= e(__('Te avisamos la transportadora y la guía para que rastrees tu pedido.')) ?></span></li>
        <?php if ($pickup): ?>
          <li><span class="ship-fact-ico"><?= icon('store') ?></span><span><strong><?= e(__('Recoge gratis')) ?></strong><?= e(setting_l('address')) ?>, <?= e(setting('city')) ?>.</span></li>
        <?php endif; ?>
      </ul>
    </div>

    <h2 class="ship-h2"><?= e(__('Tarifas por zona')) ?></h2>
    <?php if ($zones): ?>
      <div class="zone-grid">
        <?php foreach ($zones as $z): ?>
          <article class="zone-card">
            <h3><?= e(__($z['name'])) ?></h3>
            <?php if ($z['places_list'] && count($z['places_list']) <= 14): ?>
              <p class="zone-places"><?= e(implode(', ', $z['places_list'])) ?></p>
            <?php elseif ($z['description']): ?>
              <p class="zone-places"><?= e(__($z['description'])) ?></p>
            <?php elseif ((int) $z['is_default']): ?>
              <p class="zone-places"><?= e(__('Los demás municipios del país.')) ?></p>
            <?php endif; ?>
            <dl class="zone-data">
              <div><dt><?= e(__('Costo')) ?></dt><dd><strong><?= money($z['base_cost']) ?></strong><?php if ((float) $z['extra_per_kg'] > 0): ?><span class="small muted"> <?= e(__('+ {monto} por kg adicional', ['monto' => money($z['extra_per_kg'])])) ?></span><?php endif; ?></dd></div>
              <div><dt><?= e(__('Entrega')) ?></dt><dd><?= e($z['eta']) ?></dd></div>
              <div><dt><?= e(__('Gratis desde')) ?></dt><dd><?= $z['free_threshold'] ? money($z['free_threshold']) : e(__('No aplica')) ?></dd></div>
              <div><dt><?= e(__('Contra entrega')) ?></dt><dd><?= (int) $z['cod_available'] ? '<span class="badge badge-success">' . e(__('Sí')) . '</span>' : '<span class="badge badge-muted">' . e(__('No')) . '</span>' ?></dd></div>
            </dl>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="ship-card">
        <p class="mb-0"><?= e(__('Enviamos a toda Colombia por {monto}.', ['monto' => money(setting('shipping_cost', 0))])) ?>
          <?php if ($globalFree > 0): ?><?= e(__('Envío gratis desde {monto}.', ['monto' => money($globalFree)])) ?><?php endif; ?></p>
      </div>
    <?php endif; ?>

    <div class="ship-card ship-how">
      <h2 class="ship-h2"><?= e(__('Cómo funcionan los envíos')) ?></h2>
      <ul class="ship-list">
        <li><?= icon('check') ?><span><?= e(__('Los tiempos son en días hábiles y se cuentan desde que confirmamos tu pago.')) ?></span></li>
        <li><?= icon('check') ?><span><?= e(__('Cuando despachamos tu pedido te enviamos por correo la transportadora y el número de guía para rastrearlo.')) ?></span></li>
        <li><?= icon('check') ?><span><?= e(__('Si tu dirección es rural, escribe el municipio y pon la vereda o finca en la dirección.')) ?></span></li>
        <li><?= icon('check') ?><span><?= e(__('Los paquetes de tratamientos no requieren envío: se redimen en el consultorio.')) ?></span></li>
      </ul>
      <div class="btn-row">
        <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
        <a class="link-arrow" href="<?= e(whatsapp_link(__('¡Hola! Tengo una pregunta sobre un envío.'))) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Pregúntanos por WhatsApp')) ?></a>
      </div>
    </div>
  </div>
</section>
