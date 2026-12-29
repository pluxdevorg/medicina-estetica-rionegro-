<?php
/**
 * Imágenes fijas del sitio (portadas, fotos del consultorio, galería, íconos y marcas).
 * Se cambian en el panel → Sitio web → Imágenes estáticas, directamente sobre las páginas.
 * El ajuste 'site_images' guarda solo las cambiadas: {"nosotros_historia_1": "2026/12/foto-a1b2c3.jpg"}.
 */
final class SiteImages
{
    /**
     * clave => [imagen original, nombre, ancho, alto, tipo, indicación].
     * Tipo: 'foto' llena el recuadro; 'logo' se ve completa y conserva el fondo transparente.
     */
    public const SLOTS = [
        'inicio_portada' => ['2025/10/home-2-scaled.jpg', 'Portada del inicio', 2000, 1125, 'foto', 'En celular se ve la franja del centro. El título va encima, en el medio.'],
        'inicio_ella' => ['2025/10/ELLA.png', 'Banner “Para Ella”', 1280, 778, 'foto', 'El título va a la izquierda: deja a la persona hacia la derecha.'],
        'inicio_el' => ['2025/10/EL.png', 'Banner “Para Él”', 1280, 778, 'foto', 'El título va a la izquierda: deja a la persona hacia la derecha.'],
        'inicio_filosofia' => ['2025/10/Natalia-Elejalde-1.png', 'Foto de “Nuestra filosofía”', 1200, 1350, 'foto', 'Se ve al lado del texto en computador y encima de él en celular.'],
        'inicio_oferta' => ['2019/05/image-17-1.jpg', 'Fondo de la oferta de primera vez', 2000, 900, 'foto', 'El texto va a la derecha: deja lo importante a la izquierda.'],
        'galeria_1' => ['2024/02/que-ofrecemos4.jpg', 'Galería: antiarrugas', 1000, 1000, 'foto', ''],
        'galeria_2' => ['2025/01/TRATAMIENTOS-CON-LUZ-PULSADA-INTENSA-IPL-RIONEGRO-scaled.jpg', 'Galería: cuidar tu piel', 1000, 1000, 'foto', ''],
        'galeria_3' => ['2025/01/TRATAMIENTO-PARA-GLUTEOS-RIONEGRO-scaled.jpg', 'Galería: glúteos', 1000, 1000, 'foto', ''],
        'galeria_4' => ['2024/02/que-ofrecemos5.jpg', 'Galería: hilos de colágeno', 1000, 1000, 'foto', ''],
        'galeria_5' => ['2024/02/Fortalecimiento-prevencion-y-tratamiento-de-la-fibra-capilar.jpg', 'Galería: fibra capilar', 1000, 1000, 'foto', ''],
        'galeria_6' => ['2024/02/Moldea-tu-cuerpo-y-obten-tu-peso-saludable.jpg', 'Galería: reducción', 1000, 1000, 'foto', ''],
        'nosotros_portada' => ['2025/10/nosotros-portada-1-scaled.jpg', 'Portada de Nosotros', 2000, 1000, 'foto', 'Deja lo importante en el centro. El título va encima.'],
        'nosotros_historia_1' => ['elementor/thumbs/nuestra-historia-dr-natalia-elejalde-r0g29xmu9ic27y70n1z1wrto2ncd312krvtb1e78xs.jpg', 'Nuestra Historia: foto izquierda', 836, 1280, 'foto', 'Foto vertical.'],
        'nosotros_historia_2' => ['elementor/thumbs/nuestra-historia-natalia-elejalde-r0g29ilf85rh26sv2vh0svmakhehnvevdtdjcytjpc.jpg', 'Nuestra Historia: foto derecha', 836, 1280, 'foto', 'Foto vertical.'],
        'nosotros_recomendado' => ['2024/02/nuestro-recomendado-para-ti-1024x832.jpg', 'Foto de “¿Qué ofrecemos?”', 1280, 1040, 'foto', ''],
        'nosotros_fundadora' => ['elementor/thumbs/nuestra-fundadora-y-directora-medica-1-scaled-rcz3xr7jmzzrv2fu86j8njg3y45o7d60lmiz1xa4h4.jpg', 'Foto de la fundadora', 1050, 1350, 'foto', 'Foto vertical.'],
        'servicios_portada' => ['2025/01/PEELINGS-Y-MASCARILLAS-RIONEGRO-2048x1365.jpg', 'Portada de Servicios', 2000, 1000, 'foto', 'Deja lo importante en el centro. El título va encima.'],
        'servicios_ella_portada' => ['2025/01/LASER-DE-DIODO-DE-ALTA-POTENCIA-PARA-DEPILACION-RIONEGRO-scaled.jpg', 'Portada de Servicios para Ella', 2000, 1000, 'foto', 'Deja lo importante en el centro. El título va encima.'],
        'servicios_el_portada' => ['2025/01/TRATAMIENTO-PARA-TONIFICACION-MUSCULAR-RIONEGRO-scaled.jpg', 'Portada de Servicios para Él', 2000, 1000, 'foto', 'Deja lo importante en el centro. El título va encima.'],
        'servicios_valores' => ['2025/01/LASER-DE-DIODO-DE-ALTA-POTENCIA-PARA-DEPILACION-RIONEGRO-scaled.jpg', 'Foto de “Trabajamos para ti”', 1200, 1020, 'foto', ''],
        'contacto_portada' => ['2025/01/TRATAMIENTOS-REJUVENECIMIENTO-VAGINAL-Y-VULVAR-RIONEGRO-scaled.jpg', 'Portada de Contacto', 2000, 1000, 'foto', 'Deja lo importante en el centro. El título va encima.'],
        'blog_portada' => ['2024/02/cover-banner-home.jpg', 'Portada del Blog y de sus artículos', 2000, 1000, 'foto', 'Es la misma en el Blog y en todos los artículos.'],
        'tratamientos_portada' => ['2024/02/cover-banner-home.jpg', 'Portada de los tratamientos', 2000, 1000, 'foto', 'Es la misma en todas las páginas de tratamientos.'],
        'tienda_portada' => ['2025/10/home-2-scaled.jpg', 'Portada de carrito, favoritos y envíos', 2000, 1000, 'foto', 'Es la misma en las tres páginas.'],
        'servicio_icono_1' => ['elementor/thumbs/1-rdchr6al1d6tcbox7nwzpu4dswq8b1n7tn1fx8dbh8.png', 'Ícono: faciales', 300, 300, 'logo', ''],
        'servicio_icono_2' => ['elementor/thumbs/2-1-rdchwzwldf5r9d8g7oisnv869u12zjrcygipxxqixo.png', 'Ícono: corporales', 300, 300, 'logo', ''],
        'servicio_icono_3' => ['elementor/thumbs/3-1-rdchwy0wzr36m5b6inpjivp932ack5jwa77qzdtba4.png', 'Ícono: retiro de lesiones', 300, 300, 'logo', ''],
        'servicio_icono_4' => ['elementor/thumbs/4-1-rdchww58m30lyxdwtmwadw6bwajm4rcflxws0tw3mk.png', 'Ícono: capilares', 300, 300, 'logo', ''],
        'servicio_icono_5' => ['elementor/thumbs/5-1-rdchwu9k8ey1bpgn4m318wnepisvpd4yxolt29yvz0.png', 'Ícono: antiedad', 300, 300, 'logo', ''],
        'servicio_icono_6' => ['elementor/thumbs/6-1-rdchwsdvuqvgohjdfl9s3x4hir259yxi9fau3q1obg.png', 'Ícono: postparto', 300, 300, 'logo', ''],
        'logro_icono_1' => ['2019/04/icon-13-110x110.png', 'Ícono del logro 1', 220, 220, 'logo', ''],
        'logro_icono_2' => ['2019/04/icon-14-110x110.png', 'Ícono del logro 2', 220, 220, 'logo', ''],
        'logro_icono_3' => ['2019/04/icon-15-110x110.png', 'Ícono del logro 3', 220, 220, 'logo', ''],
        'logro_icono_4' => ['2019/04/icon-16-110x110.png', 'Ícono del logro 4', 220, 220, 'logo', ''],
        'marca_1' => ['elementor/thumbs/yvore-rdl8kc96l0pyz0x4ynzgq1rhzdvrlwr1xsn30gslae.png', 'Marca: YVOIRE', 450, 138, 'logo', 'Se muestra en gris.'],
        'marca_2' => ['elementor/thumbs/deleo-rdl8kbbce6ooneyi45ku5k01e00ee7nblnzlj6tzk8.png', 'Marca: Deleo', 450, 138, 'logo', 'Se muestra en gris.'],
        'marca_3' => ['elementor/thumbs/globaltee-rdl8ke4uk7spjdoafjvjkvhv5lq1srnf4m1mt8ev2k.png', 'Marca: GlobalTee', 450, 138, 'logo', 'Se muestra en gris.'],
        'marca_4' => ['elementor/thumbs/deka-rdl8ke4uwhur26axnjos6l504zc4o0eag4zorlioxu.webp', 'Marca: DEKA', 450, 138, 'logo', 'Se muestra en gris.'],
        'marca_5' => ['elementor/thumbs/sinclair-rdl8k9fnw4qiw1yaeujpno6a4vox88belkrw5sijik.webp', 'Marca: Sinclair', 450, 138, 'logo', 'Se muestra en gris.'],
        'marca_6' => ['elementor/thumbs/asterasys-rdl8k9fo2pjwk9kpf9vip0mj8ek1c4033bmzs23vuk.webp', 'Marca: Asterasys', 450, 138, 'logo', 'Se muestra en gris.'],
    ];

