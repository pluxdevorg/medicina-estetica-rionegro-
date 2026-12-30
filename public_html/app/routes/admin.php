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
    $result = Auth::attempt((string) input('email'), post_secret('password'), 'admin');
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
        $password = post_secret('password');
        $errors = [];
        if (!hash_equals($setupKey, post_secret('clave_instalacion'))) {
            $errors[] = 'La clave de instalación no coincide con la de app/config.php.';
        }
        if (mb_strlen($name) < 3) {
            $errors[] = 'Escribe tu nombre.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Escribe un correo válido.';
        }
        if ($problem = password_problem($password, 10)) {
            $errors[] = $problem;
        }
        if ($password !== post_secret('password_confirmation')) {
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
    unset($_SESSION['edit_images']); // Volver al escritorio termina la edición de imágenes
    Orders::expireStale();
    $paid = "payment_status = 'aprobado' AND is_test_payment = 0"; // Los pagos de prueba no son ventas
    $paidAt = 'COALESCE(paid_at, created_at)';
    $today = date('Y-m-d 00:00:00');
    $week = date('Y-m-d 00:00:00', strtotime('-6 days'));
    $monthStart = date('Y-m-01 00:00:00');
    $sum = fn (string $since) => (float) db()->fetchColumn("SELECT COALESCE(SUM(total), 0) FROM orders WHERE $paid AND $paidAt >= ?", [$since]);

    // Ventas pagadas de los últimos 30 días agrupadas por día (en PHP, compatible con cualquier motor)
    $since = date('Y-m-d 00:00:00', strtotime('-29 days'));
    $byDay = [];
    for ($i = 29; $i >= 0; $i--) {
        $byDay[date('Y-m-d', strtotime("-$i days"))] = 0.0;
    }
    foreach (db()->fetchAll("SELECT $paidAt AS day, total FROM orders WHERE $paid AND $paidAt >= ?", [$since]) as $o) {
        $day = substr($o['day'], 0, 10);
        if (isset($byDay[$day])) {
            $byDay[$day] += (float) $o['total'];
        }
    }
    $ordersMonth = (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE $paid AND $paidAt >= ?", [$monthStart]);
    $salesMonth = $sum($monthStart);

    // Pendientes de configuración (lista compacta en el escritorio)
    $setup = [];
    $demo = (int) db()->fetchColumn("SELECT COUNT(*) FROM products WHERE is_active = 1 AND sku LIKE 'DEMO-%'");
    if ($demo) {
        $setup[] = ['icon' => 'alert', 'level' => 'warning', 'title' => "$demo productos de ejemplo visibles",
            'text' => 'Tienen referencia “DEMO-”. Cambia precios y fotos u ocúltalos antes de anunciar la tienda.',
            'links' => [['Servicios', '/admin/servicios/?q=DEMO-'], ['Productos', '/admin/productos/?q=DEMO-']]];
    }
    if ($pending = Variants::pendingNames()) {
        $setup[] = ['icon' => 'tag', 'level' => 'warning', 'title' => $pending === 1 ? '1 servicio tiene valores sin nombre' : "$pending servicios tienen valores sin nombre",
            'text' => 'Escribe a qué corresponde cada valor (zona, tamaño, cantidad…) para venderlos en línea, o elige “Desde el valor más bajo y se agenda valoración”.',
            'links' => [['Nombrar opciones', '/admin/servicios/?f_venta=nombres']]];
    }
    if (setting('wompi_enabled', '0') === '1' && ($problems = Wompi::problems())) {
        $setup[] = ['icon' => 'credit-card', 'level' => 'warning', 'title' => 'Wompi está activado, pero no puede cobrar',
            'text' => ucfirst(implode('; ', $problems)) . '.',
            'links' => [['Ver cómo corregirlo', '/admin/ajustes/#pagos']]];
    } elseif (Wompi::enabled() && Wompi::isSandbox()) {
        $setup[] = ['icon' => 'credit-card', 'level' => 'warning', 'title' => 'Wompi está en modo pruebas',
            'text' => 'Los clientes pueden terminar una compra sin que se cobre dinero real. Cambia a las llaves de producción antes de vender.',
            'links' => [['Configurar Wompi', '/admin/ajustes/#pagos']]];
    } elseif (!Wompi::enabled()) {
        $setup[] = ['icon' => 'credit-card', 'level' => 'info', 'title' => 'Pagos en línea desactivados',
            'text' => 'Activa Wompi para recibir tarjetas, PSE y Nequi. Mientras tanto se acepta transferencia y WhatsApp.',
            'links' => [['Configurar Wompi', '/admin/ajustes/#pagos']]];
    }
    if (!Mailer::hasAccount()) {
        $setup[] = ['icon' => 'mail', 'level' => 'warning', 'title' => 'El sitio no está enviando correos',
            'text' => 'Los clientes no reciben confirmaciones de pedido, códigos de ingreso ni enlaces para recuperar su contraseña. Quien instaló el sitio debe poner la cuenta y la contraseña del correo en el archivo .env del servidor.',
            'links' => []];
    } elseif (($mailError = (string) setting('last_mail_error')) !== '') {
        $setup[] = ['icon' => 'mail', 'level' => 'warning', 'title' => 'El último correo no se pudo enviar', 'text' => $mailError, 'links' => []];
    }
    if (setting('pay_transfer_enabled', '1') === '1' && !Orders::bankReady()) {
        $setup[] = ['icon' => 'credit-card', 'level' => 'warning', 'title' => 'Faltan los datos para transferencia',
            'text' => 'Mientras no haya un número de cuenta, la tienda no ofrece la transferencia bancaria.',
            'links' => [['Escribir los datos', '/admin/ajustes/#pagos']]];
    }
    $lastBackup = Backup::last();
    if (!$lastBackup || $lastBackup['time'] < time() - 3 * 86400) {
        $setup[] = ['icon' => 'alert', 'level' => 'warning', 'title' => $lastBackup ? 'La copia de seguridad está atrasada' : 'Todavía no hay copias de seguridad automáticas',
            'text' => 'La tarea programada (app/cron.php) guarda una copia de la base de datos cada día. ' . ($lastBackup ? 'La última es del ' . format_date(date('Y-m-d H:i:s', $lastBackup['time']), true) . '.' : 'Revisa que esté activa en el hosting.'),
            'links' => []];
    }
    // Envíos por zonas
    $activeZones = (int) db()->fetchColumn('SELECT COUNT(*) FROM shipping_zones WHERE is_active = 1');
    if (!$activeZones) {
        $setup[] = ['icon' => 'truck', 'level' => 'warning', 'title' => 'No hay zonas de envío activas',
            'text' => 'Todos los envíos se cobran con la tarifa fija de respaldo (' . money(setting('shipping_cost', 0)) . ').',
            'links' => [['Configurar envíos', '/admin/envios/']]];
    } elseif (!(int) db()->fetchColumn('SELECT COUNT(*) FROM shipping_zones WHERE is_active = 1 AND is_default = 1')) {
        $setup[] = ['icon' => 'truck', 'level' => 'warning', 'title' => 'Falta la zona de envío por defecto',
            'text' => 'Los municipios que no estén en ninguna zona no podrán cotizar el envío ni comprar con envío a domicilio.',
            'links' => [['Revisar zonas', '/admin/envios/']]];
    }
    if (trim((string) setting('orders_email', '')) === '') {
        $setup[] = ['icon' => 'inbox', 'level' => 'info', 'title' => 'Falta el correo que recibe los pedidos',
            'text' => 'Sin él, el consultorio no recibe aviso de las compras nuevas.',
            'links' => [['Ir a Notificaciones', '/admin/ajustes/#correos']]];
    }

    return view('admin/dashboard', [
        'stats' => [
            'sales_today' => $sum($today),
            'sales_week' => $sum($week),
            'sales_month' => $salesMonth,
            'orders_month' => $ordersMonth,
            'avg_ticket' => $ordersMonth ? $salesMonth / $ordersMonth : 0.0,
            'to_manage' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status IN ('nuevo', 'procesando')"),
            'new_orders' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status = 'nuevo'"),
            'unpaid' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE status IN ('nuevo', 'procesando') AND payment_status = 'pendiente'"),
            'new_customers' => (int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'customer' AND created_at >= ?", [$monthStart]),
            'customers' => (int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'customer'"),
            'messages' => (int) db()->fetchColumn('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0'),
            'reviews_pending' => Reviews::pendingCount(),
            'payment_issues' => (int) db()->fetchColumn('SELECT COUNT(*) FROM payment_transactions WHERE issue IS NOT NULL AND issue_resolved_at IS NULL'),
            'payments_pending' => (int) db()->fetchColumn("SELECT COUNT(*) FROM payment_transactions WHERE status = 'PENDING'"),
            'paid_no_guide' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE delivery_method = 'envio' AND payment_status = 'aprobado' AND tracking_number IS NULL AND status NOT IN ('cancelado', 'completado')"),
        ],
        'salesByDay' => $byDay,
        'setup' => $setup,
        'recentOrders' => db()->fetchAll('SELECT * FROM orders ORDER BY created_at DESC LIMIT 6'),
        'lowStock' => db()->fetchAll('SELECT id, name, stock, product_type, image FROM products WHERE is_active = 1 AND manage_stock = 1 AND stock <= ? ORDER BY stock ASC, name LIMIT 6', [(int) setting('low_stock_threshold', 3)]),
        'topProducts' => db()->fetchAll(
            "SELECT oi.product_name, SUM(oi.quantity) AS qty, SUM(oi.line_total) AS revenue
             FROM order_items oi JOIN orders o ON o.id = oi.order_id
             WHERE o.payment_status = 'aprobado' AND o.is_test_payment = 0 AND o.created_at >= ?
             GROUP BY oi.product_name ORDER BY qty DESC LIMIT 5",
            [date('Y-m-d 00:00:00', strtotime('-90 days'))]
        ),
        'meta' => ['title' => 'Escritorio'],
    ], 'admin/layout');
});

// ------------------------------------------------------------------ Pedidos
// Filtros del listado. "gestionar" agrupa los estados que requieren acción (nuevo + en preparación).
$orderFilters = function (bool $withStatus = true): array {
    $where = ['1 = 1'];
    $params = [];
    $status = (string) input('estado');
    if ($withStatus && $status === 'gestionar') {
        $where[] = "status IN ('nuevo', 'procesando')";
    } elseif ($withStatus && isset(Orders::STATUSES[$status])) {
        $where[] = 'status = :status';
        $params['status'] = $status;
    }
    if (input('guia') === 'pendiente') {
        $where[] = "delivery_method = 'envio' AND payment_status = 'aprobado' AND tracking_number IS NULL AND status NOT IN ('cancelado', 'completado')";
    }
    $pay = (string) input('pago');
    if (isset(Orders::PAYMENT_STATUSES[$pay])) {
        $where[] = 'payment_status = :pay';
        $params['pay'] = $pay;
    }
    $method = (string) input('metodo');
    if ($method === 'wompi') {
        $where[] = "(payment_method = 'wompi' OR paid_with = 'wompi')";
    } elseif (in_array($method, ['transferencia', 'contraentrega', 'whatsapp'], true)) {
        $where[] = "payment_method = :method AND (paid_with IS NULL OR paid_with <> 'wompi')";
        $params['method'] = $method;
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

    // Conteo por estado con los demás filtros aplicados (para las pestañas)
    [$whereNoStatus, $paramsNoStatus] = $orderFilters(false);
    $counts = array_column(db()->fetchAll("SELECT status, COUNT(*) AS n FROM orders WHERE $whereNoStatus GROUP BY status", $paramsNoStatus), 'n', 'status');

    return view('admin/orders/index', [
        'orders' => db()->fetchAll(
            "SELECT orders.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE order_items.order_id = orders.id) AS items_qty
             FROM orders WHERE $where ORDER BY created_at DESC LIMIT $perPage OFFSET " . (($page - 1) * $perPage),
            $params
        ),
        'counts' => array_map('intval', $counts),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'perPage' => $perPage,
        'meta' => ['title' => 'Pedidos'],
    ], 'admin/layout');
});

$router->get('/admin/pedidos/exportar/', function () use ($orderFilters) {
    Auth::requireAdmin();
    [$where, $params] = $orderFilters();
    Audit::log('exportar', 'Descargó los pedidos (CSV)');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pedidos-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea las tildes
    fputcsv($out, ['Pedido', 'Fecha', 'Cliente', 'Correo', 'Celular', 'Documento', 'Entrega', 'Dirección', 'Ciudad', 'Departamento', 'Subtotal', 'Descuento', 'Envío', 'Total', 'Cupón', 'Método de pago', 'Pagado con', 'Transacción', 'Pago de prueba', 'Estado del pago', 'Estado', 'Productos'], ';');
    // Anti inyección de fórmulas: una celda de texto que empiece por = + - @ tab o CR se antepone con apóstrofo
    $safe = fn ($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v;
    // Por bloques, con los artículos de todo el bloque en una sola consulta (antes: una consulta por pedido)
    $last = null;
    do {
        $page = db()->fetchAll("SELECT * FROM orders WHERE $where" . ($last !== null ? ' AND id < :last' : '') . ' ORDER BY id DESC LIMIT 500', $params + ($last !== null ? ['last' => $last] : []));
        $names = [];
        if ($page) {
            $ids = implode(',', array_map(fn ($o) => (int) $o['id'], $page));
            foreach (db()->fetchAll("SELECT order_id, quantity, product_name FROM order_items WHERE order_id IN ($ids) ORDER BY id") as $i) {
                $names[(int) $i['order_id']][] = $i['quantity'] . ' x ' . $i['product_name'];
            }
            $last = (int) end($page)['id'];
        }
        foreach ($page as $o) {
            $items = implode(' | ', $names[(int) $o['id']] ?? []);
            fputcsv($out, array_map($safe, [
                $o['order_number'], $o['created_at'], $o['customer_name'], $o['customer_email'], $o['customer_phone'], $o['customer_document'],
                $o['delivery_method'], $o['address'], $o['city'], $o['department'],
                (int) $o['subtotal'], (int) $o['discount'], (int) $o['shipping'], (int) $o['total'], $o['coupon_code'],
                Orders::paymentLabel($o['payment_method']), ['wompi' => 'Wompi', 'manual' => 'Aprobado a mano'][$o['paid_with']] ?? '', $o['payment_transaction_id'], (int) $o['is_test_payment'] ? 'Sí' : '', Orders::PAYMENT_STATUSES[$o['payment_status']] ?? $o['payment_status'],
                Orders::STATUSES[$o['status']] ?? $o['status'], $items,
            ]), ';');
        }
    } while (count($page) === 500);
    fclose($out);
    exit;
});

/** Datos comunes del detalle y de la hoja de impresión de un pedido. */
$orderData = function (int $id): array {
    $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$id]);
    if (!$order) {
        abort(404);
    }
    $items = db()->fetchAll(
        'SELECT oi.*, p.image, p.slug FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ? ORDER BY oi.id',
        [$id]
    );
    // Cliente registrado: por el usuario del pedido o por el mismo correo
    $customer = $order['user_id']
        ? db()->fetch("SELECT id, name, role FROM users WHERE id = ? AND role = 'customer'", [(int) $order['user_id']])
        : db()->fetch("SELECT id, name, role FROM users WHERE email = ? AND role = 'customer'", [$order['customer_email']]);
    return [$order, $items, $customer];
};

$router->get('/admin/pedidos/{id}/imprimir/', function ($p) use ($orderData) {
    Auth::requireAdmin();
    [$order, $items] = $orderData((int) $p['id']);
    return view('admin/orders/print', [
        'order' => $order,
        'items' => $items,
        'meta' => ['title' => 'Pedido ' . $order['order_number']],
    ], null);
});

$router->get('/admin/pedidos/{id}/', function ($p) use ($orderData) {
    Auth::requireAdmin();
    [$order, $items, $customer] = $orderData((int) $p['id']);
    return view('admin/orders/show', [
        'order' => $order,
        'items' => $items,
        'customer' => $customer,
        'customerOrders' => (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE customer_email = ? AND status <> 'cancelado'", [$order['customer_email']]),
        'transactions' => Wompi::transactions((int) $order['id']),
        'payBlock' => Orders::payBlock($order),
        'history' => db()->fetchAll('SELECT * FROM order_history WHERE order_id = ? ORDER BY created_at DESC, id DESC', [(int) $order['id']]),
        'shipOld' => (function () {
            $old = ($_SESSION['_old']['_form'] ?? '') === 'envio' ? $_SESSION['_old'] : [];
            if ($old) {
                unset($_SESSION['_old']);
            }
            return $old;
        })(),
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
    $changes = [];
    // Estados que la persona vio en pantalla: si mientras tanto cambiaron (p. ej. Wompi confirmó el pago), no se pisan
    $seenStatus = isset(Orders::STATUSES[(string) input('orig_status')]) ? (string) input('orig_status') : $order['status'];
    $seenPayment = isset(Orders::PAYMENT_STATUSES[(string) input('orig_payment_status')]) ? (string) input('orig_payment_status') : null;
    $originalStatus = $order['status'];

    if (isset(Orders::PAYMENT_STATUSES[$payment])) {
        try {
            if ($note = Orders::setPaymentStatus((int) $order['id'], $payment, $seenPayment, $admin['name'])) {
                $changes[] = $note;
            }
        } catch (UserFacingException $e) {
            flash('error', $e->getMessage());
            redirect('/admin/pedidos/' . $order['id'] . '/');
        }
        $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
    }
    if ($status === $seenStatus) {
        $status = $originalStatus; // No tocó el estado del pedido
    } elseif (isset(Orders::STATUSES[$status]) && $seenStatus !== $originalStatus) {
        flash('error', 'El pedido pasó a “' . Orders::STATUSES[$originalStatus] . '” mientras tenías abierta la página. Revísalo y vuelve a cambiar el estado si hace falta.');
        redirect('/admin/pedidos/' . $order['id'] . '/');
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
            // Correo en el idioma del pedido; el de "enviado" incluye transportadora, guía y enlace
            Orders::notifyStatus(db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]));
            $changes[] = 'cliente notificado por correo';
        }
    }
    // Las notas solo se tocan si el formulario las envía (los botones rápidos de estado no las incluyen)
    if (array_key_exists('admin_notes', $_POST)) {
        $notes = mb_substr(trim((string) input('admin_notes')), 0, 5000);
        if ($notes !== (string) $order['admin_notes']) {
            db()->update('orders', ['admin_notes' => $notes !== '' ? $notes : null, 'updated_at' => now()], 'id = :id', ['id' => $order['id']]);
        }
    }
    if ($changes) {
        Orders::history((int) $order['id'], 'Cambio de ' . implode(', ', $changes), $admin['name']);
    }
    flash('success', $changes ? 'Pedido actualizado: ' . implode(', ', $changes) . '.' : 'Pedido guardado.');
    redirect('/admin/pedidos/' . $order['id'] . '/');
});

// ------------------------------------------------------------------ Pagos con Wompi
$payOrder = function (int $id): array {
    $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$id]);
    if (!$order) {
        abort(404);
    }
    return $order;
};

