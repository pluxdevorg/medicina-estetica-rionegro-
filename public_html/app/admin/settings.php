<?php
/**
 * Campos de la pantalla /admin/ajustes/ agrupados por pestaña.
 * Tipos: text, textarea, email, number, money, checkbox, secret, image.
 * 'page' => 'envios' : el grupo no es una pestaña de Ajustes; se edita en esa pantalla (/admin/envios/).
 * 'intro'            : texto de ayuda al inicio de la pestaña (con 'intro_link' => [texto, ruta]).
 */
$wompiWarning = '';
try {
    if (setting('wompi_enabled', '0') === '1' && ($problems = Wompi::problems())) {
        $wompiWarning = 'ATENCIÓN: Wompi está activado pero ' . implode('; ', $problems) . '. Mientras tanto no se ofrecerá el pago en línea.';
    }
} catch (Throwable) {
}

return [
    'negocio' => [
        'title' => 'Datos del negocio',
        'fields' => [
            'business_name'    => ['label' => 'Nombre del negocio', 'default' => 'Medicina Estética Rionegro · Dra. Natalia Elejalde'],
            'phone'            => ['label' => 'Teléfono visible', 'default' => '314 696 2940'],
            'whatsapp'         => ['label' => 'WhatsApp (con indicativo, solo números)', 'default' => '573146962940', 'help' => 'Ej: 573146962940'],
            'whatsapp_message' => ['label' => 'Mensaje inicial de WhatsApp', 'default' => '¡Hola! Quiero más información sobre sus servicios.'],
            'email'            => ['label' => 'Correo visible en la web', 'type' => 'email'],
            'address'          => ['label' => 'Dirección completa', 'default' => 'Calle 42 #56-39, Centro Empresarial Savanna Plaza, consultorio 801-802 (frente a San Nicolás)'],
            'address_short'    => ['label' => 'Dirección corta (barra superior)', 'default' => 'Rionegro · Savanna Plaza, consultorio 801-802'],
            'city'             => ['label' => 'Ciudad', 'default' => 'Rionegro, Antioquia'],
            'maps_query'       => ['label' => 'Búsqueda en Google Maps', 'default' => 'Doctora Natalia Elejalde S.A.S, Calle 42 #56-39, Centro Empresarial Savanna Plaza, Rionegro, Antioquia', 'help' => 'Texto que se muestra en el mapa de contacto. Con el nombre exacto de la ficha de Google, el mapa marca el consultorio.'],
            'google_maps_url'  => ['label' => 'Enlace a la ficha de Google Maps', 'default' => 'https://maps.app.goo.gl/sYLWBuQwHgPn7ktc7', 'help' => 'Se usa en los botones "Cómo llegar" y "Ver reseñas en Google". En Google Maps: Compartir → Copiar vínculo.'],
            'instagram'        => ['label' => 'Instagram (URL)', 'default' => 'https://www.instagram.com/medicinaesteticarionegro/'],
            'instagram_followers' => ['label' => 'Seguidores en Instagram', 'type' => 'number', 'nullable' => true, 'default' => '90000', 'help' => 'Número aproximado, ej. 90000. Se muestra redondeado ("más de 90 mil"). Actualízalo de vez en cuando o déjalo vacío para no mostrar la cifra.'],
            'facebook'         => ['label' => 'Facebook (URL)'],
            'tiktok'           => ['label' => 'TikTok (URL)'],
            'hours_weekdays'   => ['label' => 'Horario lunes a viernes', 'default' => '08:00 am – 06:00 pm'],
            'hours_saturday'   => ['label' => 'Horario sábados', 'default' => '08:00 am – 12:00 pm'],
            'hours_sunday'     => ['label' => 'Domingos y festivos', 'default' => 'Cerrado'],
            'hours_note'       => ['label' => 'Nota de horario', 'default' => 'Solo atendemos dos sábados del mes'],
            'legal_name'       => ['label' => 'Razón social', 'default' => 'Doctora Natalia Elejalde S.A.S.', 'help' => 'Aparece en el pie de página. Déjalo vacío para no mostrarlo.'],
            'medical_registry' => ['label' => 'Registro profesional de la directora médica', 'default' => '1036396208', 'help' => 'Aparece en el pie de página como señal de confianza. Déjalo vacío para no mostrarlo.'],
            'reps_code'        => ['label' => 'Código de habilitación (REPS)', 'help' => 'Opcional. Código del consultorio en el Registro Especial de Prestadores de Servicios de Salud del Ministerio de Salud.'],
        ],
    ],
    'correos' => [
        'title' => 'Notificaciones',
        'fields' => [
            'contact_email' => ['label' => 'Correo que recibe las consultas del formulario', 'type' => 'email'],
            'orders_email'  => ['label' => 'Correo que recibe los pedidos de la tienda', 'type' => 'email'],
        ],
    ],
    'tienda' => [
        'title' => 'Tienda',
        'intro' => 'Las tarifas de envío por zonas, el envío gratis y la opción de recoger en el consultorio están en Envíos.',
        'intro_link' => ['Ir a Envíos', '/admin/envios/'],
        'fields' => [
            'shop_enabled'            => ['label' => 'Mostrar la tienda en el menú', 'type' => 'checkbox', 'default' => '1'],
            'shop_notice'             => ['label' => 'Aviso en la tienda (opcional)', 'help' => 'Ej: Envíos gratis por compras superiores a $200.000'],
            'low_stock_threshold'     => ['label' => 'Alerta de inventario bajo (unidades)', 'type' => 'number', 'default' => '3'],
            'pending_order_hours'     => ['label' => 'Vigencia del pago en línea (horas)', 'type' => 'number', 'default' => '48', 'help' => 'Tiempo que el cliente tiene para pagar con Wompi, también con el enlace que envías por WhatsApp. Después se cancela el pedido en línea sin pagar y se libera el inventario.'],
            'pending_manual_order_hours' => ['label' => 'Cancelar pedidos sin pago (transferencia, WhatsApp, contra entrega) después de (horas)', 'type' => 'number', 'default' => '72', 'help' => '0 = nunca. Libera el inventario reservado.'],
        ],
    ],
    // Ajustes generales de envío: se editan en /admin/envios/ (junto a las zonas)
    'envios' => [
        'title' => 'Ajustes generales de envío',
        'page' => 'envios',
        'fields' => [
            'free_shipping_threshold' => ['label' => 'Envío gratis desde (umbral general)', 'type' => 'money', 'default' => '0', 'help' => 'Compras desde este valor no pagan envío en las zonas configuradas con “umbral general”. 0 = nunca.'],
            'pickup_enabled'          => ['label' => 'Permitir recoger en el consultorio', 'type' => 'checkbox', 'default' => '1', 'help' => 'El cliente puede elegir recoger su pedido sin costo de envío.'],
            'shipping_cost'           => ['label' => 'Tarifa fija de respaldo', 'type' => 'money', 'default' => '15000', 'help' => 'Solo se usa si NO hay ninguna zona activa. Con zonas activas, el costo sale de la zona.'],
        ],
    ],
    'pagos' => [
        'title' => 'Métodos de pago',
        'fields' => [
            'wompi_enabled'          => ['label' => 'Activar pagos en línea con Wompi', 'type' => 'checkbox', 'default' => '0', 'help' => trim($wompiWarning . ' Las llaves de pruebas y de producción son distintas: al pasar de un ambiente a otro reemplaza las CUATRO.')],
            'wompi_public_key'       => ['label' => 'Wompi · Llave pública', 'help' => 'Empieza por pub_test_ (pruebas, sin cobro real) o pub_prod_ (producción).'],
            'wompi_integrity_secret' => ['label' => 'Wompi · Secreto de integridad', 'type' => 'secret', 'help' => 'En Wompi: Desarrolladores → Secretos para integración técnica. Empieza por test_integrity_ o prod_integrity_.'],
            'wompi_events_secret'    => ['label' => 'Wompi · Secreto de eventos', 'type' => 'secret', 'help' => 'Empieza por test_events_ o prod_events_. La URL de eventos (https://TU-DOMINIO/pago/wompi/eventos/) se registra en Wompi por separado para Pruebas y para Producción.'],
            'pay_transfer_enabled'   => ['label' => 'Aceptar transferencia bancaria', 'type' => 'checkbox', 'default' => '1'],
            'bank_details'           => ['label' => 'Datos para transferencia', 'type' => 'textarea', 'default' => "Banco: \nTipo de cuenta: \nNúmero: \nTitular: \nNIT/CC: \nEnvía el comprobante por WhatsApp indicando tu número de pedido."],
            'pay_cod_enabled'        => ['label' => 'Aceptar pago contra entrega', 'type' => 'checkbox', 'default' => '0'],
            'pay_whatsapp_enabled'   => ['label' => 'Permitir coordinar el pago por WhatsApp', 'type' => 'checkbox', 'default' => '1'],
        ],
    ],
    'oferta' => [
        'title' => 'Oferta de primera vez',
        'fields' => [
            'offer_title'  => ['label' => 'Título', 'default' => '¡Oferta de primera vez!'],
            'offer_text'   => ['label' => 'Texto', 'type' => 'textarea', 'default' => 'Si adquieres alguno de nuestros paquetes de tratamiento médico por nuestra página web, recibe un descuento del 10% y adicional a esto tu consulta será completamente gratuita.'],
            'offer_coupon' => ['label' => 'Cupón asociado (opcional)', 'default' => 'PRIMERAVEZ', 'help' => 'Se muestra en la sección para que el cliente lo use en la tienda.'],
        ],
    ],
    'resenas' => [
        'title' => 'Reseñas de Google',
        'fields' => [
            'google_reviews_enabled'       => ['label' => 'Mostrar las reseñas de Google en la web', 'type' => 'checkbox', 'default' => '0'],
            'google_places_api_key'        => ['label' => 'Llave de API de Google', 'type' => 'secret', 'help' => 'De Google Cloud, con la "Places API (New)" activada.'],
            'google_place_id'              => ['label' => 'ID del lugar (Place ID)', 'help' => 'Suele empezar por "ChIJ". Búscalo en el Place ID Finder de Google (enlace arriba).'],
            'google_reviews_monthly_limit' => ['label' => 'Máximo de consultas a Google por mes', 'type' => 'number', 'default' => '900', 'help' => 'Google regala 1.000 al mes. Al llegar a este número se muestran los testimonios del panel hasta el mes siguiente, así nunca hay cobro.'],
        ],
    ],
    'resenas-tienda' => [
        'title' => 'Reseñas de productos',
        'intro' => 'Opiniones que dejan los clientes en la ficha de cada producto. Se moderan en Ventas → Reseñas.',
        'intro_link' => ['Ir a Reseñas', '/admin/resenas/'],
        'fields' => [
            'reviews_enabled'          => ['label' => 'Permitir reseñas en los productos', 'type' => 'checkbox', 'default' => '1', 'help' => 'Si lo desactivas se ocultan las estrellas y el formulario en toda la tienda.'],
            'reviews_require_purchase' => ['label' => 'Solo pueden opinar quienes compraron el producto', 'type' => 'checkbox', 'default' => '1', 'help' => 'Recomendado: evita opiniones falsas. Las de compradores se marcan como “compra verificada”.'],
            'reviews_auto_approve'     => ['label' => 'Publicar las reseñas sin revisarlas', 'type' => 'checkbox', 'default' => '0', 'help' => 'Si lo dejas apagado, cada reseña queda “pendiente” hasta que la apruebes.'],
        ],
    ],
    'google' => [
        'title' => 'Inicio de sesión con Google',
        'fields' => [
            'google_client_id'     => ['label' => 'Google · ID de cliente', 'help' => 'Termina en .apps.googleusercontent.com.'],
            'google_client_secret' => ['label' => 'Google · Secreto de cliente', 'type' => 'secret', 'help' => 'Se guarda en el servidor y no se vuelve a mostrar. Escribe uno nuevo solo si quieres reemplazarlo.'],
        ],
    ],
    'ingles' => [
        'title' => 'Textos en inglés',
        'fields' => [
            'address_en'            => ['label' => 'Dirección completa', 'default' => 'Calle 42 #56-39, Savanna Plaza Business Center, office 801-802 (across from San Nicolás)'],
            'address_short_en'      => ['label' => 'Dirección corta (barra superior)', 'default' => 'Rionegro · Savanna Plaza, office 801-802'],
            'hours_sunday_en'       => ['label' => 'Domingos y festivos', 'default' => 'Closed'],
            'hours_note_en'         => ['label' => 'Nota de horario', 'default' => 'We are open only two Saturdays a month'],
            'whatsapp_message_en'   => ['label' => 'Mensaje inicial de WhatsApp', 'default' => 'Hi! I would like more information about your services.'],
            'offer_title_en'        => ['label' => 'Oferta: título', 'default' => 'First-Time Offer!'],
            'offer_text_en'         => ['label' => 'Oferta: texto', 'type' => 'textarea', 'default' => 'Purchase any of our medical treatment packages through our website and get a 10% discount — plus your consultation is completely free.'],
            'shop_notice_en'        => ['label' => 'Aviso en la tienda'],
            'bank_details_en'       => ['label' => 'Datos para transferencia', 'type' => 'textarea', 'default' => "Bank: \nAccount type: \nAccount number: \nAccount holder: \nTax ID: \nPlease send the payment receipt via WhatsApp with your order number."],
            'home_seo_title_en'     => ['label' => 'Título de la página de inicio', 'default' => 'Aesthetic Medicine in Rionegro, Colombia | Dr. Natalia Elejalde'],
            'home_meta_description_en' => ['label' => 'Descripción del inicio para Google', 'type' => 'textarea', 'default' => 'Aesthetic, anti-aging and longevity medicine in Rionegro, Antioquia (Colombia). Facial, body, hair, laser and intimate rejuvenation treatments with Dr. Natalia Elejalde.'],
        ],
    ],
    'seo' => [
        'title' => 'SEO y analítica',
        'fields' => [
            'home_seo_title'           => ['label' => 'Título de la página de inicio', 'default' => 'Medicina Estética Rionegro: Expertos en Belleza | Dra. Natalia Elejalde'],
            'home_meta_description'    => ['label' => 'Descripción del inicio para Google', 'type' => 'textarea'],
            'google_analytics_id'      => ['label' => 'Google Analytics 4 (ID de medición)', 'help' => 'Ej: G-XXXXXXXXXX'],
            'meta_pixel_id'            => ['label' => 'Píxel de Meta (Facebook/Instagram)', 'help' => 'Solo el número del píxel.'],
            'google_site_verification' => ['label' => 'Código de verificación de Google Search Console'],
        ],
    ],
];
