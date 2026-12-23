<?php
/**
 * Motor genérico de listados y formularios del panel administrativo.
 * Las secciones se configuran en app/admin/resources.php.
 */
final class AdminCrud
{
    public const PER_PAGE = 30;

    /** Tipos de campo que se pueden ordenar en el listado. */
    private const SORTABLE_TYPES = ['text', 'email', 'number', 'money', 'datetime', 'checkbox', 'slug'];

    public function __construct(private string $key, private array $res)
    {
    }

    public static function resources(): array
    {
        static $resources = null;
        return $resources ??= require APP_PATH . '/admin/resources.php';
    }

    public static function make(string $key): self
    {
        $all = self::resources();
        if (!isset($all[$key])) {
            abort(404);
        }
        return new self($key, $all[$key]);
    }

    public function key(): string
    {
        return $this->key;
    }

    public function config(): array
    {
        return $this->res;
    }

    public function base(): string
    {
        return '/admin/' . $this->key . '/';
    }

    public function find(int $id): ?array
    {
        [$where, $params] = $this->scopeWhere();
        return db()->fetch('SELECT * FROM ' . $this->res['table'] . ' WHERE id = :id AND ' . $where, $params + ['id' => $id]);
    }

    /** Condición SQL de las columnas fijas ('scope') de la sección. */
    private function scopeWhere(): array
    {
        $where = ['1 = 1'];
        $params = [];
        foreach ($this->res['scope'] ?? [] as $col => $value) {
            if ($value === null) {
                $where[] = "$col IS NULL";
                continue;
            }
            $where[] = "$col = :s_$col";
            $params["s_$col"] = $value;
        }
        return [implode(' AND ', $where), $params];
    }

    /** Campos visibles en el formulario (sin las columnas fijadas por 'scope' ni las de solo listado). */
    public function formFields(): array
    {
        return array_filter(
            array_diff_key($this->res['fields'], $this->res['scope'] ?? []),
            fn ($f) => empty($f['list_only'])
        );
    }

    public static function options(array $field): array
    {
        $options = $field['options'] ?? [];
        return is_callable($options) ? $options() : $options;
    }

    /** Concordancia de género: g('Nuevo') → 'Nueva' si la sección es femenina ('gender' => 'f'). */
    public function g(string $masculine): string
    {
        return ($this->res['gender'] ?? 'm') === 'f' ? preg_replace('/o$/u', 'a', $masculine) : $masculine;
    }

    public function canDuplicate(): bool
    {
        return !empty($this->res['duplicate']);
    }

    /** ¿La sección tiene el campo sí/no "is_active" (para mostrar/ocultar en lote)? */
    public function hasActiveFlag(): bool
    {
        return ($this->res['fields']['is_active']['type'] ?? '') === 'checkbox';
    }

    /**
     * Columnas del listado normalizadas: imagen, columna principal, datos y, al final, interruptores sí/no.
     * Cada una: ['name', 'field', 'column', 'label', 'sort', 'toggle', 'priority', 'kind' => image|primary|data|toggle]
     */
    public function listColumns(): array
    {
        $image = $primary = null;
        $data = $toggles = [];
        foreach ($this->res['fields'] as $name => $field) {
            if (empty($field['list'])) {
                continue;
            }
            $opts = is_array($field['list']) ? $field['list'] : [];
            $col = [
                'name' => $name,
                'field' => $field,
                'column' => $field['column'] ?? $name,
                'label' => $opts['label'] ?? $field['list_label'] ?? $field['label'],
                'sort' => $opts['sort'] ?? (in_array($field['type'], self::SORTABLE_TYPES, true) && empty($field['list_only'])),
                'toggle' => $opts['toggle'] ?? ($field['type'] === 'checkbox' && empty($field['list_only'])),
                'priority' => (int) ($opts['priority'] ?? 1),
            ];
            if ($field['type'] === 'image' && $image === null) {
                $image = $col + ['kind' => 'image'];
            } elseif (!empty($opts['primary']) && $primary === null) {
                $primary = $col + ['kind' => 'primary'];
            } elseif ($col['toggle']) {
                $toggles[] = $col + ['kind' => 'toggle'];
            } else {
                $data[] = $col + ['kind' => 'data'];
            }
        }
        if ($primary === null && $data) {
            $primary = array_shift($data);
            $primary['kind'] = 'primary';
        }
        return array_values(array_filter(array_merge([$image, $primary], $data, $toggles)));
    }

    /** Columnas por las que se puede ordenar: parámetro de la URL => columna SQL (lista blanca). */
    public function sortColumns(): array
    {
        $out = [];
        foreach ($this->listColumns() as $col) {
            if ($col['sort'] && $col['kind'] !== 'image') {
                $out[$col['name']] = $col['column'];
            }
        }
        return $out;
    }

