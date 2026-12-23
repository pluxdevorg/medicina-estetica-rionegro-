<?php
/**
 * Editor de opciones y paquetes de un servicio (campo 'variants'). La fila 1 es el propio servicio.
 * @var string $name
 * @var string $label
 * @var array $rows  número de opción => ['name', 'name_en', 1 => '…', 4 => '…', …]
 */
$cell = function (string $no, int|string $key, array $v, string $aria, string $extra = '') use ($name): string {
    return '<input type="text" name="' . e($name . '[' . $no . '][' . $key . ']') . '" value="' . e($v[$key] ?? '') . '" aria-label="' . e($aria) . '" autocomplete="off"' . $extra . '>';
};
$line = function (string $no, array $v) use ($cell): string {
    $html = '<tr data-variant-row><td data-label="Opción">' . $cell($no, 'name', $v, 'Nombre de la opción', ' maxlength="120" placeholder="Ej: Pierna completa"')
        . $cell($no, 'name_en', $v, 'Nombre de la opción en inglés', ' maxlength="120" placeholder="En inglés (opcional)" class="is-en"') . '</td>';
    $html .= '<td data-label="1 sesión">' . ($no === '1'
        ? '<span class="muted small">El precio de arriba</span>'
        : $cell($no, 1, $v, 'Valor de 1 sesión', ' inputmode="decimal" data-money data-unit')) . '</td>';
    foreach (Variants::PACKS as $n => $off) {
        $html .= '<td data-label="' . $n . ' sesiones">' . $cell($no, $n, $v, 'Valor de ' . $n . ' sesiones', ' inputmode="decimal" data-money data-pack="' . $n . '" data-off="' . $off . '"') . '</td>';
    }
    return $html . '<td>' . ($no === '1' ? '' : '<button class="btn btn-light btn-sm" type="button" data-variant-remove aria-label="Quitar esta opción">' . icon('trash') . '</button>') . '</td></tr>';
};
?>
<div class="variants" data-variants>
  <span class="field-label" id="f-variants"><?= e($label) ?></span>
  <small class="help">Una fila por cada valor distinto del servicio (zona, tamaño, cantidad…). Si solo tiene un valor, deja el nombre vacío. Un paquete sin valor no se ofrece.</small>
  <div class="table-wrap">
    <table class="table variants-table">
      <thead><tr><th>A qué corresponde</th><th>1 sesión</th><?php foreach (Variants::PACKS as $n => $off): ?><th><?= $n ?> sesiones</th><?php endforeach; ?><th></th></tr></thead>
      <tbody data-variant-body>
        <?php foreach ($rows as $no => $v): ?><?= $line((string) $no, $v) ?><?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <template data-variant-template><?= $line('__N__', []) ?></template>
  <div class="variants-actions">
    <button class="btn btn-light btn-sm" type="button" data-variant-add><?= icon('plus') ?> Agregar opción</button>
    <button class="btn btn-light btn-sm" type="button" data-variant-fill title="Llena solo las casillas vacías">Calcular paquetes vacíos (<?= e(implode(', ', array_map(fn ($n, $off) => $n . ' ses. −' . $off . ' %', array_keys(Variants::PACKS), Variants::PACKS))) ?>)</button>
  </div>
</div>
