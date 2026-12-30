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
- Catálogo con categorías, búsqueda, productos físicos y **paquetes de tratamientos**. El cliente puede
  filtrar por categoría, tipo (productos o servicios), marca, rango de precio, solo en oferta y solo
  disponibles, y ordenar por más recientes, más vendidos, mejor valorados, ofertas primero, nombre o precio.
- **Favoritos** con el corazón de cada producto: un visitante sin cuenta los guarda en su navegador y,
  cuando ingresa, pasan a su cuenta. **Mini-carrito** lateral que se abre al agregar un producto.
- **Reseñas de productos** con estrellas, compra verificada y moderación desde el panel (sección 5f).
- **Envíos por zonas de Colombia** con cotizador por ciudad en la ficha del producto, el carrito y el
  pago, y una página pública `/envios/` ("Envíos y entregas") con las zonas, tiempos y costos (sección 5c).
- Carrito, cupones de descuento (incluye `PRIMERAVEZ` = 10 % solo primera compra; también de envío
  gratis, con tope y por cliente, sección 5e), ofertas programadas con fecha de fin, opción de recoger
  en el consultorio.
- Pagos: **Wompi** (tarjetas, PSE, Nequi, Bancolombia), transferencia bancaria, contra entrega (según la
  zona) y coordinar por WhatsApp (cada uno se activa/desactiva en Ajustes).
- Control de inventario, correos automáticos (pedido recibido, pago aprobado, cambio de estado, y el
  aviso de envío con transportadora y guía), seguimiento del pedido y botón **Volver a comprar**.
- **Mi cuenta** (`/mi-cuenta/`): Resumen, Mis pedidos, Favoritos, Mis reseñas y Mis datos, con ingreso por
  código, Google o contraseña (sección 5b) y recuperación de contraseña.

**Versión en inglés** (`/en/`)
- Todo el sitio y la tienda en inglés con las mismas rutas bajo `/en/`
  (ej. `/en/toxina-botulinica-botox/`), igual que el sitio anterior con TranslatePress.
- Los 54 tratamientos, artículos del blog, categorías, productos, páginas legales, equipo y testimonio traducidos.
- Selector ES / EN en la barra superior y en el menú móvil; etiquetas `hreflang` y sitemap
  bilingüe para Google.
- Los pedidos guardan el idioma: el cliente recibe sus correos en su idioma y el consultorio
  siempre en español (marcados con `[EN]` cuando el pedido vino de la versión en inglés).

**Panel administrativo** (`/admin/`)
- Menú lateral ordenado por grupos (Ventas, Catálogo, Marketing, Sitio web y Configuración) y un
  **Escritorio** con ventas, pedidos por gestionar, "Por hacer", pendientes de configuración, más
  vendidos e inventario bajo.
- Pedidos: filtros, cambio de estado, aprobar pagos, registrar la guía de envío, notificar al cliente,
  hoja de empaque para imprimir y exportar a Excel (CSV).
- Productos y servicios (con galería de fotos, ofertas, peso para el envío), categorías, inventario en
  línea, cupones, ofertas, **Envíos** por zonas, reseñas, tratamientos y blog (editor de texto), equipo,
  testimonios, páginas legales, mensajes de contacto, clientes, administradores y Ajustes generales.
- Guía rápida del panel en la sección 5g.

---

## 2. Estructura de carpetas

```
Natalia Elejalde/
├── .env.example          ← plantilla de las credenciales de Wompi (el .env real va fuera de public_html)
├── public_html/          ← TODO esto se sube a la carpeta public_html de Hostinger
│   ├── index.php         ← punto de entrada (todas las URLs pasan por aquí)
│   ├── .htaccess         ← URLs amigables, seguridad y caché
│   ├── app/              ← código PHP (protegido, no accesible desde el navegador)
│   │   ├── config.sample.php  ← plantilla de configuración (copiar como config.php)
│   │   ├── cron.php      ← tarea programada: revisa pagos pendientes y pedidos vencidos (sección 4)
│   │   ├── routes/       ← rutas del sitio, tienda y panel
│   │   ├── lib/          ← lógica (base de datos, carrito, pedidos, envíos, cupones, reseñas, Wompi, correo…)
│   │   ├── admin/        ← secciones del panel y campos de Ajustes
│   │   ├── data/
│   │   │   └── colombia.php ← departamentos y municipios con código DANE (no se edita a mano)
│   │   └── views/        ← plantillas HTML (páginas, tienda, cuenta, correos, panel)
│   ├── assets/           ← CSS, JavaScript, logo e íconos
│   │   └── data/
│   │       └── colombia.json ← los mismos departamentos y municipios para los selectores (no se edita a mano)
│   ├── uploads/          ← imágenes (las del sitio actual + las que subas desde el panel)
│   └── storage/          ← registros de errores (protegido)
└── database/
    ├── schema.sql        ← estructura de la base de datos (tablas)
    ├── seed.sql          ← contenido inicial en español e inglés (tratamientos, textos, tienda de ejemplo)
    ├── actualizacion-ingles.sql ← SOLO si ya habías importado una versión anterior sin inglés
    ├── correcciones-ortografia.sql ← SOLO si ya habías importado seed.sql antes de las correcciones de ortografía
    ├── nuevos-servicios.sql ← SOLO si ya habías importado seed.sql antes de agregar INPURE, Liftera 2.0 y Lipo AI
    ├── servicios-diciembre-2026.sql ← SOLO si ya habías importado seed.sql antes de agregar Radiesse, Sculptra, HArmonyCa, RedTouch, Exosomas y PN/PDRN (se puede repetir sin daño)
    ├── tienda-valores-2026.sql ← SOLO si ya tenías la base instalada antes de los valores 2026, los paquetes por sesiones y la Tarjeta VIP (ANTES de subir los archivos)
    ├── actualizacion-seguridad.sql ← SOLO si ya tenías la base instalada antes de la auditoría de seguridad (ANTES de subir los archivos)
    ├── precios-desde-valoracion.sql ← SOLO si ya tenías la base instalada antes de esta versión (DESPUÉS de subir los archivos)
    ├── productos-glow-2026.sql ← SOLO si ya tenías la base instalada antes de esta versión (DESPUÉS de subir los archivos)
    ├── tarifas-envio-2026.sql ← SOLO si ya tenías la base instalada antes de esta versión: tarifas promedio de transportadoras
    ├── tarjeta-vip-2027.sql ← precio, beneficios y términos de la Tarjeta VIP 2027. NO importar en el sitio público hasta que los apruebe la asesoría jurídica
    ├── blog.sql          ← SOLO si ya habías importado la base antes de que existiera el blog
    ├── mapa-corporal.sql ← SOLO si ya habías importado la base antes del mapa corporal (ejecutar una vez)
    ├── actualizacion-cuentas.sql ← SOLO si ya habías importado schema.sql antes del ingreso con código/Google y el consentimiento de ofertas (ejecutar una vez)
    ├── actualizacion-pagos.sql ← SOLO si ya habías importado schema.sql antes del límite de pedidos por IP (obligatorio antes de subir esta versión)
    ├── actualizacion-tienda.sql ← SOLO si ya tenías la base instalada antes de las ofertas programadas, favoritos, reseñas, cupones avanzados, envíos por zonas y guías (ver sección 3.2)
    └── actualizacion-wompi.sql ← SOLO si ya tenías la base instalada antes del historial de transacciones de Wompi (ver sección 4)
```

