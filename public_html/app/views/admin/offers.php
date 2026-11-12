<?php
/**
 * Ofertas: productos y servicios con precio de oferta, agrupados por estado.
 * @var array $groups ['vigente' => [...], 'programada' => [...], 'vencida' => [...], 'ninguna' => [...]]
 */
$titles = [
    'vigente' => ['En oferta ahora', 'badge-success'],
    'programada' => ['Programadas (aún no empiezan)', 'badge-info'],
    'vencida' => ['Vencidas (ya se cobra el precio normal)', 'badge-muted'],
    'ninguna' => ['Sin efecto (el precio de oferta no es menor que el precio)', 'badge-warning'],
];
$any = array_filter($groups);
?>
<div class="toolbar">
  <p class="page-intro"><strong>Cómo crear una oferta:</strong> en <a href="<?= e(url('/admin/productos/')) ?>">Productos</a> o <a href="<?= e(url('/admin/servicios/')) ?>">Servicios</a> selecciona varios y elige “Aplicar oferta…” (porcentaje y fecha de fin), o edita uno y llena “Precio de oferta” en la sección Precio. Al vencer, vuelve solo al precio normal.</p>
</div>

<?php if (!$any): ?>
  <section class="panel"><div class="empty"><?= icon('sparkle') ?><p>No hay ofertas por ahora.</p><a class="btn" href="<?= e(url('/admin/productos/')) ?>">Ir a Productos</a></div></section>
<?php endif; ?>

<?php foreach ($groups as $state => $rows): if (!$rows) { continue; } [$title, $badge] = $titles[$state]; ?>
  <section class="panel panel-list">
    <div class="panel-head list-head"><h2><?= e($title) ?></h2><span class="badge <?= $badge ?>"><?= count($rows) ?></span></div>
    <div class="table-wrap">
      <table class="table table-cards offers-table">
        <thead><tr><th class="col-thumb"><span class="sr-only">Foto</span></th><th>Producto</th><th class="num">Precio normal</th><th class="num">Oferta</th><th>Vigencia</th><th class="actions-col"><span class="sr-only">Acciones</span></th></tr></thead>
        <tbody>
          <?php foreach ($rows as $p):
              $pct = (float) $p['price'] > 0 ? (int) round((1 - (float) $p['sale_price'] / (float) $p['price']) * 100) : 0;
              $edit = url(admin_product_url($p['id'], $p['product_type']));
          ?>
            <tr>
              <td class="col-thumb"><?= $p['image'] ? '<img class="thumb" src="' . e(media($p['image'])) . '" alt="" loading="lazy">' : '<span class="thumb thumb-empty">' . icon('image') . '</span>' ?></td>
              <td class="col-primary"><a class="row-title" href="<?= e($edit) ?>"><?= e($p['name']) ?></a><small class="row-sub"><?= $p['product_type'] === 'servicio' ? 'Servicio' : 'Producto' ?><?= (int) $p['is_active'] ? '' : ' · oculto' ?></small></td>
              <td class="num" data-label="Precio normal"><?= money($p['price']) ?></td>
              <td class="num" data-label="Oferta"><strong><?= money($p['sale_price']) ?></strong><?= $pct > 0 ? ' <span class="badge badge-danger">−' . $pct . ' %</span>' : '' ?></td>
              <td data-label="Vigencia">
                <?= $p['sale_starts_at'] ? 'Desde ' . e(format_date($p['sale_starts_at'])) : 'Desde ya' ?>
                <small class="row-sub"><?= $p['sale_ends_at'] ? 'hasta ' . e(format_date($p['sale_ends_at'], true)) : 'sin fecha de fin' ?></small>
              </td>
              <td class="actions">
                <a class="icon-btn" href="<?= e($edit) ?>#sec-precio" title="Editar oferta" aria-label="Editar oferta de <?= e($p['name']) ?>"><?= icon('edit') ?></a>
                <form method="post" action="<?= e(url('/admin/ofertas/' . $p['id'] . '/quitar/')) ?>" data-confirm="¿Quitar la oferta de “<?= e($p['name']) ?>”? Volverá al precio normal.">
                  <?= csrf_field() ?>
                  <button class="btn btn-light btn-sm" type="submit">Quitar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endforeach; ?>