// Activa el enlace de pago (48 h) y, si se pide, abre WhatsApp con el mensaje escrito
$router->post('/admin/pedidos/{id}/enlace-pago/', function ($p) use ($payOrder) {
    $admin = Auth::requireAdmin();
    Auth::verifyCsrf();
    $order = $payOrder((int) $p['id']);
    $back = '/admin/pedidos/' . $order['id'] . '/#pago';
    try {
        $order = Orders::activatePayLink($order, $admin['name']);
    } catch (UserFacingException $e) {
        flash('error', $e->getMessage());
        redirect($back);
    }
    $phone = Orders::customerWhatsapp($order);
    if (input('accion') === 'whatsapp' && $phone !== '') {
        redirect_external('https://wa.me/' . $phone . '?text=' . rawurlencode(Orders::customerMessage($order)));
    }
    flash('success', 'Enlace de pago activo hasta el ' . format_date($order['pay_expires_at'], true) . '.');
    redirect($back);
});

// Consulta el pago directamente en Wompi (opcional: con el ID que da el cliente o el panel de Wompi)
$router->post('/admin/pedidos/{id}/consultar-pago/', function ($p) use ($payOrder) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $order = $payOrder((int) $p['id']);
    $back = '/admin/pedidos/' . $order['id'] . '/#pago';
    if (!Wompi::enabled()) {
        flash('error', 'Wompi no está activo. Revísalo en Ajustes → Métodos de pago.');
        redirect($back);
    }
    $txId = trim((string) input('transaccion'));
    if ($txId !== '') {
        $tx = Wompi::fetchTransaction($txId);
        $target = $tx ? Wompi::applyTransaction($tx, 'consulta') : null;
        if (!$tx) {
            flash('error', 'Wompi no encontró esa transacción o no respondió. Revisa el ID e intenta de nuevo.');
        } elseif (!$target) {
            flash('error', 'Esa transacción no corresponde a ningún pedido de la tienda.');
        } elseif ((int) $target['id'] !== (int) $order['id']) {
            flash('error', 'Esa transacción es del pedido ' . $target['order_number'] . '. Se actualizó ese pedido.');
        } else {
            flash('success', 'Transacción consultada. Pago del pedido: ' . Orders::PAYMENT_STATUSES[$target['payment_status']] . '.');
        }
        redirect($back);
    }
    $found = Wompi::syncOrder($order);
    $now = $payOrder((int) $order['id']);
    match ($found) {
        true => flash('success', 'Consulta hecha en Wompi. Pago del pedido: ' . Orders::PAYMENT_STATUSES[$now['payment_status']] . '.'),
        false => flash('info', 'Wompi no tiene pagos nuevos para este pedido.'),
        default => flash('error', 'Wompi no respondió la consulta. El pedido no cambió; intenta de nuevo en unos minutos o escribe el ID de la transacción.'),
    };
    redirect($back);
});

