<?php
/**
 * Mis reseñas.
 * @var array $user @var array $reviews
 */
include __DIR__ . '/_assets.php';
$badge = ['pendiente' => 'warning', 'aprobada' => 'success', 'rechazada' => 'muted'];
?>
<section class="section account-section">
  <div class="container">
    <div class="account-head">
      <h1><?= e(__('Mis reseñas')) ?></h1>
      <p><?= e(__('Las opiniones que dejaste sobre nuestros productos.')) ?></p>
    </div>
    <div class="account-layout">
      <?= render_partial('account/nav', ['active' => 'resenas']) ?>
      <div class="account-main">
        <?= render_partial('account/flash') ?>
        <?php if (!$reviews): ?>
          <div class="empty-state">
            <?= icon('star') ?>
            <h3><?= e(__('Aún no has dejado reseñas')) ?></h3>
            <p><?= e(__('Después de comprar un producto puedes contarnos cómo te fue desde su página.')) ?></p>
            <a class="btn" href="<?= e(url('/tienda/')) ?>"><?= e(__('Ir a la tienda')) ?></a>
          </div>
        <?php else: ?>
          <div class="acct-card">
            <?php foreach ($reviews as $r): $st = (string) $r['status']; ?>
              <article class="review-item">
                <div class="head">
                  <a href="<?= e(url('/producto/' . $r['product_slug'] . '/')) ?>"><strong><?= e($r['product_name']) ?></strong></a>
                  <span class="badge badge-<?= e($badge[$st] ?? 'muted') ?>"><?= e(__(Reviews::STATUSES[$st] ?? $st)) ?></span>
                </div>
                <div class="stars" role="img" aria-label="<?= e(__('{n} de 5 estrellas', ['n' => (int) $r['rating']])) ?>">
                  <?php for ($i = 1; $i <= 5; $i++): ?><?= icon('star', $i <= (int) $r['rating'] ? '' : 'off') ?><?php endfor; ?>
                </div>
                <?php if (!empty($r['title'])): ?><strong style="font-size:14.5px;color:var(--morado)"><?= e($r['title']) ?></strong><?php endif; ?>
                <p><?= nl2br(e($r['comment'])) ?></p>
                <?php if (!empty($r['admin_reply'])): ?><p class="reply"><strong><?= e(__('Respuesta de la clínica')) ?>:</strong> <?= e($r['admin_reply']) ?></p><?php endif; ?>
                <span class="hint" style="font-size:12.5px;color:var(--gris)"><?= e(format_date($r['created_at'])) ?><?= $st === 'pendiente' ? ' · ' . e(__('Se publicará cuando la revisemos.')) : '' ?></span>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