    /** Imágenes cambiadas: clave => ruta dentro de /uploads. */
    private static function saved(): array
    {
        $saved = json_decode((string) setting('site_images', ''), true);
        return is_array($saved) ? array_intersect_key(array_filter($saved, 'is_string'), self::SLOTS) : [];
    }

    public static function isCustom(string $slot): bool
    {
        return isset(self::saved()[$slot]);
    }

    public static function url(string $slot): string
    {
        return media(self::saved()[$slot] ?? self::SLOTS[$slot][0]);
    }

    /** Clase para dar otro diseño a las fotos nuevas donde la original trae el espacio del texto incluido. */
    public static function cls(string $slot): string
    {
        return self::isCustom($slot) ? ' is-custom' : '';
    }

    /** Marca el elemento para el editor. Fuera del modo edición no escribe nada. */
    public static function attr(string $slot): string
    {
        return self::editing() ? ' data-img-slot="' . e($slot) . '"' : '';
    }

    /** ¿Quien administra está cambiando las imágenes? */
    public static function editing(): bool
    {
        return !empty($_SESSION['edit_images']) && Auth::isAdmin();
    }

    /** Guarda la imagen subida en $slot y borra la que reemplaza. Devuelve su URL. */
    public static function replace(string $slot, array $file): string
    {
        $path = Upload::image($file, self::SLOTS[$slot][2]);
        self::store($slot, $path);
        return media($path);
    }

