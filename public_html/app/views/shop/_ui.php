<?php
/**
 * Piezas compartidas de la interfaz de la tienda (se incluye con require_once desde las vistas).
 * - shop_assets(): carga shop.css y shop.js en la página (vía $GLOBALS['page_assets']).
 * - shop_texts(): textos traducidos que usa shop.js (JSON en la página, una sola vez).
 * - shop_heart(), shop_stars(), shop_wish_ids(), shop_wish_button().
 */

if (!function_exists('shop_assets')) {
    /** Registra los recursos de la tienda para el layout (la vista se renderiza antes que el layout). */
    function shop_assets(): void
    {
        $assets = (array) ($GLOBALS['page_assets'] ?? []);
        $assets['styles'] = array_values(array_unique(array_merge((array) ($assets['styles'] ?? []), ['css/shop.css'])));
        $assets['scripts'] = array_values(array_unique(array_merge((array) ($assets['scripts'] ?? []), ['js/shop.js'])));
        $GLOBALS['page_assets'] = $assets;
    }

    /** Ids de favoritos del visitante (una consulta por página). */
    function shop_wish_ids(): array
    {
        if (!isset($GLOBALS['__shop_wish_ids'])) {
            try {
                $GLOBALS['__shop_wish_ids'] = array_map('intval', Wishlist::ids());
            } catch (Throwable $e) {
                $GLOBALS['__shop_wish_ids'] = [];
            }
        }
        return $GLOBALS['__shop_wish_ids'];
    }

    /** Corazón en SVG (el relleno lo controla el CSS según aria-pressed). */
    function shop_heart(): string
    {
        return '<svg class="heart-ico" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20.6 4.3 13a4.9 4.9 0 0 1 0-7 4.9 4.9 0 0 1 7 0l.7.7.7-.7a4.9 4.9 0 0 1 7 0 4.9 4.9 0 0 1 0 7z"/></svg>';
    }

    /** Estrellas de 0 a 5 (con fracción) con texto accesible. */
    function shop_stars(float $avg, string $class = ''): string
    {
        $avg = max(0, min(5, $avg));
        $star = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.5l-5.9 3.1 1.2-6.5L2.5 9.5l6.6-.9z"/></svg>';
        $label = __('{n} de 5 estrellas', ['n' => is_en() ? number_format($avg, 1) : number_format($avg, 1, ',', '')]);
        return '<span class="stars ' . e($class) . '" role="img" aria-label="' . e($label) . '">'
            . '<span class="stars-base">' . str_repeat($star, 5) . '</span>'
            . '<span class="stars-fill" style="width:' . round($avg * 20, 1) . '%">' . str_repeat($star, 5) . '</span></span>';
    }

    /** Botón de favoritos (formulario POST que funciona sin JS). */
    function shop_wish_button(array $p, string $class = 'wish-btn'): string
    {
        $on = in_array((int) $p['id'], shop_wish_ids(), true);
        $name = tr($p, 'name');
        $labelOn = __('Quitar {producto} de favoritos', ['producto' => $name]);
        $labelOff = __('Guardar {producto} en favoritos', ['producto' => $name]);
        return '<form class="wish-form" action="' . e(url('/favoritos/alternar/')) . '" method="post" data-wish>'
            . csrf_field()
            . '<input type="hidden" name="producto" value="' . (int) $p['id'] . '">'
            . '<button class="' . e($class) . '" type="submit" aria-pressed="' . ($on ? 'true' : 'false') . '"'
            . ' aria-label="' . e($on ? $labelOn : $labelOff) . '" title="' . e($on ? __('Quitar de favoritos') : __('Guardar en favoritos')) . '"'
            . ' data-label-on="' . e($labelOn) . '" data-label-off="' . e($labelOff) . '"'
            . ' data-title-on="' . e(__('Quitar de favoritos')) . '" data-title-off="' . e(__('Guardar en favoritos')) . '">'
            . shop_heart() . '</button></form>';
    }

    /** Textos para shop.js (una vez por página). Todo pasa por __() para la versión en inglés. */
    function shop_texts(): string
    {
        if (!empty($GLOBALS['__shop_texts_done'])) {
            return '';
        }
        $GLOBALS['__shop_texts_done'] = true;
        $t = [
            'cartTitle' => __('Tu carrito'),
            'close' => __('Cerrar'),
            'closeCart' => __('Cerrar carrito'),
            'remove' => __('Quitar'),
            'removeItem' => __('Quitar {producto}', ['producto' => '{producto}']),
            'qty' => __('Cantidad'),
            'decrease' => __('Restar'),
            'increase' => __('Sumar'),
            'subtotal' => __('Subtotal'),
            'savings' => __('Ahorras con las ofertas'),
            'viewCart' => __('Ver carrito'),
            'checkout' => __('Finalizar compra'),
            'emptyCart' => __('Tu carrito está vacío'),
            'emptyCartText' => __('Descubre nuestros paquetes de tratamientos y productos recomendados.'),
            'goShop' => __('Ir a la tienda'),
            'cartNote' => __('El envío y los cupones se calculan al finalizar la compra.'),
            'loading' => __('Cargando…'),
            'added' => __('Producto agregado.'),
            'addError' => __('No se pudo agregar.'),
            'genericError' => __('Ocurrió un error. Intenta de nuevo.'),
            'networkError' => __('No hay conexión. Revisa tu internet e intenta de nuevo.'),
            'maxReached' => __('Solo hay {n} unidades disponibles.'),
            'itemsOne' => __('1 producto'),
            'itemsMany' => __('{n} productos'),
            'package' => __('Servicio'),
            'quoting' => __('Calculando…'),
            'quoteZone' => __('Zona: {zona}'),
            'quoteNoCod' => __('Para este destino no hay pago contra entrega.'),
            'quoteMissing' => __('Te faltan {monto} para el envío gratis.'),
            'quoteNeedCity' => __('Elige el departamento y escribe el municipio.'),
            'processing' => __('Procesando…'),
            'sending' => __('Enviando…'),
            'required' => __('Este campo es obligatorio.'),
            'invalidEmail' => __('Escribe un correo electrónico válido.'),
            'invalidPhone' => __('Escribe un número de celular válido.'),
            'acceptTerms' => __('Debes aceptar los términos y condiciones y la política de datos.'),
            'choosePayment' => __('Selecciona un método de pago.'),
            'fixErrors' => __('Revisa los campos marcados.'),
            'payWompi' => __('Ir a pagar de forma segura'),
            'payWhatsapp' => __('Confirmar y enviar por WhatsApp'),
            'confirm' => __('Confirmar pedido'),
            'copied' => __('Copiado'),
            'chooseRating' => __('Elige una calificación de 1 a 5 estrellas.'),
            'shortReview' => __('Cuéntanos un poco más: escribe al menos 10 caracteres.'),
            'savedOne' => __('1 producto guardado'),
            'savedMany' => __('{n} productos guardados'),
            'urls' => [
                'cart' => url('/carrito/'),
                'cartSummary' => url('/carrito/resumen/'),
                'cartUpdate' => url('/carrito/actualizar/'),
                'cartRemove' => url('/carrito/eliminar/'),
                'checkout' => url('/finalizar-compra/'),
                'shop' => url('/tienda/'),
                'icons' => asset('img/icons.svg'),
            ],
        ];
        return '<script type="application/json" id="shop-texts">' . json_encode($t, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
    }
}
