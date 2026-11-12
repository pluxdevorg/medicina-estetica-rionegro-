-- =====================================================================
--  ACTUALIZACIÓN DE LA TIENDA: ofertas programadas, favoritos, reseñas,
--  cupones avanzados, envíos por zonas y guías de envío.
--
--  Úsalo SOLO si ya habías importado schema.sql antes de esta versión
--  (una instalación nueva ya lo trae en schema.sql y seed.sql).
--  Es seguro ejecutarlo más de una vez: cada cambio revisa antes en
--  information_schema si ya existe. Así funciona igual en MySQL 5.7/8 y
--  en MariaDB 10.3+ (que no comparten "ADD COLUMN IF NOT EXISTS") y no
--  necesita permiso para crear procedimientos (hosting compartido).
--  phpMyAdmin: selecciona la base de datos → Importar → este archivo.
-- =====================================================================
SET NAMES utf8mb4;

-- ---------------------------------------------------------------- products (columnas nuevas)
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN sale_price DECIMAL(12,2) NULL AFTER compare_price', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'sale_price');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN sale_starts_at DATETIME NULL AFTER sale_price', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'sale_starts_at');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN sale_ends_at DATETIME NULL AFTER sale_starts_at', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'sale_ends_at');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN weight_grams INT NOT NULL DEFAULT 0 AFTER sale_ends_at', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'weight_grams');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN rating_avg DECIMAL(3,2) NOT NULL DEFAULT 0 AFTER weight_grams', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'rating_avg');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD COLUMN rating_count INT NOT NULL DEFAULT 0 AFTER rating_avg', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'rating_count');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------- coupons (columnas nuevas)
-- 'free_shipping' no cabe en VARCHAR(10): se amplía (repetirlo no hace daño)
ALTER TABLE coupons MODIFY discount_type VARCHAR(20) NOT NULL DEFAULT 'percent';
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE coupons ADD COLUMN max_discount DECIMAL(12,2) NULL AFTER discount_value', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'coupons' AND COLUMN_NAME = 'max_discount');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE coupons ADD COLUMN max_uses_per_customer INT NULL AFTER max_uses', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'coupons' AND COLUMN_NAME = 'max_uses_per_customer');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE coupons ADD COLUMN applies_to VARCHAR(20) NOT NULL DEFAULT ''all'' AFTER used_count', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'coupons' AND COLUMN_NAME = 'applies_to');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE coupons ADD COLUMN applies_ids VARCHAR(255) NULL AFTER applies_to', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'coupons' AND COLUMN_NAME = 'applies_ids');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE coupons ADD COLUMN exclude_sale_items TINYINT(1) NOT NULL DEFAULT 0 AFTER applies_ids', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'coupons' AND COLUMN_NAME = 'exclude_sale_items');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------- orders (columnas nuevas)
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN shipping_zone VARCHAR(120) NULL AFTER coupon_code', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'shipping_zone');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN shipping_carrier VARCHAR(80) NULL AFTER shipping_zone', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'shipping_carrier');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN tracking_number VARCHAR(80) NULL AFTER shipping_carrier', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'tracking_number');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN tracking_url VARCHAR(255) NULL AFTER tracking_number', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'tracking_url');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN shipped_at DATETIME NULL AFTER tracking_url', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'shipped_at');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE products ADD KEY idx_products_sale (sale_ends_at)', 'DO 0') FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND INDEX_NAME = 'idx_products_sale');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------- tablas nuevas
-- ---------------------------------------------------------------- wishlist_items
CREATE TABLE IF NOT EXISTS wishlist_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  created_at  DATETIME NOT NULL,
  UNIQUE KEY uq_wishlist_user_product (user_id, product_id),
  KEY idx_wishlist_product (product_id),
  CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- product_reviews
