<?php
/**
 * Moderación de reseñas de productos.
 * @var array $reviews
 * @var array $counts   estado => cantidad
 * @var string $estado
 * @var ?array $product filtro por producto
 * @var string $q
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 */
$params = array_filter(['estado' => $estado, 'producto' => $product['id'] ?? '', 'q' => $q], fn ($v) => $v !== '' && $v !== null);
$tabUrl = fn (string $s) => url('/admin/resenas/') . '?' . http_build_query(['estado' => $s] + array_diff_key($params, ['estado' => 1]));
$tabs = ['pendiente' => 'Pendientes', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas', 'todas' => 'Todas'];
$returnTo = '/admin/resenas/?' . http_build_query($params + ($page > 1 ? ['pagina' => $page] : []));
$stars = fn (int $n) => '<span class="stars" aria-label="' . $n . ' de 5 estrellas">' . str_repeat('★', $n) . '<span class="stars-off">' . str_repeat('★', 5 - $n) . '</span></span>';
$statusBadge = ['pendiente' => 'badge-warning', 'aprobada' => 'badge-success', 'rechazada' => 'badge-muted'];
?>
<?php if (setting('reviews_enabled', '1') !== '1'): ?>
  <div class="notice notice-warning"><?= icon('alert') ?><div><strong>Las reseñas están desactivadas en la tienda.</strong> Los clientes no las ven ni pueden escribir nuevas. <a href="<?= e(url('/admin/ajustes/#resenas-tienda')) ?>">Activarlas en Ajustes →</a></div></div>
<?php endif; ?>

<nav class="status-tabs" aria-label="Filtrar por estado">
  <?php foreach ($tabs as $key => $label): $n = $key === 'todas' ? array_sum($counts) : ($counts[$key] ?? 0); ?>
    <a class="<?= $estado === $key ? 'is-active' : '' ?> <?= $key === 'pendiente' && $n ? 'has-pending' : '' ?>" href="<?= e($tabUrl($key)) ?>"<?= $estado === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?> <em><?= (int) $n ?></em></a>
  <?php endforeach; ?>
</nav>

<div class="toolbar">
  <form class="filters" method="get" action="<?= e(url('/admin/resenas/')) ?>" role="search">
    <input type="hidden" name="estado" value="<?= e($estado) ?>">
    <?php if ($product): ?><input type="hidden" name="producto" value="<?= (int) $product['id'] ?>"><?php endif; ?>
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e($q) ?>" placeholder="Autor, producto o texto de la reseña" aria-label="Buscar reseñas"></label>
    <button class="btn btn-light" type="submit">Buscar</button>
    <?php if ($q !== '' || $product): ?><a class="link-clear" href="<?= e(url('/admin/resenas/?estado=' . $estado)) ?>"><?= icon('close') ?> Limpiar</a><?php endif; ?>
  </form>
  <a class="btn btn-light" href="<?= e(url('/admin/ajustes/#resenas-tienda')) ?>"><?= icon('settings') ?> Ajustes de reseñas</a>
</div>
<?php if ($product): ?>
  <p class="page-note muted small"><?= icon('star') ?><span>Reseñas de <a href="<?= e(url(admin_product_url($product['id'], $product['product_type']))) ?>"><?= e($product['name']) ?></a>.</span></p>
<?php endif; ?>

<section class="panel panel-list">
  <?php if ($reviews): ?>
    <form class="bulkbar" id="bulk-form" method="post" action="<?= e(url('/admin/resenas/lote/')) ?>" data-bulk>
      <?= csrf_field() ?>
      <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
      <label class="check-all"><input type="checkbox" data-check-all aria-label="Seleccionar todas las de esta página"> <span data-bulk-count>Seleccionar todas</span></label>
      <div class="bulk-actions">
        <select name="accion" aria-label="Acción para las seleccionadas" data-bulk-action>
          <option value="">Con las seleccionadas…</option>
          <option value="aprobar">Aprobar y publicar</option>
          <option value="rechazar">Rechazar</option>
          <option value="pendiente">Devolver a pendientes</option>
          <option value="eliminar">Eliminar</option>
        </select>
        <button class="btn btn-light btn-sm" type="submit">Aplicar</button>
      </div>
      <span class="bulk-total muted small"><?= $total ?> <?= $total === 1 ? 'reseña' : 'reseñas' ?></span>
    </form>

    <ul class="review-list">
      <?php foreach ($reviews as $r): $act = url('/admin/resenas/' . $r['id'] . '/'); ?>
        <li class="review-item">
          <input type="checkbox" name="ids[]" value="<?= (int) $r['id'] ?>" form="bulk-form" data-check-row aria-label="Seleccionar reseña de <?= e($r['author_name']) ?>">
          <div class="review-body">
            <div class="review-head">
              <?= $stars((int) $r['rating']) ?>
              <strong><?= e($r['title'] ?: '') ?></strong>
              <span class="badge <?= $statusBadge[$r['status']] ?? 'badge-muted' ?>"><?= e(Reviews::STATUSES[$r['status']] ?? $r['status']) ?></span>
              <?php if ((int) $r['is_verified']): ?><span class="badge badge-info"><?= icon('check') ?> Compra verificada</span><?php endif; ?>
            </div>
            <p class="review-text"><?= nl2br(e($r['comment'])) ?></p>
            <p class="review-meta muted small">
              <?= e($r['author_name']) ?> · <?= e(format_date($r['created_at'], true)) ?> ·
              <a href="<?= e(url(admin_product_url($r['product_id'], $r['product_type']))) ?>"><?= e($r['product_name']) ?></a>
              <a href="<?= e(url('/producto/' . $r['product_slug'] . '/')) ?>#resenas" target="_blank" rel="noopener" title="Ver en la tienda"><?= icon('external') ?></a>
              · <a href="<?= e(url('/admin/resenas/?' . http_build_query(['producto' => $r['product_id'], 'estado' => 'todas']))) ?>">Todas las de este producto</a>
            </p>
            <?php if ($r['admin_reply']): ?>
              <div class="review-reply"><strong>Respuesta de la clínica:</strong> <?= nl2br(e($r['admin_reply'])) ?></div>
            <?php endif; ?>
            <div class="review-actions">
              <?php foreach (['aprobada' => ['Aprobar', 'check-circle', 'btn-sm'], 'rechazada' => ['Rechazar', 'close', 'btn-light btn-sm']] as $st => [$label, $ic, $cls]): if ($r['status'] === $st) { continue; } ?>
                <form method="post" action="<?= e($act . 'estado/') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="estado" value="<?= e($st) ?>">
                  <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
                  <button class="btn <?= $cls ?>" type="submit"><?= icon($ic) ?> <?= $label ?></button>
                </form>
              <?php endforeach; ?>
              <details class="reply-box">
                <summary class="btn btn-light btn-sm"><?= icon('edit') ?> <?= $r['admin_reply'] ? 'Editar respuesta' : 'Responder' ?></summary>
                <form method="post" action="<?= e($act . 'responder/') ?>" class="form">
                  <?= csrf_field() ?>
                  <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
                  <label class="field"><span>Respuesta pública de la clínica</span><textarea name="respuesta" rows="3" maxlength="2000" placeholder="Ej: ¡Gracias, Laura! Nos alegra que te haya funcionado."><?= e($r['admin_reply']) ?></textarea><small class="help">Se muestra debajo de la reseña en la tienda. Déjala vacía y guarda para quitarla.</small></label>
                  <button class="btn btn-sm" type="submit">Guardar respuesta</button>
                </form>
              </details>
              <form method="post" action="<?= e($act . 'eliminar/') ?>" data-confirm="¿Eliminar esta reseña? No se puede deshacer.">
                <?= csrf_field() ?>
                <input type="hidden" name="_volver" value="<?= e($returnTo) ?>">
                <button class="icon-btn danger" type="submit" title="Eliminar" aria-label="Eliminar reseña"><?= icon('trash') ?></button>
              </form>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url('/admin/resenas/') . '?' . http_build_query($params + ['pagina' => $n]),
    ]) ?>
  <?php else: ?>
    <div class="empty"><?= icon('star') ?><p><?= $estado === 'pendiente' ? 'No hay reseñas por moderar. ¡Todo al día!' : 'No hay reseñas en esta lista.' ?></p></div>
  <?php endif; ?>
</section>
