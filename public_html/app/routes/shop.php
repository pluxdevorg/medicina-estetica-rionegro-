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
        'sort' => in_array((string) input('orden'), ['precio-asc', 'precio-desc', 'nuevos', 'nombre', 'vendidos', 'valorados', 'ofertas'], true) ? (string) input('orden') : '',
    ];
    // Filtros extra (viven en la URL: ?marca=&precio_min=&precio_max=&oferta=1&disponible=1)
    $brands = Content::productBrands($filters['type']);
    $brand = mb_substr(trim((string) input('marca')), 0, 120);
    $filters['brand'] = in_array($brand, $brands, true) ? $brand : '';
    $filters['on_sale'] = (string) input('oferta') === '1';
    $filters['in_stock'] = (string) input('disponible') === '1';
    $priceMin = preg_replace('/\D+/', '', (string) input('precio_min'));
    $priceMax = preg_replace('/\D+/', '', (string) input('precio_max'));
    $filters['price_min'] = $priceMin !== '' ? (int) $priceMin : null;
    $filters['price_max'] = $priceMax !== '' ? (int) $priceMax : null;
    if ($filters['price_min'] !== null && $filters['price_max'] !== null && $filters['price_min'] > $filters['price_max']) {
        [$filters['price_min'], $filters['price_max']] = [$filters['price_max'], $filters['price_min']];
    }
    $perPage = 12;
    // La Tarjeta VIP tiene su propia sección: no se repite entre los servicios (sí aparece al buscarla)
    $vip = Content::vipCard();
    if ($vip && $filters['q'] === '') {
        $filters['exclude'] = (int) $vip['id'];
    }
    $total = Content::countProducts($filters);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));

    return view('shop/index', [
        'category' => $category,
        'vip' => $vip,
        'categories' => Content::productCategories(true, $filters['type']),
        'products' => Content::products($filters, $perPage, ($page - 1) * $perPage),
        'filters' => $filters,
        'brands' => $brands,
        'priceRange' => Content::priceRange(['category_id' => $filters['category_id'], 'type' => $filters['type']]),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'meta' => [
            'title' => $category ? tr($category, 'name') . ' · ' . __('Tienda') : __('Tienda'),
            'description' => ($category ? tr($category, 'description') : '') ?: __('Compra en línea productos y paquetes de tratamientos de la Dra. Natalia Elejalde, Medicina Estética Rionegro. Envíos a toda Colombia.'),
            'robots' => ($filters['q'] !== '' || $filters['sort'] !== '' || $page > 1 || $filters['brand'] !== '' || $filters['on_sale']
                || $filters['in_stock'] || $filters['price_min'] !== null || $filters['price_max'] !== null) ? 'noindex, follow' : null,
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
    if ($product['parent_id']) {
        // Un paquete u opción no tiene página propia: se abre la del servicio con esa opción elegida
        $parent = db()->fetch('SELECT slug FROM products WHERE id = ? AND is_active = 1', [(int) $product['parent_id']]);
        $parent ? redirect('/producto/' . $parent['slug'] . '/?opcion=' . (int) $product['id']) : abort(404);
    }
    if ($product['sku'] === Content::VIP_SKU) {
        redirect('/tarjeta-vip/', 301);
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
        ? db()->fetch('SELECT slug, title, title_en FROM treatments WHERE id = ? AND is_active = 1 AND has_page = 1', [(int) $product['treatment_id']])
        : null;
    $user = auth_user();
    return view('shop/product', [
        'product' => $product,
        'images' => Content::productImages($product),
        'treatment' => $treatment,
        'related' => $related,
        'options' => (int) $product['sessions'] > 0 ? Variants::options($product) : [],
        'selectedId' => (int) input('opcion'),
        // Favoritos y reseñas (los usa la ficha rediseñada en la fase 2)
        'inWishlist' => Wishlist::has((int) $product['id']),
        'reviewsEnabled' => Reviews::enabled(),
        'reviews' => Reviews::enabled() ? Reviews::forProduct((int) $product['id'], 10) : [],
        'reviewSummary' => Reviews::summary($product),
        'canReview' => Reviews::canReview($user, (int) $product['id']),
        'userReview' => $user ? Reviews::userReview((int) $user['id'], (int) $product['id']) : null,
        'meta' => [
            'title' => tr($product, 'seo_title') ?: tr($product, 'name'),
            'description' => tr($product, 'meta_description') ?: excerpt(tr($product, 'short_description') ?: tr($product, 'description_html'), 158),
            'image' => $product['image'] ? absolute_url(media($product['image'])) : null,
            'type' => 'product',
        ],
    ]);
});

// ================================================================== Tarjeta VIP
$router->get('/tarjeta-vip/', function () {
    // Quien administra puede verla antes de publicarla: ?previa=1
    $preview = input('previa') === '1' && Auth::isAdmin();
    $card = Content::vipCard($preview);
    if (!$card) {
        abort(404);
    }
    return view('shop/vip', [
        'card' => $card,
        'terms' => Content::vipTerms($preview),
        'preview' => $preview,
        'meta' => [
            'title' => tr($card, 'seo_title') ?: tr($card, 'name'),
            'description' => tr($card, 'meta_description') ?: excerpt(tr($card, 'short_description'), 158),
            'image' => $card['image'] ? absolute_url(media($card['image'])) : null,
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

/**
 * Carrito en JSON (mini-carrito, cotizador y respuestas AJAX). Montos formateados con money()
 * y también en número (*_value) para cálculos en el navegador.
 */
$cartPayload = function (array $s): array {
    $q = $s['shipping_quote'];
    $p = $s['free_shipping_progress'];
    $shippingLabel = !$s['needs_shipping'] || $s['delivery'] === 'recoger'
        ? __('Gratis')
        : (!$s['shipping_known'] ? __('Se calcula al elegir tu ciudad') : ($s['shipping'] > 0 ? money($s['shipping']) : __('Gratis')));
    return [
        'count' => $s['count'],
        'lines' => array_map(fn ($l) => [
            'id' => (int) $l['product']['id'],
            'name' => tr($l['product'], 'name'),
            'url' => url('/producto/' . $l['product']['slug'] . '/'),
            'image' => media($l['product']['image'], 'img/producto.svg'),
            'type' => $l['product']['product_type'],
            'quantity' => (int) $l['quantity'],
            'max' => Cart::maxQuantity($l['product']),
            'price' => money($l['product']['price']),
            'price_value' => (float) $l['product']['price'],
            'compare_price' => $l['product']['compare_price'] !== null ? money($l['product']['compare_price']) : null,
            'on_sale' => (bool) $l['product']['on_sale'],
            'line_total' => money($l['line_total']),
            'line_total_value' => (float) $l['line_total'],
        ], $s['lines']),
        'subtotal' => money($s['subtotal']),
        'subtotal_value' => (float) $s['subtotal'],
        'discount' => money($s['discount']),
        'discount_value' => (float) $s['discount'],
        'coupon' => $s['coupon']['code'] ?? null,
        'free_shipping_coupon' => $s['free_shipping_coupon'],
        'savings' => money($s['savings']),
        'savings_value' => (float) $s['savings'],
        'needs_shipping' => $s['needs_shipping'],
        'delivery' => $s['delivery'],
        'shipping' => money($s['shipping']),
        'shipping_value' => (float) $s['shipping'],
        'shipping_known' => $s['shipping_known'],
        'shipping_label' => $shippingLabel,
        'shipping_zone' => isset($q['zone']['name']) ? __($q['zone']['name']) : null,
        'shipping_eta' => $q && $q['known'] ? $q['eta'] : null,
        'cod_available' => $q ? (bool) $q['cod'] : true,
        'destination' => $s['destination'] ? ['department' => $s['destination']['department'], 'city' => $s['destination']['city']] : null,
        'free_shipping' => $p ? [
            'threshold' => money($p['threshold']),
            'threshold_value' => (float) $p['threshold'],
            'missing' => money($p['missing']),
            'missing_value' => (float) $p['missing'],
            'percent' => $p['percent'],
            'message' => $p['missing'] > 0
                ? __('Te faltan {monto} para el envío gratis.', ['monto' => money($p['missing'])])
                : __('¡Tu pedido tiene envío gratis!'),
        ] : null,
        'total' => money($s['total']),
        'total_value' => (float) $s['total'],
    ];
};

$cartJson = function (string $message, bool $ok = true) use ($cartPayload) {
    $summary = Cart::summary('envio');
    json_response([
        'ok' => $ok,
        'message' => $message,
        // Claves de siempre (main.js) + el carrito completo
        'count' => $summary['count'],
        'subtotal' => money($summary['subtotal']),
        'total' => money($summary['total']),
        'cart' => $cartPayload($summary),
    ], $ok ? 200 : 422);
};

$router->get('/carrito/resumen/', function () use ($cartPayload) {
    json_response(['ok' => true, 'cart' => $cartPayload(Cart::summary('envio'))]);
});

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
    $code = mb_strtoupper(mb_substr(trim((string) input('cupon')), 0, 50));
    $summary = Cart::summary('envio');
    if (!$summary['lines']) {
        flash('info', __('Tu carrito está vacío.'));
        redirect($target);
    }
    // Límite de intentos por conexión: evita adivinar códigos por fuerza bruta
    if (!Auth::throttle('cup', 15, 15)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect($target);
    }
    [$coupon, $error] = Coupons::validate($code, $summary['subtotal'], auth_user()['email'] ?? (string) input('email') ?: null, auth_user()['phone'] ?? ((string) input('telefono') ?: null), $summary['lines']);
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
    // Destino: el que se acaba de escribir (si hubo error), el del cotizador o el del perfil
    $destination = old('departamento') !== '' || old('ciudad') !== ''
        ? ['department' => (string) old('departamento'), 'city' => (string) old('ciudad')]
        : Shipping::destination();
    $summary = Cart::summary($delivery, $destination);
    if (!$summary['lines']) {
        flash('info', __('Tu carrito está vacío.'));
        redirect('/tienda/');
    }
    $summaryShip = Cart::summary('envio', $destination);
    $summaryPickup = Cart::summary('recoger', $destination);
    return view('shop/checkout', [
        'summary' => $summary,
        'summaryShip' => $summaryShip,
        'summaryPickup' => $summaryPickup,
        'destination' => $summaryShip['destination'],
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
    $notices = [];
    // El destino del formulario manda: se valida y se pasa a los nombres oficiales (DANE)
    $previous = Shipping::destination();
    $needsShipping = Cart::summary('recoger', [])['needs_shipping'];
    if ($needsShipping && $delivery === 'envio' && $customer['department'] !== '' && $customer['city'] !== '') {
        [$deptCode, $cityCode] = Shipping::resolve($customer['department'], $customer['city']);
        if ($deptCode === null) {
            $errors[] = __('Elige el departamento de la lista.');
        } elseif ($cityCode === null) {
            $errors[] = __('No encontramos el municipio “{ciudad}” en {departamento}. Escribe el nombre del municipio (el barrio o la vereda van en la dirección).', [
                'ciudad' => $customer['city'], 'departamento' => Shipping::departmentName($deptCode),
            ]);
        } else {
            $customer['department'] = Shipping::departmentName($deptCode);
            $customer['city'] = Shipping::cityName($cityCode);
            Shipping::setDestination($deptCode, $cityCode);
            if (($previous['city_code'] ?? null) !== $cityCode) {
                // Se mostró otro destino (o ninguno): el costo pudo cambiar, se pide revisar antes de cobrar
                $notices[] = $cityCode;
            }
        }
    }
    $summary = Cart::summary($delivery, ['department' => $customer['department'], 'city' => $customer['city']]);
    if (!$summary['lines']) {
        flash('info', __('Tu carrito está vacío.'));
        redirect('/tienda/');
    }
    if ($summary['needs_shipping'] && $delivery === 'envio' && !empty($summary['shipping_quote']['unavailable'])) {
        $errors[] = __('Por ahora no tenemos envíos a {ciudad}. Escríbenos por WhatsApp y lo coordinamos.', ['ciudad' => $customer['city']]);
    }
    if ($summary['needs_shipping'] && $delivery === 'envio' && $method === 'contraentrega'
        && $summary['shipping_known'] && !$summary['shipping_quote']['cod']) {
        $errors[] = __('El pago contra entrega no está disponible para envíos a {ciudad}. Elige otro método de pago.', ['ciudad' => $customer['city']]);
    }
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
    // La Tarjeta VIP tiene condiciones propias: sin aceptarlas no se vende
    $vipTerms = in_array(Content::VIP_SKU, array_column(array_column($summary['lines'], 'product'), 'sku'), true) ? Content::vipTerms() : null;
    if ($vipTerms && empty($_POST['terminos_vip'])) {
        $errors[] = __('Debes aceptar los términos y condiciones de la Tarjeta VIP.');
    }
    // El cupón se valida también contra el correo y celular escritos (primera compra, usos por cliente)
    if (!empty($summary['coupon'])) {
        [, $couponError] = Coupons::validate($summary['coupon']['code'], $summary['subtotal'], $customer['email'], $customer['phone'], $summary['lines']);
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
    if ($notices) {
        // La página mostraba otro destino: se muestra el envío real y se pide confirmar (nunca se cobra algo no visto)
        remember_input();
        flash('info', $summary['shipping'] > 0
            ? __('Calculamos el envío a {ciudad}: {costo}. Revisa el total y confirma tu pedido.', ['ciudad' => $customer['city'], 'costo' => money($summary['shipping'])])
            : __('El envío a {ciudad} es gratis. Revisa el total y confirma tu pedido.', ['ciudad' => $customer['city']]));
        redirect('/finalizar-compra/');
    }

    try {
        $order = Orders::place($customer, $method, $delivery, ['department' => $customer['department'], 'city' => $customer['city']]);
    } catch (UserFacingException $e) {
        remember_input();
        flash('error', $e->getMessage());
        redirect('/finalizar-compra/');
    }

    if ($vipTerms) {
        Orders::history((int) $order['id'], 'Aceptó los términos de la Tarjeta VIP · versión del ' . format_date($vipTerms['updated_at'] ?? null, true) . ' · ' . substr(hash('sha256', (string) $vipTerms['content_html']), 0, 12), $customer['name']);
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
        $_SESSION['paying_order'] = $order['order_number'];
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
    // Pago en proceso (p. ej. PSE): al recargar la página se le pregunta a Wompi, máximo cada 30 segundos
    $checked = Wompi::enabled()
        ? db()->fetchColumn("SELECT MAX(COALESCE(checked_at, created_at)) FROM payment_transactions WHERE order_id = ? AND status = 'PENDING'", [(int) $order['id']])
        : null;
    if ($checked && strtotime($checked) < time() - 30) {
        Wompi::syncOrder($order, 4);
        $order = db()->fetch('SELECT * FROM orders WHERE id = ?', [(int) $order['id']]);
    }
    return view('shop/order', [
        'order' => $order,
        'payBlock' => Orders::payBlock($order),
        'items' => Orders::items((int) $order['id']),
        'justPlaced' => ($_SESSION['last_order'] ?? '') === $order['order_number'],
        'meta' => ['title' => __('Pedido') . ' ' . $order['order_number'], 'robots' => 'noindex'],
    ]);
});

// Pagar en línea un pedido ya creado: primer pago desde el enlace que envía el consultorio o reintento
$router->post('/pedido/{number}/pagar/', function ($p) use ($findOrder) {
    Auth::verifyCsrf();
    $order = $findOrder($p['number']);
    $id = (int) $order['id'];
    $reload = fn () => db()->fetch('SELECT * FROM orders WHERE id = ?', [$id]);
    $messages = [
        'proceso' => __('Tu pago anterior todavía está en proceso. Espera la confirmación antes de intentar de nuevo.'),
        'vencido' => __('El plazo para pagar en línea este pedido terminó. Escríbenos por WhatsApp y te enviamos un enlace nuevo.'),
        'pagado' => __('Este pedido ya está pagado. ¡Gracias!'),
    ];
    $stop = function (?string $block) use ($messages, $order): void {
        if ($block !== null) {
            flash('info', $messages[$block] ?? __('Este pedido no se puede pagar en línea en este momento. Escríbenos por WhatsApp y te ayudamos.'));
            redirect(Orders::publicUrl($order));
        }
    };

    $block = Orders::payBlock($order);
    if ($block !== 'proceso') {
        $stop($block);
    }
    $attempts = (int) db()->fetchColumn(
        "SELECT COUNT(*) FROM order_history WHERE order_id = ? AND message LIKE 'El cliente % pago en línea%' AND created_at > ?",
        [$id, date('Y-m-d H:i:s', time() - 3600)]
    );
    if ($attempts >= 8) {
        flash('error', __('Hiciste muchos intentos de pago seguidos. Espera un momento o escríbenos por WhatsApp y te ayudamos.'));
        redirect(Orders::publicUrl($order));
    }

    // Antes de abrir otro cobro se le pregunta a Wompi si ya hay un pago del que no nos enteramos
    $known = Wompi::syncOrder($order, 6);
    $order = $reload();
    $stop(Orders::payBlock($order));

    // Si el inventario se liberó al rechazarse el pago, se vuelve a reservar
    try {
        Orders::reserveAgain($order);
    } catch (UserFacingException $e) {
        flash('error', $e->getMessage());
        redirect(Orders::publicUrl($order));
    }
    // Wompi no acepta dos veces la misma referencia: solo se conserva si confirma que nadie la ha usado
    // (así, dos pestañas abiertas no pueden terminar en dos cobros)
    $used = $known !== false || (int) db()->fetchColumn('SELECT COUNT(*) FROM payment_transactions WHERE reference = ?', [(string) $order['payment_reference']]);
    $reference = $used ? $order['order_number'] . '-' . strtoupper(substr(random_token(3), 0, 5)) : $order['payment_reference'];
    db()->update('orders', [
        'payment_reference' => $reference,
        'payment_status' => 'pendiente',
        'pay_expires_at' => $order['pay_expires_at'] ?? date('Y-m-d H:i:s', time() + Orders::payWindowHours() * 3600),
        'updated_at' => now(),
    ], "id = :id AND payment_status IN ('pendiente', 'rechazado')", ['id' => $id]);
    $first = $order['payment_status'] !== 'rechazado' && !Wompi::transactions($id);
    Orders::history($id, $first ? 'El cliente inició el pago en línea' : 'El cliente reintentó el pago en línea', $order['customer_name']);
    $order = $reload();
    $stop(Orders::payBlock($order));
    $_SESSION['paying_order'] = $order['order_number'];
    redirect_external(Wompi::checkoutUrl($order));
});

// "Volver a comprar": pone en el carrito lo que siga disponible del pedido
$router->post('/pedido/{number}/repetir/', function ($p) use ($findOrder, $cartPayload) {
    Auth::verifyCsrf();
    $order = $findOrder($p['number']);
    $result = Orders::reorder($order);
    $messages = [];
    if ($result['added'] > 0) {
        $messages[] = $result['added'] === 1
            ? __('Agregamos 1 producto de tu pedido al carrito.')
            : __('Agregamos {n} productos de tu pedido al carrito.', ['n' => $result['added']]);
    }
    if ($result['adjusted']) {
        $messages[] = __('Algunos productos tienen menos unidades disponibles y ajustamos la cantidad: {lista}.', ['lista' => implode(', ', $result['adjusted'])]);
    }
    if ($result['skipped']) {
        $messages[] = __('Ya no están disponibles: {lista}.', ['lista' => implode(', ', $result['skipped'])]);
    }
    $ok = $result['added'] > 0;
    if (wants_json()) {
        json_response(['ok' => $ok, 'message' => implode(' ', $messages), 'added' => $result['added'], 'skipped' => $result['skipped'],
            'adjusted' => $result['adjusted'], 'cart' => $cartPayload(Cart::summary('envio'))], $ok ? 200 : 422);
    }
    foreach ($messages as $i => $m) {
        flash($ok && $i === 0 ? 'success' : ($ok ? 'info' : 'error'), $m);
    }
    redirect($ok ? '/carrito/' : Orders::publicUrl($order));
});

// ================================================================== Favoritos
$router->get('/favoritos/', function () {
    return view('shop/wishlist', [
        'products' => Wishlist::products(),
        'meta' => ['title' => __('Mis favoritos'), 'robots' => 'noindex'],
    ]);
});

$router->post('/favoritos/alternar/', function () {
    Auth::verifyCsrf();
    $productId = (int) input('producto');
    try {
        $active = Wishlist::toggle($productId);
        $ok = true;
        $message = $active ? __('Guardado en tus favoritos.') : __('Quitado de tus favoritos.');
    } catch (UserFacingException $e) {
        $ok = false;
        $active = Wishlist::has($productId);
        $message = $e->getMessage();
    }
    if (wants_json()) {
        json_response(['ok' => $ok, 'active' => $active, 'count' => Wishlist::count(), 'message' => $message], $ok ? 200 : 422);
    }
    flash($ok ? 'success' : 'error', $message);
    back('/favoritos/');
});

// ================================================================== Envíos
$router->get('/envios/', function () {
    $destination = Shipping::destination();
    $summary = Cart::summary('envio', $destination);
    return view('shop/shipping', [
        'zones' => Shipping::zonesForDisplay(),
        'departments' => Shipping::departments(),
        'destination' => $destination,
        'quote' => $destination ? Shipping::quote($destination['department'], $destination['city'], $summary['subtotal'] - $summary['discount'], $summary['weight']) : null,
        'summary' => $summary,
        'carriers' => Shipping::CARRIERS,
        'meta' => [
            'title' => __('Envíos y entregas'),
            'description' => __('Costos y tiempos de envío a toda Colombia desde Rionegro, Antioquia. Calcula el envío a tu ciudad.'),
        ],
    ]);
});

$router->post('/envios/cotizar/', function () use ($cartPayload) {
    Auth::verifyCsrf();
    $dept = mb_substr(trim((string) input('departamento')), 0, 100);
    $city = mb_substr(trim((string) input('ciudad')), 0, 100);
    $delivery = (string) input('entrega') === 'recoger' ? 'recoger' : 'envio';
    [$deptCode, $cityCode] = Shipping::resolve($dept, $city);
    $ok = $deptCode !== null && $cityCode !== null;
    $message = $ok ? '' : ($deptCode === null
        ? __('Elige el departamento de la lista.')
        : __('No encontramos el municipio “{ciudad}” en {departamento}.', ['ciudad' => $city, 'departamento' => Shipping::departmentName($deptCode)]));
    // Se guarda lo escrito aunque no se reconozca (para volver a llenar el formulario)
    $destination = Shipping::setDestination($dept, $city);
    $ship = Cart::summary('envio', $destination);
    $pickup = Cart::summary('recoger', $destination);
    $quote = Shipping::quote($destination['department'], $destination['city'], $ship['subtotal'] - $ship['discount'], $ship['weight']);
    if ($ship['free_shipping_coupon'] && $quote['known'] && !$quote['never_free']) {
        $quote['cost'] = 0.0;
        $quote['free'] = true;
        $quote['missing_for_free'] = 0.0;
    }
    if ($ok && !$quote['known']) {
        // El municipio existe pero ninguna zona activa lo atiende
        $ok = false;
        $message = __('Por ahora no tenemos envíos a {ciudad}. Escríbenos por WhatsApp y lo coordinamos.', ['ciudad' => $destination['city']]);
    } elseif ($ok) {
        $message = $quote['free']
            ? __('Envío gratis a {ciudad} · {eta}.', ['ciudad' => $destination['city'], 'eta' => $quote['eta']])
            : __('Envío a {ciudad}: {costo} · {eta}.', ['ciudad' => $destination['city'], 'costo' => money($quote['cost']), 'eta' => $quote['eta']]);
        if ($ship['free_shipping_blocked']) {
            $message .= ' ' . __('El cupón de envío gratis no aplica para esta zona.');
        }
    }
    $payload = [
        'ok' => $ok,
        'message' => $message,
        'destination' => ['department' => $destination['department'], 'city' => $destination['city'],
            'department_code' => $destination['department_code'], 'city_code' => $destination['city_code']],
        'quote' => [
            'known' => $quote['known'],
            'zone' => isset($quote['zone']['name']) ? __($quote['zone']['name']) : null,
            'cost' => money($quote['cost']),
            'cost_value' => (float) $quote['cost'],
            'free' => $quote['free'],
            'free_from' => $quote['free_from'] !== null ? money($quote['free_from']) : null,
            'free_from_value' => $quote['free_from'],
            'missing_for_free' => money($quote['missing_for_free']),
            'missing_for_free_value' => (float) $quote['missing_for_free'],
            'eta' => $quote['eta'],
            'carrier' => $quote['carrier'],
            'cod' => $quote['cod'],
        ],
        'totals' => ['ship' => money($ship['total']), 'pickup' => money($pickup['total'])],
        'cart' => $cartPayload($delivery === 'recoger' ? $pickup : $ship),
    ];
    if (wants_json()) {
        json_response($payload, $ok ? 200 : 422);
    }
    flash($ok ? 'success' : 'error', $message);
    back('/envios/');
});

// ================================================================== Reseñas
$router->post('/producto/{slug}/resena/', function ($p) {
    Auth::verifyCsrf();
    $product = Content::productBySlug($p['slug']);
    if (!$product) {
        abort(404);
    }
    $back = '/producto/' . $product['slug'] . '/';
    $user = auth_user();
    if (!$user) {
        if (wants_json()) {
            json_response(['ok' => false, 'message' => __('Inicia sesión para dejar tu opinión.'), 'login' => url('/mi-cuenta/ingresar/?volver=' . $back)], 401);
        }
        $_SESSION['intended'] = $back;
        flash('info', __('Inicia sesión para dejar tu opinión.'));
        redirect('/mi-cuenta/ingresar/');
    }
    $result = Reviews::submit(
        $user,
        (int) $product['id'],
        (int) input('calificacion'),
        mb_substr((string) input('titulo'), 0, 300),
        mb_substr((string) input('comentario'), 0, 4000)
    );
    if (wants_json()) {
        json_response($result, $result['ok'] ? 200 : 422);
    }
    if (!$result['ok']) {
        remember_input();
    }
    flash($result['ok'] ? 'success' : 'error', $result['message']);
    redirect($back);
});

// ================================================================== Wompi
$router->get('/pago/wompi/retorno/', function () {
    $txId = (string) input('id');
    $tx = $txId !== '' && Wompi::enabled() ? Wompi::fetchTransaction($txId, 8) : null;
    if (!$tx) {
        flash('info', __('Estamos confirmando tu pago. Te avisaremos por correo cuando se apruebe.'));
        $last = $_SESSION['paying_order'] ?? $_SESSION['last_order'] ?? null;
        $order = $last ? db()->fetch('SELECT * FROM orders WHERE order_number = ?', [$last]) : null;
        redirect($order ? Orders::publicUrl($order) : '/');
    }
    $order = Wompi::applyTransaction($tx, 'retorno');
    if (!$order) {
        abort(404);
    }
    if (!Orders::hasAccess($order)) {
        // La sesión no corresponde a quien hizo el pedido: no se muestra el detalle
        flash('info', __('Recibimos la respuesta del pago. Revisa tu correo para ver el estado de tu pedido.'));
        redirect('/');
    }
    // El mensaje sale del estado guardado en el pedido, no de lo que diga la URL
    $status = strtoupper((string) $tx['status']);
    if ($order['payment_status'] === 'aprobado') {
        flash('success', __('¡Pago aprobado! Gracias por tu compra.'));
    } elseif ($status === 'PENDING' || $status === 'APPROVED') {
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
        if (Auth::throttle('whk', 20, 60)) {
            log_error('Wompi: evento con firma inválida', ['ip' => client_ip()]); // Con tope: no se puede llenar el registro a propósito
        }
        json_response(['ok' => false], 401);
    }
    Wompi::handleEvent($payload);
    json_response(['ok' => true]);
});

// ================================================================== Cuenta del cliente
/** Pedidos de un cliente con resumen de artículos (para Resumen y Mis pedidos de la cuenta). */
$accountOrders = function (int $userId, int $limit, int $offset = 0): array {
    $orders = db()->fetchAll('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset, [$userId]);
    $summary = [];
    $packages = [];
    if ($orders) {
        $ids = array_map(fn ($o) => (int) $o['id'], $orders);
        $rows = db()->fetchAll('SELECT order_id, product_name, product_type FROM order_items WHERE order_id IN (' . implode(',', $ids) . ') ORDER BY id');
        foreach ($rows as $r) {
            $summary[$r['order_id']][] = $r['product_name'];
            if ($r['product_type'] === 'servicio') {
                $packages[$r['order_id']] = true;
            }
        }
    }
    return ['orders' => $orders, 'summary' => $summary, 'packages' => $packages];
};

$router->get('/mi-cuenta/', function () use ($accountOrders) {
    $user = Auth::requireLogin();
    $uid = (int) $user['id'];
    $data = $accountOrders($uid, 1);
    return view('account/dashboard', $data + [
        'user' => $user,
        'last' => $data['orders'][0] ?? null,
        'orderCount' => (int) db()->fetchColumn('SELECT COUNT(*) FROM orders WHERE user_id = ?', [$uid]),
        'reviewCount' => (int) db()->fetchColumn('SELECT COUNT(*) FROM product_reviews WHERE user_id = ?', [$uid]),
        'meta' => ['title' => __('Mi cuenta'), 'robots' => 'noindex'],
    ]);
});

$router->get('/mi-cuenta/pedidos/', function () use ($accountOrders) {
    $user = Auth::requireLogin();
    $uid = (int) $user['id'];
    $total = (int) db()->fetchColumn('SELECT COUNT(*) FROM orders WHERE user_id = ?', [$uid]);
    $show = min(100, max(10, (int) input('mostrar') ?: 10));
    $data = $accountOrders($uid, $show);
    return view('account/orders', $data + [
        'user' => $user,
        'total' => $total,
        'show' => $show,
        'meta' => ['title' => __('Mis pedidos'), 'robots' => 'noindex'],
    ]);
});

$router->get('/mi-cuenta/resenas/', function () {
    $user = Auth::requireLogin();
    $reviews = db()->fetchAll(
        'SELECT r.*, p.name AS product_name, p.slug AS product_slug FROM product_reviews r JOIN products p ON p.id = r.product_id WHERE r.user_id = ? ORDER BY r.created_at DESC LIMIT 50',
        [(int) $user['id']]
    );
    return view('account/reviews', ['user' => $user, 'reviews' => $reviews, 'meta' => ['title' => __('Mis reseñas'), 'robots' => 'noindex']]);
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
    $result = Auth::attempt((string) input('email'), post_secret('password'));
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

// ---------------------------------------------------------------- Entrar con código (sin contraseña)
/** Termina un ingreso exitoso: va a la página a la que quería entrar o a Mi cuenta. */
$finishLogin = function (string $welcomeName = ''): never {
    $intended = $_SESSION['intended'] ?? '/mi-cuenta/';
    unset($_SESSION['intended']);
    if ($welcomeName !== '') {
        flash('success', __('¡Hola, {nombre}! Qué bueno verte.', ['nombre' => explode(' ', $welcomeName)[0]]));
    }
    redirect($intended);
};

/** Sin un servidor de correo configurado no se puede prometer un código ni un enlace: se dice la verdad. */
$requireMail = function (string $back): void {
    if (!Mailer::ready()) {
        flash('error', __('Por ahora no podemos enviar correos. Entra con tu contraseña o escríbenos por WhatsApp y te ayudamos.'));
        redirect($back);
    }
};

$adminBlockedMessage = fn (): string => __('Esta cuenta es del equipo de la clínica. Ingresa por el acceso de administración con tu contraseña: /admin/ingresar/');

$router->post('/mi-cuenta/ingresar/codigo/', function () use ($requireMail) {
    Auth::verifyCsrf();
    if (Auth::check()) {
        redirect('/mi-cuenta/');
    }
    $requireMail('/mi-cuenta/ingresar/');
    $email = mb_strtolower(mb_substr(trim((string) input('email')), 0, 190));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        remember_input();
        flash('error', __('Escribe un correo electrónico válido.'));
        redirect('/mi-cuenta/ingresar/');
    }
    if (!Auth::throttle('lcs', 10, 60)) {
        remember_input();
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/ingresar/');
    }
    $existing = db()->fetch('SELECT role FROM users WHERE email = ?', [$email]);
    // Las cuentas administrativas solo entran con su contraseña por /admin/ingresar/. En pantalla no se dice (sería
    // revelar qué correo administra el sitio): se le explica por correo a su dueño.
    $result = LoginCode::issue($email, $existing && $existing['role'] === 'admin');
    if ($result === 'limit') {
        remember_input();
        flash('error', __('Ya enviamos varios códigos a este correo. Espera un rato antes de pedir otro.'));
        redirect('/mi-cuenta/ingresar/');
    }
    $_SESSION['login_code'] = ['email' => $email, 'optin' => !empty($_POST['ofertas'])];
    flash($result === 'sent' ? 'success' : 'info', $result === 'sent'
        ? __('Si el correo es válido, te enviamos un código de 6 dígitos. Revisa también la carpeta de spam.')
        : __('Ya te enviamos un código hace un momento. Revisa tu correo (y la carpeta de spam).'));
    redirect('/mi-cuenta/ingresar/codigo/');
});

$router->get('/mi-cuenta/ingresar/codigo/', function () {
    if (Auth::check()) {
        redirect('/mi-cuenta/');
    }
    $pending = $_SESSION['login_code'] ?? null;
    if (!$pending) {
        redirect('/mi-cuenta/ingresar/');
    }
    return view('account/login-code', [
        'email' => $pending['email'],
        'cooldown' => LoginCode::cooldown($pending['email']),
        'meta' => ['title' => __('Escribe tu código'), 'robots' => 'noindex'],
    ]);
});

$router->post('/mi-cuenta/ingresar/codigo/reenviar/', function () {
    Auth::verifyCsrf();
    $pending = $_SESSION['login_code'] ?? null;
    if (!$pending) {
        redirect('/mi-cuenta/ingresar/');
    }
    if (!Auth::throttle('lcs', 10, 60)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/ingresar/codigo/');
    }
    $result = LoginCode::issue($pending['email'], db()->fetchColumn('SELECT role FROM users WHERE email = ?', [$pending['email']]) === 'admin');
    if ($result === 'sent') {
        flash('success', __('Te enviamos un código nuevo. El anterior ya no sirve.'));
    } elseif ($result === 'cooldown') {
        flash('info', __('Espera un momento antes de pedir otro código.'));
    } else {
        flash('error', __('Ya enviamos varios códigos a este correo. Espera un rato antes de pedir otro.'));
    }
    redirect('/mi-cuenta/ingresar/codigo/');
});

$router->post('/mi-cuenta/ingresar/codigo/verificar/', function () use ($finishLogin, $adminBlockedMessage) {
    Auth::verifyCsrf();
    $pending = $_SESSION['login_code'] ?? null;
    if (!$pending) {
        redirect('/mi-cuenta/ingresar/');
    }
    $email = $pending['email'];
    if (!Auth::throttle('lcv', 20, 60)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/ingresar/codigo/');
    }
    $code = preg_replace('/\D+/', '', (string) input('codigo'));
    $result = strlen($code) === 6 ? LoginCode::verify($email, $code) : -1;
    if ($result !== true) {
        if ($result === -1) {
            flash('error', __('Escribe los 6 dígitos del código.'));
        } elseif ($result === 0) {
            flash('error', __('El código no es válido o ya venció. Solicita uno nuevo.'));
        } else {
            flash('error', __('Código incorrecto. Te quedan {n} intentos.', ['n' => $result]));
        }
        redirect('/mi-cuenta/ingresar/codigo/');
    }

    $user = db()->fetch('SELECT * FROM users WHERE email = ?', [$email]);
    if ($user && $user['role'] === 'admin') {
        unset($_SESSION['login_code']);
        flash('error', $adminBlockedMessage());
        redirect('/mi-cuenta/ingresar/');
    }
    $name = mb_substr(trim((string) input('nombre')), 0, 150);
    $optin = !empty($pending['optin']);
    unset($_SESSION['login_code']);
    if ($user) {
        Auth::loginVerified($user, $optin);
        $finishLogin($user['name']);
    }
    $user = Auth::createVerifiedCustomer($email, $name, null, $optin);
    Auth::loginVerified($user);
    if (mb_strlen($name) < 3) {
        flash('info', __('Completa tu nombre en Mis datos para que tus pedidos salgan a tu nombre.'));
    }
    $finishLogin($user['name']);
});

// ---------------------------------------------------------------- Continuar con Google
$router->post('/mi-cuenta/ingresar/google/', function () {
    Auth::verifyCsrf();
    if (Auth::check()) {
        redirect('/mi-cuenta/');
    }
    if (!GoogleLogin::configured()) {
        flash('error', __('El ingreso con Google no está disponible por ahora. Usa un código por correo.'));
        redirect('/mi-cuenta/ingresar/');
    }
    if (!Auth::throttle('ggl', 20, 60)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/ingresar/');
    }
    redirect_external(GoogleLogin::authorizationUrl(!empty($_POST['ofertas'])));
});

$router->get('/mi-cuenta/ingresar/google/callback/', function () use ($finishLogin, $adminBlockedMessage) {
    $result = GoogleLogin::handleCallback($_GET);
    if (is_string($result)) {
        flash('error', $result);
        redirect('/mi-cuenta/ingresar/');
    }
    $user = db()->fetch('SELECT * FROM users WHERE google_sub = ?', [$result['sub']])
        ?: db()->fetch('SELECT * FROM users WHERE email = ?', [$result['email']]);
    if ($user && $user['role'] === 'admin') {
        flash('error', $adminBlockedMessage());
        redirect('/mi-cuenta/ingresar/');
    }
    if ($user && $user['google_sub'] !== null && $user['google_sub'] !== $result['sub']) {
        // Ese correo ya está vinculado a OTRA cuenta de Google
        flash('error', __('Ese correo está vinculado a otra cuenta de Google. Usa un código por correo.'));
        redirect('/mi-cuenta/ingresar/');
    }
    if ($user) {
        if ($user['google_sub'] === null) {
            db()->update('users', ['google_sub' => $result['sub']], 'id = :id', ['id' => $user['id']]);
            $user['google_sub'] = $result['sub'];
        }
        Auth::loginVerified($user, $result['optin']);
        $finishLogin($user['name']);
    }
    $user = Auth::createVerifiedCustomer($result['email'], $result['name'], $result['sub'], $result['optin']);
    Auth::loginVerified($user);
    $finishLogin($user['name']);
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
    $password = post_secret('password');
    $errors = [];
    if (mb_strlen($name) < 3) {
        $errors[] = __('Escribe tu nombre completo.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = __('Escribe un correo electrónico válido.');
    } elseif (db()->fetchColumn('SELECT COUNT(*) FROM users WHERE email = ?', [$email])) {
        $errors[] = __('Ya existe una cuenta con ese correo. ¿Olvidaste tu contraseña?');
    }
    if ($problem = password_problem($password)) {
        $errors[] = $problem;
    }
    if ($password !== post_secret('password_confirmation')) {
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
    try {
        $id = db()->insert('users', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone ?: null,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'marketing_opt_in' => !empty($_POST['ofertas']) ? 1 : 0,
        'marketing_opt_in_at' => !empty($_POST['ofertas']) ? now() : null,
        'role' => 'customer',
        'created_at' => now(),
        ]);
    } catch (PDOException $e) {
        if ((string) $e->getCode() !== '23000') {
            throw $e;
        }
        remember_input(); // Doble clic o dos registros a la vez con el mismo correo
        flash('error', __('Ya existe una cuenta con ese correo. ¿Olvidaste tu contraseña?'));
        redirect('/mi-cuenta/registro/');
    }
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
    $new = post_secret('password_nueva');
    $wantsOptIn = !empty($_POST['ofertas']);
    if ($wantsOptIn !== !empty($user['marketing_opt_in'])) {
        $data['marketing_opt_in'] = $wantsOptIn ? 1 : 0;
        $data['marketing_opt_in_at'] = $wantsOptIn ? now() : null;
    }
    if ($new !== '') {
        // Las cuentas creadas con código o Google no tienen contraseña: pueden crear una sin la actual
        if ($user['password_hash'] !== '') {
            if (!Auth::throttle('pwd', 10, 60, 'u' . $user['id'])) {
                flash('error', __('Demasiados intentos fallidos. Espera unos minutos e inténtalo de nuevo.'));
                redirect('/mi-cuenta/datos/');
            }
            $current = post_secret('password_actual');
            if (str_contains($current, "\0") || !password_verify($current, $user['password_hash'])) {
                flash('error', __('La contraseña actual no es correcta.'));
                redirect('/mi-cuenta/datos/');
            }
        }
        if ($problem = password_problem($new)) {
            flash('error', $problem);
            redirect('/mi-cuenta/datos/');
        }
        $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
    }
    db()->update('users', $data, 'id = :id', ['id' => $user['id']]);
    if (isset($data['password_hash'])) {
        Auth::keepSession((int) $user['id']); // Las sesiones abiertas en otros dispositivos se cierran
        flash('info', __('Cambiaste tu contraseña: cerramos tu sesión en los demás dispositivos.'));
    }
    flash('success', __('Tus datos se guardaron correctamente.'));
    redirect('/mi-cuenta/datos/');
});

$router->post('/mi-cuenta/cerrar-sesiones/', function () {
    $user = Auth::requireLogin();
    Auth::verifyCsrf();
    Auth::closeOtherSessions((int) $user['id']);
    flash('success', __('Cerramos tu sesión en los demás dispositivos.'));
    redirect('/mi-cuenta/datos/');
});

$router->get('/mi-cuenta/recuperar/', function () {
    return view('account/forgot', ['meta' => ['title' => __('Recuperar contraseña'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/recuperar/', function () use ($requireMail) {
    Auth::verifyCsrf();
    $requireMail('/mi-cuenta/recuperar/');
    if (!Auth::throttle('rst', 5)) {
        flash('error', __('Demasiados intentos desde tu conexión. Inténtalo de nuevo en un rato.'));
        redirect('/mi-cuenta/recuperar/');
    }
    $email = mb_strtolower(trim((string) input('email')));
    $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? db()->fetch('SELECT * FROM users WHERE email = ?', [$email]) : null;
    // También con tope por correo: nadie puede llenarle el buzón a otra persona desde muchas conexiones
    if ($user && Auth::throttle('rse', 4, 60, $email)) {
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

/** Cuenta que está restableciendo su contraseña: el enlace del correo se canjea una vez y queda en la sesión. */
$resetUser = function (): ?array {
    $saved = $_SESSION['pw_reset'] ?? null;
    if (!is_array($saved)) {
        return null;
    }
    $user = db()->fetch('SELECT * FROM users WHERE id = ?', [(int) $saved['id']]);
    if (!$user || !$user['reset_token'] || $user['reset_expires'] < now() || !hash_equals($user['reset_token'], (string) $saved['hash'])) {
        unset($_SESSION['pw_reset']);
        return null;
    }
    return $user;
};

$router->get('/mi-cuenta/restablecer/', function () use ($resetUser) {
    $token = (string) input('token');
    if ($token !== '') {
        // Se redirige a la dirección limpia: el token no queda en el historial ni llega a Google Analytics o Meta
        $user = db()->fetch('SELECT id FROM users WHERE email = ?', [mb_strtolower((string) input('email'))]);
        $_SESSION['pw_reset'] = ['id' => (int) ($user['id'] ?? 0), 'hash' => hash('sha256', $token)];
        redirect('/mi-cuenta/restablecer/');
    }
    if (!$resetUser()) {
        flash('error', __('El enlace no es válido o ya venció. Solicita uno nuevo.'));
        redirect('/mi-cuenta/recuperar/');
    }
    return view('account/reset', ['meta' => ['title' => __('Nueva contraseña'), 'robots' => 'noindex']]);
});

$router->post('/mi-cuenta/restablecer/', function () use ($resetUser) {
    Auth::verifyCsrf();
    $user = $resetUser();
    if (!$user) {
        flash('error', __('El enlace no es válido o ya venció. Solicita uno nuevo.'));
        redirect('/mi-cuenta/recuperar/');
    }
    $password = post_secret('password');
    $problem = password_problem($password, $user['role'] === 'admin' ? 10 : 8)
        ?? ($password !== post_secret('password_confirmation') ? __('Las contraseñas no coinciden.') : null);
    if ($problem) {
        flash('error', $problem);
        redirect('/mi-cuenta/restablecer/');
    }
    unset($_SESSION['pw_reset']);
    db()->update('users', [
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'reset_token' => null,
        'reset_expires' => null,
        'email_verified_at' => $user['email_verified_at'] ?: now(), // recibió el enlace en su correo
        'updated_at' => now(),
    ], 'id = :id', ['id' => $user['id']]);
    Auth::login(db()->fetch('SELECT * FROM users WHERE id = ?', [$user['id']]));
    flash('success', __('Tu contraseña se actualizó.'));
    redirect($user['role'] === 'admin' ? '/admin/' : '/mi-cuenta/');
});
