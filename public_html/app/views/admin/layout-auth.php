<?php /** @var string $content @var array $meta */ ?><!DOCTYPE html>
<html lang="es-CO">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($meta['title'] ?? 'Panel') ?> · Dra. Natalia Elejalde</title>
  <link rel="icon" href="<?= e(media('2025/10/cropped-LOGO-ANCHO-32x32.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Yeseva+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin admin-auth">
  <div class="auth-wrap">
    <img class="auth-logo" src="<?= asset('img/logo.png') ?>" alt="Dra. Natalia Elejalde">
    <?php foreach (take_flashes() as $f): ?>
      <div class="flash flash-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
    <p class="auth-foot"><a href="<?= e(url('/')) ?>">← Volver al sitio</a></p>
  </div>
</body>
</html>