// Filtros del historial de transacciones
$txFilters = function (): array {
    $where = ['1 = 1'];
    $params = [];
    $status = (string) input('estado');
    if ($status === 'revisar') {
        $where[] = 't.issue IS NOT NULL AND t.issue_resolved_at IS NULL';
    } elseif ($status === 'rechazadas') {
        $where[] = "t.status IN ('DECLINED', 'ERROR')";
    } elseif (isset(Wompi::STATUSES[$status])) {
        $where[] = 't.status = :status';
        $params['status'] = $status;
    }
    $env = (string) input('ambiente');
    if ($env === 'test' || $env === 'prod') {
        $where[] = 't.environment = :env';
        $params['env'] = $env;
    }
    $q = trim((string) input('q'));
    if ($q !== '') {
        $where[] = '(t.transaction_id LIKE :q1 OR t.reference LIKE :q2 OR o.customer_name LIKE :q3 OR o.customer_email LIKE :q4)';
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%", 'q4' => "%$q%"];
    }
    foreach (['desde' => ['>=', '00:00:00'], 'hasta' => ['<=', '23:59:59']] as $key => [$op, $time]) {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) input($key))) {
            $where[] = "t.created_at $op :$key";
            $params[$key] = input($key) . ' ' . $time;
        }
    }
    return [implode(' AND ', $where), $params];
};

$router->get('/admin/transacciones/', function () use ($txFilters) {
    Auth::requireAdmin();
    [$where, $params] = $txFilters();
    $from = "FROM payment_transactions t JOIN orders o ON o.id = t.order_id WHERE $where";
    $sum = db()->fetch("SELECT COUNT(*) AS n, COALESCE(SUM(CASE WHEN t.status = 'APPROVED' AND t.environment = 'prod' THEN t.amount_in_cents ELSE 0 END), 0) AS approved $from", $params);
    $perPage = 30;
    $pages = max(1, (int) ceil($sum['n'] / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/transactions', [
        'rows' => db()->fetchAll("SELECT t.*, o.order_number, o.customer_name, o.customer_email $from ORDER BY t.created_at DESC, t.id DESC LIMIT $perPage OFFSET " . (($page - 1) * $perPage), $params),
        'toReview' => (int) db()->fetchColumn('SELECT COUNT(*) FROM payment_transactions WHERE issue IS NOT NULL AND issue_resolved_at IS NULL'),
        'approved' => $sum['approved'] / 100,
        'total' => (int) $sum['n'],
        'page' => $page,
        'pages' => $pages,
        'perPage' => $perPage,
        'meta' => ['title' => 'Transacciones'],
    ], 'admin/layout');
});

