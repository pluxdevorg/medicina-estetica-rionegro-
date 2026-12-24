<?php
/**
 * Sección de la Tarjeta VIP. Todo se edita en el panel → Tarjeta VIP.
 * "Qué incluye" solo aparece cuando la descripción completa tiene contenido: cada subtítulo (T1) es una tarjeta.
 * @var ?array $terms  página con los términos de la tarjeta
 * @var array $card  Content::vipCard()
 */
require_once APP_PATH . '/views/shop/_ui.php';
shop_assets();
$name = tr($card, 'name');
$mode = $card['sale_mode'];
$off = Content::discountPercent($card);
$sellable = $mode === 'linea' && Content::inStock($card);
$benefits = trim(tr($card, 'description_html'));
// Se separa por subtítulos; el texto antes del primero (si lo hay) queda como introducción
$blocks = preg_split('/(?=<h3\b)/', $benefits, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$intro = $blocks && !str_starts_with($blocks[0], '<h3') ? array_shift($blocks) : '';
$waAsk = whatsapp_link(__('¡Hola! Quiero conocer la {producto}: qué incluye y cómo la obtengo.', ['producto' => $name]));
$defaults = $sellable
    ? [[__('Compra tu tarjeta'), __('Agrégala al carrito y paga por los medios disponibles en la tienda.')],
       [__('Te contactamos'), __('Confirmamos tu compra y te entregamos la tarjeta en el consultorio.')],
       [__('Empieza a usarla'), __('Agenda tu cita con la Dra. Natalia Elejalde.')]]
    : [[__('Escríbenos'), __('Cuéntanos por WhatsApp que te interesa la tarjeta.')],
       [__('Resuelve tus dudas'), __('Te explicamos qué incluye, sus condiciones y su vigencia.')],
       [__('Recíbela'), __('Coordinamos el pago y la entrega en el consultorio de Rionegro.')]];
$own = Content::vipSteps(is_en() ? 'en' : 'es');
$steps = array_map(fn ($d, $o) => [$o[0] !== '' ? $o[0] : $d[0], $o[1] !== '' ? $o[1] : $d[1]], $defaults, $own);
$termsUrl = $terms ? url('/' . $terms['slug'] . '/' . (!empty($preview) ? '?previa=1' : '')) : '';
?>
<?= shop_texts() ?>
<section class="vip-hero">
  <div class="container">
    <?php if (!empty($preview)): ?><p class="alert alert-inline alert-info vip-preview"><?= icon('eye') ?><span>Vista previa: así se verá cuando la publiques. Solo la ve quien administra.</span></p><?php endif; ?>
    <div class="vip-hero-copy">
      <nav class="breadcrumbs" aria-label="<?= e(__('Ruta de navegación')) ?>">
        <a href="<?= e(url('/')) ?>"><?= e(__('Inicio')) ?></a><span>/</span><a href="<?= e(url('/tienda/')) ?>"><?= e(__('Tienda')) ?></a><span>/</span><?= e($name) ?>
      </nav>
      <h1><?= e($name) ?></h1>
      <?php if (tr($card, 'short_description')): ?><p class="vip-hero-lead"><?= nl2br(e(tr($card, 'short_description'))) ?></p><?php endif; ?>
      <?php if ($mode !== 'consultar'): ?>
        <p class="vip-hero-price"><strong><?= money($card['price']) ?></strong><?php if ($off): ?> <s><?= money($card['compare_price']) ?></s><?php endif; ?></p>
      <?php endif; ?>
      <div class="btn-row">
        <?php if ($sellable): ?>
          <form action="<?= e(url('/carrito/agregar/')) ?>" method="post" data-add-to-cart>
            <?= csrf_field() ?>
            <input type="hidden" name="producto" value="<?= (int) $card['id'] ?>">
            <input type="hidden" name="cantidad" value="1">
            <button class="btn btn-lg" type="submit"><?= icon('bag') ?> <?= e(__('Agregar al carrito')) ?></button>
          </form>
          <a class="link-arrow" href="<?= e($waAsk) ?>" target="_blank" rel="noopener"><?= e(__('Tengo una pregunta')) ?> <?= icon('arrow-right') ?></a>
        <?php else: ?>
          <a class="btn btn-whatsapp btn-lg" href="<?= e($waAsk) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Quiero mi tarjeta')) ?></a>
        <?php endif; ?>
      </div>
      <?php if ($terms): ?><p class="vip-hero-terms"><?= e(__('Antes de adquirirla, lee los')) ?> <a href="<?= e($termsUrl) ?>"><?= e(__('términos y condiciones de la tarjeta')) ?></a>.</p><?php endif; ?>
    </div>
    <?php partial('vip-card'); ?>
  </div>
  <?php partial('wave'); ?>
</section>

<?php if ($benefits !== ''): ?>
<section class="section">
  <div class="container">
    <div class="section-head"><h2><?= e(__('Qué incluye')) ?></h2></div>
    <?php if (trim($intro) !== ''): ?><div class="prose vip-benefits"><?= $intro ?></div><?php endif; ?>
    <?php if ($blocks): ?>
      <div class="vip-blocks"><?php foreach ($blocks as $block): ?><div class="vip-block"><?= $block ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <?php if ($terms): ?><p class="vip-terms"><a href="<?= e($termsUrl) ?>"><?= e(__('Lee los términos y condiciones de la tarjeta')) ?></a></p><?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="section<?= $benefits !== '' ? ' section-crema' : '' ?>">
  <div class="container">
    <div class="section-head"><h2><?= e(__('Cómo obtenerla')) ?></h2></div>
    <ol class="vip-steps">
      <?php foreach ($steps as $i => [$title, $text]): ?>
        <li><span class="vip-step-n" aria-hidden="true"><?= $i + 1 ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
