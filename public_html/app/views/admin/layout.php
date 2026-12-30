<?php
/** @var string $content @var array $meta */
$admin = auth_user();
$path = request_path();

// Contadores del menú
$newOrders = (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status = 'nuevo'");
$paymentIssues = (int) db()->fetchColumn('SELECT COUNT(*) FROM payment_transactions WHERE issue IS NOT NULL AND issue_resolved_at IS NULL');
$unread = (int) db()->fetchColumn('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
$pendingReviews = Reviews::pendingCount();
$lowStockCount = (int) db()->fetchColumn('SELECT COUNT(*) FROM products WHERE is_active = 1 AND manage_stock = 1 AND stock <= ?', [(int) setting('low_stock_threshold', 3)]);

/*
 * Menú lateral por grupos. Las secciones del editor genérico se agregan solas según su
 * 'nav' en app/admin/resources.php; aquí van las pantallas propias (pedidos, clientes, reseñas,
 * envíos, ofertas, inventario, mensajes y ajustes).
 */
$groups = [
    'inicio' => '',
    'ventas' => 'Ventas',
    'catalogo' => 'Catálogo',
    'marketing' => 'Marketing',
    'sitio' => 'Sitio web',
    'config' => 'Configuración',
];
$items = [
    ['group' => 'inicio', 'order' => 0, 'href' => '/admin/', 'label' => 'Escritorio', 'icon' => 'home'],
    ['group' => 'ventas', 'order' => 10, 'href' => '/admin/pedidos/', 'label' => 'Pedidos', 'icon' => 'cart', 'badge' => $newOrders, 'badge_title' => 'Pedidos nuevos'],
    ['group' => 'ventas', 'order' => 15, 'href' => '/admin/transacciones/', 'label' => 'Transacciones', 'icon' => 'credit-card', 'badge' => $paymentIssues, 'badge_title' => 'Pagos por revisar', 'badge_class' => 'is-warning'],
    ['group' => 'ventas', 'order' => 20, 'href' => '/admin/clientes/', 'label' => 'Clientes', 'icon' => 'users'],
    ['group' => 'ventas', 'order' => 30, 'href' => '/admin/resenas/', 'label' => 'Reseñas', 'icon' => 'star', 'badge' => $pendingReviews, 'badge_title' => 'Reseñas por moderar'],
    ['group' => 'ventas', 'order' => 40, 'href' => '/admin/envios/', 'label' => 'Envíos', 'icon' => 'truck'],
    ['group' => 'marketing', 'order' => 20, 'href' => '/admin/ofertas/', 'label' => 'Ofertas', 'icon' => 'sparkle'],
    ['group' => 'catalogo', 'order' => 25, 'href' => '/admin/tarjeta-vip/', 'label' => 'Tarjeta VIP', 'icon' => 'star'],
    ['group' => 'catalogo', 'order' => 40, 'href' => '/admin/inventario/', 'label' => 'Inventario', 'icon' => 'box', 'badge' => $lowStockCount, 'badge_title' => 'Con inventario bajo o agotado', 'badge_class' => 'is-warning'],
    ['group' => 'sitio', 'order' => 10, 'href' => '/admin/mensajes/', 'label' => 'Mensajes', 'icon' => 'inbox', 'badge' => $unread, 'badge_title' => 'Sin leer'],
    ['group' => 'sitio', 'order' => 15, 'href' => '/admin/imagenes/', 'label' => 'Imágenes estáticas', 'icon' => 'image'],
    ['group' => 'sitio', 'order' => 16, 'href' => '/admin/nuestra-clinica/', 'label' => 'Nuestra clínica', 'icon' => 'home'],
    ['group' => 'sitio', 'order' => 55, 'href' => '/admin/logros/', 'label' => 'Logros', 'icon' => 'check-circle'],
    ['group' => 'config', 'order' => 80, 'href' => '/admin/actividad/', 'label' => 'Actividad', 'icon' => 'clock'],
    ['group' => 'config', 'order' => 90, 'href' => '/admin/ajustes/', 'label' => 'Ajustes', 'icon' => 'settings'],
];
foreach (AdminCrud::resources() as $key => $r) {
    if (!empty($r['nav'])) {
        $items[] = [
            'group' => $r['nav']['group'] ?? 'sitio',
            'order' => $r['nav']['order'] ?? 50,
            'href' => '/admin/' . $key . '/',
            'label' => $r['nav']['label'] ?? $r['title'],
            'title' => $r['title'],
            'icon' => $r['icon'] ?? 'file',
            'sub' => !empty($r['nav']['sub']),
        ];
    }
}
usort($items, fn ($a, $b) => $a['order'] <=> $b['order']);

$isActive = function (string $href) use ($path): bool {
    return $href === '/admin/' ? rtrim($path, '/') === '/admin' : str_starts_with(rtrim($path, '/') . '/', $href);
};
// El enlace más específico gana (p. ej. /admin/categorias-tratamientos/ frente a /admin/categorias/)
$activeHref = '';
foreach ($items as $it) {
    if ($isActive($it['href']) && strlen($it['href']) > strlen($activeHref)) {
        $activeHref = $it['href'];
    }
}
?><!DOCTYPE html>
<html lang="es-CO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e(($meta['title'] ?? 'Panel') . ' · Panel administrativo') ?></title>
  <link rel="icon" href="<?= e(media('2025/10/cropped-LOGO-ANCHO-32x32.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Yeseva+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin">
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<aside class="sidebar" id="menu-panel" data-sidebar aria-label="Menú del panel">
  <div class="sidebar-head">
    <a class="sidebar-logo" href="<?= e(url('/admin/')) ?>"><img src="<?= asset('img/logo.png') ?>" alt="Panel administrativo"></a>
    <button class="icon-btn sidebar-close" type="button" data-sidebar-close aria-label="Cerrar menú"><?= icon('close') ?></button>
  </div>
  <nav class="sidebar-nav">
    <?php foreach ($groups as $gKey => $gLabel): ?>
      <?php $groupItems = array_filter($items, fn ($it) => $it['group'] === $gKey); if (!$groupItems) { continue; } ?>
      <?php if ($gLabel !== ''): ?><div class="nav-group"><?= e($gLabel) ?></div><?php endif; ?>
      <?php foreach ($groupItems as $it): $on = $it['href'] === $activeHref; ?>
        <a class="<?= trim(($on ? 'is-active ' : '') . (!empty($it['sub']) ? 'is-sub' : '')) ?>" href="<?= e(url($it['href'])) ?>"<?= $on ? ' aria-current="page"' : '' ?><?= isset($it['title']) && $it['title'] !== $it['label'] ? ' title="' . e($it['title']) . '"' : '' ?>>
          <?= icon($it['icon']) ?><span><?= e($it['label']) ?></span>
          <?php if (!empty($it['badge'])): ?><em class="nav-badge <?= e($it['badge_class'] ?? '') ?>" title="<?= e($it['badge_title'] ?? '') ?>"><?= (int) $it['badge'] ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>

<div class="admin-main">
  <header class="admin-top">
    <button class="icon-btn sidebar-toggle" type="button" data-sidebar-open aria-label="Abrir menú" aria-controls="menu-panel" aria-expanded="false"><?= icon('menu') ?></button>
    <h1><?= e($meta['title'] ?? 'Panel') ?></h1>
    <div class="admin-user">
      <a class="btn btn-light btn-sm" href="<?= e(url('/')) ?>" target="_blank" rel="noopener" title="Ver el sitio público"><?= icon('external') ?> <span>Ver sitio</span></a>
      <span class="who"><?= icon('user') ?> <?= e(explode(' ', $admin['name'] ?? '')[0]) ?></span>
      <form action="<?= e(url('/admin/salir/')) ?>" method="post">
        <?= csrf_field() ?>
        <button class="icon-btn" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><?= icon('logout') ?></button>
      </form>
    </div>
  </header>

  <?php if ($flashes = take_flashes()): ?>
    <div class="flashes" role="status">
      <?php foreach ($flashes as $f): ?>
        <div class="flash flash-<?= e($f['type']) ?>"><?= icon($f['type'] === 'error' ? 'alert' : 'check-circle') ?><span><?= e($f['message']) ?></span></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <main class="admin-content" id="contenido">
    <?= $content ?>
  </main>
</div>
<div class="toast" data-toast role="status" aria-live="polite" hidden></div>
<script nonce="<?= csp_nonce() ?>">window.APP = { csrf: <?= json_encode(Auth::csrfToken()) ?>, base: <?= json_encode(base_path()) ?> };</script>
<script src="<?= asset('js/admin.js') ?>" defer></script>
</body>
</html>
