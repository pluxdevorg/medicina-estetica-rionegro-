<?php
/** @var string $content @var array $meta */
$admin = auth_user();
$resources = AdminCrud::resources();
$newOrders = (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status = 'nuevo'");
$unread = (int) db()->fetchColumn('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
$path = request_path();
$link = function (string $href, string $label, string $iconName, int $badge = 0) use ($path): string {
    $active = $href === '/admin/' ? rtrim($path, '/') === '/admin' : str_starts_with(rtrim($path, '/') . '/', $href);
    return '<a class="' . ($active ? 'is-active' : '') . '" href="' . e(url($href)) . '">' . icon($iconName) . '<span>' . e($label) . '</span>'
        . ($badge ? '<em class="nav-badge">' . $badge . '</em>' : '') . '</a>';
};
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
<aside class="sidebar" data-sidebar>
  <a class="sidebar-logo" href="<?= e(url('/admin/')) ?>"><img src="<?= asset('img/logo.png') ?>" alt="Panel"></a>
  <nav>
    <?= $link('/admin/', 'Escritorio', 'chart') ?>
    <div class="nav-group">Tienda</div>
    <?= $link('/admin/pedidos/', 'Pedidos', 'bag', $newOrders) ?>
    <?php foreach ($resources as $key => $r): ?>
      <?php if (($r['group'] ?? '') === 'Tienda'): ?><?= $link('/admin/' . $key . '/', $r['title'], $r['icon'] ?? 'file') ?><?php endif; ?>
    <?php endforeach; ?>
    <div class="nav-group">Sitio web</div>
    <?= $link('/admin/mensajes/', 'Mensajes', 'inbox', $unread) ?>
    <?php foreach ($resources as $key => $r): ?>
      <?php if (($r['group'] ?? '') === 'Sitio web'): ?><?= $link('/admin/' . $key . '/', $r['title'], $r['icon'] ?? 'file') ?><?php endif; ?>
    <?php endforeach; ?>
    <div class="nav-group">Administración</div>
    <?php foreach ($resources as $key => $r): ?>
      <?php if (($r['group'] ?? '') === 'Administración'): ?><?= $link('/admin/' . $key . '/', $r['title'], $r['icon'] ?? 'file') ?><?php endif; ?>
    <?php endforeach; ?>
    <?= $link('/admin/ajustes/', 'Ajustes', 'settings') ?>
  </nav>
</aside>
<div class="sidebar-backdrop" data-sidebar-close></div>

<div class="admin-main">
  <header class="admin-top">
    <button class="icon-btn sidebar-toggle" type="button" data-sidebar-open aria-label="Menú"><?= icon('menu') ?></button>
    <h1><?= e($meta['title'] ?? 'Panel') ?></h1>
    <div class="admin-user">
      <a class="btn btn-light btn-sm" href="<?= e(url('/')) ?>" target="_blank" rel="noopener"><?= icon('external') ?> <span>Ver sitio</span></a>
      <span class="who"><?= icon('user') ?> <?= e(explode(' ', $admin['name'] ?? '')[0]) ?></span>
      <form action="<?= e(url('/admin/salir/')) ?>" method="post">
        <?= csrf_field() ?>
        <button class="icon-btn" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><?= icon('logout') ?></button>
      </form>
    </div>
  </header>

  <?php if ($flashes = take_flashes()): ?>
    <div class="flashes">
      <?php foreach ($flashes as $f): ?>
        <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <main class="admin-content">
    <?= $content ?>
  </main>
</div>
<script>window.APP = { csrf: <?= json_encode(Auth::csrfToken()) ?>, base: <?= json_encode(base_path()) ?> };</script>
<script src="<?= asset('js/admin.js') ?>" defer></script>
</body>
</html>
