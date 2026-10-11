<?php
/**
 * CONFIGURACIÓN DEL SITIO
 * ---------------------------------------------------------------
 * 1. Copia este archivo como "config.php" en esta misma carpeta (app/).
 * 2. Completa los datos de la base de datos que creaste en Hostinger
 *    (hPanel → Bases de datos → Bases de datos MySQL).
 * 3. Nunca compartas config.php: contiene contraseñas.
 *
 * La mayoría de opciones del negocio (teléfono, horarios, envíos,
 * métodos de pago, llaves de Wompi...) se editan desde el panel
 * /admin/ajustes/ y quedan guardadas en la base de datos.
 */
return [
    // URL pública del sitio, SIN barra final.
    'app_url' => 'https://medicinaesteticarionegro.com',

    // true solo mientras desarrollas: muestra los errores en pantalla.
    'debug' => false,

    'timezone' => 'America/Bogota',

    // Clave temporal para crear el PRIMER administrador en /admin/configuracion-inicial/
    // Escribe aquí una clave larga inventada (mín. 12 caracteres). Mientras esté vacía,
    // esa pantalla permanece bloqueada. Después de crear el administrador ya no se usa.
    'setup_key' => '',

    'db' => [
        'driver'   => 'mysql',          // 'mysql' en Hostinger; 'sqlite' solo para pruebas locales
        'host'     => 'localhost',      // En Hostinger normalmente es "localhost"
        'port'     => 3306,
        'database' => 'u123456789_estetica',
        'username' => 'u123456789_admin',
        'password' => 'CAMBIAR_ESTA_CLAVE',
        'charset'  => 'utf8mb4',
        // Solo para driver sqlite:
        'sqlite_path' => __DIR__ . '/../storage/database.sqlite',
    ],

    // Correo saliente (recomendado: SMTP del correo creado en Hostinger).
    // Si 'smtp_host' queda vacío se usa la función mail() de PHP.
    'mail' => [
        // 'smtp' (recomendado) | 'log' (no envía: guarda los correos en storage/logs, útil en pruebas)
        'driver'      => 'smtp',
        'from_email'  => 'no-reply@medicinaesteticarionegro.com',
        'from_name'   => 'Dra. Natalia Elejalde',
        'smtp_host'   => 'smtp.hostinger.com',
        'smtp_port'   => 465,
        'smtp_secure' => 'ssl',   // 'ssl' (puerto 465) o 'tls' (puerto 587)
        'smtp_user'   => 'no-reply@medicinaesteticarionegro.com',
        'smtp_pass'   => '',
    ],
];