    // ------------------------------------------------------------- Listado

    public function index(): string
    {
        [$scopeSql, $params] = $this->scopeWhere();
        $where = [$scopeSql];
        $q = trim((string) input('q'));
        if ($q !== '' && !empty($this->res['search'])) {
            $parts = [];
            foreach ($this->res['search'] as $i => $col) {
                $parts[] = "$col LIKE :q$i";
                $params["q$i"] = '%' . $q . '%';
            }
            $where[] = '(' . implode(' OR ', $parts) . ')';
        }
        $activeFilters = [];
        foreach ($this->res['filters'] ?? [] as $col => $filter) {
            $value = (string) input('f_' . $col);
            if ($value !== '' && array_key_exists($value, self::options($filter))) {
                if (isset($filter['sql'][$value])) {
                    // Condición definida en resources.php (lista blanca): el valor solo elige la opción
                    $where[] = '(' . $filter['sql'][$value] . ')';
                } else {
                    $where[] = "$col = :f_$col";
                    $params["f_$col"] = $value;
                }
                $activeFilters[$col] = $value;
            }
        }

        // Orden por columna: solo columnas de la lista blanca, dirección asc/desc
        $sortable = $this->sortColumns();
        $sort = (string) input('orden');
        $dir = input('dir') === 'desc' ? 'desc' : 'asc';
        if (isset($sortable[$sort])) {
            $orderBy = $sortable[$sort] . ' ' . strtoupper($dir) . ', id DESC';
        } else {
            $sort = '';
            $orderBy = $this->res['order'] ?? 'id DESC';
        }

        $sql = ' FROM ' . $this->res['table'] . ' WHERE ' . implode(' AND ', $where);
        $total = (int) db()->fetchColumn('SELECT COUNT(*)' . $sql, $params);
        $perPage = self::PER_PAGE;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($pages, max(1, (int) input('pagina', 1)));
        $rows = db()->fetchAll(
            'SELECT *' . $sql . ' ORDER BY ' . $orderBy . ' LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage),
            $params
        );

        return view('admin/crud/index', [
            'crud' => $this,
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
            'q' => $q,
            'sort' => $sort,
            'dir' => $dir,
            'activeFilters' => $activeFilters,
            'meta' => ['title' => $this->res['title']],
        ], 'admin/layout');
    }

    // ------------------------------------------------------------- Formulario

    public function form(?int $id = null): string
    {
        $row = $id ? $this->find($id) : null;
        if ($id && !$row && isset($this->res['parent'])) {
            // Fila que se edita dentro de otra (un paquete, dentro de su servicio)
            $parentId = (int) db()->fetchColumn('SELECT ' . $this->res['parent'] . ' FROM ' . $this->res['table'] . ' WHERE id = ?', [$id]);
            if ($parentId && $this->find($parentId)) {
                redirect($this->base() . $parentId . '/editar/');
            }
        }
        if ($id && !$row) {
            abort(404);
        }
        $gallery = [];
        foreach ($this->res['fields'] as $name => $field) {
            if ($field['type'] === 'gallery' && $row) {
                $gallery[$name] = db()->fetchAll('SELECT * FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ? ORDER BY sort_order, id', [$id]);
            }
        }
        // Los datos de un intento fallido solo se reutilizan en el formulario de esta misma sección
        if (($_SESSION['_old']['_form'] ?? '') !== $this->key) {
            unset($_SESSION['_old']);
        }
        $fieldErrors = $_SESSION['_field_errors'] ?? [];
        unset($_SESSION['_field_errors']);
        $html = view('admin/crud/form', [
            'crud' => $this,
            'row' => $row,
            'gallery' => $gallery,
            'fieldErrors' => $fieldErrors,
            'meta' => ['title' => ($row ? 'Editar ' : $this->g('Nuevo') . ' ') . $this->res['singular']],
        ], 'admin/layout');
        unset($_SESSION['_old']);
        return $html;
    }

    /** Valor a mostrar en el formulario (dato anterior si hubo error, luego BD, luego valor por defecto). */
    public static function value(string $name, array $field, ?array $row): mixed
    {
        if (isset($_SESSION['_old'])) {
            if ($field['type'] === 'checkbox') {
                // Una casilla desmarcada no viaja en el POST: si hubo error, se respeta lo que la persona dejó
                return !empty($_SESSION['_old'][$name]) ? 1 : 0;
            }
            if (isset($_SESSION['_old'][$name])) {
                return $_SESSION['_old'][$name];
            }
        }
        if ($row !== null) {
            return $row[$field['column'] ?? $name] ?? '';
        }
        return $field['default'] ?? '';
    }

    // ------------------------------------------------------------- Guardar

