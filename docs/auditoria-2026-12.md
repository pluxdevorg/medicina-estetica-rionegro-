# Auditoría de seguridad, compras y estabilidad · 23 de diciembre de 2026

Alcance: todo el código del sitio (tienda, cuentas, pagos, panel, tarea programada y base de datos) y el sitio temporal.
Los ataques se hicieron contra una copia local; en el sitio publicado solo se hicieron lecturas, una prueba de carga
moderada y un carrito que no llegó a pedido. No se alteraron pedidos ni cuentas reales.

## 1. Fallos encontrados y corregidos

Cada fallo se reprodujo antes de corregirlo, salvo los marcados con †, hallados al leer el código o revisar el servidor.

| # | Gravedad | Fallo | Impacto | Solución | Archivos |
|---|---|---|---|---|---|
| 1 | **Crítica** | Se aceptaba una transacción de Wompi hecha a **otro comercio** con la misma referencia y monto | Alguien con su propia cuenta de Wompi podía pagarse a sí mismo y recibir el pedido como pagado | Se comprueba que el comercio sea el nuestro; si Wompi no lo informa, se busca en nuestra lista o se espera la notificación firmada | `lib/Wompi.php` |
| 2 | Alta | Guardar un pedido con la página del panel desactualizada devolvía a “pendiente” un pago recién aprobado | Pago perdido de vista y posible doble cobro | El panel envía el estado que la persona veía; si cambió, no lo pisa y avisa | `lib/Orders.php`, `routes/admin.php`, `views/admin/orders/show.php` |
| 3 | Alta | Un pago confirmado por Wompi se podía volver a “pendiente” a mano | El cliente podía pagar dos veces | Solo puede pasar a “Reembolsado” | `lib/Orders.php` |
| 4 | Alta | Cambiar o recuperar la contraseña no cerraba las demás sesiones | Quien hubiera robado una sesión seguía dentro | La sesión queda atada a la contraseña y al rol. Nuevo botón “Cerrar las demás sesiones” | `lib/Auth.php`, `routes/shop.php`, `views/account/profile.php` |
| 5 | Media | Dos o más compras simultáneas usaban varias veces el cupón de primera compra | Descuentos de más (hasta 3 de 5) | Turno único por correo y celular al crear el pedido | `lib/Orders.php`, `lib/Database.php` |
| 6 | Media | Marcar “Rechazado” en el panel no devolvía las existencias | Productos agotados sin estarlo | Devuelve o vuelve a reservar según el cambio | `lib/Orders.php` |
| 7 | Media | Confirmar un pago hacía varios cambios sueltos † | Un corte a la mitad dejaba el pedido incompleto | Todo o nada (transacción) | `lib/Orders.php` |
| 8 | Media | 30 ingresos enviados a la vez probaban 14 contraseñas (límite: 6) | Fuerza bruta más rápida | El intento se anota antes de comprobar la clave | `lib/Auth.php` |
| 9 | Media | Sin control de ataques repartidos entre muchas conexiones contra una cuenta | Fuerza bruta distribuida | Tope por cuenta que no bloquea a la persona dueña | `lib/Auth.php` |
| 10 | Media | El tiempo de respuesta y el ingreso con código revelaban qué correos existen y cuál es el administrador | Ayuda a dirigir ataques | Mismo tiempo y mismo mensaje en todos los casos | `lib/Auth.php`, `lib/LoginCode.php` |
| 11 | Media | El enlace para recuperar la clave dejaba el código en la dirección | Podía quedar en el historial, Google Analytics o Meta | Se canjea una vez y la dirección queda limpia | `routes/shop.php` |
| 12 | Media | Se podían enviar correos de recuperación sin tope a una misma persona | Molestia y riesgo de quedar como spam | 4 por hora por correo | `routes/shop.php` |
| 13 | Media | Dos registros simultáneos con el mismo correo daban error 500 | Mala experiencia; no se duplicaba la cuenta | Mensaje claro | `routes/shop.php`, `lib/Auth.php` |
| 14 | Media | Una imagen pequeña de 20.000 × 20.000 píxeles ocupaba el servidor 6 segundos | Podía tumbar el sitio desde el panel | Máximo 40 megapíxeles | `lib/Upload.php` |
| 15 | Media | Con 10.000 pedidos, “Clientes” tardaba 14,3 s y exportar pedidos hacía 10.007 consultas | Panel inutilizable al crecer | 0,08 s y 48 consultas. “Más vendidos”: de 778 a 32 ms | `routes/admin.php`, `lib/Content.php`, `schema.sql` |
| 16 | Media | Sin política de contenido (CSP), HSTS ni redirección HTTPS propia † | Menos defensa si se cuela código o se navega sin cifrar | Añadidas. Un script inyectado a propósito no se ejecutó | `bootstrap.php`, plantillas |
| 17 | Media | La base no estaba en modo estricto † | Datos recortados en silencio | Modo estricto en cada conexión | `lib/Database.php` |
| 18 | Media | Copias de seguridad solo a mano † | Pérdida de pedidos ante un daño | Copia diaria, 14 días. Restauración probada e idéntica en 10 tablas | `lib/Backup.php`, `cron.php` |
| 19 | Media | Se ofrecía “Transferencia” sin cuenta bancaria configurada † | El cliente no sabía a dónde pagar | Se oculta hasta tener el número y el escritorio avisa | `lib/Orders.php`, `routes/admin.php` |
| 20 | Media | El sitio ofrecía códigos y enlaces por correo sin poder enviar correos † | El cliente esperaba algo que nunca llegaba | Se dice la verdad y se ofrece contraseña o WhatsApp. **Falta configurar el correo** | `lib/Mailer.php`, `views/account/login.php` |
| 21 | Baja | No quedaba registro de quién hacía qué en el panel † | Sin rastro ante un problema | Nueva sección “Actividad” (sin guardar claves) | `lib/Audit.php`, `views/admin/activity.php` |
| 22 | Baja | El panel nunca se cerraba por inactividad † | Riesgo en equipos compartidos | Se cierra tras 4 horas sin uso | `lib/Auth.php` |
| 23 | Baja | Contraseñas con caracteres nulos daban error 500; se aceptaban claves como 12345678 | Errores y cuentas débiles | Validación común; mínimo 10 caracteres para administradores | `lib/helpers.php`, `lib/AdminCrud.php` |
| 24 | Baja | Los correos se enviaban antes de responder † | Un servidor de correo lento frenaba compras y avisos de Wompi | Se envían después de responder | `lib/Mailer.php` |
| 25 | Baja | Si la base no respondía, error 500 | Google y Wompi lo leen como fallo definitivo | Página “Volvemos en un momento” (503) con WhatsApp | `bootstrap.php`, `lib/helpers.php` |
| 26 | Baja | “Ver en el sitio” llevaba a páginas inexistentes en artículos ocultos | Enlaces rotos en el panel | El botón solo aparece si la página existe | `views/admin/crud/` |

