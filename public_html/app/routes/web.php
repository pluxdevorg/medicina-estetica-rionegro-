<?php
/**
 * Páginas públicas del sitio institucional.
 * Se conservan las mismas URLs del sitio en WordPress para no perder
 * posicionamiento en Google. La versión en inglés usa las mismas rutas
 * con el prefijo /en/ (ver app/lib/I18n.php).
 *
 * @var Router $router
 */

// ------------------------------------------------------------------ Inicio
$router->get('/', function () {
    return view('pages/home', [
        'team' => Content::team(),
        'testimonials' => Content::testimonials(),
        'featuredProducts' => Content::products(['featured' => 1], 4),
        'vip' => Content::vipCard(),
        'meta' => [
            'title' => setting_l('home_seo_title'),
            'description' => setting_l('home_meta_description') ?: __('Medicina estética, antienvejecimiento y longevidad en Rionegro, Antioquia. Tratamientos faciales, corporales, capilares, láser y rejuvenecimiento íntimo con la Dra. Natalia Elejalde.'),
            'full_title' => true,
        ],
        'transparentHeader' => true,
    ]);
});

// ------------------------------------------------------------------ Nosotros
$router->get('/nosotros-medicina-estetica-rionegro/', function () {
    return view('pages/nosotros', [
        'testimonials' => Content::testimonials(),
        'meta' => [
            'title' => __('Nosotros'),
            'description' => __('Conoce a la Dra. Natalia Elejalde: más de ocho años en medicina estética, antienvejecimiento y longevidad en Rionegro, con formación internacional y tecnología certificada.'),
        ],
        'transparentHeader' => true,
    ]);
});

// ------------------------------------------------------------------ Nuestra clínica (panel → Sitio web → Nuestra clínica)
$router->get('/nuestra-clinica/', function () {
    $visible = Clinic::visible();
    if (!$visible && !(input('previa') === '1' && Auth::isAdmin())) {
        abort(404);
    }
    $clinic = Clinic::data();
    return view('pages/clinica', [
        'clinic' => $clinic,
        'preview' => !$visible,
        'meta' => [
            'title' => __('Nuestra clínica'),
            'description' => __('Conoce los espacios de la clínica de medicina estética de la Dra. Natalia Elejalde en Rionegro, Antioquia: fotos, ubicación y horario.'),
        ] + ($clinic['photos'] ? ['image' => absolute_url(media($clinic['photos'][0]['path']))] : []) + ($visible ? [] : ['robots' => 'noindex, nofollow']),
        'transparentHeader' => true,
    ]);
});

// ------------------------------------------------------------------ Mapa corporal interactivo
$router->get('/mapa-corporal/', function () {
    return view('pages/mapa-corporal', [
        'zones' => BodyMap::zonesForView(),
        'shopEnabled' => setting('shop_enabled', '1') === '1',
        'meta' => [
            'title' => __('Mapa corporal interactivo'),
            'description' => __('Explora tu cuerpo en 360°, elige las zonas que quieres mejorar y descubre los tratamientos indicados para cada una.'),
        ],
        'transparentHeader' => true,
    ]);
});

// ------------------------------------------------------------------ Servicios
$servicesPage = function (?string $audience) {
    return function () use ($audience) {
        $theme = (string) input('tema');
        if ($audience === null && isset(Content::THEMES[$theme])) {
            $title = __(Content::THEMES[$theme]['title']);
            return view('pages/servicios-tema', [
                'theme' => $theme,
                'title' => $title,
                'treatments' => Content::themeTreatments($theme),
                'meta' => ['title' => $title, 'description' => __('{tema} en Rionegro, Antioquia. Conoce todas las opciones y agenda tu valoración con la Dra. Natalia Elejalde.', ['tema' => $title]), 'robots' => 'noindex, follow'],
                'transparentHeader' => true,
            ]);
        }
        $q = trim((string) input('q'));
        $catSlug = (string) input('categoria');
        $categories = Content::treatmentCategories();
        $category = null;
        foreach ($categories as $c) {
            if ($c['slug'] === $catSlug) {
                $category = $c;
            }
        }
        $titles = [
            null   => [__('Servicios'), __('Conoce todo nuestro portafolio')],
            'ella' => [__('Servicios para ella'), __('Conoce nuestro portafolio para ellas')],
            'el'   => [__('Servicios para él'), __('Nuestro portafolio para ellos')],
        ];
        return view('pages/servicios', [
            'audience' => $audience,
            'treatments' => Content::treatments($audience, $q, $category['id'] ?? null),
            'categories' => $categories,
            'category' => $category,
            'q' => $q,
            'pageTitle' => $titles[$audience][0],
            'gridTitle' => $titles[$audience][1],
            'heroSlot' => 'servicios_' . ($audience ? $audience . '_' : '') . 'portada',
            'meta' => [
                'title' => $titles[$audience][0],
                'description' => __('Tratamientos de medicina estética en Rionegro: armonización facial, toxina botulínica, hilos tensores, láser, tratamientos corporales, capilares e íntimos.'),
                'robots' => ($q !== '' || $category) ? 'noindex, follow' : null,
            ],
            'transparentHeader' => true,
        ]);
    };
};
$router->get('/servicios-medicina-estetica-rionegro/', $servicesPage(null));
$router->get('/servicios-para-ella-medicina-estetica-rionegro/', $servicesPage('ella'));
$router->get('/servicios-para-el-medicina-estetica-rionegro/', $servicesPage('el'));

