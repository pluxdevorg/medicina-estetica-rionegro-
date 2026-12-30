<?php
/**
 * Definición de las secciones del panel administrativo que usan el
 * editor genérico (listado + formulario). Para agregar un campo nuevo
 * basta con añadir la columna en la base de datos y declararlo aquí.
 *
 * Tipos de campo: text, email, number, money, textarea, html, select,
 * checkbox, checkboxes, image, gallery, datetime, password, slug, variants (opciones y paquetes).
 *
 * Opciones de cada sección:
 *   'nav'       => ['group' => ventas|catalogo|marketing|sitio|config, 'label' => texto corto del menú, 'order' => n, 'sub' => bool]
 *   'scope'     => columnas fijas (filtran el listado y se guardan siempre con ese valor)
 *   'subtitle'  => fn (array $row): string   línea gris bajo el nombre en el listado (texto plano)
 *   'sections'  => ['Nombre del grupo' => ['help' => '…', 'collapsed' => bool]]   tarjetas del formulario
 *   'validate'  => fn (array $data, ?array $old): array   errores ['campo' => 'mensaje'] (no se guarda si hay alguno)
 *   'parent'    => columna              la fila se edita dentro de otra de la misma tabla (paquetes de un servicio)
 *   'after_duplicate' => fn (int $id, int $newId)   copia lo que depende del registro
 *   'duplicate' => true                    muestra "Duplicar" (copia oculta con URL y referencia nuevas)
 *   'bulk'      => ['on' => 'Mostrar', 'off' => 'Ocultar']   textos de las acciones en lote sobre is_active
 *
 * Opciones de cada campo además de las del formulario:
 *   'list'      => true | ['label' => 'Título corto', 'sort' => bool, 'toggle' => bool, 'priority' => 1|2, 'primary' => bool]
 *                  priority 2 = se oculta en pantallas medianas (tabletas).
 *   'cell'      => fn ($value, array $row): string   HTML propio de la celda (debe escapar con e()).
 *   'list_only' => true   solo se muestra en el listado (no aparece en el formulario ni se guarda).
 *   'unique_message' => texto si el valor ya existe.
 */

$yesNo = ['1' => 'Sí', '0' => 'No'];

$treatmentCategories = fn () => array_column(db()->fetchAll('SELECT id, name FROM treatment_categories ORDER BY sort_order, name'), 'name', 'id');
$productCategories = fn () => array_column(db()->fetchAll('SELECT id, name FROM product_categories ORDER BY sort_order, name'), 'name', 'id');
$treatmentsList = fn () => array_column(db()->fetchAll('SELECT id, title FROM treatments WHERE is_active = 1 ORDER BY title'), 'title', 'id');

// Nombres de categoría para la línea gris del listado (una sola consulta por página)
$categoryName = function ($id) use ($productCategories): string {
    static $map = null;
    $map ??= $productCategories();
    return (string) ($map[$id] ?? '');
};
$treatmentCategoryName = function ($id) use ($treatmentCategories): string {
    static $map = null;
    $map ??= $treatmentCategories();
    return (string) ($map[$id] ?? '');
};

// Celda de precio: oferta vigente (precio rebajado + precio normal tachado), oferta programada
// o precio normal con su "precio antes" tachado
$priceCell = function ($value, array $row): string {
    $state = AdminCrud::offerState($row);
    if ($state === 'vigente') {
        $pct = (int) round((1 - (float) $row['sale_price'] / (float) $value) * 100);
        $html = '<strong class="sale">' . e(money($row['sale_price'])) . '</strong> <s class="muted small compare">' . e(money($value)) . '</s>'
            . '<small class="offer-note is-on">Oferta −' . $pct . ' %' . ($row['sale_ends_at'] ? ' hasta ' . e(format_date($row['sale_ends_at'])) : '') . '</small>';
        return '<span class="price-cell">' . $html . '</span>';
    }
    $html = '<strong>' . e(money($value)) . '</strong>';
    if ($row['compare_price'] !== null && (float) $row['compare_price'] > (float) $value) {
        $html .= ' <s class="muted small compare">' . e(money($row['compare_price'])) . '</s>';
    }
    if ($state === 'programada') {
        $html .= '<small class="offer-note">Oferta de ' . e(money($row['sale_price'])) . ' desde ' . e(format_date($row['sale_starts_at'])) . '</small>';
    }
    return '<span class="price-cell">' . $html . '</span>';
};

// Calificación de las reseñas (solo lectura en el formulario)
$ratingInfo = function (?array $row): string {
    if (!$row) {
        return '';
    }
    $n = (int) ($row['rating_count'] ?? 0);
    $link = '<a href="' . e(url('/admin/resenas/?producto=' . (int) $row['id'] . '&estado=todas')) . '">Ver sus reseñas →</a>';
    if ($n === 0) {
        return '<p class="info-line">' . icon('star') . ' Aún no tiene reseñas aprobadas. ' . $link . '</p>';
    }
    return '<p class="info-line">' . icon('star') . ' <strong>' . e(number_format((float) $row['rating_avg'], 1, ',', '')) . ' de 5</strong> · '
        . $n . ($n === 1 ? ' reseña aprobada' : ' reseñas aprobadas') . '. ' . $link . '</p>';
};

// Celda de existencias según el control de inventario y el umbral de Ajustes
$stockCell = function ($value, array $row): string {
    if (!(int) $row['manage_stock']) {
        return '<span class="muted small">Sin límite</span>';
    }
    $stock = (int) $value;
    $low = (int) setting('low_stock_threshold', 3);
    $class = $stock <= 0 ? 'badge-danger' : ($stock <= $low ? 'badge-warning' : 'badge-success');
    $text = $stock <= 0 ? 'Agotado' : $stock . ' und.';
    return '<span class="badge ' . $class . '">' . e($text) . '</span>';
};

