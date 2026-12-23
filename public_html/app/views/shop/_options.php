<?php
/**
 * Opciones y paquetes de un servicio en su ficha.
 * Venta en línea: botones de opción dentro del formulario de compra (funcionan sin JS; shop.js muestra
 * solo la opción elegida y actualiza el precio). Por WhatsApp: la misma lista, solo informativa.
 * @var array $options  Variants::options()
 * @var int $selected   id de la combinación elegida
 * @var bool $buy       true = se puede elegir y comprar
 */
$several = count($options) > 1;
?>
<div class="pv<?= $several ? ' has-options' : '' ?>"<?= $buy ? ' data-pv' : '' ?>>
  <?php if ($several && $buy): ?>
    <div class="field pv-pick" data-pv-pick hidden>
      <label for="pv-opcion"><?= e(__('Elige la opción')) ?></label>
      <select id="pv-opcion" data-pv-option>
        <?php foreach ($options as $o): ?>
          <option value="<?= (int) $o['no'] ?>"<?= in_array($selected, array_map('intval', array_column($o['rows'], 'id')), true) ? ' selected' : '' ?>><?= e($o['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>
  <?php foreach ($options as $o): ?>
    <<?= $buy ? 'fieldset' : 'div' ?> class="pv-set" data-pv-set="<?= (int) $o['no'] ?>">
      <?php $title = $several ? $o['name'] : ($buy ? __('Elige cuántas sesiones') : __('Valores')); ?>
      <?php if ($buy): ?><legend class="pv-title"><?= e($title) ?></legend><?php else: ?><p class="pv-title"><?= e($title) ?></p><?php endif; ?>
      <div class="pv-rows">
        <?php foreach ($o['rows'] as $r): ?>
          <?php
          $n = max(1, (int) $r['sessions']);
          $off = Content::discountPercent($r);
          $save = $off ? __('Ahorras {monto} ({n}%)', ['monto' => money((float) $r['compare_price'] - (float) $r['price']), 'n' => $off]) : '';
          ?>
          <<?= $buy ? 'label' : 'div' ?> class="pv-row">
            <?php if ($buy): ?>
              <input type="radio" name="producto" value="<?= (int) $r['id'] ?>"<?= (int) $r['id'] === $selected ? ' checked' : '' ?> required
                     data-price="<?= e(money($r['price'])) ?>" data-before="<?= e($off ? money($r['compare_price']) : '') ?>" data-save="<?= e($save) ?>">
            <?php endif; ?>
            <span class="pv-main">
              <span class="pv-sessions"><?= e(Variants::sessionsLabel($n)) ?></span>
              <?php if ($n > 1): ?><small class="pv-unit"><?= e(__('{monto} por sesión', ['monto' => money((float) $r['price'] / $n)])) ?></small><?php endif; ?>
            </span>
            <span class="pv-price"><strong><?= money($r['price']) ?></strong><?php if ($off): ?><small class="pv-off">-<?= $off ?>%</small><?php endif; ?></span>
          </<?= $buy ? 'label' : 'div' ?>>
        <?php endforeach; ?>
      </div>
    </<?= $buy ? 'fieldset' : 'div' ?>>
  <?php endforeach; ?>
</div>
