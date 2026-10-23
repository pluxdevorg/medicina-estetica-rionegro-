# Medicina Estética Rionegro · Dra. Natalia Elejalde

Sitio web institucional + tienda en línea, hecho en **PHP 8 + MySQL** sin WordPress ni frameworks,
listo para alojarse en **Hostinger** (hosting compartido). Clona el contenido, las URLs y la identidad
visual de https://medicinaesteticarionegro.com y agrega un comercio electrónico completo con panel
administrativo.

---

## 1. ¿Qué incluye?

**Sitio institucional (igual al actual)**
- Inicio, Nosotros, Servicios, Servicios para Ella / para Él, Contacto con mapa.
- 54 páginas de tratamientos con todo su contenido + 5 servicios que abren WhatsApp.
- Mismas URLs que el sitio de WordPress (no se pierde el posicionamiento en Google) y
  redirecciones 301 de las URLs antiguas (`/portfolio/...`, `/en/...`, `/shop/`, enlaces rotos).
- Formulario "Realiza tu consulta" (se guarda en el panel y llega por correo), botón flotante de
  WhatsApp, horario, testimonios, equipo, galería, marcas aliadas.
- Sección "Lo que dicen nuestros pacientes" conectable a las **reseñas de Google** (ver sección 5).
- **Blog** (`/blog/`) para explicar las tecnologías del consultorio. Trae 3 artículos iniciales
  (Lipo AI, Liftera 2.0 e INPURE); cada artículo enlaza a su tratamiento y el tratamiento al artículo.
  Se pueden programar artículos con fecha futura o dejarlos como borrador.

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
- Los 54 tratamientos, artículos del blog, categorías, productos, páginas legales, equipo y testimonio traducidos.
- Selector ES / EN en la barra superior y en el menú móvil; etiquetas `hreflang` y sitemap
  bilingüe para Google.
- Los pedidos guardan el idioma: el cliente recibe sus correos en su idioma y el consultorio
  siempre en español (marcados con `[EN]` cuando el pedido vino de la versión en inglés).

**Panel administrativo** (`/admin/`)
- Escritorio con ventas, pedidos por gestionar, más vendidos e inventario bajo.
- Pedidos: filtros, cambio de estado, aprobar pagos, notificar al cliente, exportar a Excel (CSV).
- Productos (con galería de fotos), categorías, cupones, tratamientos y blog (editor de texto), equipo,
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
    ├── actualizacion-ingles.sql ← SOLO si ya habías importado una versión anterior sin inglés
    ├── correcciones-ortografia.sql ← SOLO si ya habías importado seed.sql antes de las correcciones de ortografía
    ├── nuevos-servicios.sql ← SOLO si ya habías importado seed.sql antes de agregar INPURE, Liftera 2.0 y Lipo AI
    ├── blog.sql          ← SOLO si ya habías importado la base antes de que existiera el blog
    ├── mapa-corporal.sql ← SOLO si ya habías importado la base antes del mapa corporal (ejecutar una vez)
    └── actualizacion-pagos.sql ← SOLO si ya habías importado schema.sql antes del límite de pedidos por IP (obligatorio antes de subir esta versión)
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
- **Datos del negocio**: teléfono, WhatsApp, dirección, horario, redes sociales, enlace a la ficha de
  Google Maps, seguidores de Instagram (para la invitación a seguirla), razón social, registro
  profesional y código REPS (estos tres aparecen en el pie de página; vacíos no se muestran).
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
2. En *Desarrolladores* copia: **llave pública** (`pub_test_...` / `pub_prod_...`), **secreto de
   integridad** (`test_integrity_...` / `prod_integrity_...`) y **secreto de eventos**
   (`test_events_...` / `prod_events_...`). La llave privada (`prv_...`) no se usa en este sitio.
3. En *Desarrolladores → URL de eventos* registra la URL **por separado para cada ambiente**
   (Pruebas y Producción). En producción: `https://medicinaesteticarionegro.com/pago/wompi/eventos/`
   (con https, sin `www`, y sin redirecciones: Wompi exige respuesta 200 directa).