$router->get('/admin/transacciones/exportar/', function () use ($txFilters) {
    Auth::requireAdmin();
    [$where, $params] = $txFilters();
    Audit::log('exportar', 'Descargó las transacciones (CSV)');
    $rows = db()->fetchAll("SELECT t.*, o.order_number, o.customer_name, o.customer_email FROM payment_transactions t JOIN orders o ON o.id = t.order_id WHERE $where ORDER BY t.created_at DESC, t.id DESC", $params);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="transacciones-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM para que Excel lea las tildes
    fputcsv($out, ['Fecha', 'Pedido', 'Cliente', 'Correo', 'Transacción', 'Referencia', 'Medio', 'Valor', 'Moneda', 'Estado', 'Mensaje', 'Aprobada el', 'Ambiente', 'Por revisar'], ';');
    $safe = fn ($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v;
    foreach ($rows as $t) {
        fputcsv($out, array_map($safe, [
            $t['created_at'], $t['order_number'], $t['customer_name'], $t['customer_email'], $t['transaction_id'], $t['reference'],
            Wompi::methodLabel($t['payment_method_type']), $t['amount_in_cents'] / 100, $t['currency'], Wompi::STATUSES[$t['status']] ?? $t['status'],
            $t['status_message'], $t['approved_at'], $t['environment'] === 'test' ? 'Pruebas' : 'Producción',
            $t['issue'] && !$t['issue_resolved_at'] ? Wompi::ISSUES[$t['issue']] ?? $t['issue'] : '',
        ]), ';');
    }
    fclose($out);
    exit;
});

$router->post('/admin/transacciones/{id}/revisada/', function ($p) {
    $admin = Auth::requireAdmin();
    Auth::verifyCsrf();
    $tx = db()->fetch('SELECT * FROM payment_transactions WHERE id = ?', [(int) $p['id']]);
    if (!$tx) {
        abort(404);
    }
    if ($tx['issue'] && !$tx['issue_resolved_at']) {
        db()->update('payment_transactions', ['issue_resolved_at' => now(), 'issue_resolved_by' => mb_substr($admin['name'], 0, 150)], 'id = :id', ['id' => (int) $tx['id']]);
        Orders::history((int) $tx['order_id'], 'Transacción ' . $tx['transaction_id'] . ' revisada (' . (Wompi::ISSUES[$tx['issue']] ?? $tx['issue']) . ')', $admin['name']);
        flash('success', 'Transacción marcada como revisada.');
    }
    redirect(input('volver') === 'pedido' ? '/admin/pedidos/' . $tx['order_id'] . '/#pago' : '/admin/transacciones/');
});

// ------------------------------------------------------------------ Clientes (rol customer)
$customerFilters = function (): array {
    $where = ["u.role = 'customer'"];
    $params = [];
    $q = trim((string) input('q'));
    if ($q !== '') {
        $where[] = '(u.name LIKE :q1 OR u.email LIKE :q2 OR u.phone LIKE :q3 OR u.document LIKE :q4)';
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%", 'q4' => "%$q%"];
    }
    $optIn = (string) input('ofertas');
    if ($optIn === 'si' || $optIn === 'no') {
        $where[] = 'u.marketing_opt_in = ' . ($optIn === 'si' ? '1' : '0');
    }
    if (input('compras') === 'si') {
        $where[] = '(COALESCE(a.n, 0) + COALESCE(g.n, 0)) > 0';
    }
    return [implode(' AND ', $where), $params];
};

/**
 * Clientes con sus totales: pedidos de su cuenta (a) más los que hizo como invitado con el mismo correo (g).
 * Son dos sumas agrupadas (cada pedido se lee una vez); unirlos con "OR" obligaba a comparar cada cliente con cada pedido.
 */
$customerQuery = function (string $where, string $orderBy = 'u.created_at DESC', string $limit = ''): string {
    $totals = "SUM(CASE WHEN status <> 'cancelado' THEN 1 ELSE 0 END) AS n,
               SUM(CASE WHEN payment_status = 'aprobado' AND is_test_payment = 0 THEN total ELSE 0 END) AS spent, MAX(created_at) AS last_order";
    return "SELECT u.id, u.name, u.email, u.phone, u.city, u.department, u.marketing_opt_in, u.marketing_opt_in_at, u.created_at, u.last_login_at,
                   COALESCE(a.n, 0) + COALESCE(g.n, 0) AS orders_count, COALESCE(a.spent, 0) + COALESCE(g.spent, 0) AS spent,
                   CASE WHEN a.last_order IS NULL OR g.last_order > a.last_order THEN g.last_order ELSE a.last_order END AS last_order
            FROM users u
            LEFT JOIN (SELECT user_id, $totals FROM orders WHERE user_id IS NOT NULL GROUP BY user_id) a ON a.user_id = u.id
            LEFT JOIN (SELECT customer_email, $totals FROM orders WHERE user_id IS NULL GROUP BY customer_email) g ON g.customer_email = u.email
            WHERE $where ORDER BY $orderBy $limit";
};

$router->get('/admin/clientes/', function () use ($customerFilters, $customerQuery) {
    Auth::requireAdmin();
    [$where, $params] = $customerFilters();
    // Orden por columna con lista blanca
    $sorts = ['nombre' => 'u.name', 'registro' => 'u.created_at', 'pedidos' => 'orders_count', 'total' => 'spent', 'ultimo' => 'last_order'];
    $sort = (string) input('orden');
    $dir = input('dir') === 'asc' ? 'ASC' : 'DESC';
    $orderBy = isset($sorts[$sort]) ? $sorts[$sort] . ' ' . $dir . ', u.id DESC' : 'u.created_at DESC';
    if (!isset($sorts[$sort])) {
        $sort = '';
    }

    $total = (int) db()->fetchColumn('SELECT COUNT(*) FROM (' . $customerQuery($where) . ') t', $params);
    $perPage = 30;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/customers/index', [
        'customers' => db()->fetchAll($customerQuery($where, $orderBy, 'LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage)), $params),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'perPage' => $perPage,
        'sort' => $sort,
        'dir' => strtolower($dir),
        'optInCount' => (int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'customer' AND marketing_opt_in = 1"),
        'meta' => ['title' => 'Clientes'],
    ], 'admin/layout');
});

// CSV de clientes que aceptaron recibir ofertas (Ley 1581: solo con consentimiento)
$router->get('/admin/clientes/exportar/', function () use ($customerQuery) {
    Auth::requireAdmin();
    $rows = db()->fetchAll($customerQuery("u.role = 'customer' AND u.marketing_opt_in = 1", 'u.name ASC'));
    Audit::log('exportar', 'Descargó los clientes que aceptan ofertas (CSV)');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="clientes-con-ofertas-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Nombre', 'Correo', 'Celular', 'Ciudad', 'Departamento', 'Aceptó ofertas el', 'Pedidos', 'Total comprado', 'Último pedido', 'Registrado el'], ';');
    $safe = fn ($v) => is_string($v) && $v !== '' && strpbrk($v[0], "=+-@\t\r") !== false ? "'" . $v : $v;
    foreach ($rows as $c) {
        fputcsv($out, array_map($safe, [
            $c['name'], $c['email'], $c['phone'], $c['city'], $c['department'], $c['marketing_opt_in_at'],
            (int) $c['orders_count'], (int) $c['spent'], $c['last_order'], $c['created_at'],
        ]), ';');
    }
    fclose($out);
    exit;
});

$findCustomer = function (int $id): array {
    $user = db()->fetch("SELECT * FROM users WHERE id = ? AND role = 'customer'", [$id]);
    if (!$user) {
        abort(404);
    }
    return $user;
};

$router->get('/admin/clientes/{id}/', function ($p) use ($findCustomer) {
    Auth::requireAdmin();
    $user = $findCustomer((int) $p['id']);
    $orders = db()->fetchAll(
        "SELECT o.*, (SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE order_items.order_id = o.id) AS items_qty
         FROM orders o WHERE o.user_id = ? OR (o.user_id IS NULL AND o.customer_email = ?) ORDER BY o.created_at DESC",
        [(int) $user['id'], $user['email']]
    );
    $old = ($_SESSION['_old']['_form'] ?? '') === 'cliente' ? $_SESSION['_old'] : [];
    unset($_SESSION['_old']);
    return view('admin/customers/show', [
        'user' => $user,
        'orders' => $orders,
        'old' => $old,
        'meta' => ['title' => $user['name'] ?: $user['email']],
    ], 'admin/layout');
});

// Editar datos de contacto del cliente. El rol NO se puede cambiar desde aquí.
$router->post('/admin/clientes/{id}/', function ($p) use ($findCustomer) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $user = $findCustomer((int) $p['id']);
    $fields = ['name' => ['Nombre', 150], 'phone' => ['Celular', 40], 'document' => ['Documento', 40], 'address' => ['Dirección', 255], 'city' => ['Ciudad', 100], 'department' => ['Departamento', 100]];
    $data = [];
    $errors = [];
    foreach ($fields as $key => [$label, $max]) {
        $value = trim((string) input($key));
        if (!mb_check_encoding($value, 'UTF-8')) {
            $errors[] = "“{$label}” tiene caracteres no válidos.";
            $value = '';
        } elseif (mb_strlen($value) > $max) {
            $errors[] = "“{$label}” admite máximo {$max} caracteres.";
        }
        $data[$key] = $value === '' && $key !== 'name' ? null : $value;
    }
    if (mb_strlen($data['name']) < 2) {
        $errors[] = 'Escribe el nombre del cliente.';
    }
    if ($errors) {
        remember_input();
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect('/admin/clientes/' . $user['id'] . '/#datos');
    }
    db()->update('users', $data + ['updated_at' => now()], "id = :id AND role = 'customer'", ['id' => (int) $user['id']]);
    Audit::log('cliente', 'Editó los datos de ' . $user['email']);
    flash('success', 'Datos del cliente actualizados.');
    redirect('/admin/clientes/' . $user['id'] . '/');
});

// ------------------------------------------------------------------ Inventario
$router->get('/admin/inventario/', function () {
    Auth::requireAdmin();
    $low = (int) setting('low_stock_threshold', 3);
    $where = ['manage_stock = 1'];
    $params = [];
    $estado = (string) input('estado');
    if ($estado === 'bajo') {
        $where[] = 'stock > 0 AND stock <= :low';
        $params['low'] = $low;
    } elseif ($estado === 'agotado') {
        $where[] = 'stock <= 0';
    } else {
        $estado = '';
    }
    $tipo = (string) input('tipo');
    if ($tipo === 'fisico' || $tipo === 'servicio') {
        $where[] = 'product_type = :tipo';
        $params['tipo'] = $tipo;
    } else {
        $tipo = '';
    }
    $q = trim((string) input('q'));
    if ($q !== '') {
        $where[] = '(name LIKE :q1 OR sku LIKE :q2 OR brand LIKE :q3)';
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%"];
    }
    $counts = db()->fetch(
        'SELECT COUNT(*) AS todos, SUM(CASE WHEN stock > 0 AND stock <= ? THEN 1 ELSE 0 END) AS bajo, SUM(CASE WHEN stock <= 0 THEN 1 ELSE 0 END) AS agotado
         FROM products WHERE manage_stock = 1',
        [$low]
    );
    $old = ($_SESSION['_old']['_form'] ?? '') === 'inventario' ? $_SESSION['_old'] : [];
    unset($_SESSION['_old']);
    $rowErrors = $_SESSION['_field_errors']['inventario'] ?? [];
    unset($_SESSION['_field_errors']);
    return view('admin/inventory', [
        'products' => db()->fetchAll(
            'SELECT id, product_type, name, sku, image, price, compare_price, stock, is_active FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY stock <= 0 DESC, stock <= ' . $low . ' DESC, name LIMIT 500',
            $params
        ),
        'untracked' => (int) db()->fetchColumn('SELECT COUNT(*) FROM products WHERE manage_stock = 0 AND parent_id IS NULL'),
        'counts' => array_map('intval', $counts ?: ['todos' => 0, 'bajo' => 0, 'agotado' => 0]),
        'low' => $low,
        'estado' => $estado,
        'tipo' => $tipo,
        'q' => $q,
        'old' => $old,
        'rowErrors' => $rowErrors,
        'meta' => ['title' => 'Inventario'],
    ], 'admin/layout');
});

// Guarda todas las existencias y precios modificados en un solo envío (todo o nada)
$router->post('/admin/inventario/', function () {
    $admin = Auth::requireAdmin();
    Auth::verifyCsrf();
    $back = '/admin/inventario/' . (preg_match('/^\?[A-Za-z0-9_=&%+\-]*$/', (string) input('_qs')) ? (string) input('_qs') : '');
    $stocks = input_array('stock');
    $prices = input_array('price');
    $origStocks = input_array('orig_stock');
    $origPrices = input_array('orig_price');

    // 1) Validación sin tocar la base: solo las filas que cambiaron
    $changes = [];
    $errors = [];
    foreach (array_slice(array_keys($origStocks), 0, 500) as $rawId) {
        $id = (int) $rawId;
        if ($id <= 0 || !isset($stocks[$rawId], $prices[$rawId], $origPrices[$rawId]) || !is_scalar($stocks[$rawId]) || !is_scalar($prices[$rawId])) {
            continue;
        }
        $stockRaw = trim((string) $stocks[$rawId]);
        $priceRaw = trim((string) $prices[$rawId]);
        $origStock = (int) $origStocks[$rawId];
        $origPrice = (float) $origPrices[$rawId];
        $rowError = null;
        if (!preg_match('/^-?\d+$/', $stockRaw)) {
            $rowError = 'Las existencias deben ser un número entero.';
        } elseif ((int) $stockRaw < 0) {
            $rowError = 'Las existencias no pueden ser negativas.';
        } elseif ((int) $stockRaw > 1000000) {
            $rowError = 'Las existencias son demasiado altas.';
        }
        $price = AdminCrud::parseMoney($priceRaw);
        if ($rowError === null && ($price === null || $price <= 0)) {
            $rowError = 'El precio debe ser mayor que $0.';
        } elseif ($rowError === null && $price > 9999999999) {
            $rowError = 'El precio supera el máximo permitido.';
        }
        if ($rowError !== null) {
            $errors[$id] = $rowError;
            continue;
        }
        $stock = (int) $stockRaw;
        if ($stock !== $origStock || abs($price - $origPrice) >= 0.005) {
            $changes[$id] = ['stock' => $stock, 'price' => $price, 'orig_stock' => $origStock, 'orig_price' => $origPrice];
        }
    }

    $fail = function (array $errors, string $summary, array $refresh = []) use ($back) {
        $data = $_POST;
        // Las filas que cambiaron mientras se editaba se muestran con el valor actual de la base
        foreach ($refresh as $id) {
            unset($data['stock'][$id], $data['price'][$id], $data['orig_stock'][$id], $data['orig_price'][$id]);
        }
        $_POST = $data;
        remember_input();
        $_SESSION['_field_errors'] = ['inventario' => $errors];
        flash('error', $summary);
        redirect($back);
    };

    if ($errors) {
        $fail($errors, 'No se guardó ningún cambio: corrige ' . (count($errors) === 1 ? 'la fila marcada' : 'las ' . count($errors) . ' filas marcadas') . ' en rojo.');
    }
    if (!$changes) {
        flash('success', 'No había cambios para guardar.');
        redirect($back);
    }

    // 2) Transacción: bloquea las filas, verifica que nadie las cambió y guarda todo junto
    $conflicts = [];
    try {
        db()->transaction(function () use ($changes, &$conflicts, &$errors) {
            foreach ($changes as $id => $c) {
                $row = db()->fetch('SELECT id, name, stock, price, compare_price, manage_stock FROM products WHERE id = ? FOR UPDATE', [$id]);
                if (!$row || !(int) $row['manage_stock']) {
                    $errors[$id] = 'Este producto ya no controla inventario o fue eliminado.';
                    continue;
                }
                if ($c['stock'] !== $c['orig_stock'] && (int) $row['stock'] !== $c['orig_stock']) {
                    $conflicts[] = $id;
                    $errors[$id] = 'Mientras editabas cambiaron las existencias (ahora hay ' . (int) $row['stock'] . '). Revisa y vuelve a guardar.';
                    continue;
                }
                if ($row['compare_price'] !== null && (float) $row['compare_price'] <= $c['price']) {
                    $errors[$id] = 'El precio debe ser menor que el “precio antes” (' . money($row['compare_price']) . '). Cámbialo en la ficha del producto.';
                    continue;
                }
                $data = ['updated_at' => now()];
                if ($c['stock'] !== $c['orig_stock']) {
                    $data['stock'] = $c['stock'];
                }
                if (abs($c['price'] - $c['orig_price']) >= 0.005) {
                    $data['price'] = $c['price'];
                }
                db()->update('products', $data, 'id = :id', ['id' => $id]);
            }
            if ($errors) {
                throw new RuntimeException('inventario');
            }
        });
    } catch (RuntimeException $e) {
        if ($e->getMessage() !== 'inventario') {
            throw $e;
        }
        $fail($errors, 'No se guardó ningún cambio: revisa las filas marcadas en rojo.', $conflicts);
    }
    $n = count($changes);
    Audit::log('inventario', 'Cambió existencias o precios de ' . $n . ' producto(s): ' . implode(', ', array_map(fn ($id, $c) => '#' . $id . ' ' . money($c['price']) . ' × ' . $c['stock'], array_keys($changes), $changes)));
    flash('success', $n === 1 ? 'Se actualizó 1 producto.' : "Se actualizaron $n productos.");
    redirect($back);
});

// Enlaces antiguos de "Clientes y administradores"
$router->get('/admin/usuarios/', function () {
    Auth::requireAdmin();
    redirect('/admin/clientes/');
});
$router->get('/admin/usuarios/{id}/editar/', function ($p) {
    Auth::requireAdmin();
    $role = db()->fetchColumn('SELECT role FROM users WHERE id = ?', [(int) $p['id']]);
    redirect($role === 'admin' ? '/admin/administradores/' . (int) $p['id'] . '/editar/' : '/admin/clientes/' . (int) $p['id'] . '/');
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
        'total' => $total,
        'perPage' => $perPage,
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
    Audit::log('mensaje', 'Eliminó el mensaje #' . (int) $p['id']);
    flash('success', 'Mensaje eliminado.');
    redirect('/admin/mensajes/');
});

// ------------------------------------------------------------------ Ajustes
$settingsFields = require APP_PATH . '/admin/settings.php';

$router->get('/admin/ajustes/', function () use ($settingsFields) {
    Auth::requireAdmin();
    // Los grupos con 'page' se editan en su propia pantalla (p. ej. los de envío en /admin/envios/)
    return view('admin/settings', ['groups' => array_filter($settingsFields, fn ($g) => empty($g['page'])), 'meta' => ['title' => 'Ajustes']], 'admin/layout');
});

/** Guarda los ajustes de las pestañas de /admin/ajustes/ o, con $page, los de esa pantalla. */
$saveSettings = function (?string $page = null) use ($settingsFields): void {
    $before = array_column(db()->fetchAll('SELECT setting_key, setting_value FROM settings'), 'setting_value', 'setting_key');
    $labels = [];
    foreach ($settingsFields as $group) {
        if (($group['page'] ?? null) !== $page) {
            continue;
        }
        foreach ($group['fields'] as $key => $field) {
            $labels[$key] = $field['label'];
            $type = $field['type'] ?? 'text';
            if (Wompi::envName($key)) {
                continue; // Viene de una variable de entorno: el campo está bloqueado
            }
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
    // Queda registrado QUÉ se cambió y quién; nunca el valor (puede ser una clave)
    $changed = [];
    foreach (db()->fetchAll('SELECT setting_key, setting_value FROM settings') as $row) {
        if (isset($labels[$row['setting_key']]) && ($before[$row['setting_key']] ?? null) !== $row['setting_value']) {
            $changed[] = $labels[$row['setting_key']];
        }
    }
    if ($changed) {
        Audit::log('ajustes', 'Cambió: ' . implode(', ', $changed));
    }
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

// ------------------------------------------------------------------ Envíos (zonas y tarifas)
/** Texto de un lugar: "Rionegro (Antioquia)" o "Todo Antioquia". */
$placeLabel = function (array $pl, bool $withDept = true): string {
    $dept = Shipping::departmentName($pl['department_code']) ?? $pl['department_code'];
    if ($pl['municipality_code'] === null || $pl['municipality_code'] === '') {
        return 'Todo ' . $dept;
    }
    return (Shipping::cityName($pl['municipality_code']) ?? $pl['municipality_code']) . ($withDept ? ' (' . $dept . ')' : '');
};

/** Resumen legible de los lugares de una zona: "8 municipios de Antioquia", "todo Antioquia", "resto del país". */
$zoneSummary = function (array $places, bool $isDefault) use ($placeLabel): string {
    $whole = [];
    $byDept = [];
    foreach ($places as $pl) {
        if ($pl['municipality_code'] === null) {
            $whole[] = 'todo ' . (Shipping::departmentName($pl['department_code']) ?? $pl['department_code']);
        } else {
            $byDept[$pl['department_code']][] = $pl;
        }
    }
    $parts = $whole;
    $muniCount = array_sum(array_map('count', $byDept));
    if ($muniCount > 0 && $muniCount <= 3) {
        foreach ($byDept as $list) {
            foreach ($list as $pl) {
                $parts[] = $placeLabel($pl, false);
            }
        }
    } elseif ($muniCount > 3) {
        $parts[] = count($byDept) === 1
            ? $muniCount . ' municipios de ' . Shipping::departmentName((string) array_key_first($byDept))
            : $muniCount . ' municipios en ' . count($byDept) . ' departamentos';
    }
    if ($isDefault) {
        $parts[] = 'resto del país';
    }
    return $parts ? ucfirst(implode(' · ', $parts)) : 'Sin lugares';
};

$zoneFreeText = function (array $z): string {
    return match ($z['free_mode']) {
        'never' => 'Nunca',
        'custom' => 'Desde ' . money($z['free_from']),
        default => (float) setting('free_shipping_threshold', 0) > 0 ? 'Desde ' . money(setting('free_shipping_threshold', 0)) . ' (general)' : 'Nunca (umbral general en $0)',
    };
};

$router->get('/admin/envios/', function () use ($zoneSummary, $zoneFreeText, $settingsFields, $placeLabel) {
    Auth::requireAdmin();
    $zones = db()->fetchAll('SELECT * FROM shipping_zones ORDER BY sort_order, id');
    $places = [];
    foreach (db()->fetchAll('SELECT zone_id, department_code, municipality_code FROM shipping_zone_places ORDER BY department_code, municipality_code') as $pl) {
        $places[(int) $pl['zone_id']][] = $pl;
    }
    foreach ($zones as &$z) {
        $zp = $places[(int) $z['id']] ?? [];
        $z['summary'] = $zoneSummary($zp, (bool) (int) $z['is_default']);
        $z['places_title'] = implode(', ', array_map($placeLabel, array_slice($zp, 0, 40))) . (count($zp) > 40 ? '…' : '');
        $z['free_text'] = $zoneFreeText($z);
        $z['eta'] = Shipping::etaText((int) $z['eta_min_days'], (int) $z['eta_max_days']);
    }
    unset($z);

    // Probador "¿Cuánto cuesta enviar a…?" (GET, sin guardar nada)
    $test = null;
    $tDept = (string) input('probar_dep');
    $tCity = trim((string) input('probar_ciudad'));
    if ($tDept !== '' || $tCity !== '') {
        $value = AdminCrud::parseMoney((string) input('probar_valor')) ?? 0.0;
        $grams = max(0, min(100000, (int) input('probar_peso')));
        [$dc, $cc] = Shipping::resolve($tDept, $tCity);
        $test = [
            'quote' => Shipping::quote($tDept, $tCity, (float) $value, $grams),
            'dept' => Shipping::departmentName($dc), 'city' => Shipping::cityName($cc),
            'value' => (float) $value, 'grams' => $grams,
        ];
    }
    $activeZones = array_filter($zones, fn ($z) => (int) $z['is_active']);
    return view('admin/shipping/index', [
        'zones' => $zones,
        'hasActive' => (bool) $activeZones,
        'hasDefault' => (bool) array_filter($activeZones, fn ($z) => (int) $z['is_default']),
        'departments' => Shipping::departments(),
        'testCities' => $tDept !== '' ? Shipping::cities($tDept) : [],
        'test' => $test,
        'settingsGroup' => $settingsFields['envios'] ?? ['fields' => []],
        'meta' => ['title' => 'Envíos'],
    ], 'admin/layout');
});

$router->post('/admin/envios/ajustes/', function () use ($saveSettings) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $saveSettings('envios');
    flash('success', 'Ajustes de envío guardados.');
    redirect('/admin/envios/#ajustes-envio');
});

/** Lee y valida el formulario de una zona. Devuelve [datos, lugares, errores, avisos]. */
$zoneFromPost = function (?int $id): array {
    $errors = [];
    $notices = [];
    $name = trim((string) input('name'));
    if ($name === '' || mb_strlen($name) > 120) {
        $errors['name'] = 'Escribe un nombre para la zona (máximo 120 caracteres).';
    }
    $description = trim((string) input('description'));
    if (mb_strlen($description) > 255) {
        $errors['description'] = 'La descripción admite máximo 255 caracteres.';
    }
    $carrierKey = (string) input('carrier');
    $carrier = $carrierKey === '' ? null : (Shipping::CARRIERS[$carrierKey]['name'] ?? null);
    if ($carrierKey !== '' && $carrier === null) {
        $errors['carrier'] = 'Elige una transportadora de la lista.';
    }
    $money = function (string $key, string $label, bool $nullable = false) use (&$errors): ?float {
        $raw = trim((string) input($key));
        if ($raw === '') {
            return $nullable ? null : 0.0;
        }
        $v = AdminCrud::parseMoney($raw);
        if ($v === null || $v < 0 || $v > 99999999) {
            $errors[$key] = "“{$label}” debe ser un valor en pesos igual o mayor que 0.";
            return 0.0;
        }
        return $v;
    };
    $baseCost = $money('base_cost', 'Costo base');
    $extraKg = $money('extra_per_kg', 'Kilo adicional');
    $freeMode = (string) input('free_mode');
    if (!in_array($freeMode, ['global', 'custom', 'never'], true)) {
        $errors['free_mode'] = 'Elige cuándo es gratis el envío.';
        $freeMode = 'global';
    }
    $freeFrom = $money('free_from', 'Gratis desde', true);
    if ($freeMode === 'custom' && (!$freeFrom || $freeFrom <= 0)) {
        $errors['free_from'] = 'Escribe desde qué valor de compra es gratis el envío en esta zona.';
    }
    $int = function (string $key, int $min, int $max, string $label) use (&$errors): int {
        $raw = trim((string) input($key));
        if (!preg_match('/^\d+$/', $raw) || (int) $raw < $min || (int) $raw > $max) {
            $errors[$key] = "“{$label}” debe ser un número entre {$min} y {$max}.";
            return $min;
        }
        return (int) $raw;
    };
    $etaMin = $int('eta_min_days', 0, 60, 'Días mínimos');
    $etaMax = $int('eta_max_days', 0, 60, 'Días máximos');
    if (!isset($errors['eta_min_days'], $errors['eta_max_days']) && $etaMin > $etaMax) {
        $errors['eta_max_days'] = 'Los días máximos deben ser iguales o mayores que los mínimos.';
    }
    $sortRaw = trim((string) input('sort_order'));
    $sort = preg_match('/^-?\d{1,6}$/', $sortRaw) ? (int) $sortRaw : 0;
    $isDefault = !empty($_POST['is_default']) ? 1 : 0;

    // Lugares: casillas/chips "lugares[]" (código de 2 dígitos = todo el departamento, 5 = municipio)
    $codes = [];
    foreach (input_array('lugares') as $raw) {
        $raw = is_string($raw) ? trim($raw) : '';
        if (preg_match('/^\d{2}$/', $raw) && Shipping::departmentName($raw) !== null) {
            $codes[$raw] = ['department_code' => $raw, 'municipality_code' => null];
        } elseif (preg_match('/^\d{5}$/', $raw) && Shipping::cityName($raw) !== null) {
            $codes[$raw] = ['department_code' => substr($raw, 0, 2), 'municipality_code' => $raw];
        } elseif ($raw !== '') {
            $errors['lugares'] = 'Hay un lugar con un código que no existe (' . $raw . '). Quítalo y vuelve a agregarlo.';
        }
    }
    // Agregar sin JS: departamento + "todo" o nombres de municipios separados por coma
    $addDept = (string) input('agregar_dep');
    if ($addDept !== '') {
        if (Shipping::departmentName($addDept) === null) {
            $errors['lugares'] = 'Elige un departamento válido.';
        } elseif (!empty($_POST['agregar_todo'])) {
            $codes[$addDept] = ['department_code' => $addDept, 'municipality_code' => null];
        } else {
            $unknown = [];
            foreach (preg_split('/[,;\n]+/', (string) input('agregar_municipios')) as $cityName) {
                $cityName = trim($cityName);
                if ($cityName === '') {
                    continue;
                }
                [, $cc] = Shipping::resolve($addDept, $cityName);
                if ($cc === null) {
                    $unknown[] = $cityName;
                } else {
                    $codes[$cc] = ['department_code' => substr($cc, 0, 2), 'municipality_code' => $cc];
                }
            }
            if ($unknown) {
                $errors['lugares'] = 'No encontramos en ' . Shipping::departmentName($addDept) . ': ' . implode(', ', $unknown) . '. Revisa la ortografía.';
            }
        }
    }
    // Un municipio sobra si su departamento completo ya está en esta zona
    foreach ($codes as $code => $pl) {
        if ($pl['municipality_code'] !== null && isset($codes[$pl['department_code']])) {
            unset($codes[$code]);
            $notices[] = (Shipping::cityName($code) ?? $code) . ' ya está incluido en “todo ' . Shipping::departmentName($pl['department_code']) . '”.';
        }
    }
    if (!$codes && !$isDefault) {
        $errors['lugares'] ??= 'Agrega al menos un lugar, o marca la zona como “zona por defecto (resto del país)”.';
    }
    // Ningún lugar puede estar en dos zonas (la base no lo impide para departamentos completos)
    foreach ($codes as $pl) {
        $other = $pl['municipality_code'] !== null
            ? db()->fetch('SELECT z.id, z.name FROM shipping_zone_places pl JOIN shipping_zones z ON z.id = pl.zone_id WHERE pl.municipality_code = ? AND pl.zone_id <> ?', [$pl['municipality_code'], (int) $id])
            : db()->fetch('SELECT z.id, z.name FROM shipping_zone_places pl JOIN shipping_zones z ON z.id = pl.zone_id WHERE pl.department_code = ? AND pl.municipality_code IS NULL AND pl.zone_id <> ?', [$pl['department_code'], (int) $id]);
        if ($other) {
            $label = $pl['municipality_code'] !== null ? Shipping::cityName($pl['municipality_code']) : 'Todo ' . Shipping::departmentName($pl['department_code']);
            $errors['lugares'] = $label . ' ya está en la zona “' . $other['name'] . '”. Quítalo de esa zona primero o elige otro lugar.';
            break;
        }
    }
    if ($isDefault) {
        $otherDefault = db()->fetch('SELECT id, name FROM shipping_zones WHERE is_default = 1 AND id <> ?', [(int) $id]);
        if ($otherDefault) {
            $errors['is_default'] = '“' . $otherDefault['name'] . '” ya es la zona por defecto. Solo puede haber una: desmárcala allí primero.';
        }
    }
    $data = [
        'name' => mb_substr($name, 0, 120), 'description' => $description !== '' ? mb_substr($description, 0, 255) : null, 'carrier' => $carrier,
        'base_cost' => $baseCost, 'extra_per_kg' => $extraKg, 'free_mode' => $freeMode, 'free_from' => $freeMode === 'custom' ? $freeFrom : null,
        'eta_min_days' => $etaMin, 'eta_max_days' => $etaMax, 'cod_available' => !empty($_POST['cod_available']) ? 1 : 0,
        'is_default' => $isDefault, 'is_active' => !empty($_POST['is_active']) ? 1 : 0, 'sort_order' => $sort,
    ];
    return [$data, array_values($codes), $errors, $notices];
};

$zoneForm = function (?int $id) use ($placeLabel) {
    $zone = $id ? db()->fetch('SELECT * FROM shipping_zones WHERE id = ?', [$id]) : null;
    if ($id && !$zone) {
        abort(404);
    }
    $old = ($_SESSION['_old']['_form'] ?? '') === 'zona' ? $_SESSION['_old'] : null;
    unset($_SESSION['_old']);
    $errors = $_SESSION['_field_errors'] ?? [];
    unset($_SESSION['_field_errors']);
    // Lugares a mostrar: los enviados en un intento fallido o los guardados
    if ($old !== null) {
        $places = [];
        foreach ((array) ($old['lugares'] ?? []) as $code) {
            $code = (string) $code;
            if (preg_match('/^\d{2}$/', $code) && Shipping::departmentName($code)) {
                $places[] = ['department_code' => $code, 'municipality_code' => null];
            } elseif (preg_match('/^\d{5}$/', $code) && Shipping::cityName($code)) {
                $places[] = ['department_code' => substr($code, 0, 2), 'municipality_code' => $code];
            }
        }
    } else {
        $places = $zone ? db()->fetchAll('SELECT department_code, municipality_code FROM shipping_zone_places WHERE zone_id = ? ORDER BY department_code, municipality_code IS NOT NULL, municipality_code', [$id]) : [];
    }
    foreach ($places as &$pl) {
        $pl['code'] = $pl['municipality_code'] ?? $pl['department_code'];
        $pl['label'] = $placeLabel($pl);
    }
    unset($pl);
    // Lugares que ya usan las demás zonas (para avisar en el selector)
    $taken = [];
    foreach (db()->fetchAll('SELECT pl.department_code, pl.municipality_code, z.name FROM shipping_zone_places pl JOIN shipping_zones z ON z.id = pl.zone_id WHERE pl.zone_id <> ?', [(int) $id]) as $t) {
        $taken[$t['municipality_code'] ?? $t['department_code']] = $t['name'];
    }
    return view('admin/shipping/form', [
        'zone' => $zone,
        'old' => $old,
        'errors' => $errors,
        'places' => $places,
        'taken' => $taken,
        'departments' => Shipping::departments(),
        'meta' => ['title' => $zone ? 'Editar zona de envío' : 'Nueva zona de envío'],
    ], 'admin/layout');
};

$zoneSave = function (?int $id) use ($zoneFromPost) {
    if ($id && !db()->fetch('SELECT id FROM shipping_zones WHERE id = ?', [$id])) {
        abort(404);
    }
    [$data, $places, $errors, $notices] = $zoneFromPost($id);
    $back = $id ? '/admin/envios/' . $id . '/editar/' : '/admin/envios/nueva/';
    if ($errors) {
        // Conserva lo escrito, incluidos los lugares agregados sin JS
        $_POST['lugares'] = array_map(fn ($pl) => $pl['municipality_code'] ?? $pl['department_code'], $places);
        remember_input();
        $_SESSION['_field_errors'] = $errors;
        flash('error', count($errors) === 1 ? 'No se guardó: ' . reset($errors) : 'No se guardó: revisa los ' . count($errors) . ' campos marcados en rojo.');
        redirect($back);
    }
    try {
        $id = db()->transaction(function () use ($id, $data, $places) {
            if ($id) {
                db()->update('shipping_zones', $data, 'id = :id', ['id' => $id]);
                db()->delete('shipping_zone_places', 'zone_id = :id', ['id' => $id]);
            } else {
                $id = db()->insert('shipping_zones', $data);
            }
            foreach ($places as $pl) {
                db()->insert('shipping_zone_places', ['zone_id' => $id, 'department_code' => $pl['department_code'], 'municipality_code' => $pl['municipality_code']]);
            }
            return $id;
        });
    } catch (PDOException $e) {
        // Carrera con otra edición simultánea (clave única de municipio)
        remember_input();
        flash('error', 'No se guardó: uno de los municipios acaba de asignarse a otra zona. Recarga y revisa.');
        redirect($back);
    }
    foreach ($notices as $n) {
        flash('success', $n);
    }
    flash('success', 'Zona “' . $data['name'] . '” guardada.');
    redirect(input('_continuar') === '1' ? '/admin/envios/' . $id . '/editar/' : '/admin/envios/');
};

$router->get('/admin/envios/nueva/', function () use ($zoneForm) {
    Auth::requireAdmin();
    return $zoneForm(null);
});
$router->post('/admin/envios/nueva/', function () use ($zoneSave) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $zoneSave(null);
});
$router->get('/admin/envios/{id}/editar/', function ($p) use ($zoneForm) {
    Auth::requireAdmin();
    return $zoneForm((int) $p['id']);
});
$router->post('/admin/envios/{id}/editar/', function ($p) use ($zoneSave) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $zoneSave((int) $p['id']);
});
$router->post('/admin/envios/{id}/alternar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $zone = db()->fetch('SELECT id, name, is_active FROM shipping_zones WHERE id = ?', [(int) $p['id']]);
    if (!$zone) {
        abort(404);
    }
    $value = (int) $zone['is_active'] ? 0 : 1;
    db()->update('shipping_zones', ['is_active' => $value], 'id = :id', ['id' => (int) $zone['id']]);
    $message = 'Zona “' . $zone['name'] . '”: ' . ($value ? 'activa' : 'desactivada') . '.';
    if (wants_json()) {
        json_response(['ok' => true, 'value' => $value, 'message' => $message]);
    }
    flash('success', $message);
    redirect('/admin/envios/');
});
$router->post('/admin/envios/{id}/eliminar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $zone = db()->fetch('SELECT id, name FROM shipping_zones WHERE id = ?', [(int) $p['id']]);
    if (!$zone) {
        abort(404);
    }
    db()->transaction(function () use ($zone) {
        db()->delete('shipping_zone_places', 'zone_id = :id', ['id' => (int) $zone['id']]);
        db()->delete('shipping_zones', 'id = :id', ['id' => (int) $zone['id']]);
    });
    flash('success', 'Zona “' . $zone['name'] . '” eliminada. Los pedidos anteriores conservan el nombre de la zona.');
    redirect('/admin/envios/');
});

