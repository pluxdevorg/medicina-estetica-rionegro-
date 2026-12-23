-- =====================================================================
--  ACTUALIZACIÓN DE SEGURIDAD: cierre de sesiones en todos los dispositivos,
--  registro de actividad del panel, índices y relaciones que faltaban.
--
--  Úsalo SOLO si ya habías importado schema.sql antes de esta versión, y hazlo
--  ANTES de subir los archivos nuevos. No borra datos y se puede repetir.
-- =====================================================================
SET NAMES utf8mb4;

SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE users ADD COLUMN session_version INT UNSIGNED NOT NULL DEFAULT 0 AFTER role', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'session_version');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

CREATE TABLE IF NOT EXISTS admin_log (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NULL,
  user_name   VARCHAR(150) NOT NULL,
  action      VARCHAR(40)  NOT NULL,
  detail      VARCHAR(500) NOT NULL,
  ip          VARCHAR(45)  NULL,
  created_at  DATETIME     NOT NULL,
  KEY idx_admin_log_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- "Más vendidos" y el historial por producto recorrían toda la tabla
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE order_items ADD KEY idx_order_items_product (product_id)', 'DO 0') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND INDEX_NAME = 'idx_order_items_product');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Una referencia de pago pertenece a un solo pedido
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD UNIQUE KEY uq_orders_reference (payment_reference)', 'DO 0') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND INDEX_NAME = 'uq_orders_reference');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) > 0, 'ALTER TABLE orders DROP KEY idx_orders_reference', 'DO 0') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND INDEX_NAME = 'idx_orders_reference');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Un pedido nunca queda apuntando a una cuenta que ya no existe
UPDATE orders o LEFT JOIN users u ON u.id = o.user_id SET o.user_id = NULL WHERE o.user_id IS NOT NULL AND u.id IS NULL;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL', 'DO 0') FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND CONSTRAINT_NAME = 'fk_orders_user');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
