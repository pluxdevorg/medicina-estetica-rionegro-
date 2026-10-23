<?php
/**
 * Motor genérico de listados y formularios del panel administrativo.
 * Las secciones se configuran en app/admin/resources.php.
 */
final class AdminCrud
{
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

    public function find(int $id): ?array
    {
        $where = 'id = ?';
        $params = [$id];
        foreach ($this->res['scope'] ?? [] as $col => $value) {
            $where .= " AND $col = ?";
            $params[] = $value;
        }
        return db()->fetch('SELECT * FROM ' . $this->res['table'] . ' WHERE ' . $where, $params);
    }

    /** Campos visibles en el formulario (sin las columnas fijadas por 'scope'). */
    public function formFields(): array
    {
        return array_diff_key($this->res['fields'], $this->res['scope'] ?? []);
    }

    public static function options(array $field): array
    {
        $options = $field['options'] ?? [];
        return is_callable($options) ? $options() : $options;
    }

    // ------------------------------------------------------------- Listado

    public function index(): string
    {
        $where = ['1 = 1'];
        $params = [];
        foreach ($this->res['scope'] ?? [] as $col => $value) {
            $where[] = "$col = :s_$col";
            $params["s_$col"] = $value;
        }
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
                $where[] = "$col = :f_$col";
                $params["f_$col"] = $value;
                $activeFilters[$col] = $value;
            }
        }
        $sql = ' FROM ' . $this->res['table'] . ' WHERE ' . implode(' AND ', $where);
        $total = (int) db()->fetchColumn('SELECT COUNT(*)' . $sql, $params);
        $perPage = 30;
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($pages, max(1, (int) input('pagina', 1)));
        $rows = db()->fetchAll(
            'SELECT *' . $sql . ' ORDER BY ' . ($this->res['order'] ?? 'id DESC') . ' LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage),
            $params
        );

        return view('admin/crud/index', [
            'crud' => $this,
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'q' => $q,
            'activeFilters' => $activeFilters,
            'meta' => ['title' => $this->res['title']],
        ], 'admin/layout');
    }

    // ------------------------------------------------------------- Formulario

    public function form(?int $id = null): string
    {
        $row = $id ? $this->find($id) : null;
        if ($id && !$row) {
            abort(404);
        }
        $gallery = [];
        foreach ($this->res['fields'] as $name => $field) {
            if ($field['type'] === 'gallery' && $row) {
                $gallery[$name] = db()->fetchAll('SELECT * FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ? ORDER BY sort_order, id', [$id]);
            }
        }
        return view('admin/crud/form', [
            'crud' => $this,
            'row' => $row,
            'gallery' => $gallery,
            'meta' => ['title' => ($row ? 'Editar ' : 'Nuevo ') . $this->res['singular']],
        ], 'admin/layout');
    }

    /** Valor a mostrar en el formulario (dato anterior si hubo error, luego BD, luego valor por defecto). */
    public static function value(string $name, array $field, ?array $row): mixed
    {
        if (isset($_SESSION['_old'][$name])) {
            return $_SESSION['_old'][$name];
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
        $errors = [];
        $newImages = [];

        foreach ($this->formFields() as $name => $field) {
            $label = $field['label'];
            $type = $field['type'];
            $column = $field['column'] ?? $name;
            $raw = $_POST[$name] ?? null;

            switch ($type) {
                case 'gallery':
                    continue 2;

                case 'checkbox':
                    $data[$column] = !empty($raw) ? 1 : 0;
                    break;

                case 'number':
                    $raw = trim((string) $raw);
                    if ($raw === '') {
                        $data[$column] = !empty($field['nullable']) ? null : (int) ($field['default'] ?? 0);
                    } elseif (!preg_match('/^-?\d+$/', $raw)) {
                        $errors[] = "“{$label}” debe ser un número entero.";
                    } elseif (abs((float) $raw) > 2000000000) {
                        $errors[] = "“{$label}” es un número demasiado grande.";
                    } elseif (isset($field['min']) && (int) $raw < $field['min']) {
                        $errors[] = "“{$label}” no puede ser menor que {$field['min']}.";
                    } else {
                        $data[$column] = (int) $raw;
                    }
                    break;

                case 'money':
                    $raw = trim((string) $raw);
                    if ($raw === '') {
                        $data[$column] = !empty($field['nullable']) ? null : (float) ($field['default'] ?? 0);
                    } else {
                        $value = self::parseMoney($raw);
                        if ($value === null || $value < 0) {
                            $errors[] = "“{$label}” debe ser un valor numérico válido.";
                        } elseif ($value > 9999999999) {
                            $errors[] = "“{$label}” supera el valor máximo permitido.";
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
                    $raw = (string) $raw;
                    if ($raw === '' && !empty($field['nullable'])) {
                        $data[$column] = null;
                    } elseif (!array_key_exists($raw, self::options($field))) {
                        if (!empty($field['required']) || $raw !== '') {
                            $errors[] = "Selecciona una opción válida en “{$label}”.";
                        }
                    } else {
                        $data[$column] = $raw;
                    }
                    break;

                case 'html':
                    $data[$column] = HtmlSanitizer::clean((string) $raw);
                    break;

                case 'datetime':
                    $raw = trim((string) $raw);
                    if ($raw === '') {
                        $data[$column] = null;
                    } elseif (($ts = strtotime($raw)) === false) {
                        $errors[] = "“{$label}” no es una fecha válida.";
                    } else {
                        $data[$column] = date('Y-m-d H:i:s', $ts);
                    }
                    break;

                case 'password':
                    $raw = (string) $raw;
                    if ($raw === '') {
                        if (!$old) {
                            $errors[] = 'Escribe una contraseña para el nuevo usuario.';
                        }
                    } elseif (mb_strlen($raw) < 8) {
                        $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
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
                            $errors[] = "“{$label}”: " . $e->getMessage();
                        }
                    } elseif (!empty($_POST[$name . '__remove'])) {
                        $data[$column] = null;
                    }
                    break;

                case 'slug':
                    $raw = slugify((string) ($raw !== null && trim((string) $raw) !== '' ? $raw : ($_POST[$field['source']] ?? '')));
                    $raw = trim(mb_substr($raw, 0, ($field['max'] ?? 190) - 6), '-');
                    $data[$column] = $this->uniqueSlug($column, $raw, $id);
                    break;

                case 'email':
                case 'text':
                case 'textarea':
                default:
                    $raw = trim((string) $raw);
                    if (!empty($field['uppercase'])) {
                        $raw = mb_strtoupper($raw);
                    }
                    if (!empty($field['lowercase'])) {
                        $raw = mb_strtolower($raw);
                    }
                    if ($type === 'email' && $raw !== '' && !filter_var($raw, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "“{$label}” no es un correo válido.";
                    }
                    // Longitud máxima según la columna (MySQL en modo estricto rechaza textos más largos)
                    $max = $field['max'] ?? ($type === 'textarea' ? null : 190);
                    if ($max !== null && mb_strlen($raw) > $max) {
                        $errors[] = "“{$label}” admite máximo {$max} caracteres (tiene " . mb_strlen($raw) . ').';
                    }
                    $data[$column] = $raw === '' && !empty($field['nullable']) ? null : $raw;
                    break;
            }

            if (!empty($field['required']) && $type !== 'password' && array_key_exists($column, $data) && ($data[$column] === '' || $data[$column] === null)) {
                $errors[] = "El campo “{$label}” es obligatorio.";
            }
            if (!empty($field['unique']) && isset($data[$column]) && $data[$column] !== '') {
                $exists = db()->fetchColumn(
                    'SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ? AND id <> ?",
                    [$data[$column], (int) $id]
                );
                if ($exists) {
                    $errors[] = "Ya existe un registro con ese valor en “{$label}”.";
                }
            }
        }

        if (!$errors && isset($this->res['before_save'])) {
            try {
                $data = ($this->res['before_save'])($data, $old);
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }

        $base = '/admin/' . $this->key . '/';
        if ($errors) {
            foreach ($newImages as $img) {
                Upload::delete($img);
            }
            remember_input();
            foreach ($errors as $error) {
                flash('error', $error);
            }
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
        if (isset($this->res['after_save'])) {
            ($this->res['after_save'])($id, $data);
        }

        unset($_SESSION['_old']);
        flash('success', ucfirst($this->res['singular']) . ' guardado correctamente.');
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
                        Upload::delete($img['path']);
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
        if (isset($this->res['can_delete']) && ($reason = ($this->res['can_delete'])($row))) {
            flash('error', $reason);
            redirect('/admin/' . $this->key . '/');
        }
        foreach ($this->res['fields'] as $name => $field) {
            if ($field['type'] === 'gallery') {
                foreach (db()->fetchAll('SELECT path FROM ' . $field['table'] . ' WHERE ' . $field['fk'] . ' = ?', [$id]) as $img) {
                    Upload::delete($img['path']);
                }
                db()->delete($field['table'], $field['fk'] . ' = :id', ['id' => $id]);
            }
        }
        db()->delete($this->res['table'], 'id = :id', ['id' => $id]);
        foreach ($this->res['fields'] as $name => $field) {
            $column = $field['column'] ?? $name;
            if ($field['type'] === 'image' && !empty($row[$column])) {
                $this->deleteImageIfUnused($column, $row[$column]);
            }
        }
        flash('success', ucfirst($this->res['singular']) . ' eliminado.');
        redirect('/admin/' . $this->key . '/');
    }

    // ------------------------------------------------------------- Utilidades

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

    private function uniqueSlug(string $column, string $slug, ?int $id): string
    {
        $base = $slug;
        $i = 2;
        while (db()->fetchColumn('SELECT COUNT(*) FROM ' . $this->res['table'] . " WHERE $column = ? AND id <> ?", [$slug, (int) $id])) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    /** Representación de una celda en el listado. */
    public static function cell(array $field, mixed $value): string
    {
        return match ($field['type']) {
            'image' => $value ? '<img class="thumb" src="' . e(media($value)) . '" alt="" loading="lazy">' : '<span class="thumb thumb-empty"></span>',
            'checkbox' => (int) $value ? '<span class="badge badge-success">Sí</span>' : '<span class="badge badge-muted">No</span>',
            'money' => $value === null || $value === '' ? '—' : (($field['label'] === 'Valor del descuento') ? e(rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ',')) : money($value)),
            'select' => e(self::options($field)[$value] ?? ($value ?: '—')),
            'checkboxes' => e(trim((string) $value) === '' ? '—' : (string) $value),
            'datetime' => $value ? e(format_date($value, true)) : '—',
            'textarea', 'html' => e(excerpt($value, 90)),
            default => e($value),
        };
    }
}