// Productos físicos y servicios (paquetes) comparten la tabla `products`; cada sección se filtra con 'scope'.
$productBase = [
    'order' => 'sort_order, name',
    'parent' => 'parent_id',
    'search' => ['name', 'sku', 'brand'],
    'timestamps' => true,
    'duplicate' => true,
    'bulk' => ['on' => 'Mostrar en la tienda', 'off' => 'Ocultar de la tienda'],
    'bulk_offers' => true,
    'view_url' => fn ($row) => '/producto/' . $row['slug'] . '/',
    'subtitle' => fn ($row) => implode(' · ', array_filter([$row['sku'] ? 'Ref. ' . $row['sku'] : '', $categoryName($row['category_id'])])),
    'filters' => [
        'category_id' => ['label' => 'Categoría', 'options' => $productCategories],
        'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Visibles', '0' => 'Ocultos']],
        // Filtro calculado: cada opción tiene una condición SQL fija (no viene del navegador)
        'oferta' => ['label' => 'Oferta', 'options' => ['vigente' => 'En oferta ahora', 'programada' => 'Oferta programada', 'sin' => 'Sin oferta'], 'sql' => [
            'vigente' => 'sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price AND (sale_starts_at IS NULL OR sale_starts_at <= NOW()) AND (sale_ends_at IS NULL OR sale_ends_at >= NOW())',
            'programada' => 'sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price AND sale_starts_at > NOW() AND (sale_ends_at IS NULL OR sale_ends_at >= NOW())',
            'sin' => '(sale_price IS NULL OR sale_price <= 0 OR sale_price >= price OR sale_ends_at < NOW())',
        ]],
    ],
    'sections' => [
        'General' => ['help' => 'Nombre, descripción y si se muestra en la tienda.'],
        'Precio' => ['help' => 'Valores en pesos colombianos (puedes escribir 120000 o 120.000). La oferta es opcional y puede tener fechas.'],
        'Inventario' => ['help' => 'Cuántas unidades hay. La tienda descuenta las vendidas y no deja comprar más de lo disponible.'],
        'Imágenes' => ['help' => 'La imagen principal aparece en el catálogo; las adicionales, en la ficha del producto.'],
        'Relación con tratamientos' => ['help' => 'Opcional. Muestra este producto también en la página del tratamiento.'],
        'SEO' => ['help' => 'Cómo aparece en Google. Si lo dejas vacío se usan el nombre y la descripción corta.', 'collapsed' => true],
        'Versión en inglés' => ['help' => 'Si un campo queda vacío, la versión en inglés muestra el texto en español.', 'collapsed' => true],
    ],
    'validate' => function (array $data, ?array $old): array {
        $errors = [];
        if (isset($data['price']) && (float) $data['price'] <= 0) {
            $errors['price'] = 'El precio debe ser mayor que $0.';
        }
        if (isset($data['price'], $data['compare_price']) && $data['compare_price'] !== null && (float) $data['compare_price'] <= (float) $data['price']) {
            $errors['compare_price'] = 'El “precio antes” debe ser mayor que el precio de venta. Déjalo vacío si no hay descuento.';
        }
        if (isset($data['stock']) && (int) $data['stock'] < 0) {
            $errors['stock'] = 'Las existencias no pueden ser negativas.';
        }
        // Oferta programada: precio de oferta menor que el precio y fechas en orden
        $sale = $data['sale_price'] ?? null;
        if ($sale !== null && isset($data['price'])) {
            if ((float) $sale <= 0) {
                $errors['sale_price'] = 'El precio de oferta debe ser mayor que $0 (o déjalo vacío para no tener oferta).';
            } elseif ((float) $sale >= (float) $data['price']) {
                $errors['sale_price'] = 'El precio de oferta debe ser menor que el precio de venta (' . money($data['price']) . ').';
            }
        }
        if ($sale === null && array_key_exists('sale_price', $data) && (!empty($data['sale_starts_at']) || !empty($data['sale_ends_at']))) {
            $errors['sale_price'] = 'Escribe el precio de oferta o borra las fechas de la oferta.';
        }
        if (!empty($data['sale_starts_at']) && !empty($data['sale_ends_at']) && strtotime($data['sale_ends_at']) <= strtotime($data['sale_starts_at'])) {
            $errors['sale_ends_at'] = '“Oferta hasta” debe ser posterior a “Oferta desde”.';
        }
        if (isset($data['weight_grams']) && (int) $data['weight_grams'] > 100000) {
            $errors['weight_grams'] = 'El peso parece demasiado alto: escríbelo en gramos (1 kg = 1000).';
        }
        return $errors;
    },
    'can_delete' => function ($row) {
        $used = (int) db()->fetchColumn('SELECT COUNT(*) FROM order_items WHERE product_id IN (SELECT id FROM products WHERE id = ? OR parent_id = ?)', [$row['id'], $row['id']]);
        return $used ? '“' . $row['name'] . '” ya tiene pedidos. Mejor ocúltalo para conservar el historial.' : null;
    },
];