    public function save(?int $id = null): never
    {
        $old = $id ? $this->find($id) : null;
        if ($id && !$old) {
            abort(404);
        }
        $data = [];
        $errors = []; // campo => mensaje ('_' = error general)
        $newImages = [];

        foreach ($this->formFields() as $name => $field) {
            $label = $field['label'];
            $type = $field['type'];
            $column = $field['column'] ?? $name;
            $raw = $_POST[$name] ?? null;
            $error = null;

            switch ($type) {
                case 'gallery':
                case 'info':
                case 'variants': // se valida en 'validate' y se guarda en 'after_save'
                    continue 2;

                case 'idlist':
                    // Lista de ids (CSV) según la opción elegida en otro campo (p. ej. applies_to = categories | products)
                    $choice = (string) ($_POST[$field['switch']] ?? '');
                    if (!isset($field['groups'][$choice])) {
                        $data[$column] = null;
                        break;
                    }
                    $valid = array_map('strval', array_keys(self::options($field['groups'][$choice])));
                    $posted = $_POST[$name . '__' . $choice] ?? [];
                    $picked = array_values(array_unique(array_intersect(array_map('strval', is_array($posted) ? $posted : []), $valid)));
                    if (count($picked) !== count(array_unique(is_array($posted) ? $posted : []))) {
                        $error = 'Algunos elementos elegidos en “' . $field['groups'][$choice]['label'] . '” ya no existen. Revisa la lista.';
                    } elseif (!$picked) {
                        $error = 'Marca al menos un elemento en “' . $field['groups'][$choice]['label'] . '”.';
                    } elseif (strlen(implode(',', $picked)) > ($field['max'] ?? 255)) {
                        $error = 'Elegiste demasiados elementos. Usa una categoría en su lugar.';
                    } else {
                        sort($picked, SORT_NUMERIC);
                        $data[$column] = implode(',', $picked);
                    }
                    break;

                case 'checkbox':
                    $data[$column] = !empty($raw) ? 1 : 0;
                    break;

                case 'number':
                    $raw = trim((string) (is_array($raw) ? '' : $raw));
                    if ($raw === '') {
                        $data[$column] = !empty($field['nullable']) ? null : (int) ($field['default'] ?? 0);
                    } elseif (!preg_match('/^-?\d+$/', $raw)) {
                        $error = "“{$label}” debe ser un número entero, sin puntos ni letras.";
                    } elseif (abs((float) $raw) > 2000000000) {
                        $error = "“{$label}” es un número demasiado grande.";
                    } elseif (isset($field['min']) && (int) $raw < $field['min']) {
                        $error = "“{$label}” no puede ser menor que {$field['min']}.";
                    } else {
                        $data[$column] = (int) $raw;
                    }
                    break;

                case 'money':
                    $raw = trim((string) (is_array($raw) ? '' : $raw));
                    if ($raw === '') {
                        $data[$column] = !empty($field['nullable']) ? null : (float) ($field['default'] ?? 0);
                    } else {
                        $value = self::parseMoney($raw);
                        if ($value === null || $value < 0) {
                            $error = "“{$label}” debe ser un valor en pesos, por ejemplo 120000 o 120.000.";
                        } elseif ($value > 9999999999) {
                            $error = "“{$label}” supera el valor máximo permitido.";
                        } else {
                            $data[$column] = $value;
                        }
                    }
                    break;

                case 'checkboxes':
                    // Casillas múltiples: se guarda como CSV de valores válidos, ordenados.
                    $valid = array_map('strval', array_keys(self::options($field)));
                    $picked = array_values(array_intersect($valid, array_map('strval', (array) $raw)));
                    sort($picked, SORT_NATURAL);
                    $data[$column] = implode(',', $picked);
                    break;

                case 'select':
                    $raw = is_array($raw) ? '' : (string) $raw;
                    if ($raw === '' && !empty($field['nullable'])) {
                        $data[$column] = null;
                    } elseif (!array_key_exists($raw, self::options($field))) {
                        if (!empty($field['required']) || $raw !== '') {
                            $error = "Selecciona una opción válida en “{$label}”.";
                        }
                    } else {
                        $data[$column] = $raw;
                    }
                    break;

                case 'html':
                    $data[$column] = HtmlSanitizer::clean(is_array($raw) ? '' : (string) $raw);
                    break;

                case 'datetime':
                    $raw = trim(is_array($raw) ? '' : (string) $raw);
                    if ($raw === '') {
                        $data[$column] = null;
                    } elseif (($ts = strtotime($raw)) === false) {
                        $error = "“{$label}” no es una fecha válida.";
                    } else {
                        $data[$column] = date('Y-m-d H:i:s', $ts);
                    }
                    break;

                case 'password':
                    $raw = is_array($raw) ? '' : (string) $raw;
                    if ($raw === '') {
                        if (!$old) {
                            $error = 'Escribe una contraseña para el nuevo usuario.';
                        }
                    } elseif ($problem = password_problem($raw, (int) ($field['min'] ?? 8))) {
                        $error = $problem;
                    } else {
                        $data[$column] = password_hash($raw, PASSWORD_DEFAULT);
                    }
                    break;

                case 'image':
                    if (Upload::hasFile($name)) {
                        try {
                            $data[$column] = Upload::image($_FILES[$name]);
                            $newImages[] = $data[$column];
                        } catch (RuntimeException $e) {
                            $error = "“{$label}”: " . $e->getMessage();
                        }
                    } elseif (!empty($_POST[$name . '__remove'])) {
                        $data[$column] = null;
                    }
                    break;

                case 'slug':
                    $raw = is_array($raw) ? '' : $raw;
                    $raw = slugify((string) ($raw !== null && trim((string) $raw) !== '' ? $raw : ($_POST[$field['source']] ?? '')));
                    $raw = trim(mb_substr($raw, 0, ($field['max'] ?? 190) - 6), '-');
                    $data[$column] = $this->uniqueSlug($column, $raw, $id);
                    break;

                case 'email':
                case 'text':
                case 'textarea':
                default:
                    $raw = trim(is_array($raw) ? '' : (string) $raw);
                    if (!empty($field['uppercase'])) {
                        $raw = mb_strtoupper($raw);
                    }
                    if (!empty($field['lowercase'])) {
                        $raw = mb_strtolower($raw);
                    }
                    if (!mb_check_encoding($raw, 'UTF-8')) {
                        $error = "“{$label}” tiene caracteres no válidos.";
                        $raw = '';
                    } elseif ($type === 'email' && $raw !== '' && !filter_var($raw, FILTER_VALIDATE_EMAIL)) {
                        $error = "“{$label}” no es un correo válido.";
                    }
                    // Longitud máxima según la columna (MySQL en modo estricto rechaza textos más largos)
                    $max = $field['max'] ?? ($type === 'textarea' ? null : 190);
                    if ($max !== null && mb_strlen($raw) > $max) {
                        $error = "“{$label}” admite máximo {$max} caracteres (tiene " . mb_strlen($raw) . ').';
                    }
                    $data[$column] = $raw === '' && !empty($field['nullable']) ? null : $raw;
                    break;
            }

            if ($error === null && !empty($field['required']) && $type !== 'password' && array_key_exists($column, $data) && ($data[$column] === '' || $data[$column] === null)) {
                $error = "El campo “{$label}” es obligatorio.";
            }
            if ($error === null && !empty($field['unique']) && isset($data[$column]) && $data[$column] !== '') {
                $exists = db()->fetchColumn(
                    'SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ? AND id <> ?",
                    [$data[$column], (int) $id]
                );
                if ($exists) {
                    $error = $field['unique_message'] ?? "Ya existe otro registro con ese valor en “{$label}”.";
                }
            }
            if ($error !== null) {
                $errors[$name] = $error;
                unset($data[$column]);
            }
        }

        // Validaciones propias de la sección (precio > 0, precio antes > precio, etc.)
        if (isset($this->res['validate'])) {
            foreach (($this->res['validate'])($data, $old) as $field => $message) {
                $errors[$field] ??= $message;
            }
        }

        if (!$errors && isset($this->res['before_save'])) {
            try {
                $data = ($this->res['before_save'])($data, $old);
            } catch (RuntimeException $e) {
                $errors['_'] = $e->getMessage();
            }
        }

        $base = $this->base();
        if ($errors) {
            foreach ($newImages as $img) {
                Upload::delete($img);
            }
            remember_input();
            $_SESSION['_field_errors'] = $errors;
            flash('error', count($errors) === 1
                ? 'No se guardó: ' . reset($errors)
                : 'No se guardó: revisa los ' . count($errors) . ' campos marcados en rojo.');
            redirect($id ? $base . $id . '/editar/' : $base . 'nuevo/');
        }

        // Las columnas de 'scope' siempre se guardan con su valor fijo
        foreach ($this->res['scope'] ?? [] as $col => $value) {
            $data[$col] = $value;
        }

        $ts = $this->res['timestamps'] ?? false;
        if ($ts === true || $ts === 'updated') {
            $data['updated_at'] = now();
        }
        if (!$id && ($ts === true || $ts === 'created')) {
            $data['created_at'] = now();
        }

        if ($id) {
            db()->update($this->res['table'], $data, 'id = :id', ['id' => $id]);
            // Borrar imágenes reemplazadas
            foreach ($this->res['fields'] as $name => $field) {
                $column = $field['column'] ?? $name;
                if ($field['type'] === 'image' && array_key_exists($column, $data) && $old[$column] && $old[$column] !== $data[$column]) {
                    $this->deleteImageIfUnused($column, $old[$column]);
                }
            }
        } else {
            $id = db()->insert($this->res['table'], $data);
        }

        $this->saveGalleries($id);
        $this->audit($old ? 'editar' : 'crear', $data + ($old ?? []), $id, $old ? array_keys(array_filter($data, fn ($v, $k) => $k !== 'updated_at' && (string) $v !== (string) ($old[$k] ?? ''), ARRAY_FILTER_USE_BOTH)) : []);
        if (isset($this->res['after_save'])) {
            ($this->res['after_save'])($id, $data);
        }

        unset($_SESSION['_old'], $_SESSION['_field_errors']);
        flash('success', ucfirst($this->res['singular']) . ' ' . $this->g('guardado') . ' correctamente.');
        redirect((string) input('_continuar') === '1' ? $base . $id . '/editar/' : $base);
    }

