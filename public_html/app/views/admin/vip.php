<?php
/**
 * Panel → Tarjeta VIP: todo lo de la tarjeta en una sola pantalla.
 * @var array $card    fila de products (o vacío)
 * @var array $terms   fila de pages con los términos (o vacío)
 * @var ?array $posted lo que la persona escribió si hubo un error
 * @var array $errors  campo => mensaje
 */
$steps = ['es' => Content::vipSteps('es'), 'en' => Content::vipSteps('en')];
$v = fn (string $k, mixed $saved) => (string) (is_string($posted[$k] ?? null) ? $posted[$k] : ($posted !== null ? '' : $saved));
$num = fn (string $k, mixed $saved) => $posted !== null ? $v($k, '') : ((float) $saved > 0 ? number_format((float) $saved, 0, ',', '.') : '');
$live = (int) ($card['is_active'] ?? 0) === 1;
$checked = $posted !== null ? !empty($posted['publicada']) : $live;
$err = fn (string $k) => isset($errors[$k]) ? '<small class="field-error">' . icon('alert') . e($errors[$k]) . '</small>' : '';
$inv = fn (string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$editor = function (string $name, string $label, string $value, string $help = '') use ($err, $inv): string {
    $b = '';
    foreach ([['bold', '', '<b>B</b>', 'Negrita'], ['italic', '', '<i>I</i>', 'Cursiva'], ['formatBlock', 'h3', 'T1', 'Título'], ['formatBlock', 'p', '¶', 'Párrafo'],
        ['insertUnorderedList', '', '• Lista', 'Lista'], ['createLink', '', 'Enlace', 'Enlace'], ['removeFormat', '', 'Limpiar', 'Limpiar formato']] as [$cmd, $val, $text, $title]) {
        $b .= '<button type="button" data-cmd="' . $cmd . '"' . ($val ? ' data-value="' . $val . '"' : '') . ' title="' . $title . '">' . $text . '</button>';
    }
    $clean = HtmlSanitizer::clean($value);
    return '<div class="field w-full' . $inv($name) . '"><label for="f-' . $name . '">' . e($label) . '</label><div class="editor" data-editor><div class="editor-toolbar">' . $b . '</div>'
        . '<div class="editor-area" contenteditable="true">' . $clean . '</div><textarea id="f-' . $name . '" name="' . $name . '" class="editor-source" hidden>' . e($clean) . '</textarea></div>'
        . ($help !== '' ? '<small class="help">' . $help . '</small>' : '') . $err($name) . '</div>';
};
$input = fn (string $name, string $label, string $value, string $class = 'w-half', string $extra = '') => '<div class="field ' . $class . $inv($name) . '"><label for="f-' . $name . '">' . e($label) . '</label><input type="text" id="f-' . $name . '" name="' . $name . '" value="' . e($value) . '"' . $extra . '>' . $err($name) . '</div>';
$money = fn (string $name, string $label, string $value, string $help) => '<div class="field w-half' . $inv($name) . '"><label for="f-' . $name . '">' . e($label) . '</label><div class="input-prefix"><span>$</span><input type="text" inputmode="decimal" id="f-' . $name . '" name="' . $name . '" value="' . e($value) . '" data-money autocomplete="off" required></div><small class="help">' . e($help) . '</small>' . $err($name) . '</div>';
$area = fn (string $name, string $label, string $value) => '<div class="field w-full"><label for="f-' . $name . '">' . e($label) . '</label><textarea id="f-' . $name . '" name="' . $name . '" rows="2" maxlength="1000">' . e($value) . '</textarea></div>';
$hints = ['es' => [['Escríbenos', 'Cuéntanos por WhatsApp que te interesa la tarjeta.'], ['Resuelve tus dudas', 'Te explicamos qué incluye, sus condiciones y su vigencia.'], ['Recíbela', 'Coordinamos el pago y la entrega en el consultorio de Rionegro.']],
    'en' => array_fill(0, 3, ['Texto del sitio', 'Texto del sitio'])];
$stepRow = fn (string $lang, int $i) => $input("step_{$lang}_{$i}_title", 'Paso ' . ($i + 1), $v("step_{$lang}_{$i}_title", $steps[$lang][$i][0]), 'w-third', ' maxlength="80" placeholder="' . e($hints[$lang][$i][0]) . '"')
    . $input("step_{$lang}_{$i}_text", 'Explicación', $v("step_{$lang}_{$i}_text", $steps[$lang][$i][1]), 'w-two-thirds', ' maxlength="300" placeholder="' . e($hints[$lang][$i][1]) . '"');
$mode = $v('sale_mode', $card['sale_mode'] ?? 'whatsapp') ?: 'whatsapp';
?>
<form class="crud-form" action="<?= e(url('/admin/tarjeta-vip/')) ?>" method="post" enctype="multipart/form-data" data-crud-form novalidate>
  <?= csrf_field() ?>
  <div class="form-top">
    <span class="badge badge-<?= $live ? 'success' : 'muted' ?>"><?= $live ? 'Publicada' : 'Oculta' ?></span>
    <div class="form-actions">
      <a class="btn btn-light btn-sm" href="<?= e(url('/tarjeta-vip/' . ($live ? '' : '?previa=1'))) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> <?= $live ? 'Ver la tarjeta' : 'Vista previa' ?></a>
      <a class="btn btn-light btn-sm" href="<?= e(url('/' . Content::VIP_TERMS . '/' . ($live ? '' : '?previa=1'))) ?>" target="_blank" rel="noopener"><?= icon('file') ?> Ver los términos</a>
    </div>
  </div>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Publicación</h2><p class="section-help">Al publicarla aparece en el menú, el inicio y la tienda, junto con sus términos. Al ocultarla desaparece todo a la vez.</p></header>
    <div class="fields">
      <div class="field w-half"><label class="switch"><input type="checkbox" name="publicada" value="1"<?= $checked ? ' checked' : '' ?>><span></span>Publicar la tarjeta y sus términos</label>
        <?php if (!$live): ?><small class="help">El documento de los términos pide que un abogado lo revise antes de publicarlo o de recibir pagos.</small><?php endif; ?></div>
      <div class="field w-half"><label for="f-sale_mode">Cómo se vende</label>
        <select id="f-sale_mode" name="sale_mode">
          <?php foreach (['whatsapp' => 'Muestra el precio y se coordina por WhatsApp', 'consultar' => 'Sin precio visible: se consulta por WhatsApp', 'linea' => 'Se compra en la tienda (pide aceptar los términos)'] as $k => $t): ?><option value="<?= $k ?>"<?= $mode === $k ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        </select></div>
    </div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Precio y saldo</h2><p class="section-help">En cualquier texto de esta página escribe <strong>{precio}</strong> y <strong>{saldo}</strong>: el sitio pone los valores de aquí, y así quedan iguales en la tarjeta y en los términos.</p></header>
    <div class="fields">
      <?= $money('price', 'Precio: lo que paga el cliente', $num('price', $card['price'] ?? 0), 'Ej: 2.990.000') ?>
      <?= $money('balance', 'Saldo VIP que recibe', $num('balance', setting('vip_balance', 0)), 'Ej: 5.980.000') ?>
    </div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Textos de la tarjeta</h2></header>
    <div class="fields">
      <?= $input('name', 'Nombre', $v('name', $card['name'] ?? 'Tarjeta VIP'), 'w-full', ' maxlength="150" required') ?>
      <?= $area('short_description', 'Frase principal', $v('short_description', $card['short_description'] ?? '')) ?>
      <?= $editor('description_html', 'Qué incluye', $v('description_html', $card['description_html'] ?? ''), 'Cada título (botón T1) forma un recuadro en la página: beneficios, tratamientos, descuentos, fechas…') ?>
    </div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Cómo obtenerla</h2><p class="section-help">Los tres pasos del final. Si dejas uno vacío, se usa el texto gris.</p></header>
    <div class="fields"><?php for ($i = 0; $i < 3; $i++): ?><?= $stepRow('es', $i) ?><?php endfor; ?></div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Términos y condiciones</h2><p class="section-help">Se enlazan desde la tarjeta, el pie de página, la compra y el correo del pedido. Si cambias el texto, queda la fecha de la nueva versión; las tarjetas ya vendidas conservan las condiciones que aceptó cada persona.</p></header>
    <div class="fields">
      <?= $input('terms_title', 'Título', $v('terms_title', $terms['title'] ?? 'Términos y condiciones de la Tarjeta VIP'), 'w-full', ' maxlength="190"') ?>
      <?= $editor('terms_html', 'Texto completo', $v('terms_html', $terms['content_html'] ?? '')) ?>
    </div>
  </section>

  <section class="panel form-section">
    <header class="section-head"><h2 class="section-title">Foto</h2><p class="section-help">Se usa al compartir el enlace por WhatsApp o redes. La tarjeta morada de la página se dibuja sola.</p></header>
    <div class="fields"><div class="field w-full<?= $inv('image') ?>"><label for="f-image">Imagen</label><div class="image-field">
      <div class="image-preview" data-image-preview><?= !empty($card['image']) ? '<img src="' . e(media($card['image'])) . '" alt="">' : '<span>' . icon('image') . '<small>Sin imagen</small></span>' ?></div>
      <div class="image-actions"><input type="file" id="f-image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input>
        <?php if (!empty($card['image'])): ?><label class="check-inline"><input type="checkbox" name="image__remove" value="1"> Quitar esta imagen</label><?php endif; ?></div>
    </div><?= $err('image') ?></div></div>
  </section>

  <details class="panel form-section"<?= array_filter(array_keys($errors), fn ($k) => str_ends_with($k, '_en')) ? ' open' : '' ?>>
    <summary class="section-head"><h2 class="section-title">Versión en inglés</h2><p class="section-help">Lo que quede vacío se muestra en español.</p></summary>
    <div class="fields">
      <?= $input('name_en', 'Nombre', $v('name_en', $card['name_en'] ?? ''), 'w-full', ' maxlength="150"') ?>
      <?= $area('short_description_en', 'Frase principal', $v('short_description_en', $card['short_description_en'] ?? '')) ?>
      <?= $editor('description_html_en', 'Qué incluye', $v('description_html_en', $card['description_html_en'] ?? '')) ?>
      <?php for ($i = 0; $i < 3; $i++): ?><?= $stepRow('en', $i) ?><?php endfor; ?>
      <?= $input('terms_title_en', 'Título de los términos', $v('terms_title_en', $terms['title_en'] ?? ''), 'w-full', ' maxlength="190"') ?>
      <?= $editor('terms_html_en', 'Términos en inglés', $v('terms_html_en', $terms['content_html_en'] ?? '')) ?>
    </div>
  </details>

  <div class="savebar">
    <span class="savebar-status" data-dirty-label>Tarjeta VIP</span>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar</button>
  </div>
</form>
