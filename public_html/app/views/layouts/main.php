<?php
/**
 * Plantilla base del sitio público (español / inglés).
 * @var string $content
 * @var array $meta  title, description, image, robots, type, full_title
 */
$meta = $meta ?? [];
$siteName = __('Dra. Natalia Elejalde');
$title = !empty($meta['full_title']) ? $meta['title'] : (($meta['title'] ?? '') !== '' ? $meta['title'] . ' | ' . $siteName : $siteName);
$description = $meta['description'] ?? setting_l('home_meta_description');
$ogImage = $meta['image'] ?? absolute_url(SiteImages::url('inicio_portada'));
$transparent = !empty($transparentHeader);
// Banner rosado claro debajo del menú: el menú pasa de blanco a morado para que se lea
$lightHero = $transparent && str_contains($content, 'class="page-hero is-lila');
$editImages = SiteImages::editing(); // Panel → Imágenes estáticas
$shopEnabled = setting('shop_enabled', '1') === '1';
$cartCount = Cart::count();
$user = auth_user();
$categoriesMenu = Content::treatmentCategories();
$path = request_path();
$canonical = absolute_url($path);
$altEs = absolute_url($path, 'es');
$altEn = absolute_url($path, 'en');
$gaId = preg_replace('/[^A-Z0-9-]/', '', (string) setting('google_analytics_id'));
$pixelId = preg_replace('/\D/', '', (string) setting('meta_pixel_id'));
// Assets por página (opcional): la vista se renderiza ANTES que el layout y sus variables locales no llegan
// aquí, así que una vista los declara con $GLOBALS['page_assets'] = ['styles' => ['css/x.css'], 'scripts' => ['js/x.js']];
// y una ruta puede pasar $styles / $scripts en los datos de view(). Ambas fuentes se combinan.
$pageAssets = (array) ($GLOBALS['page_assets'] ?? []);
$pageStyles = array_values(array_unique(array_merge((array) ($styles ?? []), (array) ($pageAssets['styles'] ?? []))));
$pageScripts = array_values(array_unique(array_merge((array) ($scripts ?? []), (array) ($pageAssets['scripts'] ?? []))));
// Textos de main.js (los de la tienda van en <script id="shop-texts">, ver app/views/shop/_ui.php)
$jsText = [
    'genericError' => __('Ocurrió un error. Intenta de nuevo.'),
    'networkError' => __('No pudimos enviar tu mensaje. Revisa tu conexión o escríbenos por WhatsApp.'),
    'couponCopied' => __('Cupón copiado:'),
    'close' => __('Cerrar'),
];
?><!DOCTYPE html>
<html lang="<?= is_en() ? 'en' : 'es-CO' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script nonce="<?= csp_nonce() ?>">document.documentElement.classList.add('js');</script>
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e(excerpt($description, 300)) ?>">
  <?php if (!empty($meta['robots'])): ?><meta name="robots" content="<?= e($meta['robots']) ?>"><?php endif; ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
  <link rel="alternate" hreflang="es" href="<?= e($altEs) ?>">
  <link rel="alternate" hreflang="en" href="<?= e($altEn) ?>">
  <link rel="alternate" hreflang="x-default" href="<?= e($altEs) ?>">
  <meta property="og:locale" content="<?= is_en() ? 'en_US' : 'es_CO' ?>">
  <meta property="og:locale:alternate" content="<?= is_en() ? 'es_CO' : 'en_US' ?>">
  <meta property="og:type" content="<?= e($meta['type'] ?? 'website') ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e(excerpt($description, 200)) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:site_name" content="<?= e(__('Medicina Estética Rionegro')) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#541f5c">
  <?php if ($v = setting('google_site_verification')): ?><meta name="google-site-verification" content="<?= e($v) ?>"><?php endif; ?>
  <link rel="icon" href="<?= e(media('2025/10/cropped-LOGO-ANCHO-32x32.png')) ?>" sizes="32x32">
  <link rel="icon" href="<?= e(media('2025/10/cropped-LOGO-ANCHO-192x192.png')) ?>" sizes="192x192">
  <link rel="apple-touch-icon" href="<?= e(media('2025/10/cropped-LOGO-ANCHO-180x180.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Yeseva+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
  <?php if ($shopEnabled): ?><link rel="stylesheet" href="<?= asset('css/shop-core.css') ?>"><?php endif; ?>
  <?php foreach ($pageStyles as $css): ?><link rel="stylesheet" href="<?= asset($css) ?>">
  <?php endforeach; ?>
  <script type="application/ld+json"><?= json_encode(array_filter([
      '@context' => 'https://schema.org',
      '@type' => 'MedicalClinic',
      'name' => __('Medicina Estética Rionegro · Dra. Natalia Elejalde'),
      'legalName' => setting('legal_name') ?: null,
      'hasMap' => setting('google_maps_url') ?: null,
      'url' => absolute_url('/'),
      'logo' => absolute_url(media('2025/10/LOGO-DOC-CONTORNO.png')),
      'image' => absolute_url(SiteImages::url('inicio_portada')),
      'telephone' => '+' . whatsapp_number(),
      'email' => setting('email', 'dranataliaelejalde@outlook.com'),
      'medicalSpecialty' => 'Dermatology',
      'availableLanguage' => ['Spanish', 'English'],
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => setting('address'),
          'addressLocality' => 'Rionegro',
          'addressRegion' => 'Antioquia',
          'addressCountry' => 'CO',
      ],
      'openingHoursSpecification' => [
          ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '18:00'],
          ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '12:00'],
      ],
      'sameAs' => array_values(array_filter([setting('instagram'), setting('facebook'), setting('tiktok')])),
  ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
  <?php if ($gaId): ?>
  <script nonce="<?= csp_nonce() ?>" async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gaId) ?>"></script>
  <script nonce="<?= csp_nonce() ?>">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e($gaId) ?>');</script>
  <?php endif; ?>
  <?php if ($pixelId): ?>
  <script nonce="<?= csp_nonce() ?>">!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= e($pixelId) ?>');fbq('track','PageView');</script>
  <?php endif; ?>
  <?php if ($editImages): ?><link rel="stylesheet" href="<?= asset('css/image-editor.css') ?>"><?php endif; ?>
  <?= $headExtra ?? '' ?>
