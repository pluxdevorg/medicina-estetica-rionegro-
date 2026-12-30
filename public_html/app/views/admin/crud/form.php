<?php
/**
 * Formulario genérico de creación / edición, organizado en tarjetas por sección
 * y con la barra de guardado siempre visible.
 * @var AdminCrud $crud
 * @var ?array $row
 * @var array $gallery
 * @var array $fieldErrors  campo => mensaje
 */
$cfg = $crud->config();
$base = $crud->base();
$action = $row ? $base . $row['id'] . '/editar/' : $base . 'nuevo/';
$sectionsCfg = $cfg['sections'] ?? [];
$defaultCollapsed = ['SEO', 'Versión en inglés'];

// Agrupa los campos: primero en el orden de 'sections', luego el resto en orden de aparición
$groups = array_fill_keys(array_keys($sectionsCfg), []);
foreach ($crud->formFields() as $name => $field) {
    $groups[$field['group'] ?? 'Información'][$name] = $field;
}
$groups = array_filter($groups);
$sectionId = fn (string $g) => 'sec-' . slugify($g);
$generalError = $fieldErrors['_'] ?? null;
$errorFields = array_diff_key($fieldErrors, ['_' => true]);
$allFields = $crud->formFields();

$renderField = function (string $name, array $f) use ($row, $gallery, $fieldErrors): string {
    $value = AdminCrud::value($name, $f, $row);
    $id = 'f-' . $name;
    $error = $fieldErrors[$name] ?? null;
    $req = !empty($f['required']) ? ' required' : '';
    $aria = $error ? ' aria-invalid="true" aria-describedby="' . e($id) . '-err"' : '';
    $label = '<label for="' . e($id) . '">' . e($f['label']) . (!empty($f['required']) ? ' <span class="req" title="Obligatorio">*</span>' : '') . '</label>';
    $help = !empty($f['help']) ? '<small class="help">' . e($f['help']) . '</small>' : '';
    $width = 'w-' . ($f['width'] ?? 'full');
    ob_start();
    switch ($f['type']) {
        case 'textarea':
            echo $label . '<textarea id="' . e($id) . '" name="' . e($name) . '" rows="4"' . (isset($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '') . $req . $aria . '>' . e($value) . '</textarea>';
            break;
        case 'html':
            echo $label . '<div class="editor" data-editor>'
                . '<div class="editor-toolbar">'
                . '<button type="button" data-cmd="bold" title="Negrita"><b>B</b></button>'
                . '<button type="button" data-cmd="italic" title="Cursiva"><i>I</i></button>'
                . '<button type="button" data-cmd="formatBlock" data-value="h3" title="Título">T1</button>'
                . '<button type="button" data-cmd="formatBlock" data-value="h4" title="Subtítulo">T2</button>'
                . '<button type="button" data-cmd="formatBlock" data-value="p" title="Párrafo">¶</button>'
                . '<button type="button" data-cmd="insertUnorderedList" title="Lista">• Lista</button>'
                . '<button type="button" data-cmd="insertOrderedList" title="Lista numerada">1. Lista</button>'
                . '<button type="button" data-cmd="createLink" title="Enlace">Enlace</button>'
                . '<button type="button" data-cmd="unlink" title="Quitar enlace">Sin enlace</button>'
                . '<button type="button" data-cmd="removeFormat" title="Limpiar formato">Limpiar</button>'
                . '<button type="button" data-cmd="source" title="Ver HTML">&lt;/&gt;</button>'
                . '</div>'
                . '<div class="editor-area" contenteditable="true">' . $value . '</div>'
                . '<textarea id="' . e($id) . '" name="' . e($name) . '" class="editor-source" hidden>' . e($value) . '</textarea>'
                . '</div>';
            break;
        case 'select':
            echo $label . '<select id="' . e($id) . '" name="' . e($name) . '"' . $req . $aria . '>';
            if (!empty($f['nullable']) || $value === '') {
                echo '<option value="">— Seleccionar —</option>';
            }
            foreach (AdminCrud::options($f) as $k => $opt) {
                echo '<option value="' . e($k) . '"' . ((string) $value === (string) $k ? ' selected' : '') . '>' . e($opt) . '</option>';
            }
            echo '</select>';
            break;
        case 'checkboxes':
            $picked = is_array($value) ? array_map('strval', $value) : array_filter(array_map('trim', explode(',', (string) $value)), 'strlen');
            echo '<span class="field-label">' . e($f['label']) . '</span><div class="checkbox-grid">';
            foreach (AdminCrud::options($f) as $k => $opt) {
                echo '<label class="check-inline"><input type="checkbox" name="' . e($name) . '[]" value="' . e($k) . '"' . (in_array((string) $k, $picked, true) ? ' checked' : '') . '> ' . e($opt) . '</label>';
            }
            echo '</div>';
            break;
        case 'checkbox':
            echo '<label class="switch"><input type="checkbox" id="' . e($id) . '" name="' . e($name) . '" value="1"' . ((int) $value ? ' checked' : '') . '><span></span>' . e($f['label']) . '</label>';
            break;
        case 'number':
            echo $label . '<input type="number" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" step="1" inputmode="numeric"' . (isset($f['min']) ? ' min="' . (int) $f['min'] . '"' : '') . $req . $aria . '>';
            break;
        case 'money':
            $display = $value === '' || $value === null ? '' : (is_numeric($value) ? (floor((float) $value) == (float) $value ? number_format((float) $value, 0, ',', '.') : number_format((float) $value, 2, ',', '.')) : $value);
            $input = '<input type="text" inputmode="decimal" id="' . e($id) . '" name="' . e($name) . '" value="' . e($display) . '"' . $req . $aria . ' data-money autocomplete="off">';
            // 'prefix' => '' quita el "$" (p. ej. un valor que puede ser porcentaje o pesos)
            echo $label . (($f['prefix'] ?? '$') === '' ? $input : '<div class="input-prefix"><span>' . e($f['prefix'] ?? '$') . '</span>' . $input . '</div>');
            if ($name === 'compare_price') {
                echo '<small class="hint" data-discount-hint data-price="f-price" data-compare="f-compare_price" data-label="El cliente verá"></small>';
            }
            if (!empty($f['hint'])) {
                echo '<small class="hint" data-discount-hint data-price="' . e($f['hint']['price']) . '" data-compare="' . e($f['hint']['compare']) . '" data-label="' . e($f['hint']['label']) . '"></small>';
            }
            break;
        case 'datetime':
            $v = $value ? date('Y-m-d\TH:i', strtotime((string) $value) ?: time()) : '';
            echo $label . '<input type="datetime-local" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '"' . $aria . '>';
            break;
        case 'password':
            echo $label . '<input type="password" id="' . e($id) . '" name="' . e($name) . '" autocomplete="new-password" minlength="8"' . ($row ? '' : ' required') . $aria . '>';
            break;
        case 'slug':
            echo $label . '<input type="text" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" data-slug-source="f-' . e($f['source']) . '" pattern="[a-z0-9\-]*" title="Solo minúsculas, números y guiones"' . $aria . '>';
            break;
        case 'image':
            echo $label . '<div class="image-field' . (!empty($f['tall']) ? ' is-tall' : '') . '">';
            echo '<div class="image-preview" data-image-preview>' . ($value ? '<img src="' . e(media($value)) . '" alt="">' : '<span>' . icon('image') . '<small>Sin imagen</small></span>') . '</div>';
            echo '<div class="image-actions"><span class="btn btn-light btn-sm image-pick">' . icon('image') . ($value ? 'Cambiar foto' : 'Elegir foto') . '<input type="file" id="' . e($id) . '" name="' . e($name) . '" accept="image/jpeg,image/png,image/webp,image/gif" data-image-input></span>';
            echo '<small class="image-status" data-image-status role="status"></small>';
            if ($value) {
                echo '<label class="check-inline"><input type="checkbox" name="' . e($name) . '__remove" value="1"> Quitar esta imagen</label>';
            }
            echo '<small class="help">JPG, PNG o WEBP. Las fotos pesadas se reducen solas. Ideal: ' . (!empty($f['tall']) ? 'vertical, de al menos 800 px de ancho. Se recorta como en la muestra.' : 'cuadrada, de al menos 800 px.') . '</small></div></div>';
            break;
        case 'info':
            // Dato de solo lectura (no se guarda)
            $html = ($f['render'])($row);
            if ($html === '') {
                ob_end_clean();
                return '';
            }
            echo '<span class="field-label">' . e($f['label']) . '</span>' . $html;
            break;
        case 'idlist':
            // Un grupo de casillas por cada opción del campo "switch"; solo se muestra el que corresponde
            $current = isset($_SESSION['_old']) ? (string) ($_SESSION['_old'][$f['switch']] ?? '') : (string) ($row[$f['switch']] ?? '');
            $picked = array_filter(array_map('trim', explode(',', (string) ($row[$f['column'] ?? $name] ?? ''))), 'strlen');
            foreach ($f['groups'] as $gKey => $g) {
                $sel = isset($_SESSION['_old']) ? array_map('strval', (array) ($_SESSION['_old'][$name . '__' . $gKey] ?? [])) : ($current === $gKey ? $picked : []);
                $opts = AdminCrud::options($g);
                echo '<fieldset class="idlist" data-show-when="f-' . e($f['switch']) . '" data-show-value="' . e($gKey) . '"' . ($current !== $gKey ? ' data-initially-hidden' : '') . '>';
                echo '<legend>' . e($g['label']) . ' <small class="muted" data-idlist-count></small></legend>';
                if (count($opts) > 8) {
                    echo '<input type="search" class="idlist-search" placeholder="Buscar…" aria-label="Buscar en ' . e($g['label']) . '" data-idlist-search>';
                }
                echo '<div class="checkbox-grid idlist-options">';
                foreach ($opts as $k => $label) {
                    echo '<label class="check-inline"><input type="checkbox" name="' . e($name . '__' . $gKey) . '[]" value="' . e($k) . '"' . (in_array((string) $k, $sel, true) ? ' checked' : '') . '> ' . e($label) . '</label>';
                }
                echo '</div></fieldset>';
            }
            break;
        case 'variants':
            // Tabla de opciones (filas) y paquetes (columnas) de un servicio: ver lib/Variants.php
            echo render_partial('admin/crud/variants', ['name' => $name, 'label' => $f['label'], 'rows' => Variants::editorRows($row)]);
            break;
        case 'gallery':
            echo '<label class="field-label" for="' . e($id) . '">' . e($f['label']) . '</label><div class="gallery-field">';
            foreach ($gallery[$name] ?? [] as $img) {
                echo '<label class="gallery-item"><img src="' . e(media($img['path'])) . '" alt=""><span><input type="checkbox" name="' . e($name) . '__remove[]" value="' . (int) $img['id'] . '"> Quitar</span></label>';
            }
            echo '</div><input type="file" id="' . e($id) . '" name="' . e($name) . '[]" accept="image/jpeg,image/png,image/webp" multiple>';
            echo '<small class="help">Puedes seleccionar varias imágenes a la vez. Marca “Quitar” y guarda para borrar una.</small>';
            break;
        default:
            $type = $f['type'] === 'email' ? 'email' : 'text';
            echo $label . '<input type="' . $type . '" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" maxlength="' . (int) ($f['max'] ?? 190) . '"' . $req . $aria . '>';
    }
    echo $help;
    if ($error) {
        echo '<small class="field-error" id="' . e($id) . '-err">' . icon('alert') . e($error) . '</small>';
    }
    $showIf = !empty($f['show_if']) ? ' data-show-if="f-' . e($f['show_if']) . '"' : '';
    if (!empty($f['hide_if'])) {
        $showIf .= ' data-hide-when="' . e($f['hide_if'][0]) . '" data-hide-value="' . e($f['hide_if'][1]) . '"';
    }
    if (!empty($f['show_when'])) {
        $showIf .= ' data-show-when="' . e($f['show_when'][0]) . '" data-show-value="' . e($f['show_when'][1]) . '"';
    }
    return '<div class="field ' . $width . ($error ? ' is-invalid' : '') . '"' . $showIf . '>' . ob_get_clean() . '</div>';
};
?>
<form class="crud-form" action="<?= e(url($action)) ?>" method="post" enctype="multipart/form-data" data-crud-form novalidate>
  <?= csrf_field() ?>
  <input type="hidden" name="_form" value="<?= e($crud->key()) ?>">
  <div class="form-top">
    <a class="back-link" href="<?= e(url($base)) ?>"><?= icon('arrow-left') ?> <?= e($cfg['title']) ?></a>
    <div class="form-actions">
      <?php if ($row && isset($cfg['view_url']) && (int) ($row['is_active'] ?? 1) && (int) ($row['has_page'] ?? 1)): ?>
        <a class="btn btn-light btn-sm" href="<?= e(url(($cfg['view_url'])($row))) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> Ver en el sitio</a>
      <?php endif; ?>
      <?php if ($row && $crud->canDuplicate()): ?>
        <button class="btn btn-light btn-sm" type="submit" formaction="<?= e(url($base . $row['id'] . '/duplicar/')) ?>" formnovalidate data-no-dirty title="Crea una copia oculta para editarla"><?= icon('copy') ?> Duplicar</button>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($errorFields || $generalError): ?>
    <div class="error-summary" role="alert" tabindex="-1" data-error-summary>
      <strong><?= icon('alert') ?> No se guardó. Corrige esto y vuelve a guardar:</strong>
      <ul>
        <?php if ($generalError): ?><li><?= e($generalError) ?></li><?php endif; ?>
        <?php foreach ($errorFields as $name => $message): ?>
          <li><?php if (isset($allFields[$name])): ?><a href="#f-<?= e($name) ?>"><?= e($message) ?></a><?php else: ?><?= e($message) ?><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if (count($groups) > 2): ?>
    <nav class="section-nav" aria-label="Secciones del formulario">
      <?php foreach ($groups as $groupName => $fields): $hasErr = (bool) array_intersect_key($fields, $errorFields); ?>
        <a href="#<?= e($sectionId($groupName)) ?>" class="<?= $hasErr ? 'has-error' : '' ?>"><?= e($groupName) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php endif; ?>

  <?php foreach ($groups as $groupName => $fields):
      $sc = $sectionsCfg[$groupName] ?? [];
      $hasErr = (bool) array_intersect_key($fields, $errorFields);
      $collapsed = ($sc['collapsed'] ?? in_array($groupName, $defaultCollapsed, true)) && !$hasErr;
      $body = '<div class="fields">' . implode('', array_map($renderField, array_keys($fields), $fields)) . '</div>';
  ?>
    <?php if ($collapsed): ?>
      <details class="panel form-section is-collapsible" id="<?= e($sectionId($groupName)) ?>">
        <summary><span class="section-title"><?= e($groupName) ?></span><?php if (!empty($sc['help'])): ?><small class="section-help"><?= e($sc['help']) ?></small><?php endif; ?><span class="summary-hint">Mostrar</span></summary>
        <?= $body ?>
      </details>
    <?php else: ?>
      <section class="panel form-section<?= $hasErr ? ' has-error' : '' ?>" id="<?= e($sectionId($groupName)) ?>">
        <header class="section-head"><h2 class="section-title"><?= e($groupName) ?></h2><?php if (!empty($sc['help'])): ?><p class="section-help"><?= e($sc['help']) ?></p><?php endif; ?></header>
        <?= $body ?>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>

  <?php if ($row && isset($cfg['form_aside'])): ?><?= ($cfg['form_aside'])($row) ?><?php endif; ?>

  <div class="savebar">
    <span class="savebar-status" data-dirty-label><?= $row ? 'Editando: ' . e($row['name'] ?? $row['title'] ?? $row['code'] ?? '') : e($crud->g('Nuevo') . ' ' . $cfg['singular']) ?></span>
    <a class="btn btn-light" href="<?= e(url($base)) ?>">Cancelar</a>
    <button class="btn btn-light" type="submit" name="_continuar" value="1">Guardar y seguir</button>
    <button class="btn" type="submit"><?= icon('check') ?> Guardar</button>
  </div>
</form>
