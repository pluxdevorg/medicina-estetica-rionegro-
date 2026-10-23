<?php
/**
 * Panel administrativo: /admin/
 *
 * @var Router $router
 */
require_once APP_PATH . '/lib/AdminCrud.php';

// ------------------------------------------------------------------ Acceso
$router->get('/admin/ingresar/', function () {
    if (!(int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'admin'")) {
        redirect('/admin/configuracion-inicial/');
    }
    if (Auth::isAdmin()) {
        redirect('/admin/');
    }
    return view('admin/login', ['meta' => ['title' => 'Ingresar al panel', 'robots' => 'noindex']], 'admin/layout-auth');
});

$router->post('/admin/ingresar/', function () {
    Auth::verifyCsrf();
    $result = Auth::attempt((string) input('email'), (string) ($_POST['password'] ?? ''), 'admin');
    if (is_string($result)) {
        remember_input();
        flash('error', $result);
        redirect('/admin/ingresar/');
    }
    Auth::login($result);
    $intended = $_SESSION['intended'] ?? '/admin/';
    unset($_SESSION['intended']);
    redirect(str_starts_with($intended, '/admin') ? $intended : '/admin/');
});

$router->post('/admin/salir/', function () {
    Auth::verifyCsrf();
    Auth::logout();
    redirect('/admin/ingresar/');
});

// Creación del primer administrador (solo funciona si aún no existe ninguno)
$router->any('/admin/configuracion-inicial/', function () {
    if ((int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'admin'")) {
        redirect('/admin/ingresar/');
    }
    // Protección: solo quien tenga acceso a app/config.php conoce la clave de instalación
    $setupKey = (string) config('setup_key', '');
    if (mb_strlen($setupKey) < 12) {
        return view('admin/setup', ['locked' => true, 'meta' => ['title' => 'Configuración inicial', 'robots' => 'noindex']], 'admin/layout-auth');
    }
    if (is_post()) {
        Auth::verifyCsrf();
        $name = trim((string) input('nombre'));
        $email = mb_strtolower(trim((string) input('email')));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];
        if (!hash_equals($setupKey, (string) ($_POST['clave_instalacion'] ?? ''))) {
            $errors[] = 'La clave de instalación no coincide con la de app/config.php.';
        }
        if (mb_strlen($name) < 3) {
            $errors[] = 'Escribe tu nombre.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Escribe un correo válido.';
        }
        if (mb_strlen($password) < 10) {
            $errors[] = 'La contraseña del administrador debe tener al menos 10 caracteres.';
        }
        if ($password !== (string) ($_POST['password_confirmation'] ?? '')) {
            $errors[] = 'Las contraseñas no coinciden.';
        }
        if (!$errors) {
            $existing = db()->fetch('SELECT id FROM users WHERE email = ?', [$email]);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if ($existing) {
                db()->update('users', ['name' => $name, 'role' => 'admin', 'password_hash' => $hash, 'updated_at' => now()], 'id = :id', ['id' => $existing['id']]);
                $id = (int) $existing['id'];
            } else {
                $id = db()->insert('users', ['name' => $name, 'email' => $email, 'password_hash' => $hash, 'role' => 'admin', 'created_at' => now()]);
            }
            Auth::login(db()->fetch('SELECT * FROM users WHERE id = ?', [$id]));
            flash('success', '¡Listo! Tu usuario administrador fue creado. Revisa los Ajustes para completar los datos del negocio.');
            redirect('/admin/ajustes/');
        }
        remember_input();
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect('/admin/configuracion-inicial/');
    }
    return view('admin/setup', ['locked' => false, 'meta' => ['title' => 'Configuración inicial', 'robots' => 'noindex']], 'admin/layout-auth');
});

// ------------------------------------------------------------------ Escritorio
$router->get('/admin/', function () {
    Auth::requireAdmin();
    Orders::expireStale();
    $monthStart = date('Y-m-01 00:00:00');
    $today = date('Y-m-d 00:00:00');
    $paid = "payment_status = 'aprobado'";

    // Ventas de los últimos 30 días agrupadas por día (en PHP, compatible con cualquier motor)
    $since = date('Y-m-d 00:00:00', strtotime('-29 days'));
    $byDay = [];
    for ($i = 29; $i >= 0; $i--) {
        $byDay[date('Y-m-d', strtotime("-$i days"))] = 0.0;
    }
    foreach (db()->fetchAll("SELECT created_at, total FROM orders WHERE $paid AND created_at >= ?", [$since]) as $o) {
        $day = substr($o['created_at'], 0, 10);
        if (isset($byDay[$day])) {
            $byDay[$day] += (float) $o['total'];
        }
    }

    return view('admin/dashboard', [
        'stats' => [
            'sales_month' => (float) db()->fetchColumn("SELECT COALESCE(SUM(total), 0) FROM orders WHERE $paid AND created_at >= ?", [$monthStart]),
            'orders_month' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE $paid AND created_at >= ?", [$monthStart]),
            'orders_today' => (int) db()->fetchColumn('SELECT COUNT(*) FROM orders WHERE created_at >= ?', [$today]),
            'pending' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status IN ('nuevo', 'procesando') AND status <> 'cancelado'"),
            'messages' => (int) db()->fetchColumn('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0'),
            'customers' => (int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'customer'"),
        ],
        'salesByDay' => $byDay,
        'recentOrders' => db()->fetchAll('SELECT * FROM orders ORDER BY created_at DESC LIMIT 8'),
        'lowStock' => db()->fetchAll('SELECT id, name, stock, product_type FROM products WHERE is_active = 1 AND manage_stock = 1 AND stock <= ? ORDER BY stock ASC LIMIT 8', [(int) setting('low_stock_threshold', 3)]),
        'topProducts' => db()->fetchAll(
            "SELECT oi.product_name, SUM(oi.quantity) AS qty, SUM(oi.line_total) AS revenue
             FROM order_items oi JOIN orders o ON o.id = oi.order_id
             WHERE o.payment_status = 'aprobado' AND o.created_at >= ?
             GROUP BY oi.product_name ORDER BY qty DESC LIMIT 5",
            [date('Y-m-d 00:00:00', strtotime('-90 days'))]
        ),
        'demoProducts' => (int) db()->fetchColumn("SELECT COUNT(*) FROM products WHERE is_active = 1 AND sku LIKE 'DEMO-%'"),
        'wompiReady' => Wompi::enabled(),
        'meta' => ['title' => 'Escritorio'],
    ], 'admin/layout');
});

// ------------------------------------------------------------------ Pedidos
$orderFilters = function (): array {
    $where = ['1 = 1'];
    $params = [];
    $status = (string) input('estado');
    if (isset(Orders::STATUSES[$status])) {
        $where[] = 'status = :status';
        $params['status'] = $status;
    }
    $pay = (string) input('pago');
    if (isset(Orders::PAYMENT_STATUSES[$pay])) {
        $where[] = 'payment_status = :pay';
        $params['pay'] = $pay;
    }
    $q = trim((string) input('q'));
    if ($q !== '') {
        $where[] = '(order_number LIKE :q1 OR customer_name LIKE :q2 OR customer_email LIKE :q3 OR customer_phone LIKE :q4)';
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%", 'q4' => "%$q%"];
    }
    $from = (string) input('desde');
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
        $where[] = 'created_at >= :from';
        $params['from'] = $from . ' 00:00:00';
    }
    $to = (string) input('hasta');
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
        $where[] = 'created_at <= :to';
        $params['to'] = $to . ' 23:59:59';
    }
    return [implode(' AND ', $where), $params];
};

