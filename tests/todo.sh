#!/usr/bin/env bash
# Ejecuta todas las pruebas. Cada grupo empieza con una base limpia. Termina con error si algo falla.
cd "$(dirname "$0")"
export PRUEBAS_DIR="${PRUEBAS_DIR:-/tmp/estetica-pruebas}" PRUEBAS_SOCK="${PRUEBAS_SOCK:-/run/mysqld/mysqld.sock}"
fallas=0
find ../public_html -name '*.php' -print0 | xargs -0 -n1 -P4 php -l | grep -v '^No syntax errors' && fallas=1
for grupo in pagos cuentas inyecciones; do
  bash preparar.sh || exit 1
  python3 "$grupo.py" > "$PRUEBAS_DIR/$grupo.txt" 2>&1 || fallas=1
  grep -vE '^  ok' "$PRUEBAS_DIR/$grupo.txt"
done
exit $fallas