// ------------------------------------------------------------------ Contacto
$router->get('/contacto-medicina-estetica-rionegro/', function () {
    return view('pages/contacto', [
        'meta' => [
            'title' => __('Contacto'),
            'description' => __('Agenda tu cita en Medicina Estética Rionegro: Calle 42 #56-39, Centro Empresarial Savanna Plaza, consultorio 801-802, frente a San Nicolás, Rionegro, Antioquia.') . ' WhatsApp ' . setting('phone') . '.',
        ],
        'transparentHeader' => true,
    ]);
});

$router->post('/contacto/enviar/', function () {
    Auth::verifyCsrf();
    $data = [
        'name'    => mb_substr(trim((string) input('nombre')), 0, 150),
        'phone'   => mb_substr(trim((string) input('celular')), 0, 40),
        'email'   => mb_substr(trim((string) input('email')), 0, 190),
        'message' => mb_substr(trim((string) input('mensaje')), 0, 3000),
    ];
    $source = mb_substr((string) input('origen', '/'), 0, 190);

    // Trampa para robots: campo oculto que una persona nunca llena
    if ((string) input('sitio_web') !== '') {
        return wants_json() ? json_response(['ok' => true, 'message' => __('¡Gracias! Te contactaremos pronto.')]) : redirect($source);
    }

    $errors = [];
    if ($data['name'] === '') {
        $errors[] = __('Escribe tu nombre.');
    }
    if ($data['phone'] === '' && $data['email'] === '') {
        $errors[] = __('Déjanos tu celular o tu correo para poder responderte.');
    }
    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = __('El correo electrónico no es válido.');
    }
    if ($data['message'] === '') {
        $errors[] = __('Cuéntanos en qué te podemos ayudar.');
    }
    if (empty($_POST['acepto'])) {
        $errors[] = __('Debes aceptar la política de tratamiento de datos.');
    }
    $recent = (int) db()->fetchColumn(
        'SELECT COUNT(*) FROM contact_messages WHERE ip = ? AND created_at > ?',
        [client_ip(), date('Y-m-d H:i:s', time() - 3600)]
    );
    if ($recent >= 5) {
        $errors[] = __('Has enviado varios mensajes seguidos. Escríbenos por WhatsApp para atenderte más rápido.');
    }

    if ($errors) {
        if (wants_json()) {
            json_response(['ok' => false, 'message' => implode(' ', $errors)], 422);
        }
        remember_input();
        foreach ($errors as $error) {
            flash('error', $error);
        }
        redirect($source . '#consulta');
    }

    db()->insert('contact_messages', $data + [
        'source' => (is_en() ? '[EN] ' : '') . $source,
        'ip' => client_ip(),
        'created_at' => now(),
    ]);

    $to = (string) setting('contact_email', setting('email'));
    if ($to !== '') {
        // El aviso al consultorio siempre va en español
        I18n::with('es', fn () => Mailer::sendTemplate($to, 'Nueva consulta desde la web: ' . $data['name'], 'contact', [
            'data' => $data,
            'source' => $source . (is_en() ? ' (versión en inglés)' : ''),
        ], $data['email'] ?: null));
    }

    $ok = __('¡Gracias, {nombre}! Recibimos tu mensaje y te contactaremos muy pronto.', ['nombre' => explode(' ', $data['name'])[0]]);
    if (wants_json()) {
        json_response(['ok' => true, 'message' => $ok]);
    }
    flash('success', $ok);
    redirect($source . '#consulta');
});