// ------------------------------------------------------------------ Guía de envío de un pedido
$router->post('/admin/pedidos/{id}/envio/', function ($p) {
    $admin = Auth::requireAdmin();
    Auth::verifyCsrf();
    $id = (int) $p['id'];
    $key = (string) input('transportadora');
    $carrier = $key === 'otra' ? trim((string) input('transportadora_otra')) : (Shipping::CARRIERS[$key]['name'] ?? '');
    try {
        Orders::registerShipment($id, $carrier, (string) input('guia'), (string) input('rastreo'), $admin['name'], !empty($_POST['notificar']));
        flash('success', 'Envío registrado' . (!empty($_POST['notificar']) ? ' y cliente notificado por correo.' : '.'));
    } catch (UserFacingException $e) {
        $_POST['_form'] = 'envio';
        remember_input();
        flash('error', 'No se registró el envío: ' . $e->getMessage());
        redirect('/admin/pedidos/' . $id . '/#envio');
    }
    redirect('/admin/pedidos/' . $id . '/');
});

// ------------------------------------------------------------------ Reseñas de productos
$reviewBack = function (): never {
    AdminCrud::redirectBack('/admin/resenas/');
};

$router->get('/admin/resenas/', function () {
    Auth::requireAdmin();
    $estado = (string) input('estado', 'pendiente');
    if ($estado !== 'todas' && !isset(Reviews::STATUSES[$estado])) {
        $estado = 'pendiente';
    }
    $where = ['1 = 1'];
    $params = [];
    $productId = (int) input('producto');
    $product = $productId ? db()->fetch('SELECT id, name, product_type FROM products WHERE id = ?', [$productId]) : null;
    if ($product) {
        $where[] = 'r.product_id = :pid';
        $params['pid'] = $productId;
    }
    $q = trim((string) input('q'));
    if ($q !== '') {
        $where[] = '(r.author_name LIKE :q1 OR r.comment LIKE :q2 OR r.title LIKE :q3 OR p.name LIKE :q4)';
        $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%", 'q4' => "%$q%"];
    }
    $base = ' FROM product_reviews r JOIN products p ON p.id = r.product_id WHERE ' . implode(' AND ', $where);
    $counts = array_map('intval', array_column(db()->fetchAll('SELECT r.status, COUNT(*) AS n' . $base . ' GROUP BY r.status', $params), 'n', 'status'));
    if ($estado !== 'todas') {
        $base .= ' AND r.status = :st';
        $params['st'] = $estado;
    }
    $total = (int) db()->fetchColumn('SELECT COUNT(*)' . $base, $params);
    $perPage = 20;
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/reviews/index', [
        'reviews' => db()->fetchAll(
            'SELECT r.*, p.name AS product_name, p.slug AS product_slug, p.product_type, p.image AS product_image, p.rating_avg, p.rating_count'
            . $base . ' ORDER BY r.created_at DESC, r.id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage),
            $params
        ),
        'counts' => $counts,
        'estado' => $estado,
        'product' => $product,
        'q' => $q,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'perPage' => $perPage,
        'meta' => ['title' => 'Reseñas'],
    ], 'admin/layout');
});