    /** Vuelve a la imagen original. */
    public static function restore(string $slot): string
    {
        self::store($slot, null);
        return media(self::SLOTS[$slot][0]);
    }

    private static function store(string $slot, ?string $path): void
    {
        $old = null;
        db()->transaction(function () use ($slot, $path, &$old) {
            // Se relee dentro de la transacción: dos personas pueden estar cambiando imágenes distintas a la vez
            $row = db()->fetchColumn("SELECT setting_value FROM settings WHERE setting_key = 'site_images'" . (db()->driver() === 'mysql' ? ' FOR UPDATE' : ''));
            $all = json_decode((string) $row, true) ?: [];
            $old = $all[$slot] ?? null;
            unset($all[$slot]);
            if ($path !== null) {
                $all[$slot] = $path;
            }
            save_setting('site_images', json_encode($all ?: new stdClass(), JSON_UNESCAPED_SLASHES));
        });
        if ($old !== null && $old !== $path) {
            Upload::delete($old);
        }
    }

    /** Páginas del selector de la barra de edición: ruta => nombre. */
    public static function pages(): array
    {
        $pages = [
            '/' => 'Inicio', '/nosotros-medicina-estetica-rionegro/' => 'Nosotros', '/servicios-medicina-estetica-rionegro/' => 'Servicios',
            '/servicios-para-ella-medicina-estetica-rionegro/' => 'Servicios para Ella', '/servicios-para-el-medicina-estetica-rionegro/' => 'Servicios para Él',
            '/blog/' => 'Blog', '/contacto-medicina-estetica-rionegro/' => 'Contacto',
        ];
        $slug = db()->fetchColumn('SELECT slug FROM treatments WHERE is_active = 1 AND has_page = 1 ORDER BY sort_order, id LIMIT 1');
        if ($slug) {
            $pages['/' . $slug . '/'] = 'Un tratamiento';
        }
        if (setting('shop_enabled', '1') === '1') {
            $pages['/carrito/'] = 'Carrito';
        }
        return $pages;
    }

    /** Datos para assets/js/image-editor.js. */
    public static function editorData(): array
    {
        $slots = [];
        foreach (self::SLOTS as $key => [, $label, $w, $h, $kind, $help]) {
            $slots[$key] = ['label' => $label, 'w' => $w, 'h' => $h, 'kind' => $kind, 'help' => $help, 'custom' => self::isCustom($key)];
        }
        return [
            'token' => Auth::csrfToken(),
            'save' => base_path() . '/admin/imagenes/guardar/',
            'restore' => base_path() . '/admin/imagenes/restaurar/',
            'login' => base_path() . '/admin/imagenes/',
            'slots' => $slots,
        ];
    }
}
