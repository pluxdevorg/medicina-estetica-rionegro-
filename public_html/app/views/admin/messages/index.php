<?php /** @var array $messages @var int $page @var int $pages @var int $total @var int $perPage */ ?>
<section class="panel panel-list">
  <?php if ($messages): ?>
    <div class="table-wrap">
      <table class="table table-cards messages-table">
        <thead><tr><th>Nombre</th><th>Mensaje</th><th class="col-p2">Contacto</th><th>Fecha</th></tr></thead>
        <tbody>
          <?php foreach ($messages as $m): $href = url('/admin/mensajes/' . $m['id'] . '/'); ?>
            <tr class="<?= (int) $m['is_read'] ? '' : 'unread' ?>" data-href="<?= e($href) ?>">
              <td class="col-primary">
                <a class="row-title" href="<?= e($href) ?>"><?php if (!(int) $m['is_read']): ?><span class="dot-new" title="Sin leer"></span> <?php endif; ?><?= e($m['name']) ?></a>
                <small class="row-sub"><?= e($m['phone'] ?: $m['email']) ?></small>
              </td>
              <td data-label="Mensaje"><?= e(excerpt($m['message'], 110)) ?></td>
              <td class="col-p2" data-label="Contacto"><?= e($m['phone']) ?><small class="row-sub"><?= e($m['email']) ?></small></td>
              <td class="nowrap" data-label="Fecha"><?= e(format_date($m['created_at'], true)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= render_partial('admin/partials/pagination', [
        'page' => $page, 'pages' => $pages, 'total' => $total, 'perPage' => $perPage,
        'href' => fn (int $n) => url('/admin/mensajes/') . '?pagina=' . $n,
    ]) ?>
  <?php else: ?>
    <div class="empty"><?= icon('inbox') ?><p>Aún no hay mensajes del formulario de contacto.</p></div>
  <?php endif; ?>
</section>