// ------------------------------------------------------------------ Blog
$router->get('/blog/', function () {
    $perPage = 9;
    $total = Content::countPosts();
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) input('pagina', 1)));
    return view('pages/blog', [
        'posts' => Content::posts($perPage, ($page - 1) * $perPage),
        'page' => $page,
        'pages' => $pages,
        'meta' => [
            'title' => $page > 1 ? __('Blog · página {n}', ['n' => $page]) : __('Blog'),
            'description' => __('Artículos de la Dra. Natalia Elejalde sobre las tecnologías y los tratamientos de Medicina Estética Rionegro: cómo funcionan, para quién son y qué esperar.'),
            'robots' => $page > 1 ? 'noindex, follow' : null,
        ],
        'transparentHeader' => true,
    ]);
});

$router->get('/blog/{slug}/', function ($p) {
    $post = Content::postBySlug($p['slug']);
    if (!$post) {
        abort(404);
    }
    $title = tr($post, 'title');
    $description = tr($post, 'meta_description') ?: excerpt(tr($post, 'excerpt') ?: tr($post, 'content_html'), 158);
    $image = $post['image'] ? absolute_url(media($post['image'])) : null;
    $published = date('c', strtotime($post['published_at']));
    $modified = date('c', max(strtotime($post['published_at']), strtotime((string) $post['updated_at']) ?: 0));
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $title,
        'description' => $description,
        'image' => $image,
        'datePublished' => $published,
        'dateModified' => $modified,
        'inLanguage' => is_en() ? 'en' : 'es-CO',
        'mainEntityOfPage' => absolute_url(request_path()),
        'author' => ['@type' => 'Person', 'name' => __($post['author'] ?: 'Dra. Natalia Elejalde'), 'url' => absolute_url('/nosotros-medicina-estetica-rionegro/')],
        'publisher' => ['@type' => 'Organization', 'name' => __('Medicina Estética Rionegro'), 'logo' => ['@type' => 'ImageObject', 'url' => absolute_url(media('2025/10/LOGO-DOC-CONTORNO.png'))]],
    ];
    return view('pages/blog-post', [
        'post' => $post,
        'more' => Content::posts(3, 0, (int) $post['id']),
        'meta' => ['title' => tr($post, 'seo_title') ?: $title, 'description' => $description, 'image' => $image, 'type' => 'article'],
        'headExtra' => '<meta property="article:published_time" content="' . e($published) . '">' . "\n  "
            . '<meta property="article:modified_time" content="' . e($modified) . '">' . "\n  "
            . '<script type="application/ld+json">' . json_encode(array_filter($schema), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>',
        'transparentHeader' => true,
    ]);
});

// ------------------------------------------------------------------ Búsqueda global
$router->get('/buscar/', function () {
    $q = mb_substr(trim((string) input('q')), 0, 80);
    return view('pages/buscar', [
        'q' => $q,
        'treatments' => $q !== '' ? Content::treatments(null, $q) : [],
        'products' => $q !== '' ? Content::products(['q' => $q], 12) : [],
        'posts' => $q !== '' ? Content::searchPosts($q) : [],
        'meta' => ['title' => $q !== '' ? __('Resultados para “{q}”', ['q' => $q]) : __('Buscar'), 'robots' => 'noindex, follow'],
    ]);
});

