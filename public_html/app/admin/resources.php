<?php
/**
 * Definición de las secciones del panel administrativo que usan el
 * editor genérico (listado + formulario). Para agregar un campo nuevo
 * basta con añadir la columna en la base de datos y declararlo aquí.
 *
 * Tipos de campo: text, email, number, money, textarea, html, select,
 * checkbox, image, gallery, datetime, password, slug.
 */

$yesNo = ['1' => 'Sí', '0' => 'No'];

$treatmentCategories = fn () => array_column(db()->fetchAll('SELECT id, name FROM treatment_categories ORDER BY sort_order, name'), 'name', 'id');
$productCategories = fn () => array_column(db()->fetchAll('SELECT id, name FROM product_categories ORDER BY sort_order, name'), 'name', 'id');
$treatmentsList = fn () => array_column(db()->fetchAll('SELECT id, title FROM treatments WHERE is_active = 1 ORDER BY title'), 'title', 'id');

// Productos físicos y servicios (paquetes) comparten la tabla `products`; cada sección se filtra con 'scope'.
$productBase = [
    'order' => 'sort_order, name',
    'search' => ['name', 'sku', 'brand'],
    'timestamps' => true,
    'view_url' => fn ($row) => '/producto/' . $row['slug'] . '/',
    'filters' => [
        'category_id' => ['label' => 'Categoría', 'options' => $productCategories],
        'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Visibles', '0' => 'Ocultos']],
    ],
    'can_delete' => function ($row) {
        $used = (int) db()->fetchColumn('SELECT COUNT(*) FROM order_items WHERE product_id = ?', [$row['id']]);
        return $used ? 'Este registro ya tiene pedidos. Mejor desactívalo (desmarca "Visible en la tienda") para conservar el historial.' : null;
    },
];