4. En `/admin/ajustes/` → *Métodos de pago*: activa Wompi y pega las tres llaves. Si falta alguna,
   Ajustes lo avisa y no se ofrece el pago en línea.
5. Prueba primero con las llaves de **pruebas** (sin cobro real); cuando funcione, reemplaza las
   **tres** llaves por las de **producción** (son distintas) y registra la URL de eventos de producción.

**Datos de prueba (sandbox):**
- Tarjeta aprobada `4242 4242 4242 4242`; rechazada `4111 1111 1111 1111` (cualquier fecha futura y CVC de 3 dígitos). Cualquier otra tarjeta termina en ERROR.
- Nequi: `3991111111` aprueba, `3992222222` rechaza.
- PSE: elige el banco de prueba que aprueba o el que rechaza.
- Documentación: https://docs.wompi.co/en/docs/colombia/datos-de-prueba-en-sandbox/

**Probar el webhook en local** (Wompi necesita una URL pública con https):
1. `winget install --id Cloudflare.cloudflared`
2. Con el sitio corriendo en `http://localhost:8000`: `cloudflared tunnel --url http://localhost:8000`
   (muestra una URL `https://xxxx.trycloudflare.com`, sin crear cuenta).
3. En Wompi (ambiente Pruebas) registra `https://xxxx.trycloudflare.com/pago/wompi/eventos/`.
   La URL cambia cada vez que reinicias el túnel. El regreso del cliente (`redirect-url`) funciona
   con `localhost` porque lo hace el navegador.
