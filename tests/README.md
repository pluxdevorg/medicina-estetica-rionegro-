# Pruebas de seguridad y de compras

Atacan una **copia local** del sitio y comprueban que resista: pagos falsos o repetidos, cambio de precios, cupones
usados dos veces a la vez, sesiones robadas, fuerza bruta, permisos, SQL, XSS y archivos maliciosos.
Nunca usan el sitio publicado ni Wompi real (`wompi_simulado.py` imita su API).

Necesitan PHP 8.1+, MariaDB o MySQL local, y Python 3 con `requests` y `beautifulsoup4`.

```bash
bash tests/todo.sh
```

Si tu MariaDB usa otro socket: `PRUEBAS_SOCK=/ruta/mysql.sock bash tests/todo.sh`.
`preparar.sh` borra y vuelve a crear la base local llamada `pruebas`.

| Archivo | Qué cubre |
|---|---|
| `pagos.py` | Wompi (firma, monto, moneda, comercio, eventos repetidos), panel, inventario, cupones, doble clic |
| `cuentas.py` | Sesiones, contraseñas, recuperación, fuerza bruta, registro, pedidos ajenos, rutas del panel, CSRF |
| `inyecciones.py` | XSS, inyección SQL y valores raros en más de 1.500 peticiones, redirecciones, subida de archivos |

Ejecútalas antes de subir cambios que toquen pagos, cuentas o el panel.
