<?php /** @var array $messages @var int $page @var int $pages */ ?>
<section class="panel">
  <?php if ($messages): ?>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th></th><th>Nombre</th><th>Contacto</th><th>Mensaje</th><th>Fecha</th></tr></thead>
        <tbody>
          <?php foreach ($messages as $m): ?>
            <tr class="<?= (int) $m['is_read'] ? '' : 'unread' ?>">
              <td><?= (int) $m['is_read'] ? '' : '<span class="dot-new" title="Sin leer"></span>' ?></td>
              <td><a href="<?= e(url('/admin/mensajes/' . $m['id'] . '/')) ?>"><strong><?= e($m['name']) ?></strong></a></td>
              <td><?= e($m['phone']) ?><br><small class="muted"><?= e($m['email']) ?></small></td>
              <td><?= e(excerpt($m['message'], 90)) ?></td>
              <td class="nowrap"><?= e(format_date($m['created_at'], true)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($pages > 1): ?>
      <nav class="pagination">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?><span class="is-current"><?= $i ?></span><?php else: ?><a href="<?= e(url('/admin/mensajes/?pagina=' . $i)) ?>"><?= $i ?></a><?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php else: ?>
    <div class="empty"><?= icon('inbox') ?><p>Aún no hay mensajes del formulario de contacto.</p></div>
  <?php endif; ?>
</section>