    private function saveGalleries(int $id): void
    {
        foreach ($this->res['fields'] as $name => $field) {
            if ($field['type'] !== 'gallery') {
                continue;
            }
            $order = (int) db()->fetchColumn('SELECT COALESCE(MAX(sort_order), 0) FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ?', [$id]);
            foreach (Upload::multiple($name) as $file) {
                try {
                    $path = Upload::image($file);
                    db()->insert($field['table'], [$field['fk'] => $id, 'path' => $path, 'sort_order' => ++$order]);
                } catch (RuntimeException $e) {
                    flash('error', 'Galería: ' . $e->getMessage());
                }
            }
            $remove = $_POST[$name . '__remove'] ?? [];
            if (is_array($remove)) {
                foreach ($remove as $imgId) {
                    $img = db()->fetch('SELECT * FROM ' . $field['table'] . ' WHERE id = ? AND ' . $field['fk'] . ' = ?', [(int) $imgId, $id]);
                    if ($img) {
                        db()->delete($field['table'], 'id = :id', ['id' => $img['id']]);
                        $this->deleteGalleryFileIfUnused($field, $img['path']);
                    }
                }
            }
        }
    }

    // ------------------------------------------------------------- Eliminar

    public function destroy(int $id): never
    {
        $row = $this->find($id);
        if (!$row) {
            abort(404);
        }
        $reason = $this->deleteRow($row);
        if ($reason !== null) {
            flash('error', $reason);
        } else {
            flash('success', ucfirst($this->res['singular']) . ' ' . $this->g('eliminado') . '.');
        }
        self::redirectBack($this->base());
    }