$router->post('/admin/resenas/lote/', function () use ($reviewBack) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', input_array('ids')), fn ($i) => $i > 0))), 0, 200);
    $action = (string) input('accion');
    $map = ['aprobar' => 'aprobada', 'rechazar' => 'rechazada', 'pendiente' => 'pendiente'];
    if (!$ids || (!isset($map[$action]) && $action !== 'eliminar')) {
        flash('error', !$ids ? 'Selecciona al menos una reseña.' : 'Elige una acción válida.');
        $reviewBack();
    }
    $n = 0;
    foreach ($ids as $id) {
        $ok = $action === 'eliminar' ? Reviews::delete($id) : Reviews::setStatus($id, $map[$action]);
        $n += $ok ? 1 : 0;
    }
    $verbs = ['aprobar' => 'aprobada', 'rechazar' => 'rechazada', 'pendiente' => 'devuelta a pendientes', 'eliminar' => 'eliminada'];
    $verb = $verbs[$action];
    flash('success', $n === 1 ? "1 reseña $verb." : $n . ' reseñas ' . str_replace(['aprobada', 'rechazada', 'devuelta', 'eliminada'], ['aprobadas', 'rechazadas', 'devueltas', 'eliminadas'], $verb) . '.');
    $reviewBack();
});

$router->post('/admin/resenas/{id}/estado/', function ($p) use ($reviewBack) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $status = (string) input('estado');
    if (!Reviews::setStatus((int) $p['id'], $status)) {
        flash('error', 'No se encontró la reseña o el estado no es válido.');
    } else {
        flash('success', 'Reseña ' . mb_strtolower(Reviews::STATUSES[$status]) . '.');
    }
    $reviewBack();
});