</head>
<body class="<?= $transparent ? 'has-transparent-header' . ($lightHero ? ' has-light-hero' : '') : 'has-solid-header' ?><?= (is_active_path('/carrito/') || is_active_path('/finalizar-compra/')) ? ' is-checkout' : '' ?>">
<a class="sr-only skip-link" href="#contenido"><?= e(__('Saltar al contenido')) ?></a>

<div class="site-top">
  <div class="topbar">
    <div class="container">
      <div class="topbar-left">
        <a href="<?= e(url('/contacto-medicina-estetica-rionegro/')) ?>"><?= icon('map-pin') ?><span class="hide-tablet"><?= e(setting_l('address_short')) ?></span></a>
        <?php if ($email = setting('email')): ?>
          <a href="mailto:<?= e($email) ?>"><?= icon('mail') ?><?= e($email) ?></a>
        <?php endif; ?>
      </div>
      <div class="topbar-right">
        <a href="<?= e(phone_link()) ?>"><?= icon('phone') ?><?= e(setting('phone')) ?></a>
        <nav class="lang-switch" aria-label="<?= e(__('Idioma')) ?>">
          <a href="<?= e(url_in_locale('es')) ?>" hreflang="es" lang="es" class="<?= !is_en() ? 'is-active' : '' ?>" <?= !is_en() ? 'aria-current="true"' : '' ?>>ES</a>
          <a href="<?= e(url_in_locale('en')) ?>" hreflang="en" lang="en" class="<?= is_en() ? 'is-active' : '' ?>" <?= is_en() ? 'aria-current="true"' : '' ?>>EN</a>
        </nav>
      </div>
    </div>
  </div>

  <header class="header" data-header>
    <div class="container">
      <a class="logo" href="<?= e(url('/')) ?>" aria-label="<?= e(__('Inicio · Dra. Natalia Elejalde')) ?>">
        <img src="<?= asset('img/logo.png') ?>" alt="<?= e(__('Dra. Natalia Elejalde S. · Medicina Integral')) ?>" width="210" height="150">
      </a>

      <nav class="nav" id="menu-principal" aria-label="<?= e(__('Menú principal')) ?>" data-nav>
        <button class="icon-btn nav-close" type="button" data-nav-close aria-label="<?= e(__('Cerrar menú')) ?>"><?= icon('close') ?></button>
        <ul>
          <li><a class="nav-link <?= is_active_path('/') ? 'is-active' : '' ?>" href="<?= e(url('/')) ?>"><?= e(__('Inicio')) ?></a></li>
          <?php $clinicMenu = Clinic::visible(); ?>
          <?php if ($clinicMenu): ?>
            <li class="has-dropdown">
              <a class="nav-link <?= is_active_path('/nosotros-medicina-estetica-rionegro/') || is_active_path(Clinic::PATH) ? 'is-active' : '' ?>" href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>"><?= e(__('Nosotros')) ?> <?= icon('chevron-down') ?></a>
              <button class="submenu-toggle" type="button" data-submenu-toggle aria-expanded="false" aria-controls="submenu-nosotros" aria-label="<?= e(__('Nosotros')) ?>"><?= icon('chevron-down') ?></button>
              <ul class="dropdown" id="submenu-nosotros">
                <li><a href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>"><?= e(__('Nuestra Historia')) ?></a></li>
                <li><a href="<?= e(url(Clinic::PATH)) ?>"><?= e(__('Nuestra clínica')) ?></a></li>
              </ul>
            </li>
          <?php else: ?>
            <li><a class="nav-link <?= is_active_path('/nosotros-medicina-estetica-rionegro/') ? 'is-active' : '' ?>" href="<?= e(url('/nosotros-medicina-estetica-rionegro/')) ?>"><?= e(__('Nosotros')) ?></a></li>
          <?php endif; ?>
          <li class="has-dropdown">
            <a class="nav-link <?= is_active_path('/servicios-') ? 'is-active' : '' ?>" href="<?= e(url('/servicios-medicina-estetica-rionegro/')) ?>"><?= e(__('Nuestros Servicios')) ?> <?= icon('chevron-down') ?></a>
            <?php // Solo en el menú móvil: despliega/pliega la lista de servicios sin salir de la página ?>
            <button class="submenu-toggle" type="button" data-submenu-toggle aria-expanded="false" aria-controls="submenu-servicios" aria-label="<?= e(__('Nuestros Servicios')) ?>"><?= icon('chevron-down') ?></button>
            <ul class="dropdown" id="submenu-servicios">
              <li><a href="<?= e(url('/servicios-medicina-estetica-rionegro/')) ?>"><?= e(__('Todos los servicios')) ?></a></li>
              <li><a href="<?= e(url('/servicios-para-ella-medicina-estetica-rionegro/')) ?>"><?= e(__('Servicios para Ella')) ?></a></li>
              <li><a href="<?= e(url('/servicios-para-el-medicina-estetica-rionegro/')) ?>"><?= e(__('Servicios para Él')) ?></a></li>
              <li><a href="<?= e(url('/mapa-corporal/')) ?>"><?= e(__('Mapa corporal interactivo')) ?></a></li>
              <li class="divider" role="separator"></li>
              <?php foreach ($categoriesMenu as $cat): ?>
                <li><a href="<?= e(url('/servicios-medicina-estetica-rionegro/?categoria=' . $cat['slug'])) ?>#portafolio"><?= e(tr($cat, 'name')) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </li>
          <li><a class="nav-link <?= is_active_path('/blog/') ? 'is-active' : '' ?>" href="<?= e(url('/blog/')) ?>"><?= e(__('Blog')) ?></a></li>
          <?php if ($shopEnabled): ?>
            <?php $vipMenu = (function () { try { return Content::vipCard(); } catch (Throwable $e) { return null; } })(); ?>
            <?php $shopActive = is_active_path('/tienda/') || is_active_path('/producto/') || is_active_path('/tarjeta-vip/'); ?>
            <?php if ($vipMenu): ?>
              <li class="has-dropdown">
                <a class="nav-link <?= $shopActive ? 'is-active' : '' ?>" href="<?= e(url('/tienda/')) ?>"><?= e(__('Tienda')) ?> <?= icon('chevron-down') ?></a>
                <button class="submenu-toggle" type="button" data-submenu-toggle aria-expanded="false" aria-controls="submenu-tienda" aria-label="<?= e(__('Tienda')) ?>"><?= icon('chevron-down') ?></button>
                <ul class="dropdown" id="submenu-tienda">
                  <li><a href="<?= e(url('/tienda/')) ?>"><?= e(__('Toda la tienda')) ?></a></li>
                  <li><a href="<?= e(url('/tienda/?tipo=servicios')) ?>#catalogo"><?= e(__('Servicios')) ?></a></li>
                  <li><a href="<?= e(url('/tienda/?tipo=productos')) ?>#catalogo"><?= e(__('Productos')) ?></a></li>
                  <li class="divider" role="separator"></li>
                  <li><a href="<?= e(url('/tarjeta-vip/')) ?>"><?= e(tr($vipMenu, 'name')) ?></a></li>
                </ul>
              </li>
            <?php else: ?>
              <li><a class="nav-link <?= $shopActive ? 'is-active' : '' ?>" href="<?= e(url('/tienda/')) ?>"><?= e(__('Tienda')) ?></a></li>
            <?php endif; ?>
          <?php endif; ?>
          <li><a class="nav-link <?= is_active_path('/contacto-medicina-estetica-rionegro/') ? 'is-active' : '' ?>" href="<?= e(url('/contacto-medicina-estetica-rionegro/')) ?>"><?= e(__('Contacto')) ?></a></li>
          <li><a class="nav-link" href="<?= e(url($user ? '/mi-cuenta/' : '/mi-cuenta/ingresar/')) ?>"><?= e($user ? __('Mi cuenta') : __('Ingresar')) ?></a></li>
        </ul>
        <div class="lang-switch lang-switch-mobile">
          <a href="<?= e(url_in_locale('es')) ?>" hreflang="es" lang="es" class="<?= !is_en() ? 'is-active' : '' ?>">Español</a>
          <a href="<?= e(url_in_locale('en')) ?>" hreflang="en" lang="en" class="<?= is_en() ? 'is-active' : '' ?>">English</a>
        </div>
        <a class="btn btn-whatsapp btn-contact-mobile" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> <?= e(__('Escríbenos')) ?></a>
      </nav>
      <div class="nav-backdrop" data-nav-close></div>

      <div class="header-actions">
        <button class="icon-btn" type="button" data-search-open aria-label="<?= e(__('Buscar')) ?>"><?= icon('search') ?></button>
        <a class="icon-btn hide-mobile" href="<?= e(url($user ? '/mi-cuenta/' : '/mi-cuenta/ingresar/')) ?>" aria-label="<?= e(__('Mi cuenta')) ?>"><?= icon('user') ?></a>
        <?php if ($shopEnabled): ?>
          <?php $wishCount = (function () { try { return Wishlist::count(); } catch (Throwable $e) { return 0; } })(); ?>
          <a class="icon-btn" href="<?= e(url('/favoritos/')) ?>" aria-label="<?= e(__('Mis favoritos')) ?>">
            <?= icon('heart') ?><span class="cart-count" data-wish-count data-count="<?= $wishCount ?>"><?= $wishCount ?: '' ?></span>
          </a>
          <a class="icon-btn" href="<?= e(url('/carrito/')) ?>" aria-label="<?= e(__('Carrito de compras')) ?>" aria-haspopup="dialog" data-minicart-toggle>
            <?= icon('bag') ?><span class="cart-count" data-cart-count data-count="<?= $cartCount ?>"><?= $cartCount ?: '' ?></span>
          </a>
        <?php endif; ?>
        <a class="btn btn-contact" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener"><?= e(__('Contáctanos')) ?></a>
        <button class="icon-btn menu-toggle" type="button" data-nav-open aria-label="<?= e(__('Abrir menú')) ?>" aria-controls="menu-principal" aria-expanded="false"><?= icon('menu') ?></button>
      </div>
    </div>
  </header>