    /** Elimina un registro (con sus imágenes). Devuelve el motivo si no se puede eliminar. */
    private function deleteRow(array $row): ?string
    {
        if (isset($this->res['can_delete']) && ($reason = ($this->res['can_delete'])($row))) {
            return $reason;
        }
        $id = (int) $row['id'];
        foreach ($this->res['fields'] as $field) {
            if ($field['type'] === 'gallery') {
                $paths = db()->fetchAll('SELECT path FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ?', [$id]);
                db()->delete($field['table'], $field['fk'] . ' = :id', ['id' => $id]);
                foreach ($paths as $img) {
                    $this->deleteGalleryFileIfUnused($field, $img['path']);
                }
            }
        }
        db()->delete($this->res['table'], 'id = :id', ['id' => $id]);
        $this->audit('eliminar', $row, $id);
        foreach ($this->res['fields'] as $name => $field) {
            $column = $field['column'] ?? $name;
            if ($field['type'] === 'image' && !empty($row[$column])) {
                $this->deleteImageIfUnused($column, $row[$column]);
            }
        }
        return null;
    }

    // ------------------------------------------------------------- Acciones rápidas

    /** Interruptor sí/no desde el listado (solo columnas marcadas como 'toggle'). */
    public function toggle(int $id, string $name): never
    {
        $col = null;
        foreach ($this->listColumns() as $c) {
            if ($c['kind'] === 'toggle' && $c['name'] === $name) {
                $col = $c;
            }
        }
        $row = $col ? $this->find($id) : null;
        if (!$row) {
            if (wants_json()) {
                json_response(['ok' => false, 'message' => 'No se encontró el registro o el campo.'], 404);
            }
            abort(404);
        }
        $value = (int) $row[$col['column']] ? 0 : 1;
        $data = [$col['column'] => $value];
        if (in_array($this->res['timestamps'] ?? false, [true, 'updated'], true)) {
            $data['updated_at'] = now();
        }
        db()->update($this->res['table'], $data, 'id = :id', ['id' => $id]);
        $label = $row['name'] ?? $row['title'] ?? $row['code'] ?? ('#' . $id);
        $this->audit('editar', $row, $id, [$col['label'] . ' → ' . ($value ? 'sí' : 'no')]);
        $message = '“' . $label . '”: ' . $col['label'] . ' → ' . ($value ? 'sí' : 'no') . '.';
        if (wants_json()) {
            json_response(['ok' => true, 'value' => $value, 'message' => $message]);
        }
        flash('success', $message);
        self::redirectBack($this->base());
    }

