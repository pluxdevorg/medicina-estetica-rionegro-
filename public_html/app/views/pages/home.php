<?php
/**
 * Página de inicio.
 * @var array $team
 * @var array $testimonials
 * @var array $featuredProducts
 */
$offerCoupon = (string) setting('offer_coupon');
$shopEnabled = setting('shop_enabled', '1') === '1';
?>
<!-- Portada -->
<section class="hero" style="background-image:url('<?= e(SiteImages::url('inicio_portada')) ?>')"<?= SiteImages::attr('inicio_portada') ?>>
  <div class="container">
    <span class="hero-eyebrow"><?= e(__('Cuerpo, rostro y cabello en su mejor versión')) ?></span>
    <h1><?= e(__('Medicina Estética Rionegro')) ?></h1>
    <p class="hero-sub"><?= e(__('Bienvenidos a')) ?> <strong><?= e(__('Dra. Natalia Elejalde')) ?></strong></p>
    <div class="hero-actions">
      <a class="btn btn-outline-light" href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>"><?= e(__('Conoce más sobre nosotros')) ?></a>
      <a class="btn btn-outline-light" href="<?= e(url('/mapa-corporal/')) ?>"><?= e(__('Explora el mapa corporal')) ?></a>
    </div>
  </div>
</section>

<!-- Mapa corporal interactivo -->
<?php partial('bodymap-teaser'); ?>

<!-- Para Ella / Para Él -->
<?php partial('split-banners'); ?>

<!-- Nuestra filosofía -->
<section class="section philosophy">
  <div class="philosophy-bg<?= SiteImages::cls('inicio_filosofia') ?>" style="background-image:url('<?= e(SiteImages::url('inicio_filosofia')) ?>')"<?= SiteImages::attr('inicio_filosofia') ?> role="img" aria-label="<?= e(__('Dra. Natalia Elejalde')) ?>"></div>
  <div class="container">
    <div class="philosophy-content reveal">
      <h2><?= e(__('Nuestra filosofía')) ?></h2>
      <p><?= e(__('Somos un equipo de profesionales de la salud con ocho años de experiencia en Medicina estética, antienvejecimiento y longevidad; con actualización científica y académica constante. Contamos con tecnología médica de vanguardia con certificación europea y FDA, con los más altos estándares a nivel mundial.')) ?></p>
      <p><?= e(__('Nuestra directora médica la Dra. Natalia Elejalde es especialista en Terapéuticas Alternativas y Farmacología vegetal; Magister en Medicina Estética, Antienvejecimiento y Longevidad; Máster en Dermatología, Nutriología y con amplia experiencia en el manejo de acné, rosácea, pigmentaciones en la piel, cicatrices y manejo de las alteraciones del peso.')) ?></p>
      <ul class="check-list">
        <?php foreach (['Tratamientos de piel', 'Tratamientos de rejuvenecimiento íntimo', 'Tratamientos antiedad', 'Tratamientos para manejo de sobrepeso', 'Tratamientos capilares', 'Moldeamiento corporal', 'Depilación láser'] as $item): ?>
          <li><?= icon('check') ?><?= e(__($item)) ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="btn-row">
        <a class="btn" href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>"><?= e(__('Saber Más')) ?></a>
        <a class="link-arrow" href="<?= e(url('/contacto-medicina-estetica-rionegro/')) ?>"><?= e(__('Contáctanos')) ?> <?= icon('arrow-right') ?></a>
      </div>
    </div>
  </div>
</section>

<!-- Nuestros servicios -->
<?php partial('service-icons'); ?>

<!-- Oferta de primera vez -->
<section class="offer<?= SiteImages::cls('inicio_oferta') ?>" style="background-image:url('<?= e(SiteImages::url('inicio_oferta')) ?>')"<?= SiteImages::attr('inicio_oferta') ?>>
  <div class="container">
    <div class="offer-content reveal">
      <h2><?= e(setting_l('offer_title')) ?></h2>
      <p><?= e(setting_l('offer_text')) ?></p>
      <?php if ($offerCoupon !== '' && $shopEnabled): ?>
        <div class="coupon-chip"><?= icon('gift') ?> <?= e(__('Usa el cupón')) ?> <strong data-copy-text><?= e($offerCoupon) ?></strong>
          <button type="button" data-copy aria-label="<?= e(__('Copiar cupón')) ?>"><?= icon('copy') ?></button>
        </div>
      <?php endif; ?>
      <div class="btn-row">
        <?php if ($shopEnabled): ?>
          <a class="btn" href="<?= e(url('/tienda/?tipo=servicios')) ?>#catalogo"><?= e(__('Ver servicios y paquetes')) ?></a>
        <?php else: ?>
          <a class="btn" href="<?= e(url('/contacto-medicina-estetica-rionegro/')) ?>"><?= e(__('Agenda ahora')) ?></a>
        <?php endif; ?>
        <a class="link-arrow" href="<?= e(whatsapp_link(__('¡Hola! Quiero más información sobre la oferta de primera vez.'))) ?>" target="_blank" rel="noopener"><?= e(__('Contáctanos')) ?> <?= icon('arrow-right') ?></a>
      </div>
    </div>
  </div>
</section>

<?php if ($featuredProducts && $shopEnabled): ?>
<!-- Tienda: productos destacados -->
<section class="section section-crema">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(__('Tienda en línea')) ?></span>
      <h2><?= e(__('Lleva tu cuidado a casa')) ?></h2>
      <p><?= e(__('Paquetes de tratamientos y productos recomendados por la Dra. Natalia Elejalde, con envío a toda Colombia.')) ?></p>
    </div>
    <div class="product-grid cols-4">
      <?php foreach ($featuredProducts as $p): ?>
        <?php partial('product-card', ['p' => $p]); ?>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4"><a class="btn btn-outline" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ver toda la tienda')) ?></a></div>
  </div>
  <?php if (!empty($vip)): ?><?php partial('vip-band', ['card' => $vip]); ?><?php endif; ?>
</section>
<?php endif; ?>

<!-- Nuestros profesionales -->
<?php if ($team): ?>
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <h2><?= e(__('Nuestros Profesionales')) ?></h2>
      <p><?= e(__('Detrás de cada proceso exitoso hay personas apasionadas, comprometidas y con una visión clara. En esta sección te presentamos a los profesionales que hacen posible nuestro trabajo día a día. Cada uno aporta su talento, experiencia y dedicación para ofrecer soluciones de calidad y construir relaciones duraderas con nuestros clientes.')) ?></p>
    </div>
    <div class="team-grid">
      <?php foreach ($team as $m): ?>
        <div class="team-card reveal">
          <div class="photo"><img src="<?= e(media($m['photo'])) ?>" alt="<?= e($m['name']) ?>" loading="lazy" width="420" height="430"></div>
          <h3><?= e($m['name']) ?></h3>
          <p><?= e(tr($m, 'role')) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Galería -->
<?php partial('gallery'); ?>

<!-- Realiza tu consulta -->
<?php partial('contact-form', ['source' => '/']); ?>

<!-- Testimonios -->
<?php partial('testimonials', ['testimonials' => $testimonials]); ?>

<!-- Instagram -->
<?php partial('instagram-cta'); ?>

<!-- Marcas -->
<?php partial('brands'); ?>