$router->post('/admin/resenas/{id}/responder/', function ($p) use ($reviewBack) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $id = (int) $p['id'];
    if (!db()->fetchColumn('SELECT COUNT(*) FROM product_reviews WHERE id = ?', [$id])) {
        abort(404);
    }
    $text = trim((string) input('respuesta'));
    if (mb_strlen($text) > 2000) {
        flash('error', 'La respuesta admite máximo 2.000 caracteres.');
        $reviewBack();
    }
    Reviews::reply($id, $text);
    flash('success', $text === '' ? 'Respuesta quitada.' : 'Respuesta publicada debajo de la reseña.');
    $reviewBack();
});

$router->post('/admin/resenas/{id}/eliminar/', function ($p) use ($reviewBack) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $ok = Reviews::delete((int) $p['id']);
    flash($ok ? 'success' : 'error', $ok ? 'Reseña eliminada.' : 'No se encontró la reseña.');
    $reviewBack();
});

// ------------------------------------------------------------------ Ofertas (productos y servicios rebajados)
$router->get('/admin/ofertas/', function () {
    Auth::requireAdmin();
    $rows = db()->fetchAll(
        'SELECT id, product_type, name, sku, image, price, sale_price, sale_starts_at, sale_ends_at, is_active FROM products
         WHERE sale_price IS NOT NULL ORDER BY (sale_ends_at IS NULL), sale_ends_at, name'
    );
    $groups = ['vigente' => [], 'programada' => [], 'vencida' => [], 'ninguna' => []];
    foreach ($rows as $r) {
        $groups[AdminCrud::offerState($r)][] = $r;
    }
    return view('admin/offers', ['groups' => $groups, 'meta' => ['title' => 'Ofertas']], 'admin/layout');
});

$router->post('/admin/ofertas/{id}/quitar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $row = db()->fetch('SELECT id, name FROM products WHERE id = ?', [(int) $p['id']]);
    if (!$row) {
        abort(404);
    }
    db()->update('products', ['sale_price' => null, 'sale_starts_at' => null, 'sale_ends_at' => null, 'updated_at' => now()], 'id = :id', ['id' => (int) $row['id']]);
    flash('success', 'Oferta quitada de “' . $row['name'] . '”.');
    redirect('/admin/ofertas/');
});

// ------------------------------------------------------------------ Tarjeta VIP: precio, saldo, textos, pasos, foto y términos
$vipForm = function (?array $posted = null, array $errors = []): string {
    $card = db()->fetch('SELECT * FROM products WHERE sku = ? AND parent_id IS NULL', [Content::VIP_SKU]) ?: [];
    $terms = db()->fetch('SELECT * FROM pages WHERE slug = ?', [Content::VIP_TERMS]) ?: [];
    return view('admin/vip', [
        'card' => $card, 'terms' => $terms, 'posted' => $posted, 'errors' => $errors,
        'meta' => ['title' => 'Tarjeta VIP'],
    ], 'admin/layout');
};
$router->get('/admin/tarjeta-vip/', function () use ($vipForm) {
    Auth::requireAdmin();
    return $vipForm();
});
$router->post('/admin/tarjeta-vip/', function () use ($vipForm) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $card = db()->fetch('SELECT * FROM products WHERE sku = ? AND parent_id IS NULL', [Content::VIP_SKU]);
    $terms = db()->fetch('SELECT * FROM pages WHERE slug = ?', [Content::VIP_TERMS]);
    $text = fn (string $k, int $max) => mb_substr(trim((string) input($k)), 0, $max);
    $html = fn (string $k) => HtmlSanitizer::clean(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    $publish = !empty($_POST['publicada']);
    $price = AdminCrud::parseMoney((string) input('price'));
    $balance = AdminCrud::parseMoney((string) input('balance'));
    $data = [
        'name' => $text('name', 150), 'name_en' => $text('name_en', 150) ?: null,
        'short_description' => $text('short_description', 1000), 'short_description_en' => $text('short_description_en', 1000) ?: null,
        'description_html' => $html('description_html'), 'description_html_en' => $html('description_html_en') ?: null,
        'sale_mode' => in_array(input('sale_mode'), ['whatsapp', 'consultar', 'linea'], true) ? (string) input('sale_mode') : 'whatsapp',
        'price' => $price, 'is_active' => $publish ? 1 : 0, 'updated_at' => now(),
    ];
    $page = [
        'title' => $text('terms_title', 190), 'title_en' => $text('terms_title_en', 190) ?: null,
        'content_html' => $html('terms_html'), 'content_html_en' => $html('terms_html_en') ?: null,
        'is_active' => $publish ? 1 : 0,
    ];
    $errors = [];
    if ($data['name'] === '') {
        $errors['name'] = 'Escribe el nombre de la tarjeta.';
    }
    if ($price === null || $price <= 0 || $price > 999999999) {
        $errors['price'] = 'Revisa el precio: escríbelo en pesos, por ejemplo 2.990.000.';
    }
    if ($balance === null || $balance <= 0 || $balance > 999999999) {
        $errors['balance'] = 'Revisa el saldo: escríbelo en pesos, por ejemplo 5.980.000.';
    } elseif ($price && $balance < $price) {
        $errors['balance'] = 'El saldo no puede ser menor que el precio que paga el cliente.';
    }
    if ($publish && trim(strip_tags($page['content_html'])) === '') {
        $errors['terms_html'] = 'Para publicar la tarjeta tienen que estar escritos sus términos y condiciones.';
    }
    if ($publish && $page['title'] === '') {
        $errors['terms_title'] = 'Escribe el título de los términos.';
    }
    $newImage = null;
    if (!$errors && Upload::hasFile('image')) {
        try {
            $newImage = $data['image'] = Upload::image($_FILES['image']);
        } catch (RuntimeException $e) {
            $errors['image'] = $e->getMessage();
        }
    } elseif (!empty($_POST['image__remove'])) {
        $data['image'] = null;
    }
    if ($errors) {
        flash('error', 'No se guardó. Revisa los campos marcados.');
        return $vipForm($_POST, $errors);
    }
    $steps = [];
    foreach (['es', 'en'] as $lang) {
        for ($i = 0; $i < 3; $i++) {
            $steps[$lang][] = [$text("step_{$lang}_{$i}_title", 80), $text("step_{$lang}_{$i}_text", 300)];
        }
    }
    db()->transaction(function () use ($card, $terms, $data, $page, $balance, $steps) {
        if ($card) {
            db()->update('products', $data, 'id = :id', ['id' => $card['id']]);
        } else {
            db()->insert('products', $data + ['sku' => Content::VIP_SKU, 'slug' => 'tarjeta-vip', 'product_type' => 'servicio', 'manage_stock' => 0, 'sessions' => 0, 'created_at' => now()]);
        }
        if ($page['title'] !== '') {
            // "Última actualización" solo cambia si cambió el texto: identifica la versión que aceptó cada cliente
            // (se compara el texto, no los espacios ni los saltos de línea que agrega el navegador)
            $norm = fn (?string $h) => trim(preg_replace('/\s+/u', ' ', preg_replace('/>\s+</u', '><', html_entity_decode(HtmlSanitizer::clean($h), ENT_QUOTES, 'UTF-8'))));
            $same = $terms && $terms['title'] === $page['title'] && $norm($terms['content_html']) === $norm($page['content_html']) && $norm($terms['content_html_en']) === $norm($page['content_html_en']);
            if ($same) {
                unset($page['content_html'], $page['content_html_en']);
            }
            if ($terms) {
                db()->update('pages', $page + ($same ? [] : ['updated_at' => now()]), 'id = :id', ['id' => $terms['id']]);
            } else {
                db()->insert('pages', $page + ['slug' => Content::VIP_TERMS, 'updated_at' => now()]);
            }
        }
        save_setting('vip_balance', (string) $balance);
        save_setting('vip_steps', json_encode($steps, JSON_UNESCAPED_UNICODE));
    });
    if ($card && $card['image'] && array_key_exists('image', $data) && $data['image'] !== $card['image']) {
        Upload::delete($card['image']);
    }
    $was = (bool) (int) ($card['is_active'] ?? 0);
    Audit::log('editar', 'Tarjeta VIP: ' . ($was !== $publish ? ($publish ? 'la publicó' : 'la ocultó') : 'guardó cambios') . ' · precio ' . money($price) . ' · saldo ' . money($balance));
    flash('success', $publish ? 'Guardado. La Tarjeta VIP y sus términos están publicados.' : 'Guardado. La Tarjeta VIP sigue oculta: solo tú puedes verla en la vista previa.');
    redirect('/admin/tarjeta-vip/');
});