    /** Acciones en lote: mostrar, ocultar o eliminar varios registros a la vez. */
    public function bulk(string $action, array $rawIds): never
    {
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', $rawIds), fn ($i) => $i > 0))), 0, 500);
        if (!$ids) {
            flash('error', 'Selecciona al menos un registro.');
            self::redirectBack($this->base());
        }
        [$scopeSql, $scopeParams] = $this->scopeWhere();
        $in = [];
        $params = $scopeParams;
        foreach ($ids as $i => $id) {
            $in[] = ':id' . $i;
            $params['id' . $i] = $id;
        }
        $idSql = 'id IN (' . implode(', ', $in) . ') AND ' . $scopeSql;

        if (in_array($action, ['mostrar', 'ocultar'], true) && $this->hasActiveFlag()) {
            $data = ['is_active' => $action === 'mostrar' ? 1 : 0];
            if (in_array($this->res['timestamps'] ?? false, [true, 'updated'], true)) {
                $data['updated_at'] = now();
            }
            $n = db()->update($this->res['table'], $data, $idSql, $params);
            $labels = $this->res['bulk'] ?? ['on' => 'Mostrar', 'off' => 'Ocultar'];
            Audit::log('editar', $this->res['title'] . ': ' . ($action === 'mostrar' ? $labels['on'] : $labels['off']) . ' (' . $n . '), ids ' . implode(',', $ids));
            flash('success', ($action === 'mostrar' ? $labels['on'] : $labels['off']) . ': ' . $n . ' ' . ($n === 1 ? 'registro actualizado' : 'registros actualizados') . '.');
        } elseif (in_array($action, ['oferta', 'quitar_oferta'], true) && !empty($this->res['bulk_offers'])) {
            $this->bulkOffer($action, $idSql, $params);
            Audit::log('oferta', $this->res['title'] . ': ' . ($action === 'oferta' ? 'aplicó una oferta del ' . mb_substr((string) input('oferta_pct'), 0, 6) . ' %' : 'quitó la oferta') . ', ids ' . implode(',', $ids));
        } elseif ($action === 'eliminar') {
            $rows = db()->fetchAll('SELECT * FROM ' . $this->res['table'] . ' WHERE ' . $idSql, $params);
            $deleted = 0;
            $blocked = [];
            foreach ($rows as $row) {
                $reason = $this->deleteRow($row);
                $reason === null ? $deleted++ : $blocked[] = $reason;
            }
            if ($deleted) {
                flash('success', $deleted === 1 ? '1 registro eliminado.' : $deleted . ' registros eliminados.');
            }
            foreach (array_slice($blocked, 0, 5) as $reason) {
                flash('error', 'No se eliminó: ' . $reason);
            }
            if (count($blocked) > 5) {
                flash('error', 'Y ' . (count($blocked) - 5) . ' más que no se pudieron eliminar.');
            }
        } else {
            flash('error', 'Elige una acción válida.');
        }
        self::redirectBack($this->base());
    }

    /** "Aplicar oferta…" (porcentaje + fin opcional) o "Quitar oferta" a varios productos. */
    private function bulkOffer(string $action, string $idSql, array $params): void
    {
        $table = $this->res['table'];
        if ($action === 'quitar_oferta') {
            $n = db()->update($table, ['sale_price' => null, 'sale_starts_at' => null, 'sale_ends_at' => null, 'updated_at' => now()], $idSql, $params);
            flash('success', 'Oferta quitada: ' . $n . ' ' . ($n === 1 ? 'registro' : 'registros') . '.');
            return;
        }
        $pctRaw = str_replace(',', '.', trim((string) ($_POST['oferta_pct'] ?? '')));
        $endRaw = trim((string) ($_POST['oferta_fin'] ?? ''));
        if (!is_numeric($pctRaw) || (float) $pctRaw < 1 || (float) $pctRaw > 90) {
            flash('error', 'Escribe el porcentaje de descuento de la oferta (entre 1 y 90).');
            return;
        }
        $end = null;
        if ($endRaw !== '') {
            $ts = preg_match('/^\d{4}-\d{2}-\d{2}$/', $endRaw) ? strtotime($endRaw . ' 23:59:59') : false;
            if ($ts === false || $ts < time()) {
                flash('error', 'La fecha de fin de la oferta debe ser hoy o una fecha futura.');
                return;
            }
            $end = date('Y-m-d H:i:s', $ts);
        }
        $pct = (float) $pctRaw;
        $done = 0;
        $skipped = [];
        db()->transaction(function () use ($table, $idSql, $params, $pct, $end, &$done, &$skipped) {
            foreach (db()->fetchAll('SELECT id, name, price FROM ' . $table . ' WHERE ' . $idSql . ' FOR UPDATE', $params) as $row) {
                $sale = self::salePriceFor((float) $row['price'], $pct);
                if ($sale === null) {
                    $skipped[] = $row['name'];
                    continue;
                }
                db()->update($table, ['sale_price' => $sale, 'sale_starts_at' => null, 'sale_ends_at' => $end, 'updated_at' => now()], 'id = :id', ['id' => (int) $row['id']]);
                $done++;
            }
        });
        $pctText = rtrim(rtrim(number_format($pct, 1, ',', ''), '0'), ',');
        flash('success', 'Oferta del ' . $pctText . ' % aplicada a ' . $done . ' ' . ($done === 1 ? 'registro' : 'registros') . ($end ? ' hasta el ' . format_date($end) : ' sin fecha de fin') . '. Precios redondeados a múltiplos de $100.');
        if ($skipped) {
            flash('error', 'Sin oferta (el precio es demasiado bajo): ' . implode(', ', array_slice($skipped, 0, 5)) . '.');
        }
    }