$router->get('/admin/pedidos/', function () use ($orderFilters) {
    Auth::requireAdmin();
    Orders::expireStale();
    [$where, $params] = $orderFilters();
    $total = (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE $where", $params);
    $perPage = 30;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/orders/index', [
        'orders' => db()->fetchAll("SELECT * FROM orders WHERE $where ORDER BY created_at DESC LIMIT $perPage OFFSET " . (($page - 1) * $perPage), $params),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'meta' => ['title' => 'Pedidos'],
    ], 'admin/layout');
});

$router->get('/admin/pedidos/exportar/', function () use ($orderFilters) {
    Auth::requireAdmin();
    [$where, $params] = $orderFilters();
    $orders = db()->fetchAll("SELECT * FROM orders WHERE $where ORDER BY created_at DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pedidos-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea las tildes
    fputcsv($out, ['Pedido', 'Fecha', 'Cliente', 'Correo', 'Celular', 'Documento', 'Entrega', 'Dirección', 'Ciudad', 'Departamento', 'Subtotal', 'Descuento', 'Envío', 'Total', 'Cupón', 'Método de pago', 'Estado del pago', 'Estado', 'Productos'], ';');
    // Anti inyección de fórmulas: una celda de texto que empiece por = + - @ tab o CR se antepone con apóstrofo
    $safe = fn ($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v;
    foreach ($orders as $o) {
        $items = implode(' | ', array_map(fn ($i) => $i['quantity'] . ' x ' . $i['product_name'], Orders::items((int) $o['id'])));
        fputcsv($out, array_map($safe, [
            $o['order_number'], $o['created_at'], $o['customer_name'], $o['customer_email'], $o['customer_phone'], $o['customer_document'],
            $o['delivery_method'], $o['address'], $o['city'], $o['department'],
            (int) $o['subtotal'], (int) $o['discount'], (int) $o['shipping'], (int) $o['total'], $o['coupon_code'],
            Orders::paymentLabel($o['payment_method']), Orders::PAYMENT_STATUSES[$o['payment_status']] ?? $o['payment_status'],
            Orders::STATUSES[$o['status']] ?? $o['status'], $items,
        ]), ';');
    }
    fclose($out);
    exit;
});

$router->get('/admin/pedidos/{id}/', function ($p) {
    Auth::requireAdmin();
    $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [(int) $p['id']]);
    if (!$order) {
        abort(404);
    }
    return view('admin/orders/show', [
        'order' => $order,
        'items' => Orders::items((int) $order['id']),
        'history' => db()->fetchAll('SELECT * FROM order_history WHERE order_id = ? ORDER BY created_at DESC, id DESC', [(int) $order['id']]),
        'meta' => ['title' => 'Pedido ' . $order['order_number']],
    ], 'admin/layout');
});

$router->post('/admin/pedidos/{id}/', function ($p) {
    $admin = Auth::requireAdmin();
    Auth::verifyCsrf();
    $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [(int) $p['id']]);
    if (!$order) {
        abort(404);
    }
    $status = (string) input('status');
    $payment = (string) input('payment_status');
    $notes = trim((string) input('admin_notes'));
    $changes = [];
    // Estado que el administrador vio en pantalla (markPaid puede cambiarlo a "procesando")
    $originalStatus = $order['status'];

    if ($payment !== $order['payment_status'] && isset(Orders::PAYMENT_STATUSES[$payment])) {
        if ($payment === 'aprobado') {
            Orders::markPaid($order, (string) $order['payment_transaction_id'], 'Pago marcado como aprobado por ' . $admin['name']);
            $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
        } else {
            db()->update('orders', ['payment_status' => $payment, 'updated_at' => now()], 'id = :id', ['id' => $order['id']]);
            $changes[] = 'pago: ' . Orders::PAYMENT_STATUSES[$payment];
        }
    }
    if ($status !== $originalStatus && $status !== $order['status'] && isset(Orders::STATUSES[$status])) {
        db()->update('orders', ['status' => $status, 'updated_at' => now()], 'id = :id', ['id' => $order['id']]);
        $changes[] = 'estado: ' . Orders::STATUSES[$status];
        if ($status === 'cancelado') {
            Orders::restoreStock($order);
        } elseif ($order['status'] === 'cancelado') {
            // Se reabre un pedido cancelado: vuelve a reservar inventario y cupón
            Orders::reserveAgain($order, false);
        }
        if (!empty($_POST['notificar'])) {
            $fresh = db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
            // Correo en el idioma en que el cliente hizo el pedido
            I18n::with($fresh['lang'] ?? 'es', fn () => Mailer::sendTemplate(
                $fresh['customer_email'],
                __('Actualización de tu pedido {n}', ['n' => $fresh['order_number']]),
                'order-status',
                ['order' => $fresh]
            ));
            $changes[] = 'cliente notificado por correo';
        }
    }
    if ($notes !== (string) $order['admin_notes']) {
        db()->update('orders', ['admin_notes' => $notes ?: null, 'updated_at' => now()], 'id = :id', ['id' => $order['id']]);
    }
    if ($changes) {
        Orders::history((int) $order['id'], 'Cambio de ' . implode(', ', $changes), $admin['name']);
    }
    flash('success', 'Pedido actualizado.');
    redirect('/admin/pedidos/' . $order['id'] . '/');
});

