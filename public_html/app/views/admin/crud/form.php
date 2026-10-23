<?php
/**
 * Formulario genérico de creación / edición.
 * @var AdminCrud $crud
 * @var ?array $row
 * @var array $gallery
 */
$cfg = $crud->config();
$base = '/admin/' . $crud->key() . '/';
$action = $row ? $base . $row['id'] . '/editar/' : $base . 'nuevo/';
$groups = [];
foreach ($crud->formFields() as $name => $field) {
    $groups[$field['group'] ?? 'Información'][$name] = $field;
}

$renderField = function (string $name, array $f) use ($row, $gallery): string {
    $value = AdminCrud::value($name, $f, $row);
    $id = 'f-' . $name;
    $req = !empty($f['required']) ? ' required' : '';
    $label = '<label for="' . e($id) . '">' . e($f['label']) . (!empty($f['required']) ? ' <span class="req">*</span>' : '') . '</label>';
    $help = !empty($f['help']) ? '<small class="help">' . e($f['help']) . '</small>' : '';
    $width = 'w-' . ($f['width'] ?? 'full');
    ob_start();
    switch ($f['type']) {
        case 'textarea':
            echo $label . '<textarea id="' . e($id) . '" name="' . e($name) . '" rows="4"' . (isset($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '') . $req . '>' . e($value) . '</textarea>';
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
            echo $label . '<select id="' . e($id) . '" name="' . e($name) . '"' . $req . '>';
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
            echo '<label>' . e($f['label']) . '</label><div class="checkbox-grid">';
            foreach (AdminCrud::options($f) as $k => $opt) {
                echo '<label class="check-inline"><input type="checkbox" name="' . e($name) . '[]" value="' . e($k) . '"' . (in_array((string) $k, $picked, true) ? ' checked' : '') . '> ' . e($opt) . '</label>';
            }
            echo '</div>';
            break;
        case 'checkbox':
            echo '<label class="switch"><input type="checkbox" id="' . e($id) . '" name="' . e($name) . '" value="1"' . ((int) $value ? ' checked' : '') . '><span></span>' . e($f['label']) . '</label>';
            $label = '';
            break;
        case 'number':
            echo $label . '<input type="number" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" step="1"' . $req . '>';
            break;
        case 'money':
            $display = $value === '' || $value === null ? '' : (floor((float) $value) == (float) $value ? number_format((float) $value, 0, ',', '.') : number_format((float) $value, 2, ',', '.'));
            if (isset($_SESSION['_old'][$name])) {
                $display = $value;
            }
            echo $label . '<div class="input-prefix"><span>$</span><input type="text" inputmode="decimal" id="' . e($id) . '" name="' . e($name) . '" value="' . e($display) . '"' . $req . ' data-money></div>';
            break;
        case 'datetime':
            $v = $value ? date('Y-m-d\TH:i', strtotime((string) $value)) : '';
            echo $label . '<input type="datetime-local" id="' . e($id) . '" name="' . e($name) . '" value="' . e($v) . '">';
            break;
        case 'password':
            echo $label . '<input type="password" id="' . e($id) . '" name="' . e($name) . '" autocomplete="new-password" minlength="8"' . ($row ? '' : ' required') . '>';
            break;
        case 'slug':
            echo $label . '<input type="text" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" data-slug-source="f-' . e($f['source']) . '" pattern="[a-z0-9\-]*">';
            break;
        case 'image':
            echo $label . '<div class="image-field">';
            echo '<div class="image-preview" data-image-preview>' . ($value ? '<img src="' . e(media($value)) . '" alt="">' : '<span>' . icon('image') . '</span>') . '</div>';
            echo '<div><input type="file" id="' . e($id) . '" name="' . e($name) . '" accept="image/jpeg,image/png,image/webp,image/gif" data-image-input>';
            if ($value) {
                echo '<label class="check-inline"><input type="checkbox" name="' . e($name) . '__remove" value="1"> Quitar imagen</label>';
            }
            echo '<small class="help">JPG, PNG o WEBP. Máximo 8 MB. Las imágenes grandes se reducen automáticamente.</small></div></div>';
            break;
        case 'gallery':
            echo '<label>' . e($f['label']) . '</label><div class="gallery-field">';
            foreach ($gallery[$name] ?? [] as $img) {
                echo '<label class="gallery-item"><img src="' . e(media($img['path'])) . '" alt=""><span><input type="checkbox" name="' . e($name) . '__remove[]" value="' . (int) $img['id'] . '"> Quitar</span></label>';
            }
            echo '</div><input type="file" name="' . e($name) . '[]" accept="image/jpeg,image/png,image/webp" multiple>';
            echo '<small class="help">Puedes seleccionar varias imágenes a la vez.</small>';
            break;
        default:
            $type = $f['type'] === 'email' ? 'email' : 'text';
            echo $label . '<input type="' . $type . '" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" maxlength="' . (int) ($f['max'] ?? 190) . '"' . $req . '>';
    }
    echo $help;
    return '<div class="field ' . $width . '">' . ob_get_clean() . '</div>';
};
?>
<form class="crud-form" action="<?= e(url($action)) ?>" method="post" enctype="multipart/form-data" data-crud-form>
  <?= csrf_field() ?>
  <div class="form-top">
    <a class="muted" href="<?= e(url($base)) ?>">← <?= e($cfg['title']) ?></a>
    <div class="form-actions">
      <?php if ($row && isset($cfg['view_url'])): ?>
        <a class="btn btn-light" href="<?= e(url(($cfg['view_url'])($row))) ?>" target="_blank" rel="noopener"><?= icon('eye') ?> Ver en el sitio</a>
      <?php endif; ?>
      <button class="btn btn-light" type="submit" name="_continuar" value="1">Guardar y seguir editando</button>
      <button class="btn" type="submit">Guardar</button>
    </div>
  </div>

  <?php foreach ($groups as $groupName => $fields): ?>
    <section class="panel">
      <h2 class="panel-title"><?= e($groupName) ?></h2>
      <div class="fields">
        <?php foreach ($fields as $name => $f): ?><?= $renderField($name, $f) ?><?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <div class="form-bottom">
    <a class="btn btn-light" href="<?= e(url($base)) ?>">Cancelar</a>
    <button class="btn" type="submit">Guardar</button>
  </div>
</form>