    /**
     * Duplica un registro como oculto, con URL amigable y referencia nuevas.
     * No copia ventas ni contadores (veces usado, calificaciones); sí copia la galería.
     */
    public function duplicate(int $id): never
    {
        $row = $this->find($id);
        if (!$row || !$this->canDuplicate()) {
            abort(404);
        }
        unset($row['id']);
        foreach ($this->res['fields'] as $name => $field) {
            $column = $field['column'] ?? $name;
            if (!array_key_exists($column, $row) || $row[$column] === null || $row[$column] === '') {
                continue;
            }
            if ($field['type'] === 'slug') {
                $base = trim(mb_substr((string) $row[$column], 0, ($field['max'] ?? 190) - 12), '-');
                $row[$column] = $this->uniqueSlug($column, $base . '-copia', null);
            } elseif (!empty($field['unique']) || $column === 'sku') {
                $row[$column] = $this->uniqueValue($column, (string) $row[$column], (int) ($field['max'] ?? 80));
            }
        }
        foreach (['name', 'title'] as $col) {
            if (isset($row[$col])) {
                $row[$col] = mb_substr($row[$col] . ' (copia)', 0, 190);
            }
        }
        if (array_key_exists('is_active', $row)) {
            $row['is_active'] = 0;
        }
        if (array_key_exists('is_featured', $row)) {
            $row['is_featured'] = 0;
        }
        foreach (['sale_price', 'sale_starts_at', 'sale_ends_at'] as $col) {
            if (array_key_exists($col, $row)) {
                $row[$col] = null;
            }
        }
        // Contadores que no deben heredarse
        foreach (['used_count', 'rating_avg', 'rating_count', 'sales_count'] as $counter) {
            if (array_key_exists($counter, $row)) {
                $row[$counter] = 0;
            }
        }
        foreach (['created_at', 'updated_at'] as $col) {
            if (array_key_exists($col, $row)) {
                $row[$col] = now();
            }
        }
        $newId = db()->transaction(function () use ($row, $id) {
            $newId = db()->insert($this->res['table'], $row);
            foreach ($this->res['fields'] as $field) {
                if ($field['type'] === 'gallery') {
                    foreach (db()->fetchAll('SELECT path, sort_order FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ? ORDER BY sort_order, id', [$id]) as $img) {
                        db()->insert($field['table'], [$field['fk'] => $newId, 'path' => $img['path'], 'sort_order' => $img['sort_order']]);
                    }
                }
            }
            return $newId;
        });
        if (isset($this->res['after_duplicate'])) {
            ($this->res['after_duplicate'])($id, $newId);
        }
        flash('success', 'Copia creada y oculta. Revisa los datos y actívala cuando esté lista.');
        redirect($this->base() . $newId . '/editar/');
    }

    // ------------------------------------------------------------- Utilidades

    /** Deja en el registro de actividad qué se creó, cambió o eliminó (solo nombres de campos, nunca claves). */
    private function audit(string $action, array $row, int $id, array $changed = []): void
    {
        $label = $row['name'] ?? $row['title'] ?? $row['code'] ?? '';
        $names = array_map(fn ($c) => match ($c) { 'password_hash' => 'contraseña', 'price' => 'precio ' . money($row['price']), default => $c }, $changed);
        Audit::log($action, ucfirst($this->res['singular']) . ' #' . $id . ' “' . mb_substr((string) $label, 0, 120) . '”' . ($names ? ': ' . implode(', ', $names) : ''));
    }