CREATE TABLE IF NOT EXISTS product_reviews (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  product_id   INT UNSIGNED NOT NULL,
  user_id      INT UNSIGNED NULL,
  author_name  VARCHAR(150) NOT NULL,
  rating       TINYINT UNSIGNED NOT NULL,
  title        VARCHAR(150) NULL,
  comment      TEXT NOT NULL,
  status       VARCHAR(20) NOT NULL DEFAULT 'pendiente',
  is_verified  TINYINT(1) NOT NULL DEFAULT 0,           -- compró el producto (pedido con pago aprobado)
  admin_reply  TEXT NULL,
  ip           VARCHAR(45) NULL,
  created_at   DATETIME NOT NULL,
  approved_at  DATETIME NULL,
  UNIQUE KEY uq_reviews_product_user (product_id, user_id),
  KEY idx_reviews_product_status (product_id, status, created_at),
  KEY idx_reviews_status (status, created_at),
  CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
  CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- shipping_zones
CREATE TABLE IF NOT EXISTS shipping_zones (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  description   VARCHAR(255) NULL,
  carrier       VARCHAR(80)  NULL,
  base_cost     DECIMAL(12,2) NOT NULL DEFAULT 0,
  extra_per_kg  DECIMAL(12,2) NOT NULL DEFAULT 0,       -- por cada kg o fracción adicional al primero
  free_mode     VARCHAR(10)  NOT NULL DEFAULT 'global', -- 'global' (umbral de Ajustes) | 'custom' (free_from) | 'never'
  free_from     DECIMAL(12,2) NULL,
  eta_min_days  TINYINT UNSIGNED NOT NULL DEFAULT 2,
  eta_max_days  TINYINT UNSIGNED NOT NULL DEFAULT 5,
  cod_available TINYINT(1) NOT NULL DEFAULT 1,          -- admite pago contra entrega
  is_default    TINYINT(1) NOT NULL DEFAULT 0,          -- zona "resto del país"
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  sort_order    INT NOT NULL DEFAULT 0,
  KEY idx_shipping_zones_active (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------- shipping_zone_places
CREATE TABLE IF NOT EXISTS shipping_zone_places (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  zone_id            INT UNSIGNED NOT NULL,
  department_code    CHAR(2) NOT NULL,
  municipality_code  CHAR(5) NULL,                      -- NULL = todo el departamento
  UNIQUE KEY uq_zone_places_place (department_code, municipality_code),
  KEY idx_zone_places_zone (zone_id),
  CONSTRAINT fk_zone_places_zone FOREIGN KEY (zone_id) REFERENCES shipping_zones (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Zonas de envío de ejemplo (el cliente ajusta precios en Admin > Envíos).
-- Solo se crean si la tabla shipping_zones está vacía. Códigos DANE de app/data/colombia.php.
SET @seed_zones = (SELECT IF(COUNT(*) = 0, 1, 0) FROM shipping_zones);
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Rionegro y Oriente cercano', 'Rionegro y municipios vecinos del Oriente antioqueño.', NULL, 8000, 0, 'global', NULL, 1, 2, 1, 0, 1, 10 FROM DUAL WHERE @seed_zones = 1;
SET @z1 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z1 AS z, '05' AS d, '05615' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05440' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05148' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05376' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05318' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05607' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05697' AS m
    UNION ALL SELECT @z1 AS z, '05' AS d, '05674' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Medellín y Valle de Aburrá', 'Medellín, Bello, Itagüí, Envigado, Sabaneta, La Estrella, Caldas, Copacabana, Girardota y Barbosa.', NULL, 12000, 0, 'global', NULL, 1, 3, 1, 0, 1, 20 FROM DUAL WHERE @seed_zones = 1;
SET @z2 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z2 AS z, '05' AS d, '05001' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05088' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05360' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05266' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05631' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05380' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05129' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05212' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05308' AS m
    UNION ALL SELECT @z2 AS z, '05' AS d, '05079' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Resto de Antioquia', 'Los demás municipios de Antioquia.', NULL, 15000, 0, 'global', NULL, 2, 4, 1, 0, 1, 30 FROM DUAL WHERE @seed_zones = 1;
SET @z3 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z3 AS z, '05' AS d, NULL AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Ciudades principales', 'Bogotá, Cali, Barranquilla, Cartagena, Bucaramanga, Pereira, Manizales, Armenia, Ibagué, Cúcuta, Santa Marta, Villavicencio, Neiva, Pasto, Montería, Popayán, Tunja, Valledupar y Sincelejo.', NULL, 16000, 0, 'global', NULL, 2, 5, 1, 0, 1, 40 FROM DUAL WHERE @seed_zones = 1;
SET @z4 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z4 AS z, '11' AS d, '11001' AS m
    UNION ALL SELECT @z4 AS z, '76' AS d, '76001' AS m
    UNION ALL SELECT @z4 AS z, '08' AS d, '08001' AS m
    UNION ALL SELECT @z4 AS z, '13' AS d, '13001' AS m
    UNION ALL SELECT @z4 AS z, '68' AS d, '68001' AS m
    UNION ALL SELECT @z4 AS z, '66' AS d, '66001' AS m
    UNION ALL SELECT @z4 AS z, '17' AS d, '17001' AS m
    UNION ALL SELECT @z4 AS z, '63' AS d, '63001' AS m
    UNION ALL SELECT @z4 AS z, '73' AS d, '73001' AS m
    UNION ALL SELECT @z4 AS z, '54' AS d, '54001' AS m
    UNION ALL SELECT @z4 AS z, '47' AS d, '47001' AS m
    UNION ALL SELECT @z4 AS z, '50' AS d, '50001' AS m
    UNION ALL SELECT @z4 AS z, '41' AS d, '41001' AS m
    UNION ALL SELECT @z4 AS z, '52' AS d, '52001' AS m
    UNION ALL SELECT @z4 AS z, '23' AS d, '23001' AS m
    UNION ALL SELECT @z4 AS z, '19' AS d, '19001' AS m
    UNION ALL SELECT @z4 AS z, '15' AS d, '15001' AS m
    UNION ALL SELECT @z4 AS z, '20' AS d, '20001' AS m
    UNION ALL SELECT @z4 AS z, '70' AS d, '70001' AS m
  ) t WHERE @seed_zones = 1;
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Resto del país', 'Cualquier otro municipio de Colombia.', NULL, 20000, 0, 'global', NULL, 3, 7, 1, 1, 1, 50 FROM DUAL WHERE @seed_zones = 1;
SET @z5 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zones (name, description, carrier, base_cost, extra_per_kg, free_mode, free_from, eta_min_days, eta_max_days, cod_available, is_default, is_active, sort_order)
  SELECT 'Zonas de difícil acceso', 'San Andrés y Providencia, Amazonas, Guainía, Guaviare, Vaupés y Vichada. Sin pago contra entrega ni envío gratis.', NULL, 38000, 0, 'never', NULL, 5, 10, 0, 0, 1, 60 FROM DUAL WHERE @seed_zones = 1;
SET @z6 = IF(@seed_zones = 1, LAST_INSERT_ID(), NULL);
INSERT INTO shipping_zone_places (zone_id, department_code, municipality_code)
  SELECT z, d, m FROM (
    SELECT @z6 AS z, '88' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '91' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '94' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '95' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '97' AS d, NULL AS m
    UNION ALL SELECT @z6 AS z, '99' AS d, NULL AS m
  ) t WHERE @seed_zones = 1;

-- Peso de los productos de ejemplo (solo si aún no tienen peso)
UPDATE products SET weight_grams = 120 WHERE sku = 'DEMO-FAC-001' AND weight_grams = 0;
UPDATE products SET weight_grams = 150 WHERE sku = 'DEMO-FAC-002' AND weight_grams = 0;
UPDATE products SET weight_grams = 300 WHERE sku = 'DEMO-COR-001' AND weight_grams = 0;
UPDATE products SET weight_grams = 350 WHERE sku = 'DEMO-CAP-001' AND weight_grams = 0;
