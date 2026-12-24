#!/usr/bin/env bash
# Levanta una copia local del sitio, con una base de datos nueva y un Wompi simulado, para las pruebas automáticas.
# BORRA y vuelve a crear la base "pruebas" del MySQL/MariaDB LOCAL. Nunca lo ejecutes en el servidor de producción.
set -euo pipefail
RAIZ="$(cd "$(dirname "$0")/.." && pwd)"
export PRUEBAS_DIR="${PRUEBAS_DIR:-/tmp/estetica-pruebas}" PRUEBAS_SOCK="${PRUEBAS_SOCK:-/run/mysqld/mysqld.sock}"
SQL=(mariadb -S "$PRUEBAS_SOCK" --default-character-set=utf8mb4)
mkdir -p "$PRUEBAS_DIR/site/public_html"
cp -r "$RAIZ/public_html/." "$PRUEBAS_DIR/site/public_html/"
rm -rf "$PRUEBAS_DIR/site/.env" "$PRUEBAS_DIR/site/respaldos" "$PRUEBAS_DIR/site/public_html/storage/logs"
mkdir -p "$PRUEBAS_DIR/site/public_html/storage/logs"
"${SQL[@]}" -e "DROP DATABASE IF EXISTS pruebas; CREATE DATABASE pruebas CHARACTER SET utf8mb4; CREATE USER IF NOT EXISTS 'pruebas'@'localhost' IDENTIFIED BY 'pruebas'; GRANT ALL ON pruebas.* TO 'pruebas'@'localhost'"
"${SQL[@]}" pruebas < "$RAIZ/database/schema.sql"
"${SQL[@]}" pruebas < "$RAIZ/database/seed.sql"
"${SQL[@]}" pruebas -e "INSERT INTO settings (setting_key, setting_value) VALUES ('bank_details', 'Banco X Cuenta 123456789') ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
# Las pruebas usan los productos de ejemplo, que en una instalación real quedan ocultos
"${SQL[@]}" pruebas -e "UPDATE products SET is_active = 1 WHERE sku LIKE 'DEMO-%' AND product_type = 'fisico'; UPDATE product_categories SET is_active = 1 WHERE slug = 'cuidado-capilar'"
cat > "$PRUEBAS_DIR/site/public_html/app/config.php" <<P
<?php return ['app_url' => 'http://127.0.0.1:8088', 'debug' => true, 'timezone' => 'America/Bogota', 'setup_key' => 'clave-local-de-prueba',
    'wompi_api_base' => 'http://127.0.0.1:8099/v1',
    'db' => ['driver' => 'mysql', 'host' => 'localhost;unix_socket=$PRUEBAS_SOCK', 'port' => 3306, 'database' => 'pruebas', 'username' => 'pruebas', 'password' => 'pruebas', 'charset' => 'utf8mb4'],
    'mail' => ['driver' => 'log', 'from_email' => 'a@b.co', 'from_name' => 'Pruebas']];
P
if ! curl -s -o /dev/null http://127.0.0.1:8099/log; then nohup python3 "$RAIZ/tests/wompi_simulado.py" >/dev/null 2>&1 & fi
if ! curl -s -o /dev/null http://127.0.0.1:8088/robots.txt; then PHP_CLI_SERVER_WORKERS=10 nohup php -d variables_order=EGPCS -S 127.0.0.1:8088 -t "$PRUEBAS_DIR/site/public_html" "$RAIZ/tests/router.php" >"$PRUEBAS_DIR/php.log" 2>&1 & fi
sleep 2