`colombia.php` y `colombia.json` salen de la lista oficial DIVIPOLA del DANE (datos abiertos en
datos.gov.co). Los envíos por zonas los usan para reconocer cada municipio; no los modifiques.

Los estilos y scripts de la tienda están separados: `assets/css/shop-core.css` y `assets/js/shop-core.js`
(corazón, estrellas, tarjeta de producto y mini-carrito; se cargan en todas las páginas), `assets/css/shop.css`
y `assets/js/shop.js` (catálogo, producto, carrito, pago, envíos y pedido) y `assets/css/account.css`
y `assets/js/account.js` (Mi cuenta e ingreso).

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

   Una instalación nueva ya incluye todo (tablas de envíos, reseñas, favoritos, cupones avanzados y las
   zonas de envío de ejemplo): no necesita ningún archivo `actualizacion-*.sql`.

**Si ya tenías la base instalada** (de una versión anterior) y vas a subir esta versión, no vuelvas a
importar `schema.sql` ni `seed.sql`: borrarías tus datos. Importa solo los archivos de actualización que
te falten, en este orden (phpMyAdmin → tu base → **Importar**), `actualizacion-tienda.sql` después de las anteriores y `actualizacion-wompi.sql` al final:

1. `actualizacion-ingles.sql`, `correcciones-ortografia.sql`, `nuevos-servicios.sql`, `blog.sql`,
   `mapa-corporal.sql`: solo los que no hayas ejecutado antes (cada uno dice arriba cuándo se necesita).
2. `actualizacion-cuentas.sql` y `actualizacion-pagos.sql`: la tienda nueva los necesita (ingreso con
   código, ofertas por correo y límite de pedidos por IP).
3. **`actualizacion-tienda.sql`**: agrega ofertas programadas, peso de los productos, favoritos, reseñas,
   los campos nuevos de cupones, las zonas de envío y los datos de la guía en los pedidos.
4. **`actualizacion-wompi.sql`**: historial de transacciones y vencimiento de los pagos. Se puede repetir sin daño.
5. `servicios-diciembre-2026.sql`: agrega los servicios de diciembre de 2026 y la ficha nueva de Liftera 2.0.
   Sube también la carpeta `uploads/servicios/`. Se puede repetir sin daño y no toca lo que ya editaste en el panel.
6. **`tienda-valores-2026.sql`** (después de la anterior y ANTES de subir los archivos): valores de los
   procedimientos 2026, paquetes de 4, 6 y 10 sesiones y Tarjeta VIP. Oculta los paquetes de ejemplo. Se puede repetir sin daño.
7. **`actualizacion-seguridad.sql`** (ANTES de subir los archivos): registro de actividad, cierre de sesiones e índices.
   Se puede repetir sin daño. Al subir esta versión todas las personas deben volver a iniciar sesión.
8. **`precios-desde-valoracion.sql`** (DESPUÉS de subir los archivos): los servicios con varios valores sin nombre pasan a
   “Desde” el más bajo y “Agendar valoración”. No cambia precios y se puede repetir.
9. **`productos-glow-2026.sql`** (DESPUÉS de subir los archivos y la carpeta `uploads/productos/`): los 7 productos de la
   línea Glow. Oculta los productos de ejemplo. Se puede repetir sin daño.
10. **`tarifas-envio-2026.sql`**: costo de envío por zona (promedio de transportadoras) y por kilo adicional. No toca las
    zonas que ya cambiaste en el panel.

`actualizacion-tienda.sql` se puede ejecutar de nuevo sin daño: revisa antes qué ya existe y no repite ni
borra nada. Solo ten en cuenta que, si **no hay ninguna zona de envío**, vuelve a crear las seis zonas de
ejemplo (sección 5c); por eso no hace falta ejecutarlo otra vez sin necesidad. No requiere permisos
especiales: funciona con el usuario de la base en Hostinger.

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
   - Correo → crea una cuenta en hPanel (*Correos electrónicos*), por ejemplo `pedidos@tu-dominio.com`, y pon
     `SMTP_USER` y `SMTP_PASSWORD` en el archivo `.env` (no en `config.php`). Usa `smtp.hostinger.com`, puerto `465`.
     Si el dominio es nuevo, revisa que sus DNS permitan correo: los dominios sin usar traen registros que lo prohíben
     (MX `0 .`, SPF `-all`). También sirve Resend: ver `.env.example`.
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
- **Tienda**: mostrar la tienda en el menú, aviso de la tienda, alerta de inventario bajo y cuánto
  esperar antes de cancelar pedidos sin pagar.
