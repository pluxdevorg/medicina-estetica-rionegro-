<?php
/** Registro de actividad del panel (solo lectura). @var array $rows @var int $total @var int $page @var int $pages @var int $perPage */
$labels = ['ingreso' => ['Ingreso', 'success'], 'ingreso_fallido' => ['Ingreso fallido', 'danger'], 'ajustes' => ['Ajustes', 'warning'], 'crear' => ['Creó', 'info'], 'editar' => ['Editó', 'info'],
    'eliminar' => ['Eliminó', 'danger'], 'inventario' => ['Inventario', 'info'], 'oferta' => ['Oferta', 'info'], 'cliente' => ['Cliente', 'info'], 'mensaje' => ['Mensaje', 'muted'], 'exportar' => ['Exportó', 'warning']];
?>
<p class="page-note muted small"><?= icon('clock') ?><span>Quién hizo qué en el panel. Los cambios de cada pedido están además en su historial. Se conserva un año.</span></p>
<section class="panel panel-list">
  <?php if ($rows): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Fecha</th><th>Persona</th><th>Acción</th><th>Detalle</th><th>IP</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): [$text, $class] = $labels[$r['action']] ?? [$r['action'], 'muted']; ?>
            <tr>
              <td data-label="Fecha"><?= e(format_date($r['created_at'], true)) ?></td>
              <td data-label="Persona"><?= e($r['user_name']) ?></td>
              <td data-label="Acción"><span class="badge badge-<?= e($class) ?>"><?= e($text) ?></span></td>
              <td data-label="Detalle"><?= e($r['detail']) ?></td>
              <td data-label="IP" class="muted small"><?= e($r['ip']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', ['href' => fn (int $n) => url('/admin/actividad/?pagina=' . $n), 'total' => $total, 'page' => $page, 'pages' => $pages, 'perPage' => $perPage]) ?>
  <?php else: ?>
    <p class="empty">Todavía no hay actividad registrada.</p>
  <?php endif; ?>
</section>