$productFieldList = [
    // General
    'image' => ['label' => 'Imagen principal', 'type' => 'image', 'group' => 'Imágenes', 'list' => ['label' => 'Foto']],
    'name' => ['label' => 'Nombre del producto', 'type' => 'text', 'required' => true, 'group' => 'General', 'list' => ['label' => 'Producto', 'primary' => true]],
    'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'name', 'group' => 'General', 'width' => 'half', 'help' => 'Se genera sola a partir del nombre. Ej: crema-hidratante'],
    'category_id' => ['label' => 'Categoría', 'type' => 'select', 'options' => $productCategories, 'nullable' => true, 'width' => 'half', 'group' => 'General'],
    'brand' => ['label' => 'Marca', 'type' => 'text', 'max' => 120, 'width' => 'half', 'group' => 'General'],
    'short_description' => ['label' => 'Descripción corta', 'type' => 'textarea', 'group' => 'General', 'help' => 'Una o dos frases. Aparece junto al precio.'],
    'description_html' => ['label' => 'Descripción completa', 'type' => 'html', 'group' => 'General', 'help' => 'Beneficios, modo de uso, ingredientes…'],
    'is_active' => ['label' => 'Visible en la tienda', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'General', 'list' => ['label' => 'Visible'], 'help' => 'Desmárcalo para ocultarlo sin borrarlo.'],
    'is_featured' => ['label' => 'Destacado en el inicio', 'type' => 'checkbox', 'width' => 'third', 'group' => 'General', 'list' => ['label' => 'Destacado', 'priority' => 2]],
    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'third', 'group' => 'General', 'help' => 'Los números menores aparecen primero.'],
    // Precio
    'price' => ['label' => 'Precio de venta', 'type' => 'money', 'required' => true, 'width' => 'half', 'group' => 'Precio', 'help' => 'Lo que paga el cliente.', 'list' => ['label' => 'Precio'], 'cell' => $priceCell],
    'compare_price' => ['label' => 'Precio antes (tachado)', 'type' => 'money', 'nullable' => true, 'width' => 'half', 'group' => 'Precio', 'help' => 'Opcional y permanente. Se muestra tachado; debe ser mayor que el precio de venta.'],
    'sale_price' => ['label' => 'Precio de oferta', 'type' => 'money', 'nullable' => true, 'width' => 'third', 'group' => 'Precio', 'help' => 'Opcional. Mientras la oferta esté vigente, el cliente paga este valor.', 'hint' => ['price' => 'f-sale_price', 'compare' => 'f-price', 'label' => 'La oferta será de']],
    'sale_starts_at' => ['label' => 'Oferta desde', 'type' => 'datetime', 'nullable' => true, 'width' => 'third', 'group' => 'Precio', 'help' => 'Vacío = desde ya.'],
    'sale_ends_at' => ['label' => 'Oferta hasta', 'type' => 'datetime', 'nullable' => true, 'width' => 'third', 'group' => 'Precio', 'help' => 'Vacío = sin fecha de fin. Al pasar la fecha vuelve solo al precio normal.'],
    // Inventario
    'sku' => ['label' => 'Referencia (SKU)', 'type' => 'text', 'max' => 80, 'width' => 'third', 'group' => 'Inventario', 'help' => 'Código interno. Opcional.'],
    'manage_stock' => ['label' => 'Controlar inventario', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'Inventario'],
    'stock' => ['label' => 'Unidades disponibles', 'type' => 'number', 'min' => 0, 'default' => 0, 'width' => 'third', 'group' => 'Inventario', 'show_if' => 'manage_stock', 'list' => ['label' => 'Existencias'], 'cell' => $stockCell],
    'weight_grams' => ['label' => 'Peso con empaque (gramos)', 'type' => 'number', 'min' => 0, 'default' => 0, 'width' => 'third', 'group' => 'Inventario', 'help' => 'Para calcular el envío. Ej: 250. Desde el segundo kilo, cada kilo adicional puede costar más según la zona.'],
    'rating' => ['label' => 'Calificación de los clientes', 'type' => 'info', 'group' => 'General', 'render' => $ratingInfo],
    // Imágenes
    'gallery' => ['label' => 'Imágenes adicionales', 'type' => 'gallery', 'table' => 'product_images', 'fk' => 'product_id', 'group' => 'Imágenes'],
    // Tratamiento
    'treatment_id' => ['label' => 'Tratamiento relacionado', 'type' => 'select', 'options' => $treatmentsList, 'nullable' => true, 'group' => 'Relación con tratamientos', 'help' => 'Ej: un sérum post-láser puede enlazarse al tratamiento de láser.'],
    // SEO e inglés
    'seo_title' => ['label' => 'Título SEO (Google)', 'type' => 'text', 'group' => 'SEO'],
    'meta_description' => ['label' => 'Descripción para Google', 'type' => 'textarea', 'max' => 300, 'group' => 'SEO'],
    'name_en' => ['label' => 'Nombre en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
    'short_description_en' => ['label' => 'Descripción corta en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
    'description_html_en' => ['label' => 'Descripción completa en inglés', 'type' => 'html', 'group' => 'Versión en inglés'],
    'seo_title_en' => ['label' => 'Título SEO en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
    'meta_description_en' => ['label' => 'Descripción para Google en inglés', 'type' => 'textarea', 'max' => 300, 'group' => 'Versión en inglés'],
];

$productFields = ['fisico' => $productFieldList, 'servicio' => $productFieldList];

$productFields['fisico']['stock']['help'] = 'Se descuenta automáticamente con cada compra.';
$productFields['fisico']['sale_mode'] = ['label' => 'Cómo se vende', 'type' => 'select', 'options' => array_intersect_key(Variants::MODES, ['linea' => 1, 'consultar' => 1]), 'default' => 'linea', 'required' => true, 'group' => 'Precio',
    'help' => 'Elige “Sin valor visible” mientras confirmas el precio: el cliente ve el producto y pregunta por WhatsApp.'];
$productFields['fisico']['manage_stock']['help'] = 'Si lo desactivas, el producto se puede vender sin límite de unidades.';

$serviceFields = &$productFields['servicio'];
$serviceFields['name']['label'] = 'Nombre del servicio';
$serviceFields['name']['list']['label'] = 'Servicio';
$serviceFields['name']['help'] = 'Ej: Paquete Skin Luminous · 3 sesiones';
$serviceFields['sku']['label'] = 'Referencia (opcional)';
$serviceFields['manage_stock']['label'] = 'Limitar cupos';
$serviceFields['manage_stock']['default'] = 0;
$serviceFields['manage_stock']['help'] = 'Un servicio se compra en línea y se redime en el consultorio. Normalmente no necesita límite de cupos.';
$serviceFields['stock']['label'] = 'Cupos disponibles';
$serviceFields['stock']['list']['label'] = 'Cupos';
$serviceFields['short_description']['help'] = 'Una o dos frases: qué incluye y cuántas sesiones.';
$serviceFields['description_html']['help'] = 'Qué incluye, duración de cada sesión, recomendaciones…';
unset($serviceFields['brand'], $serviceFields['weight_grams']);
$serviceFields['name']['help'] = 'Ej: Skin Luminous. Las sesiones y los paquetes se escriben abajo, en “Precio”.';
$serviceFields['price']['label'] = 'Precio de 1 sesión';
$serviceFields['price']['help'] = 'Si el servicio tiene varias opciones, este es el de la primera.';
$serviceFields['sale_price']['help'] = 'Opcional. Se aplica solo a 1 sesión de la primera opción; los paquetes conservan su valor.';
$serviceFields['sale_mode'] = ['label' => 'Cómo se vende', 'type' => 'select', 'options' => Variants::MODES, 'default' => 'linea', 'required' => true, 'group' => 'Precio',
    'help' => 'Para vender en línea un servicio con varios valores, cada uno debe tener su nombre. Si no, usa “Desde el valor más bajo y se agenda valoración”.'];
$serviceFields['variants'] = ['label' => 'Opciones y paquetes', 'type' => 'variants', 'group' => 'Precio'];
unset($serviceFields);

return [

    // ------------------------------------------------------------ Catálogo
    'productos' => [
        'table' => 'products',
        'title' => 'Productos',
        'singular' => 'producto',
        'icon' => 'bag',
        'nav' => ['group' => 'catalogo', 'label' => 'Productos', 'order' => 10],
        'scope' => ['product_type' => 'fisico'],
        'fields' => $productFields['fisico'],
    ] + $productBase,

    'servicios' => [
        'table' => 'products',
        'title' => 'Servicios',
        'singular' => 'servicio',
        'icon' => 'gift',
        'nav' => ['group' => 'catalogo', 'label' => 'Servicios', 'order' => 20],
        'scope' => ['product_type' => 'servicio', 'parent_id' => null],
        'fields' => $productFields['servicio'],
        'subtitle' => fn ($row) => implode(' · ', array_filter([
            $row['sku'] ? 'Ref. ' . $row['sku'] : '', $categoryName($row['category_id']),
            ['valoracion' => 'Desde + valoración', 'whatsapp' => 'Por WhatsApp', 'consultar' => 'Valor a consultar'][$row['sale_mode']] ?? '',
        ])),
        'filters' => [
            'venta' => ['label' => 'Venta', 'options' => ['linea' => 'En línea', 'valoracion' => 'Con valoración', 'whatsapp' => 'Por WhatsApp', 'nombres' => 'Falta nombrar sus opciones'], 'sql' => [
                'linea' => "sale_mode = 'linea'",
                'valoracion' => "sale_mode = 'valoracion'",
                'whatsapp' => "sale_mode IN ('whatsapp', 'consultar')",
                'nombres' => Variants::pendingSql('products'),
            ]],
        ] + $productBase['filters'],
        'validate' => fn (array $data, ?array $old) => ($productBase['validate'])($data, $old) + Variants::validate($data),
        'after_save' => fn (int $id) => Variants::save($id),
        'after_duplicate' => fn (int $id, int $newId) => Variants::copy($id, $newId),
        'sections' => ['Inventario' => ['help' => 'Solo si quieres limitar cuántos paquetes se pueden vender.']] + $productBase['sections'],
    ] + $productBase,

    'categorias' => [
        'table' => 'product_categories',
        'title' => 'Categorías de la tienda',
        'singular' => 'categoría', 'gender' => 'f',
        'icon' => 'grid',
        'nav' => ['group' => 'catalogo', 'label' => 'Categorías', 'order' => 30],
        'order' => 'sort_order, name',
        'search' => ['name'],
        'view_url' => fn ($row) => '/tienda/categoria/' . $row['slug'] . '/',
        'subtitle' => fn ($row) => '/tienda/categoria/' . $row['slug'] . '/',
        'sections' => ['Versión en inglés' => ['collapsed' => true]],
        'fields' => [
            'image' => ['label' => 'Imagen', 'type' => 'image', 'list' => ['label' => 'Foto']],
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => ['primary' => true]],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'max' => 150, 'source' => 'name'],
            'description' => ['label' => 'Descripción', 'type' => 'textarea'],
            'products_count' => ['label' => 'Productos', 'type' => 'number', 'list_only' => true, 'list' => ['label' => 'Productos', 'sort' => false],
                'cell' => fn ($v, $row) => e((string) (int) db()->fetchColumn('SELECT COUNT(*) FROM products WHERE parent_id IS NULL AND category_id = ?', [$row['id']]))],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => ['priority' => 2], 'help' => 'Los números menores aparecen primero.'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'name_en' => ['label' => 'Nombre en inglés', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'description_en' => ['label' => 'Descripción en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
        'can_delete' => function ($row) {
            $n = (int) db()->fetchColumn('SELECT COUNT(*) FROM products WHERE parent_id IS NULL AND category_id = ?', [$row['id']]);
            return $n ? "La categoría “{$row['name']}” tiene $n productos. Muévelos a otra categoría antes de eliminarla." : null;
        },
    ],

    // ------------------------------------------------------------ Marketing
    'cupones' => [
        'table' => 'coupons',
        'title' => 'Cupones de descuento',
        'singular' => 'cupón',
        'icon' => 'tag',
        'nav' => ['group' => 'marketing', 'label' => 'Cupones', 'order' => 10],
        'order' => 'created_at DESC',
        'search' => ['code', 'description'],
        'timestamps' => 'created',
        'duplicate' => true,
        'bulk' => ['on' => 'Activar', 'off' => 'Desactivar'],
        'subtitle' => fn ($row) => (string) $row['description'],
        'sections' => [
            'Cupón' => ['help' => 'El código es lo que el cliente escribe en el carrito.'],
            'A qué aplica' => ['help' => 'Por defecto, a toda la tienda. Puedes limitarlo a productos, servicios, categorías o productos puntuales.'],
            'Condiciones' => ['help' => 'Todas son opcionales. Vacío = sin límite.'],
        ],
        'form_aside' => function (array $row): string {
            // Últimos pedidos que usaron el cupón
            $orders = db()->fetchAll('SELECT id, order_number, customer_name, total, discount, status, payment_status, created_at FROM orders WHERE coupon_code = ? ORDER BY created_at DESC LIMIT 10', [$row['code']]);
            $n = (int) db()->fetchColumn("SELECT COUNT(*) FROM orders WHERE coupon_code = ? AND status <> 'cancelado'", [$row['code']]);
            return render_partial('admin/partials/coupon-orders', ['orders' => $orders, 'count' => $n, 'coupon' => $row]);
        },
        'validate' => function (array $data, ?array $old): array {
            $errors = [];
            $type = $data['discount_type'] ?? 'percent';
            $value = (float) ($data['discount_value'] ?? 0);
            if ($type !== 'free_shipping' && array_key_exists('discount_value', $data)) {
                if ($value <= 0) {
                    $errors['discount_value'] = 'El valor del descuento debe ser mayor que 0.';
                } elseif ($type === 'percent' && $value > 100) {
                    $errors['discount_value'] = 'Un descuento en porcentaje no puede superar 100.';
                }
            }
            if (!empty($data['starts_at']) && !empty($data['expires_at']) && strtotime($data['expires_at']) <= strtotime($data['starts_at'])) {
                $errors['expires_at'] = '“Válido hasta” debe ser posterior a “Válido desde”.';
            }
            if (isset($data['max_uses'], $data['max_uses_per_customer']) && $data['max_uses_per_customer'] > $data['max_uses']) {
                $errors['max_uses_per_customer'] = 'El límite por cliente no puede ser mayor que los usos máximos del cupón.';
            }
            return $errors;
        },
        'before_save' => function (array $data, ?array $old) {
            // Envío gratis: el valor y el tope no aplican
            if (($data['discount_type'] ?? '') === 'free_shipping') {
                $data['discount_value'] = 0;
                $data['max_discount'] = null;
            } elseif (($data['discount_type'] ?? '') === 'fixed') {
                $data['max_discount'] = null;
            }
            return $data;
        },
        'fields' => [
            'code' => ['label' => 'Código', 'type' => 'text', 'max' => 50, 'required' => true, 'unique' => true, 'uppercase' => true, 'list' => ['primary' => true], 'width' => 'half', 'group' => 'Cupón', 'help' => 'Sin espacios. Ej: PRIMERAVEZ'],
            'description' => ['label' => 'Descripción interna', 'type' => 'text', 'max' => 255, 'width' => 'half', 'group' => 'Cupón', 'help' => 'Solo la ves tú. Ej: Campaña de Instagram de mayo'],
            'discount_type' => ['label' => 'Tipo de descuento', 'type' => 'select', 'options' => Coupons::TYPES, 'default' => 'percent', 'width' => 'third', 'group' => 'Cupón', 'help' => '“Envío gratis” no descuenta productos: solo quita el costo del envío.'],
            'discount_value' => ['label' => 'Valor del descuento', 'type' => 'money', 'width' => 'third', 'group' => 'Cupón', 'help' => 'Porcentaje: escribe 10 para 10 %. Valor fijo: 20000 para $20.000.', 'prefix' => '',
                'hide_if' => ['f-discount_type', 'free_shipping'],
                'list' => ['label' => 'Descuento'],
                'cell' => fn ($v, $row) => match ($row['discount_type']) {
                    'free_shipping' => '<span class="badge badge-info">' . icon('truck') . ' Envío gratis</span>',
                    'percent' => e(rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',') . ' %') . ($row['max_discount'] !== null ? '<small class="row-sub">tope ' . e(money($row['max_discount'])) . '</small>' : ''),
                    default => e(money($v)),
                }],
            'max_discount' => ['label' => 'Tope del descuento', 'type' => 'money', 'nullable' => true, 'width' => 'third', 'group' => 'Cupón', 'help' => 'Solo para porcentaje. Ej: 10 % con tope de $30.000. Vacío = sin tope.',
                'show_when' => ['f-discount_type', 'percent']],
            'is_active' => ['label' => 'Activo', 'type' => 'checkbox', 'default' => 1, 'group' => 'Cupón', 'list' => true, 'help' => 'Desactívalo para pausarlo sin borrarlo.'],
            'applies_to' => ['label' => 'Aplica a', 'type' => 'select', 'options' => Coupons::SCOPES, 'default' => 'all', 'group' => 'A qué aplica', 'width' => 'half',
                'help' => 'El descuento se calcula solo sobre lo que cumpla esta condición.'],
            'applies_ids' => ['label' => 'Elige cuáles', 'type' => 'idlist', 'group' => 'A qué aplica', 'switch' => 'applies_to', 'nullable' => true,
                'groups' => [
                    'categories' => ['label' => 'Categorías incluidas', 'options' => $productCategories],
                    'products' => ['label' => 'Productos y servicios incluidos', 'options' => fn () => array_column(db()->fetchAll("SELECT id, CONCAT(name, IF(product_type = 'servicio', ' (servicio)', ''), IF(is_active = 0, ' · oculto', '')) AS label FROM products WHERE parent_id IS NULL ORDER BY product_type, name"), 'label', 'id')],
                ]],
            'exclude_sale_items' => ['label' => 'No aplicar a productos que ya están en oferta', 'type' => 'checkbox', 'group' => 'A qué aplica', 'help' => 'Evita sumar el cupón a una rebaja (oferta vigente o “precio antes”).'],
            'min_subtotal' => ['label' => 'Compra mínima', 'type' => 'money', 'default' => 0, 'width' => 'third', 'group' => 'Condiciones', 'help' => '0 = sin mínimo.'],
            'max_uses' => ['label' => 'Usos máximos en total', 'type' => 'number', 'min' => 0, 'nullable' => true, 'width' => 'third', 'group' => 'Condiciones', 'help' => 'Vacío = ilimitado.'],
            'max_uses_per_customer' => ['label' => 'Usos por cliente', 'type' => 'number', 'min' => 1, 'nullable' => true, 'width' => 'third', 'group' => 'Condiciones', 'help' => 'Vacío = ilimitado. Se cuenta por correo.'],
            // Solo lectura: lo lleva el sistema (si se guardara desde el formulario podría pisar un uso recién contado)
            'used_count' => ['label' => 'Veces usado', 'type' => 'info', 'width' => 'third', 'group' => 'Condiciones',
                'render' => fn ($row) => '<p class="field-static"><strong>' . (int) ($row['used_count'] ?? 0) . '</strong> <small class="help">Se suma solo con cada pedido.</small></p>',
                'list' => ['label' => 'Usos'],
                'cell' => fn ($v, $row) => e((int) $v . ($row['max_uses'] !== null ? ' / ' . (int) $row['max_uses'] : ''))],
            'first_order_only' => ['label' => 'Solo primera compra', 'type' => 'checkbox', 'width' => 'third', 'group' => 'Condiciones', 'help' => 'Solo lo puede usar quien nunca ha comprado con ese correo o celular.'],
            'starts_at' => ['label' => 'Válido desde', 'type' => 'datetime', 'nullable' => true, 'width' => 'half', 'group' => 'Condiciones'],
            'expires_at' => ['label' => 'Válido hasta', 'type' => 'datetime', 'nullable' => true, 'width' => 'half', 'group' => 'Condiciones',
                'list' => ['label' => 'Vigencia', 'priority' => 2],
                'cell' => fn ($v, $row) => $row['starts_at'] && strtotime($row['starts_at']) > time()
                    ? e('Desde ' . format_date($row['starts_at'])) . ($v ? '<small class="row-sub">hasta ' . e(format_date($v)) . '</small>' : '')
                    : ($v ? e('Hasta ' . format_date($v)) : '<span class="muted small">Sin fecha</span>')],
            'coupon_state' => ['label' => 'Estado', 'type' => 'text', 'list_only' => true, 'list' => ['label' => 'Estado', 'sort' => false],
                'cell' => function ($v, $row) {
                    [$class, $text] = match (true) {
                        !(int) $row['is_active'] => ['badge-muted', 'Pausado'],
                        $row['expires_at'] && strtotime($row['expires_at']) < time() => ['badge-muted', 'Vencido'],
                        $row['max_uses'] !== null && (int) $row['used_count'] >= (int) $row['max_uses'] => ['badge-warning', 'Agotado'],
                        $row['starts_at'] && strtotime($row['starts_at']) > time() => ['badge-info', 'Programado'],
                        default => ['badge-success', 'Activo'],
                    };
                    return '<span class="badge ' . $class . '">' . $text . '</span>';
                }],
        ],
    ],

    // ------------------------------------------------------------ Contenido del sitio
    'tratamientos' => [
        'table' => 'treatments',
        'title' => 'Tratamientos',
        'singular' => 'tratamiento',
        'before_save' => function (array $data, ?array $old) {
            if ($old && isset($data['slug']) && $data['slug'] !== $old['slug']) {
                Content::rememberSlug($old['slug'], $data['slug']); // Los enlaces viejos llevan a la dirección nueva
            }
            return $data;
        },
        'icon' => 'sparkle',
        'nav' => ['group' => 'sitio', 'label' => 'Tratamientos', 'order' => 20],
        'order' => 'sort_order, title',
        'search' => ['title', 'card_title', 'slug'],
        'timestamps' => true,
        'duplicate' => true,
        'view_url' => fn ($row) => '/' . $row['slug'] . '/',
        'subtitle' => fn ($row) => $treatmentCategoryName($row['category_id']),
        'filters' => [
            'category_id' => ['label' => 'Categoría', 'options' => $treatmentCategories],
            'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Visibles', '0' => 'Ocultos']],
        ],
        'sections' => [
            'Contenido' => ['help' => 'Lo que ve el paciente en la página del tratamiento.'],
            'Dónde aparece' => ['help' => 'Secciones del sitio en las que se muestra la tarjeta del tratamiento.'],
            'Mapa corporal' => ['collapsed' => true],
            'SEO' => ['collapsed' => true, 'help' => 'Cómo aparece en Google.'],
            'Versión en inglés' => ['collapsed' => true, 'help' => 'Si un campo queda vacío, la versión en inglés muestra el texto en español.'],
        ],
        'fields' => [
            'image' => ['label' => 'Foto del tratamiento', 'type' => 'image', 'tall' => true, 'group' => 'Contenido', 'list' => ['label' => 'Foto']],
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'group' => 'Contenido', 'list' => ['label' => 'Tratamiento', 'primary' => true]],
            'card_title' => ['label' => 'Título corto (tarjetas)', 'type' => 'text', 'group' => 'Contenido', 'help' => 'Opcional. Texto que se muestra en las tarjetas del portafolio.'],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title', 'group' => 'Contenido', 'help' => 'Si la cambias, la dirección anterior lleva sola a la nueva. Mejor no cambiarla seguido: afecta el posicionamiento en Google.'],
            'excerpt' => ['label' => 'Resumen corto', 'type' => 'textarea', 'group' => 'Contenido', 'help' => 'Se usa en buscadores y tarjetas.'],
            'intro_html' => ['label' => '¿En qué consiste? (texto junto a la imagen)', 'type' => 'html', 'group' => 'Contenido'],
            'body_html' => ['label' => 'Información detallada (indicaciones, cuidados, duración…)', 'type' => 'html', 'group' => 'Contenido'],
            'category_id' => ['label' => 'Categoría', 'type' => 'select', 'options' => $treatmentCategories, 'nullable' => true, 'width' => 'half', 'group' => 'Dónde aparece'],
            'sort_order' => ['label' => 'Orden en el portafolio', 'type' => 'number', 'default' => 0, 'width' => 'half', 'group' => 'Dónde aparece', 'list' => ['label' => 'Orden', 'priority' => 2], 'help' => 'Los números menores aparecen primero.'],
            'for_women' => ['label' => 'Mostrar en "Para Ella"', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'Dónde aparece'],
            'for_men' => ['label' => 'Mostrar en "Para Él"', 'type' => 'checkbox', 'width' => 'third', 'group' => 'Dónde aparece'],
            'has_page' => ['label' => 'Tiene página propia', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'Dónde aparece', 'help' => 'Si se desmarca, la tarjeta abre WhatsApp.'],
            'is_featured' => ['label' => 'Destacado', 'type' => 'checkbox', 'width' => 'third', 'group' => 'Dónde aparece', 'list' => ['label' => 'Destacado', 'priority' => 2]],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'Dónde aparece', 'list' => true],
            'body_zones' => ['label' => 'Zonas del mapa corporal', 'type' => 'checkboxes', 'options' => BodyMap::zoneOptions(), 'help' => 'El tratamiento aparecerá en estas zonas del mapa corporal interactivo (/mapa-corporal/). Los de la categoría Rejuvenecimiento íntimo y postparto salen solos en la zona 14.', 'group' => 'Mapa corporal'],
            'seo_title' => ['label' => 'Título SEO (Google)', 'type' => 'text', 'group' => 'SEO'],
            'meta_description' => ['label' => 'Descripción para Google', 'type' => 'textarea', 'max' => 300, 'group' => 'SEO'],
            'title_en' => ['label' => 'Título en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'card_title_en' => ['label' => 'Título corto en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'excerpt_en' => ['label' => 'Resumen corto en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
            'intro_html_en' => ['label' => '¿En qué consiste? (inglés)', 'type' => 'html', 'group' => 'Versión en inglés'],
            'body_html_en' => ['label' => 'Información detallada (inglés)', 'type' => 'html', 'group' => 'Versión en inglés'],
            'seo_title_en' => ['label' => 'Título SEO en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'meta_description_en' => ['label' => 'Descripción para Google en inglés', 'type' => 'textarea', 'max' => 300, 'group' => 'Versión en inglés'],
        ],
    ],

    'categorias-tratamientos' => [
        'table' => 'treatment_categories',
        'title' => 'Categorías de tratamientos',
        'singular' => 'categoría', 'gender' => 'f',
        'icon' => 'grid',
        'nav' => ['group' => 'sitio', 'label' => 'Categorías', 'order' => 25, 'sub' => true],
        'order' => 'sort_order, name',
        'sections' => ['Versión en inglés' => ['collapsed' => true]],
        'fields' => [
            'icon' => ['label' => 'Ícono', 'type' => 'image', 'list' => ['label' => 'Ícono']],
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => ['primary' => true]],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'max' => 150, 'source' => 'name'],
            'description' => ['label' => 'Descripción', 'type' => 'textarea'],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => true, 'help' => 'Los números menores aparecen primero.'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'name_en' => ['label' => 'Nombre en inglés', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'description_en' => ['label' => 'Descripción en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
        'can_delete' => function ($row) {
            $n = (int) db()->fetchColumn('SELECT COUNT(*) FROM treatments WHERE category_id = ?', [$row['id']]);
            return $n ? "La categoría “{$row['name']}” tiene $n tratamientos. Muévelos a otra categoría antes de eliminarla." : null;
        },
    ],

    'blog' => [
        'table' => 'blog_posts',
        'title' => 'Blog',
        'singular' => 'artículo',
        'icon' => 'edit',
        'nav' => ['group' => 'sitio', 'label' => 'Blog', 'order' => 30],
        'order' => 'published_at DESC, id DESC',
        'search' => ['title', 'tag', 'slug'],
        'timestamps' => true,
        'bulk' => ['on' => 'Publicar', 'off' => 'Pasar a borrador'],
        'view_url' => fn ($row) => '/blog/' . $row['slug'] . '/',
        'subtitle' => fn ($row) => (string) $row['tag'],
        'filters' => [
            'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Publicados', '0' => 'Borradores']],
        ],
        'sections' => [
            'Artículo' => [],
            'Publicación' => ['help' => 'Desmarca “Publicado” para guardarlo como borrador, o pon una fecha futura para programarlo.'],
            'SEO' => ['collapsed' => true, 'help' => 'Cómo aparece en Google.'],
            'Versión en inglés' => ['collapsed' => true, 'help' => 'Si un campo queda vacío, la versión en inglés muestra el texto en español.'],
        ],
        'fields' => [
            'image' => ['label' => 'Imagen principal', 'type' => 'image', 'group' => 'Artículo', 'list' => ['label' => 'Foto']],
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'group' => 'Artículo', 'list' => ['label' => 'Artículo', 'primary' => true]],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title', 'group' => 'Artículo', 'help' => 'Se genera sola a partir del título. Cuidado: cambiarla después afecta el posicionamiento en Google.'],
            'excerpt' => ['label' => 'Resumen', 'type' => 'textarea', 'group' => 'Artículo', 'help' => 'Dos o tres líneas. Se muestra en el listado del blog y en Google.'],
            'content_html' => ['label' => 'Contenido del artículo', 'type' => 'html', 'group' => 'Artículo', 'help' => 'Usa "T1" para los títulos de cada sección.'],
            'published_at' => ['label' => 'Fecha de publicación', 'type' => 'datetime', 'default' => date('Y-m-d H:i'), 'width' => 'half', 'group' => 'Publicación', 'list' => ['label' => 'Fecha'], 'help' => 'Si pones una fecha futura, el artículo aparece solo desde ese día.'],
            'tag' => ['label' => 'Etiqueta', 'type' => 'text', 'max' => 80, 'width' => 'half', 'group' => 'Publicación', 'help' => 'Opcional. Texto corto sobre la foto. Ej: Nueva tecnología'],
            'treatment_id' => ['label' => 'Tratamiento relacionado', 'type' => 'select', 'options' => $treatmentsList, 'nullable' => true, 'group' => 'Publicación', 'help' => 'Opcional: el artículo muestra un botón hacia ese tratamiento y el tratamiento enlaza al artículo.'],
            'author' => ['label' => 'Autor', 'type' => 'text', 'max' => 150, 'default' => 'Dra. Natalia Elejalde', 'width' => 'third', 'group' => 'Publicación'],
            'is_featured' => ['label' => 'Destacado', 'type' => 'checkbox', 'width' => 'third', 'group' => 'Publicación', 'list' => ['priority' => 2], 'help' => 'Aparece primero y en grande en el blog.'],
            'is_active' => ['label' => 'Publicado', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'group' => 'Publicación', 'list' => true],
            'seo_title' => ['label' => 'Título SEO (Google)', 'type' => 'text', 'group' => 'SEO'],
            'meta_description' => ['label' => 'Descripción para Google', 'type' => 'textarea', 'max' => 300, 'group' => 'SEO'],
            'title_en' => ['label' => 'Título en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'tag_en' => ['label' => 'Etiqueta en inglés', 'type' => 'text', 'max' => 80, 'group' => 'Versión en inglés'],
            'excerpt_en' => ['label' => 'Resumen en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
            'content_html_en' => ['label' => 'Contenido en inglés', 'type' => 'html', 'group' => 'Versión en inglés'],
            'seo_title_en' => ['label' => 'Título SEO en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'meta_description_en' => ['label' => 'Descripción para Google en inglés', 'type' => 'textarea', 'max' => 300, 'group' => 'Versión en inglés'],
        ],
        'before_save' => function (array $data, ?array $old) {
            // Sin fecha: se conserva la anterior o se publica ahora
            $data['published_at'] ??= $old['published_at'] ?? now();
            return $data;
        },
    ],

    'equipo' => [
        'table' => 'team_members',
        'title' => 'Equipo profesional',
        'singular' => 'profesional',
        'icon' => 'users',
        'nav' => ['group' => 'sitio', 'label' => 'Equipo', 'order' => 40],
        'order' => 'sort_order, id',
        'subtitle' => fn ($row) => (string) $row['role'],
        'sections' => ['Versión en inglés' => ['collapsed' => true]],
        'fields' => [
            'photo' => ['label' => 'Foto', 'type' => 'image', 'list' => ['label' => 'Foto']],
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => ['primary' => true], 'width' => 'half'],
            'role' => ['label' => 'Cargo', 'type' => 'text', 'max' => 150, 'width' => 'half'],
            'bio' => ['label' => 'Descripción breve', 'type' => 'textarea'],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => ['priority' => 2], 'help' => 'Los números menores aparecen primero.'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'role_en' => ['label' => 'Cargo en inglés', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'bio_en' => ['label' => 'Descripción breve en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
    ],

    'testimonios' => [
        'table' => 'testimonials',
        'title' => 'Testimonios',
        'singular' => 'testimonio',
        'icon' => 'quote',
        'nav' => ['group' => 'sitio', 'label' => 'Testimonios', 'order' => 50],
        'order' => 'sort_order, id',
        'subtitle' => fn ($row) => excerpt($row['content'], 90),
        'sections' => ['Versión en inglés' => ['collapsed' => true]],
        'fields' => [
            'photo' => ['label' => 'Foto', 'type' => 'image', 'list' => ['label' => 'Foto']],
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => ['primary' => true], 'width' => 'half'],
            'role' => ['label' => 'Descripción (ej: Paciente)', 'type' => 'text', 'max' => 150, 'width' => 'half', 'default' => 'Paciente'],
            'content' => ['label' => 'Testimonio', 'type' => 'textarea', 'required' => true],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => ['priority' => 2], 'help' => 'Los números menores aparecen primero.'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'role_en' => ['label' => 'Descripción en inglés (ej: Patient)', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'content_en' => ['label' => 'Testimonio en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
    ],

    'paginas' => [
        'table' => 'pages',
        'title' => 'Páginas legales y de información',
        'singular' => 'página', 'gender' => 'f',
        'icon' => 'file',
        'nav' => ['group' => 'sitio', 'label' => 'Páginas', 'order' => 60],
        'order' => 'title',
        'timestamps' => 'updated',
        'bulk' => ['on' => 'Publicar', 'off' => 'Ocultar'],
        'view_url' => fn ($row) => '/' . $row['slug'] . '/',
        'subtitle' => fn ($row) => '/' . $row['slug'] . '/',
        'sections' => ['Versión en inglés' => ['collapsed' => true]],
        'fields' => [
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'list' => ['label' => 'Página', 'primary' => true]],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title'],
            'content_html' => ['label' => 'Contenido', 'type' => 'html'],
            'meta_description' => ['label' => 'Descripción para Google', 'type' => 'textarea', 'max' => 300],
            'is_active' => ['label' => 'Publicada', 'type' => 'checkbox', 'default' => 1, 'list' => true],
            'title_en' => ['label' => 'Título en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'content_html_en' => ['label' => 'Contenido en inglés', 'type' => 'html', 'group' => 'Versión en inglés'],
            'meta_description_en' => ['label' => 'Descripción para Google en inglés', 'type' => 'textarea', 'max' => 300, 'group' => 'Versión en inglés'],
        ],
    ],

    // ------------------------------------------------------------ Configuración
    // Solo administradores. Los clientes tienen su propia pantalla (/admin/clientes/) y no se
    // pueden convertir en administradores desde el panel: el correo debe ser distinto.
    'administradores' => [
        'table' => 'users',
        'title' => 'Administradores',
        'singular' => 'administrador',
        'icon' => 'shield',
        'nav' => ['group' => 'config', 'label' => 'Administradores', 'order' => 10],
        'scope' => ['role' => 'admin'],
        'order' => 'name',
        'search' => ['name', 'email', 'phone'],
        'timestamps' => true,
        'subtitle' => fn ($row) => (string) $row['email'],
        'sections' => [
            'Información' => ['help' => 'Las personas de esta lista pueden entrar al panel en /admin/ingresar/ con su correo y contraseña.'],
        ],
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => ['primary' => true], 'width' => 'half'],
            'email' => ['label' => 'Correo', 'type' => 'email', 'required' => true, 'unique' => true, 'lowercase' => true, 'width' => 'half',
                'unique_message' => 'Ese correo ya pertenece a otra cuenta (puede ser un cliente de la tienda). Usa un correo distinto para el administrador.'],
            'phone' => ['label' => 'Celular', 'type' => 'text', 'max' => 40, 'width' => 'half', 'list' => ['priority' => 2]],
            'password' => ['label' => 'Contraseña', 'type' => 'password', 'column' => 'password_hash', 'width' => 'half', 'min' => 10, 'help' => 'Mínimo 10 caracteres. Al editar, déjala vacía para no cambiarla. Al cambiarla se cierran las sesiones abiertas de esa persona.'],
            'last_login_at' => ['label' => 'Último ingreso', 'type' => 'datetime', 'list_only' => true, 'list' => ['label' => 'Último ingreso']],
        ],
        'after_save' => fn (int $id) => Auth::keepSession($id),
        'can_delete' => function ($row) {
            if ((int) $row['id'] === (int) (auth_user()['id'] ?? 0)) {
                return 'No puedes eliminar tu propio usuario.';
            }
            if ((int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'admin'") <= 1) {
                return 'Debe existir al menos un administrador.';
            }
            return null;
        },
    ],
];