## 2. Lo que se atacó y ya resistía

Precios alterados desde el navegador, montos o monedas distintos, avisos de Wompi sin firma, repetidos o simultáneos,
regreso falso a la página de confirmación, última unidad comprada por 8 personas a la vez, doble clic, pedidos ajenos,
entrar al panel sin permiso, formularios sin token CSRF, inyección SQL, XSS, redirecciones a otros sitios y subida de
archivos PHP o SVG. No se hallaron llaves ni contraseñas en el historial de Git.

## 3. Pruebas y resultados

| Prueba | Resultado |
|---|---|
| Ataques a pagos / cuentas / inyecciones (`tests/`) | 26/26 · 32/32 · 15/15 |
| Flujo completo de cliente / panel | 83/83 · 68/68 |
| Wompi contra un simulador | 138/138 |
| Tienda, opciones y panel de servicios | 27/27 · 32/32 · 29/29 en navegador |
| Páginas, precios y Tarjeta VIP | 180/180 · 10/10 |
| Navegador: 335 páginas públicas y 66 del panel | Sin errores de consola ni enlaces rotos en lo público; en el panel solo el fallo 26, repetido tras corregirlo: 0 enlaces rotos |
| Salto a `checkout.wompi.co` con la CSP activa | Correcto, con firma y monto del servidor |
| Sitio temporal: 15 páginas en navegador | Sin errores de consola |
| Sitio temporal: carga | 20 visitas simultáneas: 399 de 400 páginas bien. 30 simultáneas: 176 de 200 |

## 4. No se pudo probar

- **Pago real en Sandbox de Wompi**: no hay llaves cargadas en el servidor. Todo lo de Wompi se probó con un simulador.
- **Entrega real de correos**: el sitio no tiene servidor de correo configurado.
- **Panel del sitio publicado con sesión iniciada**: se probó solo en la copia local.
- **Ingreso con Google**: faltan sus credenciales.
- **Mapa de Contacto**: la red de pruebas bloquea Google Maps.
- Solo se usó Chromium; falta una revisión en Safari y Firefox.

## 5. Pendiente

1. Configurar el correo (sección `mail` de `app/config.php`). Hoy no salen confirmaciones, códigos ni recuperación de clave.
2. Cargar las 4 llaves de prueba de Wompi en `.env` y hacer compras en Sandbox antes de activar pagos reales.
3. Escribir la cuenta bancaria en Ajustes si se quiere ofrecer transferencia.
4. Vaciar `setup_key` en `app/config.php` (ya no hace falta).
5. Descargar cada cierto tiempo una copia de `respaldos/`: hoy están en el mismo servidor. Las fotos subidas no van incluidas.
6. Añadir verificación en dos pasos para administradores (no existe todavía).
7. Límite del plan: cerca de 20 páginas por segundo. Con 30 visitas en el mismo instante, el hosting rechazó conexiones a
   la base y 24 de 200 páginas mostraron “Volvemos en un momento”. Conviene un plan mayor antes de una campaña grande.
8. El registro avisa si un correo ya tiene cuenta (se deja así por comodidad, con tope de 6 por hora).

## 6. Evaluación

No queda abierto ningún fallo crítico o alto de los encontrados. Cuentas, datos y pedidos quedan bien protegidos. El sitio
**no está listo para cobrar con Wompi** hasta completar los puntos 1 y 2.