- **Reseñas de productos**: si los clientes pueden opinar y si se publican solas o tras revisarlas (sección 5f).
- **Métodos de pago**: datos bancarios para transferencias y Wompi (ver sección 4).
- **SEO y analítica**: Google Analytics 4, píxel de Meta, verificación de Search Console.

Los **envíos** (zonas, costos, envío gratis, recoger en el consultorio) ya no están en Ajustes: se
configuran en su propia pantalla, `/admin/envios/` (menú **Ventas → Envíos**). Mira la sección 5c: es lo
más importante de revisar antes de abrir la tienda.

### 3.7 HTTPS
hPanel → *Seguridad → SSL* → verifica que el certificado esté activo. Luego, en
`public_html/.htaccess`, quita el `#` de las 3 líneas de "Forzar HTTPS" y de la línea
`Strict-Transport-Security`.

### 3.8 Productos reales
La tienda trae **8 productos de ejemplo** (referencia `DEMO-...`) para que veas cómo funciona.
En `/admin/productos/` edítalos con precios y fotos reales o desactívalos. El escritorio del panel
avisa mientras haya productos de ejemplo visibles.

En cada producto físico llena **Peso con empaque (gramos)** (sección *Inventario* del formulario): con
él se calcula el envío (sección 5c). Algunos productos de ejemplo traen un peso de muestra.

### 3.9 Verificación final
- Recorre el sitio, envía el formulario de contacto y revisa que llegue el correo.
- **Ajusta las tarifas de envío**: las seis zonas que vienen en la base son **de ejemplo**. En
  `/admin/envios/` pon los costos, tiempos y el envío gratis reales de la clínica (sección 5c) y revisa
  con el probador "¿Cuánto cuesta enviar a…?" algunas ciudades.
- Revisa el **peso en gramos** de cada producto físico (sin peso, el envío no suma kilos adicionales).
- **Desactiva o edita los productos de ejemplo** (referencia `DEMO-`): el Escritorio avisa mientras sigan visibles.
- Haz una compra de prueba **con envío** (elige una ciudad, confirma el costo y que el contra entrega
  aparezca solo donde corresponde) y otra para **recoger en el consultorio**.
- Haz una compra de prueba con transferencia y apruébala desde `/admin/pedidos/` (**Marcar pago recibido**).
- En ese pedido de prueba con envío, **registra una guía de prueba** (sección 5d) y comprueba el correo que
  recibe el cliente y el enlace de rastreo en "Mi cuenta".
- Prueba un **cupón** (por ejemplo `PRIMERAVEZ` y uno de envío gratis) en el carrito.
- Decide si activas las **reseñas de productos** y si se publican solas o tras revisarlas (sección 5f).
- Si no usarás pagos en línea desde el primer día, deja Wompi desactivado (sección 4).
- En Google Search Console envía el sitemap: `https://medicinaesteticarionegro.com/sitemap.xml`.

---

## 4. Activar pagos con Wompi

1. Crea la cuenta de comercio en https://comercios.wompi.co (Bancolombia).
2. En *Desarrolladores* copia las **cuatro** credenciales del ambiente (Pruebas o Producción):

   | Variable | Valor de pruebas | Valor de producción |
   |---|---|---|
   | `WOMPI_PUBLIC_KEY` | `pub_test_…` | `pub_prod_…` |
   | `WOMPI_PRIVATE_KEY` | `prv_test_…` | `prv_prod_…` |
   | `WOMPI_INTEGRITY_SECRET` | `test_integrity_…` | `prod_integrity_…` |
   | `WOMPI_EVENTS_SECRET` | `test_events_…` | `prod_events_…` |

   La llave privada es obligatoria: Wompi la exige para consultar si una transacción se aprobó.
3. Escríbelas en un archivo llamado `.env` **un nivel por encima de `public_html`** (nadie puede abrirlo
   desde el navegador). En Hostinger: Administrador de archivos → `domains/TU-DOMINIO/.env`. La plantilla
   es `.env.example`. **Nunca** lo pongas dentro de `public_html`, ni en Git, ni en un chat o correo.
   Si el servidor permite variables de entorno reales, esas tienen prioridad.
4. En *Desarrolladores → URL de eventos* registra la URL **por separado para cada ambiente**.
   En producción: `https://medicinaesteticarionegro.com/pago/wompi/eventos/`
   (con https, sin `www`, y sin redirecciones: Wompi exige respuesta 200 directa).
5. En `/admin/ajustes/` → *Métodos de pago* marca “Activar pagos en línea con Wompi”. Si falta una llave,
   está en el campo equivocado o se mezclaron pruebas y producción, el panel dice cuál es el problema y
   la tienda no ofrece el pago en línea (los demás métodos siguen funcionando).
6. Crea la tarea programada (hPanel → Avanzado → Cron Jobs), cada 10 minutos:
   `/usr/bin/php /home/USUARIO/domains/TU-DOMINIO/public_html/app/cron.php`
   Vuelve a consultar los pagos sin resolver y cancela los pedidos vencidos. En Ajustes se ve la última ejecución.
7. Prueba con las llaves de **pruebas**. Para vender de verdad, reemplaza las **cuatro** en `.env` por las de
   **producción** y registra la URL de eventos de ese ambiente. Los pagos de prueba quedan marcados y no suman en las ventas.

**Si el sitio ya estaba instalado** antes de esta versión, importa una vez `database/actualizacion-wompi.sql`
en phpMyAdmin (haz antes una copia de la base). Se puede repetir sin riesgo y no borra datos.
Hazlo **antes** de subir los archivos nuevos. En una instalación nueva no hace falta: ya está en `schema.sql`.

**Vender por WhatsApp con enlace de pago:** abre el pedido en el panel → tarjeta *Pago* → **Enviar por WhatsApp**.
Activa el enlace por 48 h (configurable) y abre WhatsApp con el mensaje escrito; tú lo envías. No usa la API
de WhatsApp ni tiene costo. El texto cambia según el estado real: por pagar, en proceso, rechazado, pagado, enviado.