$productFieldList = [
    'name' => ['label' => 'Nombre del producto', 'type' => 'text', 'required' => true, 'list' => true],
    'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'name', 'help' => 'Se genera sola a partir del nombre. Ej: crema-hidratante'],
    'category_id' => ['label' => 'Categoría', 'type' => 'select', 'options' => $productCategories, 'nullable' => true, 'width' => 'half', 'list' => true],
    'image' => ['label' => 'Imagen principal', 'type' => 'image', 'list' => true],
    'gallery' => ['label' => 'Galería de imágenes adicionales', 'type' => 'gallery', 'table' => 'product_images', 'fk' => 'product_id'],
    'price' => ['label' => 'Precio de venta (COP)', 'type' => 'money', 'required' => true, 'width' => 'third', 'list' => true],
    'compare_price' => ['label' => 'Precio antes (tachado)', 'type' => 'money', 'nullable' => true, 'width' => 'third', 'help' => 'Opcional: para mostrar un descuento.'],
    'sku' => ['label' => 'Referencia (SKU)', 'type' => 'text', 'max' => 80, 'width' => 'third'],
    'manage_stock' => ['label' => 'Controlar inventario', 'type' => 'checkbox', 'default' => 1, 'width' => 'third'],
    'stock' => ['label' => 'Unidades disponibles', 'type' => 'number', 'min' => 0, 'default' => 0, 'width' => 'third', 'list' => true],
    'brand' => ['label' => 'Marca', 'type' => 'text', 'max' => 120, 'width' => 'third'],
    'short_description' => ['label' => 'Descripción corta', 'type' => 'textarea', 'help' => 'Aparece junto al precio.'],
    'description_html' => ['label' => 'Descripción completa', 'type' => 'html'],
    'treatment_id' => ['label' => 'Tratamiento relacionado', 'type' => 'select', 'options' => $treatmentsList, 'nullable' => true, 'help' => 'Opcional: se mostrará también en la página de ese tratamiento.'],
    'is_featured' => ['label' => 'Destacado en el inicio', 'type' => 'checkbox', 'width' => 'third', 'list' => true],
    'is_active' => ['label' => 'Visible en la tienda', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'list' => true],
    'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'third'],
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

$serviceFields = &$productFields['servicio'];
$serviceFields['name']['label'] = 'Nombre del servicio';
$serviceFields['name']['help'] = 'Ej: Paquete Skin Luminous · 3 sesiones';
$serviceFields['sku']['label'] = 'Referencia (opcional)';
$serviceFields['manage_stock']['label'] = 'Limitar cupos (controlar inventario)';
$serviceFields['manage_stock']['default'] = 0;
$serviceFields['manage_stock']['help'] = 'Un servicio se compra en línea y se redime en el consultorio, no se envía. Normalmente no necesita inventario.';
$serviceFields['stock']['label'] = 'Cupos disponibles';
unset($serviceFields['brand']);
unset($serviceFields);

return [

    // ------------------------------------------------------------ Tienda
    'servicios' => [
        'table' => 'products',
        'title' => 'Servicios',
        'singular' => 'servicio',
        'icon' => 'gift',
        'group' => 'Tienda',
        'scope' => ['product_type' => 'servicio'],
        'fields' => $productFields['servicio'],
    ] + $productBase,

    'productos' => [
        'table' => 'products',
        'title' => 'Productos',
        'singular' => 'producto',
        'icon' => 'bag',
        'group' => 'Tienda',
        'scope' => ['product_type' => 'fisico'],
        'fields' => $productFields['fisico'],
    ] + $productBase,

    'categorias' => [
        'table' => 'product_categories',
        'title' => 'Categorías de la tienda',
        'singular' => 'categoría',
        'icon' => 'grid',
        'group' => 'Tienda',
        'order' => 'sort_order, name',
        'search' => ['name'],
        'view_url' => fn ($row) => '/tienda/categoria/' . $row['slug'] . '/',
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => true],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'max' => 150, 'source' => 'name'],
            'description' => ['label' => 'Descripción', 'type' => 'textarea'],
            'image' => ['label' => 'Imagen', 'type' => 'image', 'list' => true],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => true],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'name_en' => ['label' => 'Nombre en inglés', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'description_en' => ['label' => 'Descripción en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
        'can_delete' => function ($row) {
            $n = (int) db()->fetchColumn('SELECT COUNT(*) FROM products WHERE category_id = ?', [$row['id']]);
            return $n ? "La categoría tiene $n productos. Muévelos a otra categoría antes de eliminarla." : null;
        },
    ],

    'cupones' => [
        'table' => 'coupons',
        'title' => 'Cupones de descuento',
        'singular' => 'cupón',
        'icon' => 'tag',
        'group' => 'Tienda',
        'order' => 'created_at DESC',
        'search' => ['code', 'description'],
        'timestamps' => 'created',
        'before_save' => function (array $data, ?array $old) {
            $value = (float) ($data['discount_value'] ?? 0);
            if ($value <= 0) {
                throw new RuntimeException('El valor del descuento debe ser mayor que 0.');
            }
            if (($data['discount_type'] ?? 'percent') === 'percent' && $value > 100) {
                throw new RuntimeException('Un descuento en porcentaje no puede superar 100.');
            }
            return $data;
        },
        'fields' => [
            'code' => ['label' => 'Código', 'type' => 'text', 'max' => 50, 'required' => true, 'unique' => true, 'uppercase' => true, 'list' => true, 'width' => 'half', 'help' => 'Lo que escribe el cliente. Ej: PRIMERAVEZ'],
            'description' => ['label' => 'Descripción interna', 'type' => 'text', 'max' => 255, 'width' => 'half', 'list' => true],
            'discount_type' => ['label' => 'Tipo de descuento', 'type' => 'select', 'options' => ['percent' => 'Porcentaje (%)', 'fixed' => 'Valor fijo ($)'], 'default' => 'percent', 'width' => 'third'],
            'discount_value' => ['label' => 'Valor del descuento', 'type' => 'money', 'required' => true, 'width' => 'third', 'list' => true, 'help' => 'Ej: 10 para 10% o 20000 para $20.000'],
            'min_subtotal' => ['label' => 'Compra mínima', 'type' => 'money', 'default' => 0, 'width' => 'third'],
            'max_uses' => ['label' => 'Usos máximos', 'type' => 'number', 'min' => 0, 'nullable' => true, 'width' => 'third', 'help' => 'Vacío = ilimitado'],
            'used_count' => ['label' => 'Veces usado', 'type' => 'number', 'min' => 0, 'default' => 0, 'width' => 'third', 'list' => true],
            'first_order_only' => ['label' => 'Solo primera compra', 'type' => 'checkbox', 'width' => 'third'],
            'starts_at' => ['label' => 'Válido desde', 'type' => 'datetime', 'nullable' => true, 'width' => 'half'],
            'expires_at' => ['label' => 'Válido hasta', 'type' => 'datetime', 'nullable' => true, 'width' => 'half', 'list' => true],
            'is_active' => ['label' => 'Activo', 'type' => 'checkbox', 'default' => 1, 'list' => true],
        ],
    ],

    // ------------------------------------------------------------ Contenido del sitio
    'tratamientos' => [
        'table' => 'treatments',
        'title' => 'Tratamientos',
        'singular' => 'tratamiento',
        'icon' => 'sparkle',
        'group' => 'Sitio web',
        'order' => 'sort_order, title',
        'search' => ['title', 'card_title', 'slug'],
        'timestamps' => true,
        'view_url' => fn ($row) => '/' . $row['slug'] . '/',
        'filters' => [
            'category_id' => ['label' => 'Categoría', 'options' => $treatmentCategories],
            'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Visibles', '0' => 'Ocultos']],
        ],
        'fields' => [
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'list' => true],
            'card_title' => ['label' => 'Título corto (tarjetas)', 'type' => 'text', 'help' => 'Opcional. Texto que se muestra en las tarjetas del portafolio.'],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title', 'help' => 'Cuidado: cambiarla afecta el posicionamiento en Google.'],
            'category_id' => ['label' => 'Categoría', 'type' => 'select', 'options' => $treatmentCategories, 'nullable' => true, 'width' => 'half', 'list' => true],
            'sort_order' => ['label' => 'Orden en el portafolio', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => true],
            'image' => ['label' => 'Imagen', 'type' => 'image', 'list' => true],
            'excerpt' => ['label' => 'Resumen corto', 'type' => 'textarea', 'help' => 'Se usa en buscadores y tarjetas.'],
            'intro_html' => ['label' => '¿En qué consiste? (texto junto a la imagen)', 'type' => 'html'],
            'body_html' => ['label' => 'Información detallada (indicaciones, cuidados, duración…)', 'type' => 'html'],
            'for_women' => ['label' => 'Mostrar en "Para Ella"', 'type' => 'checkbox', 'default' => 1, 'width' => 'third'],
            'for_men' => ['label' => 'Mostrar en "Para Él"', 'type' => 'checkbox', 'width' => 'third'],
            'has_page' => ['label' => 'Tiene página propia', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'help' => 'Si se desmarca, la tarjeta abre WhatsApp.'],
            'is_featured' => ['label' => 'Destacado', 'type' => 'checkbox', 'width' => 'half'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'body_zones' => ['label' => 'Zonas del mapa corporal', 'type' => 'checkboxes', 'options' => BodyMap::zoneOptions(), 'help' => 'El tratamiento aparecerá en estas zonas del mapa corporal interactivo (/mapa-corporal/).', 'group' => 'Mapa corporal'],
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

    'blog' => [
        'table' => 'blog_posts',
        'title' => 'Blog',
        'singular' => 'artículo',
        'icon' => 'edit',
        'group' => 'Sitio web',
        'order' => 'published_at DESC, id DESC',
        'search' => ['title', 'tag', 'slug'],
        'timestamps' => true,
        'view_url' => fn ($row) => '/blog/' . $row['slug'] . '/',
        'filters' => [
            'is_active' => ['label' => 'Estado', 'options' => ['1' => 'Publicados', '0' => 'Borradores']],
        ],
        'fields' => [
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'list' => true],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title', 'help' => 'Se genera sola a partir del título. Cuidado: cambiarla después afecta el posicionamiento en Google.'],
            'published_at' => ['label' => 'Fecha de publicación', 'type' => 'datetime', 'default' => date('Y-m-d H:i'), 'width' => 'half', 'list' => true, 'help' => 'Si pones una fecha futura, el artículo aparece solo desde ese día.'],
            'tag' => ['label' => 'Etiqueta', 'type' => 'text', 'max' => 80, 'width' => 'half', 'help' => 'Opcional. Texto corto sobre la foto. Ej: Nueva tecnología'],
            'image' => ['label' => 'Imagen principal', 'type' => 'image', 'list' => true],
            'excerpt' => ['label' => 'Resumen', 'type' => 'textarea', 'help' => 'Dos o tres líneas. Se muestra en el listado del blog y en Google.'],
            'content_html' => ['label' => 'Contenido del artículo', 'type' => 'html', 'help' => 'Usa "T1" para los títulos de cada sección.'],
            'treatment_id' => ['label' => 'Tratamiento relacionado', 'type' => 'select', 'options' => $treatmentsList, 'nullable' => true, 'help' => 'Opcional: el artículo muestra un botón hacia ese tratamiento y el tratamiento enlaza al artículo.'],
            'author' => ['label' => 'Autor', 'type' => 'text', 'max' => 150, 'default' => 'Dra. Natalia Elejalde', 'width' => 'third'],
            'is_featured' => ['label' => 'Destacado', 'type' => 'checkbox', 'width' => 'third', 'list' => true, 'help' => 'Aparece primero y en grande en el blog.'],
            'is_active' => ['label' => 'Publicado', 'type' => 'checkbox', 'default' => 1, 'width' => 'third', 'list' => true, 'help' => 'Desmárcalo para guardarlo como borrador.'],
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

    'categorias-tratamientos' => [
        'table' => 'treatment_categories',
        'title' => 'Categorías de tratamientos',
        'singular' => 'categoría',
        'icon' => 'grid',
        'group' => 'Sitio web',
        'order' => 'sort_order, name',
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => true],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'max' => 150, 'source' => 'name'],
            'description' => ['label' => 'Descripción', 'type' => 'textarea'],
            'icon' => ['label' => 'Ícono', 'type' => 'image', 'list' => true],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half', 'list' => true],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'name_en' => ['label' => 'Nombre en inglés', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'description_en' => ['label' => 'Descripción en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
        'can_delete' => function ($row) {
            $n = (int) db()->fetchColumn('SELECT COUNT(*) FROM treatments WHERE category_id = ?', [$row['id']]);
            return $n ? "La categoría tiene $n tratamientos. Muévelos a otra categoría antes de eliminarla." : null;
        },
    ],

    'equipo' => [
        'table' => 'team_members',
        'title' => 'Equipo profesional',
        'singular' => 'profesional',
        'icon' => 'users',
        'group' => 'Sitio web',
        'order' => 'sort_order, id',
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => true, 'width' => 'half'],
            'role' => ['label' => 'Cargo', 'type' => 'text', 'max' => 150, 'list' => true, 'width' => 'half'],
            'photo' => ['label' => 'Foto', 'type' => 'image', 'list' => true],
            'bio' => ['label' => 'Descripción breve', 'type' => 'textarea'],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half'],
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
        'group' => 'Sitio web',
        'order' => 'sort_order, id',
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => true, 'width' => 'half'],
            'role' => ['label' => 'Descripción (ej: Paciente)', 'type' => 'text', 'max' => 150, 'width' => 'half', 'default' => 'Paciente'],
            'content' => ['label' => 'Testimonio', 'type' => 'textarea', 'required' => true, 'list' => true],
            'photo' => ['label' => 'Foto', 'type' => 'image', 'list' => true],
            'sort_order' => ['label' => 'Orden', 'type' => 'number', 'default' => 0, 'width' => 'half'],
            'is_active' => ['label' => 'Visible', 'type' => 'checkbox', 'default' => 1, 'width' => 'half', 'list' => true],
            'role_en' => ['label' => 'Descripción en inglés (ej: Patient)', 'type' => 'text', 'max' => 150, 'group' => 'Versión en inglés'],
            'content_en' => ['label' => 'Testimonio en inglés', 'type' => 'textarea', 'group' => 'Versión en inglés'],
        ],
    ],

    'paginas' => [
        'table' => 'pages',
        'title' => 'Páginas legales y de información',
        'singular' => 'página',
        'icon' => 'file',
        'group' => 'Sitio web',
        'order' => 'title',
        'timestamps' => 'updated',
        'view_url' => fn ($row) => '/' . $row['slug'] . '/',
        'fields' => [
            'title' => ['label' => 'Título', 'type' => 'text', 'required' => true, 'list' => true],
            'slug' => ['label' => 'URL amigable', 'type' => 'slug', 'source' => 'title', 'list' => true],
            'content_html' => ['label' => 'Contenido', 'type' => 'html'],
            'meta_description' => ['label' => 'Descripción para Google', 'type' => 'textarea', 'max' => 300],
            'is_active' => ['label' => 'Publicada', 'type' => 'checkbox', 'default' => 1, 'list' => true],
            'title_en' => ['label' => 'Título en inglés', 'type' => 'text', 'group' => 'Versión en inglés'],
            'content_html_en' => ['label' => 'Contenido en inglés', 'type' => 'html', 'group' => 'Versión en inglés'],
            'meta_description_en' => ['label' => 'Descripción para Google en inglés', 'type' => 'textarea', 'max' => 300, 'group' => 'Versión en inglés'],
        ],
    ],

    // ------------------------------------------------------------ Usuarios
    'usuarios' => [
        'table' => 'users',
        'title' => 'Clientes y administradores',
        'singular' => 'usuario',
        'icon' => 'user',
        'group' => 'Administración',
        'order' => 'created_at DESC',
        'search' => ['name', 'email', 'phone', 'document'],
        'timestamps' => true,
        'filters' => [
            'role' => ['label' => 'Tipo', 'options' => ['customer' => 'Clientes', 'admin' => 'Administradores']],
        ],
        'fields' => [
            'name' => ['label' => 'Nombre', 'type' => 'text', 'max' => 150, 'required' => true, 'list' => true, 'width' => 'half'],
            'email' => ['label' => 'Correo', 'type' => 'email', 'required' => true, 'unique' => true, 'lowercase' => true, 'list' => true, 'width' => 'half'],
            'phone' => ['label' => 'Celular', 'type' => 'text', 'max' => 40, 'list' => true, 'width' => 'third'],
            'document' => ['label' => 'Documento', 'type' => 'text', 'max' => 40, 'width' => 'third'],
            'role' => ['label' => 'Tipo de usuario', 'type' => 'select', 'options' => ['customer' => 'Cliente', 'admin' => 'Administrador (acceso al panel)'], 'default' => 'customer', 'list' => true, 'width' => 'third'],
            'address' => ['label' => 'Dirección', 'type' => 'text', 'max' => 255],
            'city' => ['label' => 'Ciudad', 'type' => 'text', 'max' => 100, 'width' => 'half'],
            'department' => ['label' => 'Departamento', 'type' => 'text', 'max' => 100, 'width' => 'half'],
            'password' => ['label' => 'Contraseña', 'type' => 'password', 'column' => 'password_hash', 'help' => 'Déjala vacía para no cambiarla. Mínimo 8 caracteres.'],
        ],
        'can_delete' => function ($row) {
            if ((int) $row['id'] === (int) (auth_user()['id'] ?? 0)) {
                return 'No puedes eliminar tu propio usuario.';
            }
            if ($row['role'] === 'admin' && (int) db()->fetchColumn("SELECT COUNT(*) FROM users WHERE role = 'admin'") <= 1) {
                return 'Debe existir al menos un administrador.';
            }
            return null;
        },
        'before_save' => function (array $data, ?array $old) {
            if ($old && (int) $old['id'] === (int) (auth_user()['id'] ?? 0) && ($data['role'] ?? 'admin') !== 'admin') {
                throw new RuntimeException('No puedes quitarte a ti mismo el rol de administrador.');
            }
            return $data;
        },
    ],
];
