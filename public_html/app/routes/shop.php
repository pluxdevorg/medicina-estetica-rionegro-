<?php
/**
 * Tienda en línea: catálogo, carrito, checkout, pagos y cuenta del cliente.
 *
 * @var Router $router
 */

// ================================================================== Catálogo
$shopIndex = function (array $p = []) {
    Orders::expireStaleLazy();
    $category = null;
    if (!empty($p['slug'])) {
        $category = db()->fetch('SELECT * FROM product_categories WHERE slug = ? AND is_active = 1', [$p['slug']]);
        if (!$category) {
            abort(404);
        }
    }
    $tipo = (string) input('tipo');
    $tipo = in_array($tipo, ['servicios', 'productos'], true) ? $tipo : '';
    $filters = [
        'category_id' => $category['id'] ?? null,
        'tipo' => $tipo,
        'type' => ['servicios' => 'servicio', 'productos' => 'fisico'][$tipo] ?? null,
        'q' => mb_substr(trim((string) input('q')), 0, 80),
        'sort' => (string) input('orden'),
    ];
    $perPage = 12;
    $total = Content::countProducts($filters);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));

    return view('shop/index', [
        'category' => $category,
        'categories' => Content::productCategories(true, $filters['type']),
        'products' => Content::products($filters, $perPage, ($page - 1) * $perPage),
        'filters' => $filters,
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'meta' => [
            'title' => $category ? tr($category, 'name') . ' · ' . __('Tienda') : __('Tienda'),
            'description' => ($category ? tr($category, 'description') : '') ?: __('Compra en línea productos y paquetes de tratamientos de la Dra. Natalia Elejalde, Medicina Estética Rionegro. Envíos a toda Colombia.'),
            'robots' => ($filters['q'] !== '' || $filters['sort'] !== '' || $page > 1) ? 'noindex, follow' : null,
        ],
        'transparentHeader' => true,
    ]);
};
$router->get('/tienda/', $shopIndex);
$router->get('/tienda/categoria/{slug}/', $shopIndex);

$router->get('/producto/{slug}/', function ($p) {
    Orders::expireStaleLazy();
    $product = Content::productBySlug($p['slug']);
    if (!$product) {
        abort(404);
    }
    // Productos de la misma categoría; si son menos de 4, se completa con el resto de la tienda
    $related = Content::products(['category_id' => $product['category_id'], 'exclude' => $product['id']], 4);
    if (count($related) < 4) {
        $related = array_merge($related, Content::products(
            ['exclude' => array_merge([$product['id']], array_column($related, 'id'))],
            4 - count($related)
        ));
    }
    $treatment = $product['treatment_id']
        ? db()->fetch('SELECT slug, title, title_en FROM treatments WHERE id = ? AND is_active = 1', [(int) $product['treatment_id']])
        : null;
    return view('shop/product', [
        'product' => $product,
        'images' => Content::productImages($product),
        'treatment' => $treatment,
        'related' => $related,
        'meta' => [
            'title' => tr($product, 'seo_title') ?: tr($product, 'name'),
            'description' => tr($product, 'meta_description') ?: excerpt(tr($product, 'short_description') ?: tr($product, 'description_html'), 158),
            'image' => $product['image'] ? absolute_url(media($product['image'])) : null,
            'type' => 'product',
        ],
    ]);
});

// ================================================================== Carrito
$router->get('/carrito/', function () {
    Orders::expireStaleLazy();
    return view('shop/cart', [
        'summary' => Cart::summary('envio'),
        'meta' => ['title' => __('Carrito de compras'), 'robots' => 'noindex'],
    ]);
});

$cartJson = function (string $message, bool $ok = true) {
    $summary = Cart::summary('envio');
    json_response([
        'ok' => $ok,
        'message' => $message,
        'count' => $summary['count'],
        'subtotal' => money($summary['subtotal']),
        'total' => money($summary['total']),
    ], $ok ? 200 : 422);
};

$router->post('/carrito/agregar/', function () use ($cartJson) {
    Auth::verifyCsrf();
    [$ok, $message] = Cart::add((int) input('producto'), max(1, min(99, (int) input('cantidad', 1))));
    if (wants_json()) {
        $cartJson($message, $ok);
    }
    flash($ok ? 'success' : 'error', $message);
    if ((string) input('comprar') === '1' && $ok) {
        redirect('/finalizar-compra/');
    }
    back('/carrito/');
});

