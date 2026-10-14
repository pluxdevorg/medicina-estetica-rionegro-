<?php
/**
 * Invitación a seguir la cuenta de Instagram (Ajustes → Datos del negocio).
 * No se muestra si no hay URL de Instagram.
 */
$igUrl = (string) setting('instagram');
if ($igUrl === '') {
    return;
}
$handle = trim((string) parse_url($igUrl, PHP_URL_PATH), '/');
// 90400 → "90 mil" / "90K"; por debajo de mil se muestra el número tal cual
$count = (int) preg_replace('/\D/', '', (string) setting('instagram_followers'));
$followers = $count >= 1000 ? intdiv($count, 1000) . (is_en() ? 'K' : ' mil') : ($count > 0 ? (string) $count : '');
?>
<section class="ig-cta">
  <div class="container">
    <div class="ig-cta-inner reveal">
      <span class="ig-cta-icon" aria-hidden="true"><?= icon('instagram') ?></span>
      <div class="ig-cta-text">
        <h2><?= e($followers !== ''
            ? __('Más de {n} personas siguen a la Dra. Natalia Elejalde en Instagram', ['n' => $followers])
            : __('Sigue a la Dra. Natalia Elejalde en Instagram')) ?></h2>
        <p><?= e(__('Consejos de cuidado, explicaciones de cada tratamiento y el día a día del consultorio.')) ?></p>
      </div>
      <a class="btn btn-morado" href="<?= e($igUrl) ?>" target="_blank" rel="noopener"><?= icon('instagram') ?> <?= e($handle !== '' ? '@' . $handle : __('Seguir en Instagram')) ?></a>
    </div>
  </div>
</section>