// ------------------------------------------------------------------ Mensajes de contacto
$router->get('/admin/mensajes/', function () {
    Auth::requireAdmin();
    $perPage = 30;
    $total = (int) db()->fetchColumn('SELECT COUNT(*) FROM contact_messages');
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/messages/index', [
        'messages' => db()->fetchAll('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage)),
        'page' => $page,
        'pages' => $pages,
        'meta' => ['title' => 'Mensajes'],
    ], 'admin/layout');
});

$router->get('/admin/mensajes/{id}/', function ($p) {
    Auth::requireAdmin();
    $message = db()->fetch('SELECT * FROM contact_messages WHERE id = ?', [(int) $p['id']]);
    if (!$message) {
        abort(404);
    }
    if (!(int) $message['is_read']) {
        db()->update('contact_messages', ['is_read' => 1], 'id = :id', ['id' => $message['id']]);
    }
    return view('admin/messages/show', ['message' => $message, 'meta' => ['title' => 'Mensaje de ' . $message['name']]], 'admin/layout');
});

$router->post('/admin/mensajes/{id}/eliminar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    db()->delete('contact_messages', 'id = :id', ['id' => (int) $p['id']]);
    flash('success', 'Mensaje eliminado.');
    redirect('/admin/mensajes/');
});

// ------------------------------------------------------------------ Ajustes
$settingsFields = require APP_PATH . '/admin/settings.php';