**Panel → Transacciones:** cada intento de pago, con filtros y exportación. En *Por revisar* aparecen los casos que
necesitan a una persona: un valor que no coincide, un posible doble cobro o un pago anulado después de aprobado.
El sitio nunca reembolsa ni cancela solo en esos casos.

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

Cómo funciona: el cliente paga en la página segura de Wompi (el sitio nunca ve los datos de la tarjeta). Un
pedido solo pasa a “Aprobado” cuando el servidor lo confirma con Wompi, por consulta o por un evento firmado, y
el valor coincide; volver a la página de confirmación no aprueba nada. Los pedidos en línea sin pagar se cancelan
a las 48 h (configurable) y liberan el inventario, salvo que haya un pago en proceso.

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

## 5b. Formas de ingresar de los clientes (código por correo y Google)

En `/mi-cuenta/ingresar/` el cliente elige cómo entrar:

1. **Continuar con Google** (solo aparece si lo configuras, ver abajo).
2. **Recibir un código en mi correo** (sin contraseña, sirve con cualquier correo: Gmail, Outlook, iCloud…).
3. **Entrar con contraseña** (el método clásico, plegado como opción secundaria).

**Cómo funciona el código:** el cliente escribe su correo, recibe un código de 6 dígitos y lo escribe para entrar.
Si no tenía cuenta, se crea una al verificar el código (el nombre se puede completar después en *Mis datos*).
El código vence en 10 minutos, sirve una sola vez, se invalida tras 5 intentos fallidos, se puede reenviar cada 60 s
(máx. 5 por hora por correo) y en la base de datos solo se guarda su hash. Hay límites por IP y por correo.
Al entrar con un correo verificado (código o Google) los pedidos hechos antes como invitado con ese mismo correo
se agregan a su cuenta. Si ese correo tenía una cuenta con contraseña sin verificar, la contraseña se desactiva
por seguridad (evita que alguien haya registrado el correo de otra persona); el cliente puede crear otra en *Mis datos*.
**Las cuentas de administrador no pueden entrar por código ni por Google**: solo por `/admin/ingresar/` con contraseña.