// ------------------------------------------------------------------ Imágenes estáticas: se cambian sobre las mismas páginas del sitio
$router->get('/admin/imagenes/', function () {
    Auth::requireAdmin();
    $_SESSION['edit_images'] = true;
    redirect('/');
});
$router->get('/admin/imagenes/salir/', function () {
    Auth::requireAdmin();
    unset($_SESSION['edit_images']);
    redirect('/admin/');
});
$imageSlot = function (): string {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $slot = (string) input('slot');
    if (!isset(SiteImages::SLOTS[$slot])) {
        json_response(['ok' => false, 'message' => 'No se encontró esa imagen. Recarga la página.'], 422);
    }
    return $slot;
};
$router->post('/admin/imagenes/guardar/', function () use ($imageSlot) {
    $slot = $imageSlot();
    try {
        $url = SiteImages::replace($slot, $_FILES['image'] ?? []);
    } catch (PDOException $e) {
        throw $e; // Falla de la base de datos: su detalle no se muestra
    } catch (RuntimeException $e) {
        json_response(['ok' => false, 'message' => $e->getMessage()], 422);
    }
    Audit::log('editar', 'Imagen: ' . SiteImages::SLOTS[$slot][1]);
    json_response(['ok' => true, 'url' => $url, 'message' => 'Imagen guardada. Ya se ve en el sitio.']);
});
$router->post('/admin/imagenes/restaurar/', function () use ($imageSlot) {
    $slot = $imageSlot();
    $url = SiteImages::restore($slot);
    Audit::log('editar', 'Imagen: ' . SiteImages::SLOTS[$slot][1] . ' (volvió a la original)');
    json_response(['ok' => true, 'url' => $url, 'message' => 'Volvió la imagen original.']);
});

// ------------------------------------------------------------------ Logros: el contador de Nosotros y Servicios
$router->get('/admin/logros/', function () {
    Auth::requireAdmin();
    return view('admin/achievements', ['items' => Content::achievements(), 'errors' => [], 'meta' => ['title' => 'Logros']], 'admin/layout');
});
$router->post('/admin/logros/', function () {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $items = $save = $errors = $log = [];
    foreach (Content::achievements() as $i => $old) {
        $raw = trim((string) input("number_$i"));
        $number = AdminCrud::parseMoney($raw);
        $row = [
            'number' => $number, 'plus' => !empty($_POST["plus_$i"]),
            'label' => mb_substr(trim((string) input("label_$i")), 0, 40), 'label_en' => mb_substr(trim((string) input("label_en_$i")), 0, 40),
        ];
        if ($number === null || $number < 1 || $number > 9999999 || floor($number) !== $number) {
            $errors["number_$i"] = 'Escribe un número entero entre 1 y 9.999.999.';
        } else {
            $row['number'] = (int) $number;
            if ($row !== array_intersect_key($old, $row)) {
                $log[] = $row['label'] . ' ' . ($row['plus'] ? '+' : '') . number_format($row['number'], 0, '', '.');
            }
        }
        if ($row['label'] === '') {
            $errors["label_$i"] = 'Escribe el texto que va debajo del número.';
        }
        $save[$i] = $row;
        $items[$i] = $row + $old + ['raw' => $raw];
    }
    if ($errors) {
        flash('error', 'No se guardó. Revisa los campos marcados.');
        return view('admin/achievements', ['items' => $items, 'errors' => $errors, 'meta' => ['title' => 'Logros']], 'admin/layout');
    }
    save_setting('achievements', json_encode($save, JSON_UNESCAPED_UNICODE));
    if ($log) {
        Audit::log('editar', 'Logros: ' . implode(' · ', $log));
    }
    flash('success', 'Guardado. Ya se ve en Nosotros y en Servicios.');
    redirect('/admin/logros/');
});

// ------------------------------------------------------------------ Nuestra clínica: texto y fotos de /nuestra-clinica/
$router->get('/admin/nuestra-clinica/', function () {
    Auth::requireAdmin();
    return view('admin/clinic', ['clinic' => Clinic::data(), 'meta' => ['title' => 'Nuestra clínica']], 'admin/layout');
});
$router->post('/admin/nuestra-clinica/foto/', function () {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    try {
        $path = Clinic::addPhoto($_FILES['image'] ?? []);
    } catch (PDOException $e) {
        throw $e; // Falla de la base de datos: su detalle no se muestra
    } catch (RuntimeException $e) {
        json_response(['ok' => false, 'message' => $e->getMessage()], 422);
    }
    Audit::log('editar', 'Nuestra clínica: agregó una foto');
    json_response(['ok' => true, 'path' => $path, 'url' => media($path)]);
});
$router->post('/admin/nuestra-clinica/', function () {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    $strings = fn (string $k) => array_map(fn ($v) => is_string($v) ? trim($v) : '', array_values((array) ($_POST[$k] ?? [])));
    $clean = fn (string $v, int $max) => mb_substr(mb_scrub($v), 0, $max);
    [$es, $en] = [$strings('caption'), $strings('caption_en')];
    $captions = [];
    foreach ($strings('photo') as $i => $path) {
        $captions[$path] = [$clean($es[$i] ?? '', 80), $clean($en[$i] ?? '', 80)];
    }
    $wanted = !empty($_POST['active']);
    $was = Clinic::visible();
    $saved = Clinic::save($wanted, $clean(trim((string) input('text')), 600), $clean(trim((string) input('text_en')), 600), $captions, $strings('removed'));
    Audit::log('editar', 'Nuestra clínica: ' . ($was !== $saved['active'] ? ($saved['active'] ? 'la publicó' : 'la ocultó') : 'guardó cambios') . ' · ' . count($saved['photos']) . ' fotos');
    if ($wanted && !$saved['active']) {
        flash('error', 'Se guardó, pero la página sigue oculta: sube al menos una foto para mostrarla.');
    } else {
        flash('success', $saved['active'] ? 'Guardado. La página está publicada y sale en el menú, dentro de Nosotros.' : 'Guardado. La página sigue oculta: solo tú puedes verla en la vista previa.');
    }
    redirect('/admin/nuestra-clinica/');
});

// ------------------------------------------------------------------ Actividad del panel
$router->get('/admin/actividad/', function () {
    Auth::requireAdmin();
    $perPage = 50;
    $total = (int) db()->fetchColumn('SELECT COUNT(*) FROM admin_log');
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('admin/activity', [
        'rows' => db()->fetchAll('SELECT * FROM admin_log ORDER BY id DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage)),
        'total' => $total, 'page' => $page, 'pages' => $pages, 'perPage' => $perPage,
        'meta' => ['title' => 'Actividad'],
    ], 'admin/layout');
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
// Acciones en lote: mostrar, ocultar o eliminar los registros seleccionados
$router->post('/admin/{resource}/lote/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->bulk((string) input('accion'), input_array('ids'));
});
$router->get('/admin/{resource}/{id}/editar/', function ($p) {
    Auth::requireAdmin();
    // La Tarjeta VIP y sus términos se editan juntos en su propia sección
    if (($p['resource'] === 'servicios' && db()->fetchColumn('SELECT sku FROM products WHERE id = ?', [(int) $p['id']]) === Content::VIP_SKU)
        || ($p['resource'] === 'paginas' && db()->fetchColumn('SELECT slug FROM pages WHERE id = ?', [(int) $p['id']]) === Content::VIP_TERMS)) {
        redirect('/admin/tarjeta-vip/');
    }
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
// Interruptor sí/no desde el listado (visible, destacado…); responde JSON si la petición es con JS
$router->post('/admin/{resource}/{id}/alternar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->toggle((int) $p['id'], (string) input('campo'));
});
// Duplicar un registro (copia oculta con URL y referencia nuevas)
$router->post('/admin/{resource}/{id}/duplicar/', function ($p) {
    Auth::requireAdmin();
    Auth::verifyCsrf();
    AdminCrud::make($p['resource'])->duplicate((int) $p['id']);
});