$router->get('/admin/ajustes/', function () use ($settingsFields) {
    Auth::requireAdmin();
    return view('admin/settings', ['groups' => $settingsFields, 'meta' => ['title' => 'Ajustes']], 'admin/layout');
});

$saveSettings = function () use ($settingsFields): void {
    foreach ($settingsFields as $group) {
        foreach ($group['fields'] as $key => $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'checkbox') {
                save_setting($key, !empty($_POST[$key]) ? '1' : '0');
                continue;
            }
            if ($type === 'secret' && trim((string) ($_POST[$key] ?? '')) === '') {
                continue; // Campo secreto vacío: se conserva el valor guardado
            }
            if ($type === 'image') {
                if (Upload::hasFile($key)) {
                    try {
                        save_setting($key, Upload::image($_FILES[$key]));
                    } catch (RuntimeException $e) {
                        flash('error', $field['label'] . ': ' . $e->getMessage());
                    }
                }
                continue;
            }
            $value = trim((string) ($_POST[$key] ?? ''));
            if (($type === 'money' || $type === 'number') && !($value === '' && !empty($field['nullable']))) {
                $value = (string) (AdminCrud::parseMoney($value) ?? 0);
            }
            save_setting($key, $value);
        }
    }
    setting('__reset');
};

$router->post('/admin/ajustes/', function () use ($saveSettings) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $saveSettings();
    flash('success', 'Ajustes guardados.');
    redirect('/admin/ajustes/' . (input('_tab') ? '#' . preg_replace('/[^a-z0-9-]/', '', (string) input('_tab')) : ''));
});

// Botón "Guardar y probar conexión" de la pestaña Reseñas de Google
$router->post('/admin/ajustes/probar-resenas/', function () use ($saveSettings) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $saveSettings();
    try {
        $data = GoogleReviews::load('es');
        $message = sprintf(
            'Ajustes guardados. Conexión correcta con Google: %s · %s estrellas · %d reseñas en total (%d con comentario para mostrar).',
            $data['name'] ?: 'sin nombre',
            number_format($data['rating'], 1, ',', ''),
            $data['total'],
            count($data['reviews'])
        );
        if (!GoogleReviews::enabled()) {
            $message .= ' Activa "Mostrar las reseñas de Google en la web" para que aparezcan.';
        }
        flash('success', $message);
    } catch (RuntimeException $e) {
        flash('error', 'Ajustes guardados, pero no se pudo conectar con Google: ' . $e->getMessage());
    }
    redirect('/admin/ajustes/#resenas');
});

// ------------------------------------------------------------------ Secciones genéricas (productos, tratamientos, etc.)
$router->get('/admin/{resource}/', function ($p) {
    Auth::requireAdmin();
    return AdminCrud::make($p['resource'])->index();
});
$router->get('/admin/{resource}/nuevo/', function ($p) {
    Auth::requireAdmin();
    return AdminCrud::make($p['resource'])->form();
});
$router->post('/admin/{resource}/nuevo/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->save();
});
$router->get('/admin/{resource}/{id}/editar/', function ($p) {
    Auth::requireAdmin();
    return AdminCrud::make($p['resource'])->form((int) $p['id']);
});
$router->post('/admin/{resource}/{id}/editar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->save((int) $p['id']);
});
$router->post('/admin/{resource}/{id}/eliminar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->destroy((int) $p['id']);
});
// Duplicar un registro (útil para crear productos parecidos)
$router->post('/admin/{resource}/{id}/duplicar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $crud = AdminCrud::make($p['resource']);
    $row = $crud->find((int) $p['id']);
    if (!$row || !in_array($p['resource'], ['productos', 'servicios', 'tratamientos', 'cupones'], true)) {
        abort(404);
    }
    unset($row['id']);
    $cfg = $crud->config();
    foreach ($cfg['fields'] as $name => $field) {
        if ($field['type'] === 'slug') {
            $row[$name] = $row[$name] . '-copia-' . substr(random_token(2), 0, 4);
        }
        if (!empty($field['unique'])) {
            $row[$name] = $row[$name] . '-COPIA';
        }
    }
    foreach (['name', 'title'] as $col) {
        if (isset($row[$col])) {
            $row[$col] .= ' (copia)';
        }
    }
    if (isset($row['is_active'])) {
        $row['is_active'] = 0;
    }
    if (array_key_exists('created_at', $row)) {
        $row['created_at'] = now();
    }
    if (array_key_exists('used_count', $row)) {
        $row['used_count'] = 0;
    }
    $id = db()->insert($cfg['table'], $row);
    flash('success', 'Copia creada (oculta). Revisa los datos y actívala cuando esté lista.');
    redirect('/admin/' . $p['resource'] . '/' . $id . '/editar/');
});