**Activar "Continuar con Google"** (no necesita instalar nada):
1. En [Google Cloud Console](https://console.cloud.google.com/) crea un proyecto.
2. *APIs y servicios → Pantalla de consentimiento de OAuth*: tipo **Externo**, nombre de la app y correo de soporte; publícala **En producción**.
3. *APIs y servicios → Credenciales → Crear credenciales → ID de cliente de OAuth → Aplicación web*.
4. En **URI de redireccionamiento autorizados** agrega `https://medicinaesteticarionegro.com/mi-cuenta/ingresar/google/callback/`
   (y para pruebas locales `http://localhost:8000/mi-cuenta/ingresar/google/callback/`). Debe coincidir exactamente con `app_url`.
5. Copia el *ID de cliente* y el *Secreto de cliente* en `/admin/ajustes/` → pestaña **Inicio de sesión con Google** y guarda.
   El botón aparece solo. Con Google se usa el correo verificado: si ya hay cuenta con ese correo se vincula, si no se crea.

**Ofertas por correo:** en *Mis datos* (y como casilla opcional, desmarcada, al registrarse o entrar por primera vez) el cliente
puede marcar "Quiero recibir ofertas y novedades por correo" (Ley 1581). Se guarda en `users.marketing_opt_in` y `users.marketing_opt_in_at`.

---

## 5c. Envíos por zonas de Colombia

Panel → **Ventas → Envíos** (`/admin/envios/`). El costo del envío ya no es una tarifa única: depende
del lugar de entrega y del peso del pedido. El cliente elige departamento y municipio (lista oficial
del DANE) y el sitio le muestra el costo y el tiempo de entrega en la ficha del producto, el carrito y el
pago. Mientras no elija ciudad, el carrito dice "Se calcula al elegir tu ciudad". La página pública
**Envíos y entregas** (`/envios/`) muestra las zonas, los tiempos y un cotizador.

**Cómo se elige la zona de un pedido** (en este orden):
1. Si el **municipio exacto** está en una zona, se usa esa zona.
2. Si no, la zona que cubra el **departamento completo**.
3. Si tampoco, la **zona por defecto** ("resto del país").
4. Si **no hay ninguna zona activa**, se cobra la **tarifa fija de respaldo** (Ajustes generales de envío,
   más abajo). Con al menos una zona activa, esa tarifa ya no se usa.

Un municipio puede estar en una zona y su departamento en otra: gana el municipio. Un mismo lugar no
puede estar en dos zonas a la vez. Si falta la zona por defecto, los municipios que no estén en ninguna
zona no pueden cotizar ni comprar con envío a domicilio (el Escritorio lo avisa).

**Zonas de ejemplo.** La base trae seis zonas para que veas cómo funciona: *Rionegro y Oriente cercano*,
*Medellín y Valle de Aburrá*, *Resto de Antioquia*, *Ciudades principales*, *Resto del país* (la zona por
defecto) y *Zonas de difícil acceso* (San Andrés, Amazonas, Guainía, Guaviare, Vaupés y Vichada: sin contra
entrega y sin envío gratis). **Sus precios y tiempos son de ejemplo: ajústalos antes de publicar.**

**Cómo se calcula el costo.** Costo base (cubre el primer kilo) + el valor de **Por cada kilo adicional** por
cada kilo o fracción que pase del primero. El peso sale de **Peso con empaque (gramos)** de cada producto
(los servicios no pesan). Ejemplo ilustrativo: con costo base de $10.000 y $3.000 por kilo adicional, un
pedido de 2,3 kg se cobra como 3 kg, es decir $10.000 + 2 × $3.000 = $16.000. Con "0" en el kilo adicional,
el precio es el mismo sin importar el peso.

**Envío gratis.** Cada zona tiene su regla:
- **Umbral general**: gratis desde el valor de **Envío gratis desde (umbral general)** de la misma pantalla
  (en 0 significa que nunca es gratis).
- **Desde un valor propio de esta zona**: escribes el valor en **Gratis desde**.
- **Nunca gratis**.

El valor de la compra se mide después de aplicar descuentos. Un cupón de envío gratis (sección 5e) quita
el costo en todas las zonas **menos** en las marcadas *Nunca gratis*: allí el envío se cobra normal y el
cliente ve el aviso "El cupón de envío gratis no aplica para esta zona".

**Contra entrega.** Se activa por zona con **Admite pago contra entrega**. Si la zona no lo admite, ese
método no se ofrece al cliente para envío a domicilio (además, el método debe estar activo en Ajustes →
*Métodos de pago*).

### Crear o editar una zona
1. Entra a **Ventas → Envíos** y pulsa **Nueva zona** (o el lápiz de una existente).
2. En **Zona** escribe el **Nombre** (lo ven los clientes), opcionalmente la transportadora habitual y una
   descripción. Deja marcada **Zona activa**. Marca **Zona por defecto (resto del país)** solo en la que
   atienda el resto de Colombia: solo puede haber una.
3. En **Lugares que cubre** elige un **Departamento**. Marca **Todo el departamento** o busca y marca los
   municipios. Los lugares agregados aparecen como etiquetas; quita uno con la ×. La zona por defecto
   puede quedar sin lugares.
4. En **Tarifa y tiempos** completa **Costo base**, **Por cada kilo adicional**, **Admite pago contra
   entrega**, **Envío gratis** (y **Gratis desde** si elegiste un valor propio) y los **días hábiles
   mínimos y máximos** de entrega.
5. Pulsa **Guardar** (o **Guardar y seguir** para seguir editando). Si algo falta, el formulario marca
   en rojo los campos.

En la lista de zonas, el interruptor **Activa** enciende o apaga una zona sin borrarla. Eliminar una zona
pasa sus municipios a la zona del departamento o a la zona por defecto; los pedidos anteriores conservan
el nombre de la zona.

### Ajustes generales de envío y probador
En la misma pantalla:
- **Ajustes generales de envío** (botón **Guardar ajustes de envío**): *Envío gratis desde (umbral
  general)*, *Permitir recoger en el consultorio* (el cliente puede recoger sin costo) y *Tarifa fija de
  respaldo* (solo si no hay zonas activas).
- **¿Cuánto cuesta enviar a…?**: elige departamento, escribe el municipio, el valor del pedido y el peso en
  gramos y pulsa **Calcular**. Muestra la zona, el costo, el tiempo, si admite contra entrega y desde qué valor
  es gratis. Úsalo para probar tus tarifas antes de publicar.

Si un cliente escribe un lugar que no es municipio (una vereda o un barrio), el sitio le pide el municipio y
que la vereda o el barrio vayan en la dirección.

---

## 5d. Guías de envío y seguimiento del pedido

Cuando despaches un pedido con envío a domicilio:
1. Entra a **Ventas → Pedidos** y abre el pedido. (En el Escritorio, **Por hacer** te dice cuántos pedidos
   pagados siguen sin guía y su enlace te lleva directo a ellos.)
2. En el recuadro **Envío**, abre **Registrar la guía de envío**.
3. Elige la **Transportadora** (Servientrega, Coordinadora, Interrapidísimo, Envía, TCC, Deprisa, 4-72 u
   **Otra…**, que te pide el nombre) y escribe el **Número de guía**.
4. Deja marcado **Avisar al cliente por correo (con la guía y el enlace)** y pulsa **Registrar envío**.

Al registrar la guía el pedido pasa solo a **Enviado** y queda anotado en el **Historial**. Para corregir una
guía, abre **Corregir la guía** en el mismo recuadro. Si despachas sin guía, usa **Marcar enviado sin guía**:
el cliente recibe el aviso sin enlace de rastreo.

**Qué recibe el cliente.** Un correo de "pedido enviado" con la transportadora, el número de guía y el enlace
**Rastrear mi envío**; el mismo dato aparece en la página del pedido y en **Mi cuenta → Mis pedidos**.

**Enlaces de rastreo.** Solo **Coordinadora** y **4-72** llevan el número de guía dentro del enlace (el cliente
llega directo a su envío). Con **Servientrega, Interrapidísimo, Envía, TCC y Deprisa** el enlace lleva a la
página general de rastreo de la transportadora y el cliente copia allí su guía (el correo se lo recuerda; en
la página del pedido hay un botón para copiarla). Con **Otra…** puedes pegar tu propio **Enlace de rastreo**
(debe empezar por `https://`); si lo dejas vacío, el cliente solo ve el número de guía.

---

## 5e. Cupones y ofertas

### Cupones
Panel → **Marketing → Cupones** → **Nuevo cupón**. El formulario tiene tres bloques:
- **Cupón**: **Código** (lo escribe el cliente en el carrito), **Descripción interna**, **Tipo de descuento**
  (*Porcentaje (%)*, *Valor fijo ($)* o *Envío gratis*), **Valor del descuento**, **Tope del descuento** (solo
  para porcentaje: el descuento nunca pasa de ese valor) y **Activo**.
- **A qué aplica**: **Aplica a** (*Toda la tienda*, *Solo productos*, *Solo servicios (paquetes)*, *Categorías*
  o *Productos específicos*; con las dos últimas eliges cuáles) y **No aplicar a productos que ya están en
  oferta** (una oferta vigente o un "precio antes" cuentan como oferta). El descuento se calcula solo sobre
  lo que cumpla la condición.
- **Condiciones** (todas opcionales; vacío = sin límite): **Compra mínima**, **Usos máximos en total**,
  **Usos por cliente** (se cuenta por correo), **Solo primera compra**, **Válido desde** y **Válido hasta**.
  **Veces usado** se suma solo con cada pedido.

La lista muestra el **Estado** de cada cupón (*Activo*, *Programado*, *Pausado*, *Vencido* o *Agotado*). Con el
icono de copiar creas una copia para reutilizar; para pausar varios a la vez, selecciónalos y usa **Activar** o
**Desactivar**. Al editar un cupón ves los últimos pedidos que lo usaron.

Un cupón de **Envío gratis** no descuenta productos: solo quita el costo de envío. No tiene efecto si el
cliente recoge en el consultorio ni en las zonas marcadas *Nunca gratis*, y el carrito lo rechaza si no
tiene productos para enviar.

**Ejemplos** (los valores son ilustrativos):
1. *Envío gratis en compras grandes*: Código `ENVIOGRATIS`, Tipo **Envío gratis**, **Compra mínima** $150.000.
2. *Campaña con tope*: Código `HIDRATA15`, Tipo **Porcentaje (%)**, valor 15, **Tope del descuento** $40.000,
   **Aplica a** *Categorías* (elige la de cuidado facial), marca **No aplicar a productos que ya están en oferta**
   y fija **Válido hasta**.
3. *Un solo uso por persona*: Código `BIENVENIDA`, Tipo **Valor fijo ($)** de $20.000, **Usos por cliente** 1,
   **Usos máximos en total** 100 y **Solo primera compra**.

### Ofertas programadas
Una **oferta** baja el precio por un tiempo; no es lo mismo que el **Precio antes (tachado)**:
- **Precio antes**: es permanente y solo se muestra tachado junto al precio de venta (no cambia lo que se cobra).
- **Precio de oferta**: es lo que realmente paga el cliente mientras la oferta está vigente, con **Oferta desde**
  y **Oferta hasta** (vacíos = desde ya / sin fecha de fin). Mientras dura, se muestra tachado el precio normal
  (o el "precio antes", si es mayor) y en la ficha se lee "Oferta válida hasta el …". Al pasar la fecha el
  producto vuelve solo al precio normal.

**Una oferta en un producto o servicio:** edítalo y, en la sección **Precio**, llena **Precio de oferta** (debe
ser menor que el **Precio de venta**) y, si quieres, las fechas. Si pones fechas sin precio de oferta, el
formulario te avisa.

**Varias a la vez:** en **Catálogo → Productos** (o **Servicios**) marca los productos, abre **Con los
seleccionados…**, elige **Aplicar oferta…**, escribe el **Descuento** en % (de 1 a 90) y, si quieres, hasta qué
día (**Hasta**), y pulsa **Aplicar**. Empieza de inmediato, redondea los precios a múltiplos de $100 y
reemplaza una oferta anterior. **Quitar oferta** la elimina. En la lista de productos, el filtro **Oferta**
separa *En oferta ahora*, *Oferta programada* y *Sin oferta*.

**Pantalla de ofertas:** **Marketing → Ofertas** lista todo agrupado en *En oferta ahora*, *Programadas (aún no
empiezan)*, *Vencidas (ya se cobra el precio normal)* y *Sin efecto*, con el botón **Quitar** y el lápiz para
editar.

---

## 5e-2. Servicios por sesiones, paquetes y Tarjeta VIP

Panel → **Servicios**. Cada procedimiento es una sola ficha en la tienda; el cliente elige ahí cuántas sesiones
compra. En **Precio**:

- **Precio de 1 sesión**: el valor suelto.
- **Opciones y paquetes**: una fila por cada valor distinto del servicio (zona, tamaño, cantidad…) y una columna
  por paquete (4, 6 y 10 sesiones). Una casilla vacía significa que ese paquete no se ofrece. *Calcular paquetes
  vacíos* los llena con −15 %, −20 % y −25 %. El cliente ve cuánto ahorra frente a comprar las sesiones por separado.
- **Cómo se vende**:
  - *Se compra en línea*: va al carrito y a los medios de pago.
  - *Muestra “Desde” el valor más bajo y se agenda valoración*: para servicios cuyo valor depende de cada caso (Botox,
    Depilación, Sueros…). La tienda busca sola el más bajo y el botón abre WhatsApp para pedir la valoración.
  - *Muestra el valor y se coordina por WhatsApp*: enseña los valores, pero no se puede pagar en la tienda.
  - *Sin valor visible*: “Consultar valor”.

Un servicio con varios valores solo se puede vender en línea cuando **cada valor tiene nombre**: así nadie paga sin
saber qué compra. Los que se agendan con valoración no necesitan nombres (filtro *Venta → Con valoración*).

Los pedidos guardan el nombre completo (“Skin Luminous · 6 sesiones”). Un cupón para un servicio cubre también sus
paquetes; las ofertas programadas solo rebajan la sesión suelta.

**Tarjeta VIP**: tiene su propia sección en `/tarjeta-vip/`, con una franja en la tienda y en el inicio y un enlace en
el menú *Tienda*. Se edita en Servicios → *Tarjeta VIP* (no cambies su referencia `TARJETA-VIP`): lo que escribas en
*Descripción completa* aparece como “Qué incluye” (cada subtítulo T1 es una tarjeta), y al elegir *Se compra en línea* sale el botón de compra. Si la
ocultas, desaparece toda la sección.
Los términos de la tarjeta son la página `terminos-tarjeta-vip` (panel → **Páginas**): el enlace sale solo si está publicada.

---

## 5f. Reseñas de productos

Los clientes pueden calificar con estrellas y comentar cada producto desde su ficha. Se configura en
**Ajustes → Reseñas de productos** (no confundir con *Reseñas de Google*, sección 5):
- **Permitir reseñas en los productos**: si lo apagas, desaparecen las estrellas y el formulario de toda la tienda.
- **Solo pueden opinar quienes compraron el producto** (recomendado): las de compradores llevan la insignia
  "Compra verificada". Cuenta como compra un pedido con **pago aprobado**; en transferencias, cuando marques
  **Marcar pago recibido**.
- **Publicar las reseñas sin revisarlas**: apagado por defecto; así cada reseña queda **pendiente** hasta que la apruebes.

**Moderar:** **Ventas → Reseñas** (el menú muestra cuántas están pendientes). Pestañas **Pendientes**,
**Aprobadas**, **Rechazadas** y **Todas**, y buscador por autor, producto o texto. En cada reseña puedes
**Aprobar**, **Rechazar**, **Responder** (la respuesta pública de la clínica aparece debajo de la reseña; **Editar
respuesta** o vacía el texto para quitarla) o eliminarla. Para varias a la vez, selecciónalas, elige una acción en
**Con las seleccionadas…** (*Aprobar y publicar*, *Rechazar*, *Devolver a pendientes* o *Eliminar*) y pulsa
**Aplicar**. El promedio de estrellas del producto cuenta solo las aprobadas.

Cada cliente puede dejar una reseña por producto y la ve en **Mi cuenta → Mis reseñas**. Se muestra con su
nombre y la inicial del apellido (por ejemplo, "Laura G.").

---

## 5g. El panel de un vistazo

- **Menú por grupos:** *Ventas* (Pedidos, Clientes, Reseñas, Envíos), *Catálogo* (Productos, Servicios,
  Categorías, Inventario), *Marketing* (Cupones, Ofertas), *Sitio web* (Mensajes, Tratamientos, Blog, Equipo,
  Testimonios, Páginas) y *Configuración* (Administradores, Ajustes). Las insignias junto a cada opción cuentan
  lo pendiente (pedidos nuevos, reseñas por moderar, mensajes sin leer, inventario bajo). En el celular el
  menú se abre con el botón de las tres rayas.
- **Escritorio:** ventas de hoy, de 7 días y del mes, ticket promedio, pedidos por gestionar, clientes nuevos,
  gráfico de 30 días, últimos pedidos, **Por hacer** (pedidos nuevos, pagados sin guía, reseñas y mensajes),
  **Pendientes de configuración** (productos de ejemplo, Wompi, correo, zonas de envío), accesos rápidos,
  inventario bajo y más vendidos.
- **Listas (productos, cupones, etc.):** busca y filtra, enciende o apaga **Visible**, **Destacado** o **Activo**
  con los interruptores de la lista, selecciona varios registros para **mostrar u ocultar**, aplicar o quitar
  ofertas, o eliminar. El icono de copiar (**Duplicar**) crea una copia **oculta** (con otra URL y referencia, sin
  ventas ni calificaciones y sin oferta) para que la edites; está disponible en productos, servicios, cupones y
  tratamientos.
- **Inventario** (**Catálogo → Inventario**): pestañas *Todos*, *Bajo* y *Agotados*. Cambia **Existencias** y
  **Precio** directamente en la tabla (con los botones − y +) y pulsa **Guardar cambios** una sola vez para todos.
  "Bajo" se define en Ajustes → *Tienda*. El peso y los demás datos están en la ficha de cada producto.
- **Pedidos:** pestañas por estado (incluida **Por gestionar**), búsqueda y **Más filtros** (pago y fechas).
  Dentro de un pedido: **Marcar pago recibido**, pasar al siguiente estado (avisando al cliente por correo),
  registrar la guía (sección 5d), **Vista del cliente**, WhatsApp y **Imprimir hoja de empaque** (una hoja con
  el cliente, la entrega, los productos con una casilla "Listo" para ir marcando, el pago y las notas). **Exportar a Excel** descarga la vista filtrada.
- **Clientes y administradores:** **Ventas → Clientes** son las cuentas de la tienda (pedidos, total comprado,
  si aceptan ofertas); desde allí puedes corregir sus datos de contacto, pero no cambiarles el rol.
  **Exportar con ofertas** descarga un CSV solo con quienes marcaron "Quiero recibir ofertas y novedades por
  correo" (consentimiento de la Ley 1581). Quienes entran al panel están en **Configuración → Administradores**:
  son cuentas distintas y un cliente no puede convertirse en administrador desde el panel.

---

## 6. Cómo modificar el sitio

| Quiero cambiar…                         | Dónde                                                    |
|-----------------------------------------|----------------------------------------------------------|
| Colores, tipografías, espaciados        | `assets/css/main.css` (variables al inicio, `:root`)     |
| Textos del Inicio / Nosotros / Servicios| `app/views/pages/home.php`, `nosotros.php`, `servicios.php` |
| Menú, encabezado y pie de página        | `app/views/layouts/main.php`                             |
| Contenido de un tratamiento             | Panel → Tratamientos (o tabla `treatments`)              |
| Artículos del blog                      | Panel → Blog (o tabla `blog_posts`)                      |
| Productos, precios, peso               | Panel → Productos / Servicios                            |
| Zonas de envío, costos, envío gratis    | Panel → Ventas → Envíos (sección 5c)                     |
| Cupones                                 | Panel → Marketing → Cupones (sección 5e)                 |
| Ofertas con fechas                      | Panel → Productos / Servicios (Precio de oferta) · Marketing → Ofertas |
| Guía y transportadora de un pedido      | Panel → Pedidos → el pedido → Envío (sección 5d)         |
| Reseñas de productos (moderar, responder) | Panel → Ventas → Reseñas                               |
| Ajustes de reseñas de productos         | Panel → Ajustes → Reseñas de productos                   |
| Lista de transportadoras                | `Shipping::CARRIERS` en `app/lib/Shipping.php`           |
| Estilos de la tienda (catálogo, ficha, carrito, pago, favoritos, mini-carrito) | `assets/css/shop.css` y `assets/css/shop-core.css` |
| Estilos de Mi cuenta e ingreso          | `assets/css/account.css`                                 |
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
- **Asignar zonas:** en el panel, *Tratamientos* → editar → grupo **Mapa corporal**, marca las zonas (1–14) donde debe aparecer el tratamiento. La 14 (zona íntima y vaginal) solo existe en la mujer e incluye sola la categoría *Rejuvenecimiento íntimo y postparto*. Los productos vinculados al tratamiento se muestran junto a él si la tienda está activa.
- **Fotogramas del visor 360°:** `public_html/assets/bodymap/frames/`.

---

## 7. Desarrollo local (opcional)

Con [XAMPP](https://www.apachefriends.org) o [Laragon](https://laragon.org): copia `public_html`
a la carpeta `htdocs`/`www`, crea una base MySQL local, importa los dos `.sql`, crea
`app/config.php` con `'debug' => true` y `'mail' => ['driver' => 'log', ...]` (los correos se
guardan en `storage/logs/` en lugar de enviarse) y abre `http://localhost/`.

---

## 6b. Tarjeta VIP

Panel → **Tarjeta VIP**: publicar u ocultar, precio y saldo, textos, pasos, foto y términos, en español e inglés.
Los textos usan `{precio}` y `{saldo}` para que los valores queden iguales en todas partes. Mientras está oculta, la
*Vista previa* solo la ve quien administra. Los términos se enlazan desde la tarjeta, el pie de página, la compra (con
casilla obligatoria) y el correo del pedido; el historial del pedido guarda qué versión aceptó el cliente.
Al actualizar un sitio que ya tenía la tarjeta: sube los archivos e importa `database/tarjeta-vip-panel.sql`.

## 6c. Logros

Panel → Sitio web → **Logros**: números, signo "+" y textos (español e inglés) del contador que se ve en Nosotros y
Servicios. Se guardan en el ajuste `achievements`; si no existe, se usan los de `Content::ACHIEVEMENTS`.

## 6d. Imágenes estáticas

Panel → Sitio web → **Imágenes estáticas**: abre el sitio normal con una marca en cada imagen fija (portadas, fotos del
consultorio, galería, íconos y marcas). Al tocar *Cambiar* se elige la foto, se acomoda en una ventana y se guarda. Solo
lo ve quien administra; *Terminar* vuelve al panel.

- La lista está en `SiteImages::SLOTS` (`app/lib/SiteImages.php`): original, nombre, tamaño y tipo. Para sumar una imagen,
  agrégala ahí y usa `SiteImages::url('clave')` y `SiteImages::attr('clave')` en la vista.
- El ajuste `site_images` guarda solo las cambiadas. Las originales no se borran: *Volver a la original* las recupera.
- El recorte se hace en el navegador, así que sube liviana y sin los datos ocultos de la cámara.

## 6e. Nuestra clínica

Panel → Sitio web → **Nuestra clínica**: texto y fotos de `/nuestra-clinica/` (español e inglés). Está oculta (404) hasta
que se active y tenga al menos una foto; quien administra la ve con `?previa=1`. Publicada, sale en el menú dentro de
Nosotros, al pie, en Nosotros y en el sitemap. Todo se guarda en el ajuste `clinic` (`app/lib/Clinic.php`).

## 6f. Direcciones de tratamientos que cambian

Al cambiar la URL de un tratamiento en el panel, la anterior se guarda en el ajuste `moved_slugs` y redirige (301) a la
nueva. Los cambios previos a esta función están en `Content::MOVED_SLUGS`. Las listas por dirección (`Content::THEMES`,
`BodyMap::INTIMATE`) siguen el mismo mapa.

## 6e. Temas de la galería

Las seis tarjetas de la galería (Inicio y Nosotros) abren `/servicios-medicina-estetica-rionegro/?tema=clave` con todos los
tratamientos del tema. Se definen en `Content::THEMES`: piel y capilares incluyen su categoría; glúteos y reducción, las
zonas del mapa corporal; antiarrugas y colágeno, solo los de su lista.

## 7a. Sitio publicado (desde el 24 de diciembre de 2026)

- La página vive en `domains/medicinaesteticarionegro.com/public_html`; su `.env` y `respaldos/` están junto a esa carpeta.
- El subdominio temporal de Hostinger solo redirige al dominio definitivo.
- El WordPress anterior está completo en `respaldo-wordpress-20261224/` (carpeta principal de la cuenta, privada):
  archivos, base de datos y `mensajes-de-contacto.csv`. Contiene datos personales: no la compartas.
- **Volver al WordPress:** mueve el `public_html` actual a otra carpeta, pon en su lugar
  `respaldo-wordpress-20261224/public_html-original` con el nombre `public_html` y limpia la caché en hPanel.
  Su base de datos sigue intacta: no la borres mientras quieras conservar esa opción.

## 7b. Copias de seguridad

`app/cron.php` guarda cada día una copia completa de la base en `respaldos/auto-AAAA-MM-DD.sql.gz`, **junto** a
`public_html` (no se puede abrir desde el navegador), y conserva 14 días. El escritorio avisa si se atrasa más de 3 días.
Incluye datos personales: no la compartas. Las imágenes que subas desde el panel (`uploads/2026/…`) no van en esa copia:
descárgalas de vez en cuando o usa las copias de Hostinger.

**Restaurar:** descarga el archivo, descomprímelo y, en phpMyAdmin → tu base → **Importar**, elige el `.sql`.
Reemplaza todo el contenido actual por el de ese día.

## 7c. Pruebas automáticas

Informe de la última auditoría: `docs/auditoria-2026-12.md`.

`bash tests/todo.sh` ataca una copia local (pagos, cuentas, permisos, inyecciones). Ver `tests/README.md`.

## 8. Seguridad incluida

- Consultas con sentencias preparadas (sin inyección SQL) y escape de toda salida HTML.
- Tokens CSRF en todos los formularios, cookies de sesión `HttpOnly`/`SameSite`.
- Contraseñas con `password_hash`, bloqueo temporal tras 6 intentos fallidos de ingreso.
- Validación real de imágenes subidas y carpeta `uploads/` sin ejecución de PHP.
- Carpetas `app/`, `storage/` y `database/` bloqueadas desde el navegador.
- Formulario de contacto con trampa anti-robots y límite de envíos por hora.
- Los precios, las ofertas, los descuentos de los cupones y el costo del envío siempre se recalculan en el
  servidor; el monto de Wompi va firmado.
- Reseñas de productos: solo clientes con sesión, una por producto, sin enlaces, con límite de 5 por cliente
  al día y 10 por dirección IP por hora, y moderación antes de publicarse (si no activas la publicación
  automática). El texto se limpia de etiquetas HTML y se escapa al mostrarse.
- Favoritos con tope de 200 productos por persona; las acciones de favoritos, carrito, cotizador y reseñas
  llevan token CSRF.