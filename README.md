# Medicina Estética Rionegro · Dra. Natalia Elejalde

Sitio web institucional + tienda en línea, hecho en **PHP 8 + MySQL** sin WordPress ni frameworks,
listo para alojarse en **Hostinger** (hosting compartido). Clona el contenido, las URLs y la identidad
visual de https://medicinaesteticarionegro.com y agrega un comercio electrónico completo con panel
administrativo.

---

## 1. ¿Qué incluye?

**Sitio institucional (igual al actual)**
- Inicio, Nosotros, Servicios, Servicios para Ella / para Él, Contacto con mapa.
- 51 páginas de tratamientos con todo su contenido + 5 servicios que abren WhatsApp.
- Mismas URLs que el sitio de WordPress (no se pierde el posicionamiento en Google) y
  redirecciones 301 de las URLs antiguas (`/portfolio/...`, `/en/...`, `/shop/`, enlaces rotos).
- Formulario "Realiza tu consulta" (se guarda en el panel y llega por correo), botón flotante de
  WhatsApp, horario, testimonios, equipo, galería, marcas aliadas.

**Tienda en línea (nuevo)**
- Catálogo con categorías, búsqueda, orden por precio, productos físicos y **paquetes de tratamientos**.
- Carrito, cupones de descuento (incluye `PRIMERAVEZ` = 10 % solo primera compra), envío nacional
  con tarifa fija o gratis desde cierto valor, opción de recoger en el consultorio.
- Pagos: **Wompi** (tarjetas, PSE, Nequi, Bancolombia), transferencia bancaria, contra entrega y
  coordinar por WhatsApp (cada uno se activa/desactiva en Ajustes).
- Control de inventario, correos automáticos (pedido recibido, pago aprobado, cambio de estado),
  cuentas de clientes con historial de pedidos y recuperación de contraseña.

**Versión en inglés** (`/en/`)
- Todo el sitio y la tienda en inglés con las mismas rutas bajo `/en/`
  (ej. `/en/toxina-botulinica-botox/`), igual que el sitio anterior con TranslatePress.
- Los 51 tratamientos, categorías, productos, páginas legales, equipo y testimonio traducidos.
- Selector ES / EN en la barra superior y en el menú móvil; etiquetas `hreflang` y sitemap
  bilingüe para Google.
- Los pedidos guardan el idioma: el cliente recibe sus correos en su idioma y el consultorio
  siempre en español (marcados con `[EN]` cuando el pedido vino de la versión en inglés).

**Panel administrativo** (`/admin/`)
- Escritorio con ventas, pedidos por gestionar, más vendidos e inventario bajo.
- Pedidos: filtros, cambio de estado, aprobar pagos, notificar al cliente, exportar a Excel (CSV).
- Productos (con galería de fotos), categorías, cupones, tratamientos (editor de texto), equipo,
  testimonios, páginas legales, mensajes de contacto, clientes/administradores y Ajustes generales.

---

## 2. Estructura de carpetas

```
Natalia Elejalde/
├── public_html/          ← TODO esto se sube a la carpeta public_html de Hostinger
│   ├── index.php         ← punto de entrada (todas las URLs pasan por aquí)
│   ├── .htaccess         ← URLs amigables, seguridad y caché
│   ├── app/              ← código PHP (protegido, no accesible desde el navegador)
│   │   ├── config.sample.php  ← plantilla de configuración (copiar como config.php)
│   │   ├── routes/       ← rutas del sitio, tienda y panel
│   │   ├── lib/          ← lógica (base de datos, carrito, pedidos, Wompi, correo…)
│   │   ├── admin/        ← secciones del panel y campos de Ajustes
│   │   └── views/        ← plantillas HTML (páginas, tienda, correos, panel)
│   ├── assets/           ← CSS, JavaScript, logo e íconos
│   ├── uploads/          ← imágenes (las del sitio actual + las que subas desde el panel)
│   └── storage/          ← registros de errores (protegido)
└── database/
    ├── schema.sql        ← estructura de la base de datos (tablas)
    ├── seed.sql          ← contenido inicial en español e inglés (tratamientos, textos, tienda de ejemplo)
    └── actualizacion-ingles.sql ← SOLO si ya habías importado una versión anterior sin inglés
```