$router->post('/carrito/actualizar/', function () use ($cartJson) {
    Auth::verifyCsrf();
    $quantities = $_POST['cantidades'] ?? [];
    if (is_array($quantities)) {
        foreach ($quantities as $id => $qty) {
            Cart::update((int) $id, (int) $qty);
        }
    }
    if (wants_json()) {
        $cartJson(__('Carrito actualizado.'));
    }
    flash('success', __('Carrito actualizado.'));
    redirect('/carrito/');
});

$router->post('/carrito/eliminar/', function () use ($cartJson) {
    Auth::verifyCsrf();
    Cart::remove((int) input('producto'));
    if (wants_json()) {
        $cartJson(__('Producto eliminado del carrito.'));
    }
    flash('success', __('Producto eliminado del carrito.'));
    redirect('/carrito/');
});

$router->post('/carrito/cupon/', function () {
    Auth::verifyCsrf();
    $target = (string) input('volver') === 'checkout' ? '/finalizar-compra/' : '/carrito/';
    if ((string) input('quitar') === '1') {
        unset($_SESSION['coupon']);
        flash('success', __('Cupón retirado.'));
        redirect($target);
    }
    $code = mb_strtoupper(trim((string) input('cupon')));
    $summary = Cart::summary('envio');
    [$coupon, $error] = Coupons::validate($code, $summary['subtotal'], auth_user()['email'] ?? (string) input('email') ?: null, auth_user()['phone'] ?? ((string) input('telefono') ?: null));
    if ($coupon) {
        $_SESSION['coupon'] = $coupon['code'];
        flash('success', __('Cupón “{code}” aplicado.', ['code' => $coupon['code']]));
    } else {
        flash('error', $error);
    }
    redirect($target);
});

// ================================================================== Checkout
$router->get('/finalizar-compra/', function () {
    Orders::expireStaleLazy();
    $delivery = (string) old('entrega', 'envio') === 'recoger' ? 'recoger' : 'envio';
    $summary = Cart::summary($delivery);
    if (!$summary['lines']) {
        flash('info', __('Tu carrito está vacío.'));
        redirect('/tienda/');
    }
    $summaryShip = Cart::summary('envio');
    $summaryPickup = Cart::summary('recoger');
    return view('shop/checkout', [
        'summary' => $summary,
        'summaryShip' => $summaryShip,
        'summaryPickup' => $summaryPickup,
        // Pago en línea solo si algún tipo de entrega deja un total mayor a $0
        'methods' => Orders::paymentMethods(max($summaryShip['total'], $summaryPickup['total']) > 0),
        'user' => auth_user(),
        'meta' => ['title' => __('Finalizar compra'), 'robots' => 'noindex'],
    ]);
});