    /**
     * Estado de la oferta programada de un producto (fila cruda de la tabla):
     * 'vigente', 'programada', 'vencida' o 'ninguna'. Misma regla que Content::priced().
     */
    public static function offerState(array $row): string
    {
        $sale = $row['sale_price'] ?? null;
        if ($sale === null || $sale === '' || (float) $sale <= 0 || (float) $sale >= (float) ($row['price'] ?? 0)) {
            return 'ninguna';
        }
        $now = time();
        if (!empty($row['sale_ends_at']) && strtotime($row['sale_ends_at']) < $now) {
            return 'vencida';
        }
        if (!empty($row['sale_starts_at']) && strtotime($row['sale_starts_at']) > $now) {
            return 'programada';
        }
        return 'vigente';
    }

    /** Precio de oferta para un descuento en %: redondeado a múltiplos de $100 y siempre menor que el precio. */
    public static function salePriceFor(float $price, float $percent): ?float
    {
        $sale = round($price * (1 - $percent / 100) / 100) * 100;
        if ($sale >= $price) {
            $sale = floor(($price - 1) / 100) * 100;
        }
        return $sale > 0 ? (float) $sale : null;
    }

    /** Vuelve a la URL del listado enviada en "_volver" (con sus filtros) o a $fallback. */
    public static function redirectBack(string $fallback): never
    {
        $to = (string) ($_POST['_volver'] ?? '');
        if (!preg_match('#^/admin/[A-Za-z0-9_\-/]*(\?[A-Za-z0-9_\-=&%.+]*)?$#', $to)) {
            $to = $fallback;
        }
        redirect($to);
    }

    /** Convierte "120.000", "120000", "$ 120.000,50" o "99.5" en número. */
    public static function parseMoney(string $raw): ?float
    {
        $clean = preg_replace('/[^\d.,-]/', '', $raw);
        if ($clean === '' || $clean === '-') {
            return null;
        }
        if (str_contains($clean, ',')) {
            // Formato colombiano: punto = miles, coma = decimales
            $clean = str_replace('.', '', $clean);
            $clean = str_replace(',', '.', $clean);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $clean)) {
            $clean = str_replace('.', '', $clean);
        }
        return is_numeric($clean) ? round((float) $clean, 2) : null;
    }

    /** Borra el archivo solo si ningún otro registro de la tabla lo sigue usando (p. ej. copias). */
    private function deleteImageIfUnused(string $column, string $path): void
    {
        $inUse = (int) db()->fetchColumn('SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ?", [$path]);
        if ($inUse === 0) {
            Upload::delete($path);
        }
    }

    /** Igual que deleteImageIfUnused, para galerías (las copias de un producto comparten archivos). */
    private function deleteGalleryFileIfUnused(array $field, string $path): void
    {
        $inUse = (int) db()->fetchColumn('SELECT COUNT(*) FROM ' . $field['table'] . ' WHERE path = ?', [$path]);
        if ($inUse === 0) {
            Upload::delete($path);
        }
    }

    private function uniqueSlug(string $column, string $slug, ?int $id): string
    {
        $base = $slug;
        $i = 2;
        while (db()->fetchColumn('SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ? AND id <> ?", [$slug, (int) $id])) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    /** Valor libre para una copia: REF → REF-COPIA, REF-COPIA-2, … */
    private function uniqueValue(string $column, string $value, int $max): string
    {
        $base = mb_substr(preg_replace('/-COPIA(-\d+)?$/', '', $value), 0, max(1, $max - 10)) . '-COPIA';
        $candidate = $base;
        $i = 2;
        while (db()->fetchColumn('SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ?", [$candidate])) {
            $candidate = $base . '-' . $i++;
        }
        return $candidate;
    }

    /** Representación de una celda en el listado. */
    public static function cell(array $field, mixed $value, array $row = []): string
    {
        if (isset($field['cell']) && is_callable($field['cell'])) {
            return ($field['cell'])($value, $row);
        }
        return match ($field['type']) {
            'image' => $value
                ? '<img class="thumb" src="' . e(media($value)) . '" alt="" loading="lazy">'
                : '<span class="thumb thumb-empty" title="Sin imagen">' . icon('image') . '</span>',
            'checkbox' => (int) $value ? '<span class="badge badge-success">Sí</span>' : '<span class="badge badge-muted">No</span>',
            'money' => $value === null || $value === '' ? '—' : money($value),
            'select' => e(self::options($field)[$value] ?? ($value ?: '—')),
            'checkboxes' => e(trim((string) $value) === '' ? '—' : (string) $value),
            'datetime' => $value ? e(format_date($value, true)) : '<span class="muted">—</span>',
            'textarea', 'html' => e(excerpt($value, 90)),
            default => e($value),
        };
    }
}