---

## 3. Subirlo a Hostinger paso a paso

> Antes de empezar haz una **copia de seguridad del WordPress actual**:
> hPanel → *Archivos → Copias de seguridad* (o descarga `public_html` y exporta la base de datos
> desde phpMyAdmin). Así puedes volver atrás si lo necesitas.

### 3.1 Versión de PHP
hPanel → *Avanzado → Configuración de PHP* → elige **PHP 8.2** (mínimo 8.1).
Verifica que estén activas las extensiones `pdo_mysql`, `mbstring`, `curl`, `gd` y `dom`
(vienen activas por defecto en Hostinger).

### 3.2 Base de datos
1. hPanel → *Bases de datos → Bases de datos MySQL* → crea una base nueva
   (ej. `u123456789_estetica`), un usuario y una contraseña segura. Anótalos.
2. Abre **phpMyAdmin** para esa base → pestaña **Importar**:
   - primero `database/schema.sql`
   - después `database/seed.sql`

### 3.3 Archivos
1. hPanel → *Archivos → Administrador de archivos* → entra a `public_html`.
2. Mueve los archivos de WordPress a una carpeta de respaldo **fuera** de `public_html`
   (o bórralos si ya descargaste la copia de seguridad).
3. Sube **el contenido** de la carpeta `public_html/` de este proyecto (no la carpeta en sí).
   Lo más rápido: comprímela en un `.zip`, súbela y usa *Extraer*.
   Asegúrate de que los archivos ocultos `.htaccess` también queden arriba.

### 3.4 Configuración
1. En `public_html/app/` copia `config.sample.php` y renómbralo **`config.php`**.
2. Edítalo y completa:
   - `app_url` → `https://medicinaesteticarionegro.com`
   - `db` → nombre de la base, usuario y contraseña del paso 3.2 (`host` = `localhost`).
   - `mail` → crea un correo en hPanel (*Correos electrónicos*), por ejemplo
     `no-reply@medicinaesteticarionegro.com`, y pon su contraseña en `smtp_pass`.
     (Servidor `smtp.hostinger.com`, puerto `465`, `ssl`.)
   - `setup_key` → inventa una clave temporal larga (mínimo 12 caracteres). Solo sirve para
     crear el primer administrador y evita que un desconocido lo haga antes que tú.

### 3.5 Crear el administrador
Entra a `https://medicinaesteticarionegro.com/admin/` → la primera vez aparece la pantalla
**Configuración inicial**: escribe la `setup_key` del paso anterior, tu nombre, tu correo y una
contraseña de mínimo 10 caracteres. Esta pantalla se desactiva sola cuando ya existe un
administrador (después puedes dejar `setup_key` vacía).

### 3.6 Ajustes del negocio (en el panel)
`/admin/ajustes/`:
- **Datos del negocio**: teléfono, WhatsApp, dirección, horario, redes sociales.
- **Notificaciones**: correo donde llegan consultas y pedidos.
- **Tienda y envíos**: costo de envío, envío gratis desde, recoger en consultorio.
- **Métodos de pago**: datos bancarios para transferencias y Wompi (ver sección 4).
- **SEO y analítica**: Google Analytics 4, píxel de Meta, verificación de Search Console.

### 3.7 HTTPS
hPanel → *Seguridad → SSL* → verifica que el certificado esté activo. Luego, en
`public_html/.htaccess`, quita el `#` de las 3 líneas de "Forzar HTTPS" y de la línea
`Strict-Transport-Security`.

### 3.8 Productos reales
La tienda trae **8 productos de ejemplo** (referencia `DEMO-...`) para que veas cómo funciona.
En `/admin/productos/` edítalos con precios y fotos reales o desactívalos. El escritorio del panel
avisa mientras haya productos de ejemplo visibles.

### 3.9 Verificación final
- Recorre el sitio, envía el formulario de contacto y revisa que llegue el correo.
- Haz una compra de prueba con transferencia y apruébala desde `/admin/pedidos/`.
- En Google Search Console envía el sitemap: `https://medicinaesteticarionegro.com/sitemap.xml`.