$router->post('/finalizar-compra/', function () {
    Auth::verifyCsrf();
    Orders::expireStaleLazy();
    $delivery = (string) input('entrega') === 'recoger' && setting('pickup_enabled', '1') === '1' ? 'recoger' : 'envio';
    $summary = Cart::summary($delivery);
    if (!$summary['lines']) {
        flash('info', __('Tu carrito está vacío.'));
        redirect('/tienda/');
    }
    $customer = [
        'name'       => mb_substr(trim((string) input('nombre')), 0, 150),
        'email'      => mb_substr(trim((string) input('email')), 0, 190),
        'phone'      => mb_substr(trim((string) input('telefono')), 0, 40),
        'document'   => mb_substr(trim((string) input('documento')), 0, 40),
        'address'    => mb_substr(trim((string) input('direccion')), 0, 255),
        'city'       => mb_substr(trim((string) input('ciudad')), 0, 100),
        'department' => mb_substr(trim((string) input('departamento')), 0, 100),
        'notes'      => mb_substr(trim((string) input('notas')), 0, 1000),
    ];
    $method = (string) input('pago');
    $methods = Orders::paymentMethods();

    $errors = [];
    if (mb_strlen($customer['name']) < 3) {
        $errors[] = __('Escribe tu nombre completo.');
    }
    if (!filter_var($customer['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = __('Escribe un correo electrónico válido.');
    }
    if (strlen(preg_replace('/\D+/', '', $customer['phone'])) < 7) {
        $errors[] = __('Escribe un número de celular válido.');
    }
    if ($summary['needs_shipping'] && $delivery === 'envio') {
        if ($customer['address'] === '' || $customer['city'] === '' || $customer['department'] === '') {
            $errors[] = __('Completa la dirección, ciudad y departamento de envío.');
        }
    }
    if ($method === 'wompi' && (float) $summary['total'] <= 0) {
        $errors[] = __('El pago en línea no está disponible para pedidos sin valor a pagar. Elige otro método de pago.');
    } elseif (!isset($methods[$method])) {
        $errors[] = __('Selecciona un método de pago.');
    }
    if (empty($_POST['terminos'])) {
        $errors[] = __('Debes aceptar los términos y condiciones y la política de datos.');
    }
    // El cupón de "primera compra" se valida también contra el correo escrito
    if (!empty($summary['coupon']) && (int) $summary['coupon']['first_order_only']) {
        [, $couponError] = Coupons::validate($summary['coupon']['code'], $summary['subtotal'], $customer['email'], $customer['phone']);
        if ($couponError) {
            unset($_SESSION['coupon']);
            $errors[] = $couponError . ' ' . __('Lo retiramos de tu pedido.');
        }
    }

    if ($errors) {
        remember_input();
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect('/finalizar-compra/');
    }

    try {
        Orders::assertCanOrder($customer['email']);
    } catch (UserFacingException $e) {
        remember_input();
        flash('error', $e->getMessage());
        redirect('/finalizar-compra/');
    }
    try {
        $order = Orders::createFromCart($customer, $method, $delivery);
    } catch (UserFacingException $e) {
        remember_input();
        flash('error', $e->getMessage());
        redirect('/carrito/');
    }

    // Guardar datos en el perfil del cliente para la próxima compra
    if ($user = auth_user()) {
        db()->update('users', array_filter([
            'phone' => $customer['phone'],
            'document' => $customer['document'] ?: null,
            'address' => $customer['address'] ?: null,
            'city' => $customer['city'] ?: null,
            'department' => $customer['department'] ?: null,
            'updated_at' => now(),
        ], fn ($v) => $v !== null), 'id = :id', ['id' => $user['id']]);
    }

    Cart::clear();
    $_SESSION['last_order'] = $order['order_number'];
    Orders::grantAccess($order);

    if ($method === 'wompi') {
        redirect_external(Wompi::checkoutUrl($order));
    }
    Orders::notify($order, 'created');
    redirect(Orders::publicUrl($order));
});

// ================================================================== Pedido (confirmación / estado)
/**
 * Acceso a un pedido: por el enlace con token (correo de confirmación), por la
 * sesión que lo creó, por el cliente dueño o por un administrador.
 * Si llega con ?t=, se guarda el permiso en la sesión y se redirige a la URL
 * sin token, para que no quede en el historial ni en herramientas de analítica.
 */
$findOrder = function (string $number, bool $isGet = false): array {
    $order = db()->fetch('SELECT * FROM orders WHERE order_number = ?', [$number]);
    if (!$order) {
        abort(404);
    }
    $token = (string) input('t');
    if ($token !== '' && hash_equals($order['access_token'], $token)) {
        Orders::grantAccess($order);
        if ($isGet) {
            redirect(Orders::publicUrl($order));
        }
    }
    $user = auth_user();
    $allowed = Orders::hasAccess($order)
        || ($user && ((int) $order['user_id'] === (int) $user['id'] || $user['role'] === 'admin'));
    if (!$allowed) {
        abort(404);
    }
    return $order;
};

$router->get('/pedido/{number}/', function ($p) use ($findOrder) {
    $order = $findOrder($p['number'], true);
    return view('shop/order', [
        'order' => $order,
        'items' => Orders::items((int) $order['id']),
        'justPlaced' => ($_SESSION['last_order'] ?? '') === $order['order_number'],
        'meta' => ['title' => __('Pedido') . ' ' . $order['order_number'], 'robots' => 'noindex'],
    ]);
});

// Reintentar el pago en línea de un pedido pendiente o rechazado
$router->post('/pedido/{number}/pagar/', function ($p) use ($findOrder) {
    Auth::verifyCsrf();
    $order = $findOrder($p['number']);
    if ($order['payment_method'] !== 'wompi' || $order['payment_status'] === 'aprobado' || $order['status'] === 'cancelado' || (float) $order['total'] <= 0 || !Wompi::enabled()) {
        redirect(Orders::publicUrl($order));
    }
    if (Orders::gatewayStatus($order) === 'PENDING') {
        flash('info', __('Tu pago anterior todavía está en proceso. Espera la confirmación antes de intentar de nuevo.'));
        redirect(Orders::publicUrl($order));
    }
    // Si el inventario se liberó al rechazarse el pago, se vuelve a reservar
    try {
        Orders::reserveAgain($order);
    } catch (UserFacingException $e) {
        flash('error', $e->getMessage());
        redirect(Orders::publicUrl($order));
    }
    $reference = $order['order_number'] . '-' . strtoupper(substr(random_token(3), 0, 5));
    db()->update('orders', ['payment_reference' => $reference, 'payment_status' => 'pendiente', 'updated_at' => now()], 'id = :id', ['id' => $order['id']]);
    Orders::history((int) $order['id'], 'El cliente reintentó el pago en línea', $order['customer_name']);
    $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [$order['id']]);
    redirect_external(Wompi::checkoutUrl($order));
});

// ================================================================== Wompi
$router->get('/pago/wompi/retorno/', function () {
    $txId = (string) input('id');
    $tx = $txId !== '' ? Wompi::fetchTransaction($txId) : null;
    if (!$tx) {
        flash('info', __('Estamos confirmando tu pago. Te avisaremos por correo cuando se apruebe.'));
        $last = $_SESSION['last_order'] ?? null;
        $order = $last ? db()->fetch('SELECT * FROM orders WHERE order_number = ?', [$last]) : null;
        redirect($order ? Orders::publicUrl($order) : '/');
    }
    $order = Wompi::applyTransaction($tx);
    if (!$order) {
        abort(404);
    }
    if (!Orders::hasAccess($order)) {
        // La sesión no corresponde a quien hizo el pedido: no se muestra el detalle
        flash('info', __('Recibimos la respuesta del pago. Revisa tu correo para ver el estado de tu pedido.'));
        redirect('/');
    }
    $status = strtoupper((string) $tx['status']);
    if ($status === 'APPROVED') {
        flash('success', __('¡Pago aprobado! Gracias por tu compra.'));
    } elseif ($status === 'PENDING') {
        flash('info', __('Tu pago está en proceso. Te avisaremos por correo cuando se confirme.'));
    } else {
        flash('error', __('El pago no fue aprobado. Puedes intentarlo de nuevo con otro medio de pago.'));
    }
    redirect(Orders::publicUrl($order));
});

// Webhook: Wompi notifica cambios de estado de las transacciones
$router->post('/pago/wompi/eventos/', function () {
    $payload = json_decode((string) file_get_contents('php://input'), true);
    if (!is_array($payload) || !Wompi::verifyEvent($payload)) {
        log_error('Wompi: evento con firma inválida');
        json_response(['ok' => false], 401);
    }
    // Eventos de otro ambiente (pruebas vs. producción): se ignoran con 200 para que Wompi no reintente
    if (isset($payload['environment']) && (strtolower((string) $payload['environment']) === 'test') !== Wompi::isSandbox()) {
        log_error('Wompi: evento de otro ambiente ignorado', ['environment' => $payload['environment']]);
        json_response(['ok' => true, 'ignored' => 'environment']);
    }
    if (($payload['event'] ?? '') === 'transaction.updated' && isset($payload['data']['transaction'])) {
        // Por seguridad se consulta la transacción directamente a Wompi (fuente oficial);
        // si la API no responde se usan los datos firmados del evento.
        $tx = Wompi::fetchTransaction((string) ($payload['data']['transaction']['id'] ?? '')) ?? $payload['data']['transaction'];
        Wompi::applyTransaction($tx);
    }
    json_response(['ok' => true]);
});

// ================================================================== Cuenta del cliente
$router->get('/mi-cuenta/', function () {
    $user = Auth::requireLogin();
    return view('account/dashboard', [
        'user' => $user,
        // Solo pedidos hechos con la sesión iniciada (el correo no se verifica al registrarse,
        // así que no se muestran pedidos de invitado por coincidencia de correo)
        'orders' => db()->fetchAll('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 50', [(int) $user['id']]),
        'meta' => ['title' => __('Mi cuenta'), 'robots' => 'noindex'],
    ]);
});

$router->get('/mi-cuenta/ingresar/', function () {
    if (Auth::check()) {
        redirect('/mi-cuenta/');
    }
    $back = (string) input('volver');
    if (preg_match('#^/[a-z0-9/_-]*$#', $back)) {
        $_SESSION['intended'] = $back;
    }
    return view('account/login', ['meta' => ['title' => __('Ingresar'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/ingresar/', function () {
    Auth::verifyCsrf();
    $result = Auth::attempt((string) input('email'), (string) ($_POST['password'] ?? ''));
    if (is_string($result)) {
        remember_input();
        flash('error', $result);
        redirect('/mi-cuenta/ingresar/');
    }
    Auth::login($result);
    $intended = $_SESSION['intended'] ?? ($result['role'] === 'admin' ? '/admin/' : '/mi-cuenta/');
    unset($_SESSION['intended']);
    redirect($intended);
});

$router->get('/mi-cuenta/registro/', function () {
    if (Auth::check()) {
        redirect('/mi-cuenta/');
    }
    return view('account/register', ['meta' => ['title' => __('Crear cuenta'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/registro/', function () {
    Auth::verifyCsrf();
    if (!Auth::throttle('reg', 6)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/registro/');
    }
    $name = mb_substr(trim((string) input('nombre')), 0, 150);
    $email = mb_strtolower(mb_substr(trim((string) input('email')), 0, 190));
    $phone = mb_substr(trim((string) input('telefono')), 0, 40);
    $password = (string) ($_POST['password'] ?? '');
    $errors = [];
    if (mb_strlen($name) < 3) {
        $errors[] = __('Escribe tu nombre completo.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = __('Escribe un correo electrónico válido.');
    } elseif (db()->fetchColumn('SELECT COUNT(*) FROM users WHERE email = ?', [$email])) {
        $errors[] = __('Ya existe una cuenta con ese correo. ¿Olvidaste tu contraseña?');
    }
    if (mb_strlen($password) < 8) {
        $errors[] = __('La contraseña debe tener al menos 8 caracteres.');
    }
    if ($password !== (string) ($_POST['password_confirmation'] ?? '')) {
        $errors[] = __('Las contraseñas no coinciden.');
    }
    if (empty($_POST['terminos'])) {
        $errors[] = __('Debes aceptar la política de tratamiento de datos.');
    }
    if ($errors) {
        remember_input();
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect('/mi-cuenta/registro/');
    }
    $id = db()->insert('users', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone ?: null,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'customer',
        'created_at' => now(),
    ]);
    Auth::login(db()->fetch('SELECT * FROM users WHERE id = ?', [$id]));
    Mailer::sendTemplate($email, __('Te damos la bienvenida a Medicina Estética Rionegro'), 'welcome', ['name' => $name]);
    flash('success', __('¡Hola, {nombre}! Tu cuenta fue creada.', ['nombre' => explode(' ', $name)[0]]));
    $intended = $_SESSION['intended'] ?? '/mi-cuenta/';
    unset($_SESSION['intended']);
    redirect($intended);
});

$router->post('/mi-cuenta/salir/', function () {
    Auth::verifyCsrf();
    Auth::logout();
    flash('success', __('Cerraste sesión.'));
    redirect('/');
});

$router->get('/mi-cuenta/datos/', function () {
    $user = Auth::requireLogin();
    return view('account/profile', ['user' => $user, 'meta' => ['title' => __('Mis datos'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/datos/', function () {
    $user = Auth::requireLogin();
    Auth::verifyCsrf();
    $data = [
        'name' => mb_substr(trim((string) input('nombre')), 0, 150),
        'phone' => mb_substr(trim((string) input('telefono')), 0, 40) ?: null,
        'document' => mb_substr(trim((string) input('documento')), 0, 40) ?: null,
        'address' => mb_substr(trim((string) input('direccion')), 0, 255) ?: null,
        'city' => mb_substr(trim((string) input('ciudad')), 0, 100) ?: null,
        'department' => mb_substr(trim((string) input('departamento')), 0, 100) ?: null,
        'updated_at' => now(),
    ];
    if (mb_strlen($data['name']) < 3) {
        flash('error', __('Escribe tu nombre completo.'));
        redirect('/mi-cuenta/datos/');
    }
    $new = (string) ($_POST['password_nueva'] ?? '');
    if ($new !== '') {
        if (!password_verify((string) ($_POST['password_actual'] ?? ''), $user['password_hash'])) {
            flash('error', __('La contraseña actual no es correcta.'));
            redirect('/mi-cuenta/datos/');
        }
        if (mb_strlen($new) < 8) {
            flash('error', __('La nueva contraseña debe tener al menos 8 caracteres.'));
            redirect('/mi-cuenta/datos/');
        }
        $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
    }
    db()->update('users', $data, 'id = :id', ['id' => $user['id']]);
    flash('success', __('Tus datos se guardaron correctamente.'));
    redirect('/mi-cuenta/datos/');
});

$router->get('/mi-cuenta/recuperar/', function () {
    return view('account/forgot', ['meta' => ['title' => __('Recuperar contraseña'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/recuperar/', function () {
    Auth::verifyCsrf();
    if (!Auth::throttle('rst', 5)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/recuperar/');
    }
    $email = mb_strtolower(trim((string) input('email')));
    $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? db()->fetch('SELECT * FROM users WHERE email = ?', [$email]) : null;
    if ($user) {
        $token = random_token(32);
        db()->update('users', [
            'reset_token' => hash('sha256', $token),
            'reset_expires' => date('Y-m-d H:i:s', time() + 3600),
        ], 'id = :id', ['id' => $user['id']]);
        Mailer::sendTemplate($email, __('Restablece tu contraseña'), 'reset', [
            'name' => $user['name'],
            'link' => absolute_url('/mi-cuenta/restablecer/?token=' . $token . '&email=' . rawurlencode($email)),
        ]);
    }
    // Mismo mensaje exista o no la cuenta (no revelamos qué correos están registrados)
    flash('success', __('Si el correo está registrado, te enviamos un enlace para restablecer tu contraseña. Revisa también la carpeta de spam.'));
    redirect('/mi-cuenta/ingresar/');
});

$resetUser = function (): ?array {
    $email = mb_strtolower(trim((string) input('email')));
    $token = (string) input('token');
    if ($email === '' || $token === '') {
        return null;
    }
    $user = db()->fetch('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$user || !$user['reset_token'] || $user['reset_expires'] < now() || !hash_equals($user['reset_token'], hash('sha256', $token))) {
        return null;
    }
    return $user;
};

$router->get('/mi-cuenta/restablecer/', function () use ($resetUser) {
    if (!$resetUser()) {
        flash('error', __('El enlace no es válido o ya venció. Solicita uno nuevo.'));
        redirect('/mi-cuenta/recuperar/');
    }
    return view('account/reset', [
        'email' => (string) input('email'),
        'token' => (string) input('token'),
        'meta' => ['title' => __('Nueva contraseña'), 'robots' => 'noindex'],
    ]);
});

$router->post('/mi-cuenta/restablecer/', function () use ($resetUser) {
    Auth::verifyCsrf();
    $user = $resetUser();
    if (!$user) {
        flash('error', __('El enlace no es válido o ya venció. Solicita uno nuevo.'));
        redirect('/mi-cuenta/recuperar/');
    }
    $password = (string) ($_POST['password'] ?? '');
    if (mb_strlen($password) < 8 || $password !== (string) ($_POST['password_confirmation'] ?? '')) {
        flash('error', __('La contraseña debe tener al menos 8 caracteres y ambas deben coincidir.'));
        redirect('/mi-cuenta/restablecer/?token=' . rawurlencode((string) input('token')) . '&email=' . rawurlencode((string) input('email')));
    }
    db()->update('users', [
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'reset_token' => null,
        'reset_expires' => null,
        'updated_at' => now(),
    ], 'id = :id', ['id' => $user['id']]);
    Auth::login($user);
    flash('success', __('Tu contraseña se actualizó.'));
    redirect($user['role'] === 'admin' ? '/admin/' : '/mi-cuenta/');
});