</div>

<?php if ($flashes = take_flashes()): ?>
  <div class="alerts" role="status" aria-live="polite">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" data-alert>
        <?= icon($f['type'] === 'success' ? 'check-circle' : ($f['type'] === 'error' ? 'alert' : 'sparkle')) ?>
        <span><?= e($f['message']) ?></span>
        <button type="button" aria-label="<?= e(__('Cerrar')) ?>" data-alert-close>&times;</button>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<main id="contenido">
<?= $content ?>
</main>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="footer-logo" href="<?= e(url('/')) ?>"><img src="<?= e(media('2024/02/logo-dra-natalia-elejalde-300x215.png')) ?>" alt="<?= e(__('Dra. Natalia Elejalde')) ?>" width="200" height="143" loading="lazy"></a>
        <p><?= e(__('Ocho años de sueño hecho realidad: Medicina avanzada, bienestar y calidad en el oriente antioqueño.')) ?></p>
        <div class="socials">
          <?php if ($ig = setting('instagram')): ?><a href="<?= e($ig) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('instagram') ?></a><?php endif; ?>
          <?php if ($fb = setting('facebook')): ?><a href="<?= e($fb) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><?php endif; ?>
          <?php if ($tt = setting('tiktok')): ?><a href="<?= e($tt) ?>" target="_blank" rel="noopener" aria-label="TikTok"><?= icon('tiktok') ?></a><?php endif; ?>
          <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp') ?></a>
        </div>
      </div>
      <div>
        <h4><?= e(__('Contacto')) ?></h4>
        <ul class="footer-contact">
          <li><?= icon('map-pin') ?><a href="<?= e(url('/contacto-medicina-estetica-rionegro/')) ?>"><?= e(setting_l('address')) ?>.<br><?= e(setting('city')) ?></a></li>
          <?php if ($email = setting('email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
          <li><?= icon('phone') ?><a href="<?= e(phone_link()) ?>"><?= e(setting('phone')) ?></a></li>
          <li><?= icon('clock') ?><span><?= e(__('L-V')) ?> <?= e(setting('hours_weekdays')) ?><br><?= e(__('Sáb')) ?> <?= e(setting('hours_saturday')) ?></span></li>
        </ul>
      </div>
      <div>
        <h4><?= e(__('Categorías')) ?></h4>
        <ul>
          <?php foreach ($categoriesMenu as $cat): ?>
            <li><a href="<?= e(url('/servicios-medicina-estetica-rionegro/?categoria=' . $cat['slug'])) ?>#portafolio"><?= e(tr($cat, 'name')) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= e(url('/mapa-corporal/')) ?>"><?= e(__('Mapa corporal interactivo')) ?></a></li>
        </ul>
      </div>
      <div>
        <h4><?= e(__('Tienda')) ?></h4>
        <ul>
          <?php if ($shopEnabled): ?>
            <li><a href="<?= e(url('/tienda/')) ?>"><?= e(__('Todos los productos')) ?></a></li>
            <?php foreach (Content::productCategories() as $pc): ?>
              <li><a href="<?= e(url('/tienda/categoria/' . $pc['slug'] . '/')) ?>"><?= e(tr($pc, 'name')) ?></a></li>
            <?php endforeach; ?>
            <?php if (!empty($vipMenu)): ?><li><a href="<?= e(url('/tarjeta-vip/')) ?>"><?= e(tr($vipMenu, 'name')) ?></a></li><?php endif; ?>
            <li><a href="<?= e(url('/envios/')) ?>"><?= e(__('Envíos y entregas')) ?></a></li>
            <li><a href="<?= e(url('/favoritos/')) ?>"><?= e(__('Mis favoritos')) ?></a></li>
          <?php endif; ?>
          <li><a href="<?= e(url('/mi-cuenta/')) ?>"><?= e(__('Mi cuenta')) ?></a></li>
        </ul>
        <?php if ($shopEnabled): ?>
          <div class="payment-logos" aria-label="<?= e(__('Medios de pago')) ?>">
            <?php if (Wompi::enabled()): ?><span><?= e(__('Tarjetas')) ?></span><span>PSE</span><span>Nequi</span><?php endif; ?>
            <?php if (setting('pay_transfer_enabled', '1') === '1'): ?><span><?= e(__('Transferencia')) ?></span><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="footer-bottom">
      <?php
      // Datos legales y profesionales (Ajustes → Datos del negocio): dan confianza en un sitio de salud
      $legal = array_filter([
          (string) setting('legal_name'),
          ($r = (string) setting('medical_registry')) !== '' ? __('Registro profesional {n}', ['n' => $r]) : '',
          ($r = (string) setting('reps_code')) !== '' ? __('Código REPS {n}', ['n' => $r]) : '',
      ]);
      ?>
      <div class="footer-copy">
        <span>© <?= date('Y') ?> <?= e(__('Medicina Estética Rionegro · Dra. Natalia Elejalde. Todos los derechos reservados.')) ?></span>
        <?php if ($legal): ?><span class="footer-legal"><?= e(implode(' · ', $legal)) ?></span><?php endif; ?>
      </div>
      <nav aria-label="Legal">
        <?php if ($clinicMenu): ?><a href="<?= e(url(Clinic::PATH)) ?>"><?= e(__('Nuestra clínica')) ?></a><?php endif; ?>
        <a href="<?= e(url('/blog/')) ?>"><?= e(__('Blog')) ?></a>
        <a href="<?= e(url('/politica-de-privacidad/')) ?>"><?= e(__('Política de datos')) ?></a>
        <a href="<?= e(url('/terminos-y-condiciones/')) ?>"><?= e(__('Términos y condiciones')) ?></a>
        <?php if (!empty($vipMenu)): ?><a href="<?= e(url('/' . Content::VIP_TERMS . '/')) ?>"><?= e(__('Términos Tarjeta VIP')) ?></a><?php endif; ?>
      </nav>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener" aria-label="<?= e(__('Escríbenos por WhatsApp')) ?>"><?= icon('whatsapp') ?><span><?= e(__('¿Cómo puedo ayudarte?')) ?></span></a>
<button class="back-to-top" type="button" data-back-to-top aria-label="<?= e(__('Volver arriba')) ?>"><?= icon('arrow-right') ?></button>

<div class="search-panel" data-search-panel role="dialog" aria-modal="true" aria-label="<?= e(__('Buscar')) ?>">
  <button class="icon-btn search-close" type="button" data-search-close aria-label="<?= e(__('Cerrar búsqueda')) ?>"><?= icon('close') ?></button>
  <form action="<?= e(url('/buscar/')) ?>" method="get" role="search">
    <label class="sr-only" for="buscar-global"><?= e(__('Buscar')) ?></label>
    <input id="buscar-global" type="search" name="q" placeholder="<?= e(__('¿Qué tratamiento, producto o tema buscas?')) ?>" autocomplete="off">
    <button class="icon-btn search-submit" type="submit" aria-label="<?= e(__('Buscar')) ?>"><?= icon('search') ?></button>
    <p class="search-hint"><?= e(__('Ej: botox, depilación láser, acné, protector solar…')) ?></p>
  </form>
</div>

<script nonce="<?= csp_nonce() ?>">window.APP = { csrf: <?= json_encode(Auth::csrfToken()) ?>, base: <?= json_encode(base_path()) ?>, lang: <?= json_encode(I18n::get()) ?>, t: <?= json_encode($jsText, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?> };</script>
<script src="<?= asset('js/main.js') ?>" defer></script>
<?php if ($shopEnabled): ?>
<?php require_once APP_PATH . '/views/shop/_ui.php'; echo shop_texts(); ?>
<script src="<?= asset('js/shop-core.js') ?>" defer></script>
<?php endif; ?>
<?php foreach ($pageScripts as $js): ?><script src="<?= asset($js) ?>" defer></script>
<?php endforeach; ?>
<?php if ($editImages) { partial('image-editor'); } ?>
</body>
</html>