// ------------------------------------------------------------------ Reseñas de Google
// La sección "Opiniones de nuestros pacientes" las pide cuando el visitante llega a ella.
// Se devuelve el HTML ya armado; nunca se guarda en caché (condiciones de Google).
$router->get('/resenas-google/', function () {
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (!hash_equals(Auth::csrfToken(), (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) {
        json_response(['ok' => false], 403);
    }
    // Cada consulta gasta del cupo mensual de Google: una sola conexión no puede agotarlo
    if (!Auth::throttle('grv', 30, 60)) {
        json_response(['ok' => false], 429);
    }
    $data = GoogleReviews::forWebsite(I18n::get());
    if (!$data) {
        json_response(['ok' => false]);
    }
    json_response(['ok' => true, 'html' => render_partial('partials/google-reviews', ['place' => $data])]);
});

// ------------------------------------------------------------------ Sitemap (español + inglés con hreflang)
$router->get('/sitemap.xml', function () {
    header('Content-Type: application/xml; charset=utf-8');
    $urls = [
        ['/', '1.0'],
        ['/nosotros-medicina-estetica-rionegro/', '0.8'],
        ['/servicios-medicina-estetica-rionegro/', '0.9'],
        ['/servicios-para-ella-medicina-estetica-rionegro/', '0.8'],
        ['/servicios-para-el-medicina-estetica-rionegro/', '0.8'],
        ['/contacto-medicina-estetica-rionegro/', '0.8'],
        ['/mapa-corporal/', '0.8'],
    ];
    foreach (db()->fetchAll('SELECT slug FROM treatments WHERE is_active = 1 AND has_page = 1 ORDER BY sort_order') as $t) {
        $urls[] = ['/' . $t['slug'] . '/', '0.7'];
    }
    if (Clinic::visible()) {
        $urls[] = [Clinic::PATH, '0.7'];
    }
    $urls[] = ['/blog/', '0.8'];
    foreach (db()->fetchAll('SELECT slug FROM blog_posts WHERE is_active = 1 AND published_at <= ? ORDER BY published_at DESC', [now()]) as $b) {
        $urls[] = ['/blog/' . $b['slug'] . '/', '0.7'];
    }
    if (setting('shop_enabled', '1') === '1') {
        $urls[] = ['/tienda/', '0.9'];
        if (Content::vipCard()) {
            $urls[] = ['/tarjeta-vip/', '0.8'];
        }
        foreach (db()->fetchAll('SELECT slug FROM product_categories WHERE is_active = 1') as $c) {
            $urls[] = ['/tienda/categoria/' . $c['slug'] . '/', '0.6'];
        }
        foreach (db()->fetchAll('SELECT slug FROM products WHERE is_active = 1 AND parent_id IS NULL AND COALESCE(sku, \'\') <> ?', [Content::VIP_SKU]) as $p) {
            $urls[] = ['/producto/' . $p['slug'] . '/', '0.7'];
        }
    }
    foreach (db()->fetchAll('SELECT slug FROM pages WHERE is_active = 1') as $p) {
        $urls[] = ['/' . $p['slug'] . '/', '0.3'];
    }
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    foreach ($urls as [$path, $priority]) {
        $es = e(absolute_url($path, 'es'));
        $en = e(absolute_url($path, 'en'));
        $alternates = '<xhtml:link rel="alternate" hreflang="es" href="' . $es . '"/>'
            . '<xhtml:link rel="alternate" hreflang="en" href="' . $en . '"/>';
        foreach ([[$es, $priority], [$en, number_format((float) $priority * 0.8, 1)]] as [$loc, $prio]) {
            $xml .= '  <url><loc>' . $loc . '</loc>' . $alternates . '<priority>' . $prio . '</priority></url>' . "\n";
        }
    }
    return $xml . '</urlset>';
});

// ------------------------------------------------------------------ Redirecciones del sitio anterior (WordPress)
$legacy = [
    'tratamientos-con-acido-hialuronico' => '/acido-hialuronico-rionegro/',
    'laser-lipolisis-y-endolifting'      => '/laser-lipolisis-rionegro/',
    'despigmentacion-de-zona-intima'     => '/despigmentacion-de-zona-intima-rionegro/',
    'laser-nd-yag'                       => '/armonizacion-facial-2/',
    'services'                           => '/servicios-medicina-estetica-rionegro/',
    'portfolio'                          => '/servicios-medicina-estetica-rionegro/',
    'shop'                               => '/tienda/',
    'my-account'                         => '/mi-cuenta/',
    'cart'                               => '/carrito/',
    'checkout'                           => '/finalizar-compra/',
    'team-page'                          => '/nosotros-medicina-estetica-rionegro/',
    'team'                               => '/nosotros-medicina-estetica-rionegro/',
    'feed'                               => '/blog/',
    'projects'                           => '/servicios-medicina-estetica-rionegro/',
    'projects-page'                      => '/servicios-medicina-estetica-rionegro/',
    'masonry-blog'                       => '/blog/',
    'fullwidth-blog'                     => '/blog/',
    'blog-with-left-sidebar'             => '/blog/',
    'typography'                         => '/',
    'sample-page'                        => '/',
];
$portfolio = [
    'protocolos-de-hidratacion-antiedad-piel-delicada-y-piel-grasa' => '/tratamiento-antiedad/',
    'tratamientos-para-embellecer-tu-rostro' => '/armonizacion-facial/',
    'tratamientos-para-cuidar-tu-piel' => '/clean-skin-pro/',
    'moldea-tu-cuerpo-y-obten-tu-peso-saludable' => '/tratamientos-de-reduccion-y-moldeamiento-corporal/',
    'protocolos-que-reafirman-tus-gluteos' => '/tratamientos-para-gluteos/',
    'definicion-proyeccion-y-correccion-de-asimetrias-faciales' => '/armonizacion-facial/',
    'fortalecimiento-prevencion-y-tratamiento-de-la-fibra-capilar' => '/tratamiento-preventivo-capilar/',
    'protocolos-para-lesiones-musculares-inflamaciones-y-pos-quirurgicos' => '/postquirurgicos/',
    'metodologia-con-laser-q-switched-tratamiento-de-10-sesiones' => '/armonizacion-facial-2/',
    'hilos-de-colageno-para-aumentar-la-produccion-de-colageno-y-tensar-la-piel' => '/rejuvenecimiento-facial-con-hilos/',
    'limpieza-facial-profunda-con-alta-tecnologia' => '/clean-skin-pro/',
    'diversas-tecnologias-para-tratar-las-arrugas-y-los-parpados-caidos' => '/tratamiento-de-parpados-caidos-o-blefarotopsis/',
    'bye-bye-vellitos' => '/laser-diodo-depilacion-alta-potencia/',
];
$router->get('/portfolio/{slug}/', function ($p) use ($portfolio) {
    redirect($portfolio[$p['slug']] ?? '/servicios-medicina-estetica-rionegro/', 301);
});
$router->get('/portfolio-category/{slug}/', fn () => redirect('/servicios-medicina-estetica-rionegro/', 301));
$router->get('/portfolio_tag/{slug}/', fn () => redirect('/servicios-medicina-estetica-rionegro/', 301));
$router->get('/portfolio-tag/{slug}/', fn () => redirect('/servicios-medicina-estetica-rionegro/', 301));
$router->get('/team/{slug}/', fn () => redirect('/nosotros-medicina-estetica-rionegro/', 301));

// ------------------------------------------------------------------ Tratamientos y páginas (comodín, siempre al final)
$router->get('/{slug}/', function ($p) use ($legacy) {
    $slug = $p['slug'];
    if (isset($legacy[$slug])) {
        redirect($legacy[$slug], 301);
    }
    if ($treatment = Content::treatmentBySlug($slug)) {
        [$prev, $next] = Content::adjacentTreatments($treatment);
        return view('pages/tratamiento', [
            'treatment' => $treatment,
            'related' => Content::relatedTreatments($treatment),
            'relatedProducts' => Content::productsForTreatment((int) $treatment['id'], 4),
            'posts' => Content::postsForTreatment((int) $treatment['id']),
            'prev' => $prev,
            'next' => $next,
            'meta' => [
                'title' => tr($treatment, 'seo_title') ?: tr($treatment, 'title'),
                'description' => tr($treatment, 'meta_description') ?: excerpt(tr($treatment, 'excerpt') ?: tr($treatment, 'intro_html'), 158),
                'image' => $treatment['image'] ? absolute_url(media($treatment['image'])) : null,
            ],
            'transparentHeader' => true,
        ]);
    }
    $vipPreview = $slug === Content::VIP_TERMS && input('previa') === '1' && Auth::isAdmin();
    if ($page = $vipPreview ? Content::vipTerms(true) : Content::page($slug)) {
        return view('pages/pagina', [
            'page' => $page,
            'preview' => $vipPreview,
            'meta' => ['title' => tr($page, 'title'), 'description' => tr($page, 'meta_description') ?: excerpt(tr($page, 'content_html'), 158)],
            'transparentHeader' => true,
        ]);
    }
    if ($moved = Content::movedSlug($slug, array_column(db()->fetchAll('SELECT slug FROM treatments WHERE is_active = 1 AND has_page = 1'), 'slug'))) {
        redirect('/' . $moved . '/', 301);
    }
    abort(404);
});