---

## 4. Activar pagos con Wompi

1. Crea la cuenta de comercio en https://comercios.wompi.co (Bancolombia).
2. En *Desarrolladores* copia: **llave pública**, **secreto de integridad** y **secreto de eventos**.
3. En *Desarrolladores → URL de eventos* registra:
   `https://medicinaesteticarionegro.com/pago/wompi/eventos/`
4. En `/admin/ajustes/` → *Métodos de pago*: activa Wompi y pega las llaves.
5. Prueba primero con las llaves de **pruebas** (`pub_test_...`, sin cobro real) y una tarjeta de
   prueba de Wompi; cuando funcione, cambia a las llaves de **producción** (`pub_prod_...`).

Cómo funciona: el cliente paga en la página segura de Wompi; al volver, el sitio consulta el
estado directamente a Wompi y además recibe la confirmación por el webhook (firmada). Los pedidos
con pago en línea que no se completan se cancelan solos a las 48 h (configurable) y el inventario
se libera.

---

## 5. Cómo modificar el sitio

| Quiero cambiar…                         | Dónde                                                    |
|-----------------------------------------|----------------------------------------------------------|
| Colores, tipografías, espaciados        | `assets/css/main.css` (variables al inicio, `:root`)     |
| Textos del Inicio / Nosotros / Servicios| `app/views/pages/home.php`, `nosotros.php`, `servicios.php` |
| Menú, encabezado y pie de página        | `app/views/layouts/main.php`                             |
| Contenido de un tratamiento             | Panel → Tratamientos (o tabla `treatments`)              |
| Productos, precios, cupones             | Panel → Productos / Cupones                              |
| Campos de los formularios del panel     | `app/admin/resources.php`                                |
| Opciones de Ajustes                     | `app/admin/settings.php`                                 |
| Plantillas de correo                    | `app/views/emails/`                                      |
| Rutas / nuevas páginas                  | `app/routes/web.php` + una vista en `app/views/pages/`   |

### Textos en inglés

- **Contenido de la base de datos** (tratamientos, productos, categorías, páginas, equipo,
  testimonios): cada formulario del panel tiene una sección **"Versión en inglés"**. Si un campo
  en inglés queda vacío, la versión en inglés muestra el texto en español.
- **Textos de Ajustes** (oferta, nota de horario, datos bancarios, mensaje de WhatsApp…):
  pestaña **Ajustes → Textos en inglés**.
- **Textos fijos de las plantillas** (menú, botones, títulos de secciones): se escriben en español
  dentro de `__('...')` y su traducción está en `app/lang/en.php`. Si cambias un texto en español
  en una plantilla, cambia también la clave correspondiente en `en.php`; si no existe, se mostrará
  en español.

**Agregar una página nueva** (ej. `/promociones/`): crea `app/views/pages/promociones.php` y en
`app/routes/web.php`, *antes* de la ruta comodín del final, agrega:

```php
$router->get('/promociones/', fn () => view('pages/promociones', ['meta' => ['title' => 'Promociones']]));
```

---

## 6. Desarrollo local (opcional)

Con [XAMPP](https://www.apachefriends.org) o [Laragon](https://laragon.org): copia `public_html`
a la carpeta `htdocs`/`www`, crea una base MySQL local, importa los dos `.sql`, crea
`app/config.php` con `'debug' => true` y `'mail' => ['driver' => 'log', ...]` (los correos se
guardan en `storage/logs/` en lugar de enviarse) y abre `http://localhost/`.

---

## 7. Seguridad incluida

- Consultas con sentencias preparadas (sin inyección SQL) y escape de toda salida HTML.
- Tokens CSRF en todos los formularios, cookies de sesión `HttpOnly`/`SameSite`.
- Contraseñas con `password_hash`, bloqueo temporal tras 6 intentos fallidos de ingreso.
- Validación real de imágenes subidas y carpeta `uploads/` sin ejecución de PHP.
- Carpetas `app/`, `storage/` y `database/` bloqueadas desde el navegador.
- Formulario de contacto con trampa anti-robots y límite de envíos por hora.
- Los precios siempre se recalculan en el servidor; el monto de Wompi va firmado.