4. PHP necesita un certificado raíz (`curl.cainfo` y `openssl.cafile` en `php.ini`, con `cacert.pem`
   de https://curl.se/ca/cacert.pem) para consultar la API de Wompi desde local.

Cómo funciona: el cliente paga en la página segura de Wompi; al volver, el sitio consulta el
estado directamente a Wompi y además recibe la confirmación por el webhook (firmada). Los pedidos
con pago en línea que no se completan se cancelan solos a las 48 h (configurable) y el inventario
se libera.

---

## 5. Conectar las reseñas de Google

La sección **"Lo que dicen nuestros pacientes"** (Inicio y Nosotros) muestra los testimonios del
panel. Si conectas Google, muestra en su lugar la calificación promedio, el total de reseñas y
hasta 5 reseñas de Google Maps, con botones para ver todas y para escribir una.

1. Entra a https://console.cloud.google.com con la cuenta de Google del consultorio y crea un
   proyecto (ej. "Sitio web").
2. Activa la facturación del proyecto (Google pide una tarjeta aunque no cobre) y luego activa la
   API **"Places API (New)"** (*APIs y servicios → Biblioteca*).
3. En *APIs y servicios → Credenciales* crea una **llave de API**. Edítala y en *Restricciones de
   API* deja solo "Places API (New)".
4. Recomendado: en *APIs y servicios → Places API (New) → Cuotas* limita las solicitudes por día
   (ej. 40). Es un seguro adicional contra cobros.
5. Busca el consultorio en el **Place ID Finder**
   (https://developers.google.com/maps/documentation/places/web-service/place-id) y copia su ID
   (empieza por `ChIJ…`).
6. En `/admin/ajustes/` → *Reseñas de Google*: pega la llave y el Place ID, marca "Mostrar las
   reseñas de Google en la web" y pulsa **Guardar y probar conexión**.

Qué hay que saber:
- **Solo 5 reseñas:** Google entrega como máximo 5 (las que considera más relevantes); no es
  posible traer todas por esta vía. El botón "Ver todas las reseñas" lleva a Google Maps.
- **Sin guardar:** las condiciones de Google no permiten guardar las reseñas, así que se consultan
  cuando un visitante llega a la sección (no al abrir la página).
- **Costo:** las primeras 1.000 consultas de cada mes son gratis; después cuestan unos US$25 por
  cada 1.000. El panel tiene un **tope mensual** (900 por defecto): al alcanzarlo se muestran los
  testimonios del panel hasta el mes siguiente, así no hay cobro. El panel muestra cuántas van.
- Si Google no responde o se desactiva la opción, la sección vuelve sola a los testimonios.

---

## 6. Cómo modificar el sitio

| Quiero cambiar…                         | Dónde                                                    |
|-----------------------------------------|----------------------------------------------------------|
| Colores, tipografías, espaciados        | `assets/css/main.css` (variables al inicio, `:root`)     |
| Textos del Inicio / Nosotros / Servicios| `app/views/pages/home.php`, `nosotros.php`, `servicios.php` |
| Menú, encabezado y pie de página        | `app/views/layouts/main.php`                             |
| Contenido de un tratamiento             | Panel → Tratamientos (o tabla `treatments`)              |
| Artículos del blog                      | Panel → Blog (o tabla `blog_posts`)                      |
| Productos, precios, cupones             | Panel → Productos / Cupones                              |
| Campos de los formularios del panel     | `app/admin/resources.php`                                |
| Opciones de Ajustes                     | `app/admin/settings.php`                                 |
| Plantillas de correo                    | `app/views/emails/`                                      |
| Reseñas de Google / testimonios         | Panel → Ajustes → Reseñas de Google · Panel → Testimonios |
| Rutas / nuevas páginas                  | `app/routes/web.php` + una vista en `app/views/pages/`   |

### Publicar un artículo en el blog

Panel → **Blog** → **Nuevo artículo**:
1. Escribe el título (la URL se genera sola), un resumen de dos o tres líneas y sube la imagen.
2. En **Contenido** usa el botón **T1** para los títulos de cada sección y **• Lista** para las viñetas.
3. Elige el **Tratamiento relacionado** para que el artículo y el tratamiento se enlacen entre sí.
4. **Etiqueta** (opcional) es el texto corto que va sobre la foto (ej. "Nueva tecnología").
5. **Destacado** pone el artículo primero y en grande. Desmarca **Publicado** para guardarlo como
   borrador, o pon una **fecha futura** para que aparezca solo desde ese día.
6. Completa la **Versión en inglés**; si la dejas vacía, la versión en inglés muestra el texto en español.

Todos los artículos muestran al final una nota de que son informativos y no reemplazan la valoración médica.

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

### Mapa corporal interactivo

- **Ruta:** `/mapa-corporal/` (también en inglés, `/en/mapa-corporal/`). Está en el sitemap.
- **Bases de datos ya existentes:** importa una sola vez `database/mapa-corporal.sql` (añade la columna `treatments.body_zones` y asigna las zonas iniciales). Las instalaciones nuevas ya lo traen en `schema.sql` y `seed.sql`.
- **Asignar zonas:** en el panel, *Tratamientos* → editar → grupo **Mapa corporal**, marca las zonas (1–13) donde debe aparecer el tratamiento. Los productos vinculados al tratamiento se muestran junto a él si la tienda está activa.
- **Fotogramas del visor 360°:** `public_html/assets/bodymap/frames/`.

---

## 7. Desarrollo local (opcional)

Con [XAMPP](https://www.apachefriends.org) o [Laragon](https://laragon.org): copia `public_html`
a la carpeta `htdocs`/`www`, crea una base MySQL local, importa los dos `.sql`, crea
`app/config.php` con `'debug' => true` y `'mail' => ['driver' => 'log', ...]` (los correos se
guardan en `storage/logs/` en lugar de enviarse) y abre `http://localhost/`.

---

## 8. Seguridad incluida

- Consultas con sentencias preparadas (sin inyección SQL) y escape de toda salida HTML.
- Tokens CSRF en todos los formularios, cookies de sesión `HttpOnly`/`SameSite`.
- Contraseñas con `password_hash`, bloqueo temporal tras 6 intentos fallidos de ingreso.
- Validación real de imágenes subidas y carpeta `uploads/` sin ejecución de PHP.
- Carpetas `app/`, `storage/` y `database/` bloqueadas desde el navegador.
- Formulario de contacto con trampa anti-robots y límite de envíos por hora.
- Los precios siempre se recalculan en el servidor; el monto de Wompi va firmado.
