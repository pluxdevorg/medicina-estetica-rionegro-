-- =====================================================================
--  Medicina Estética Rionegro · Dra. Natalia Elejalde
--  Esquema de base de datos (MySQL 5.7+ / MariaDB 10.3+)
--
--  Importar en Hostinger: hPanel → Bases de datos → phpMyAdmin →
--  seleccionar la base de datos → pestaña "Importar" → schema.sql
--  y luego seed.sql
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Configuración general (clave / valor) editable desde el panel
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
  setting_key   VARCHAR(100) NOT NULL PRIMARY KEY,
  setting_value TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Usuarios: administradores y clientes de la tienda
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(150) NOT NULL,
  email          VARCHAR(190) NOT NULL,
  phone          VARCHAR(40)  NULL,
  document       VARCHAR(40)  NULL,
  address        VARCHAR(255) NULL,
  city           VARCHAR(100) NULL,
  department     VARCHAR(100) NULL,
  password_hash  VARCHAR(255) NOT NULL,           -- '' = sin contraseña (cuenta creada con código o Google)
  google_sub     VARCHAR(40)  NULL,
  email_verified_at DATETIME  NULL,
  marketing_opt_in TINYINT(1) NOT NULL DEFAULT 0, -- consentimiento de ofertas por correo (desmarcado por defecto)
  marketing_opt_in_at DATETIME NULL,
  role           VARCHAR(20)  NOT NULL DEFAULT 'customer',
  session_version INT UNSIGNED NOT NULL DEFAULT 0, -- al subir, se cierran las sesiones abiertas de la cuenta
  reset_token    VARCHAR(100) NULL,
  reset_expires  DATETIME     NULL,
  last_login_at  DATETIME     NULL,
  created_at     DATETIME     NOT NULL,
  updated_at     DATETIME     NULL,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_google_sub (google_sub),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Códigos de un solo uso para "Entrar con código" (solo se guarda el hash)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS login_codes;
CREATE TABLE login_codes (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email       VARCHAR(190) NOT NULL,
  salt        CHAR(32)     NOT NULL,
  code_hash   CHAR(64)     NOT NULL,
  attempts    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  ip          VARCHAR(45)  NULL,
  expires_at  DATETIME     NOT NULL,
  used_at     DATETIME     NULL,
  created_at  DATETIME     NOT NULL,
  KEY idx_login_codes_email (email, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Intentos de inicio de sesión (protección contra fuerza bruta)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS login_attempts;
CREATE TABLE login_attempts (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ip          VARCHAR(45)  NOT NULL,
  email       VARCHAR(190) NULL,
  created_at  DATETIME     NOT NULL,
  KEY idx_login_attempts_ip (ip, created_at),
  KEY idx_login_attempts_email (email, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tratamientos (páginas de servicios médicos)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS treatment_categories;
CREATE TABLE treatment_categories (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(150) NOT NULL,
  name_en      VARCHAR(150) NULL,
  slug         VARCHAR(150) NOT NULL,
  description  TEXT NULL,
  description_en TEXT NULL,
  icon         VARCHAR(255) NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_treatment_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS treatments;
CREATE TABLE treatments (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category_id       INT UNSIGNED NULL,
  slug              VARCHAR(190) NOT NULL,
  title             VARCHAR(190) NOT NULL,
  title_en          VARCHAR(190) NULL,
  card_title        VARCHAR(190) NULL,
  card_title_en     VARCHAR(190) NULL,
  excerpt           TEXT NULL,
  excerpt_en        TEXT NULL,
  image             VARCHAR(255) NULL,
  intro_html        MEDIUMTEXT NULL,
  intro_html_en     MEDIUMTEXT NULL,
  body_html         MEDIUMTEXT NULL,
  body_html_en      MEDIUMTEXT NULL,
  for_women         TINYINT(1) NOT NULL DEFAULT 1,
  for_men           TINYINT(1) NOT NULL DEFAULT 0,
  body_zones        VARCHAR(64) NOT NULL DEFAULT '', -- Mapa corporal: ids de zona (1-13) separados por comas, ej. "5,6,7"
  has_page          TINYINT(1) NOT NULL DEFAULT 1,
  is_featured       TINYINT(1) NOT NULL DEFAULT 0,
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  sort_order        INT NOT NULL DEFAULT 0,
  seo_title         VARCHAR(190) NULL,
  seo_title_en      VARCHAR(190) NULL,
  meta_description  VARCHAR(300) NULL,
  meta_description_en VARCHAR(300) NULL,
  created_at        DATETIME NOT NULL,
  updated_at        DATETIME NULL,
  UNIQUE KEY uq_treatments_slug (slug),
  KEY idx_treatments_category (category_id),
  KEY idx_treatments_active (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Páginas de contenido libre (políticas, términos, etc.)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS pages;
CREATE TABLE pages (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug              VARCHAR(190) NOT NULL,
  title             VARCHAR(190) NOT NULL,
  title_en          VARCHAR(190) NULL,
  content_html      MEDIUMTEXT NULL,
  content_html_en   MEDIUMTEXT NULL,
  meta_description  VARCHAR(300) NULL,
  meta_description_en VARCHAR(300) NULL,
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  updated_at        DATETIME NULL,
  UNIQUE KEY uq_pages_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Blog: artículos sobre tecnologías y tratamientos
-- (published_at en el futuro = artículo programado, aún no visible)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS blog_posts;
CREATE TABLE blog_posts (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  treatment_id      INT UNSIGNED NULL,
  slug              VARCHAR(190) NOT NULL,
  title             VARCHAR(190) NOT NULL,
  title_en          VARCHAR(190) NULL,
  tag               VARCHAR(80)  NULL,
  tag_en            VARCHAR(80)  NULL,
  excerpt           TEXT NULL,
  excerpt_en        TEXT NULL,
  image             VARCHAR(255) NULL,
  content_html      MEDIUMTEXT NULL,
  content_html_en   MEDIUMTEXT NULL,
  author            VARCHAR(150) NULL,
  is_featured       TINYINT(1) NOT NULL DEFAULT 0,
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  published_at      DATETIME NOT NULL,
  seo_title         VARCHAR(190) NULL,
  seo_title_en      VARCHAR(190) NULL,
  meta_description  VARCHAR(300) NULL,
  meta_description_en VARCHAR(300) NULL,
  created_at        DATETIME NOT NULL,
  updated_at        DATETIME NULL,
  UNIQUE KEY uq_blog_posts_slug (slug),
  KEY idx_blog_posts_published (is_active, published_at),
  KEY idx_blog_posts_treatment (treatment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Equipo y testimonios
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS team_members;
CREATE TABLE team_members (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL,
  role        VARCHAR(150) NULL,
  role_en     VARCHAR(150) NULL,
  photo       VARCHAR(255) NULL,
  bio         TEXT NULL,
  bio_en      TEXT NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS testimonials;
CREATE TABLE testimonials (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL,
  role        VARCHAR(150) NULL,
  role_en     VARCHAR(150) NULL,
  content     TEXT NOT NULL,
  content_en  TEXT NULL,
  photo       VARCHAR(255) NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tienda: categorías, productos e imágenes
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS product_categories;
CREATE TABLE product_categories (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(150) NOT NULL,
  name_en      VARCHAR(150) NULL,
  slug         VARCHAR(150) NOT NULL,
  description  TEXT NULL,
  description_en TEXT NULL,
  image        VARCHAR(255) NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_product_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS products;
CREATE TABLE products (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category_id        INT UNSIGNED NULL,
  treatment_id       INT UNSIGNED NULL,
  product_type       VARCHAR(20)  NOT NULL DEFAULT 'fisico',
  name               VARCHAR(190) NOT NULL,
  name_en            VARCHAR(190) NULL,
  slug               VARCHAR(190) NOT NULL,
  sku                VARCHAR(80)  NULL,
  brand              VARCHAR(120) NULL,
  short_description  TEXT NULL,
  short_description_en TEXT NULL,
  description_html   MEDIUMTEXT NULL,
  description_html_en MEDIUMTEXT NULL,
  price              DECIMAL(12,2) NOT NULL DEFAULT 0,
  compare_price      DECIMAL(12,2) NULL,              -- "precio antes" permanente (tachado)
  sale_price         DECIMAL(12,2) NULL,              -- oferta programada: precio rebajado...
  sale_starts_at     DATETIME NULL,                   -- ...desde (NULL = ya)
  sale_ends_at       DATETIME NULL,                   -- ...hasta (NULL = sin fecha de fin)
  weight_grams       INT NOT NULL DEFAULT 0,          -- peso para calcular el envío (0 = no suma kilos)
  rating_avg         DECIMAL(3,2) NOT NULL DEFAULT 0, -- promedio de reseñas aprobadas (lo recalcula Reviews)
  rating_count       INT NOT NULL DEFAULT 0,
  manage_stock       TINYINT(1) NOT NULL DEFAULT 1,
  stock              INT NOT NULL DEFAULT 0,
  image              VARCHAR(255) NULL,
  is_featured        TINYINT(1) NOT NULL DEFAULT 0,
  is_active          TINYINT(1) NOT NULL DEFAULT 1,
  sort_order         INT NOT NULL DEFAULT 0,
  parent_id          INT UNSIGNED NULL,               -- paquete u opción de este servicio (ver app/lib/Variants.php)
  option_no          SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  option_name        VARCHAR(120) NULL,               -- a qué corresponde el precio (zona, tamaño, cantidad…)
  option_name_en     VARCHAR(120) NULL,
  sessions           SMALLINT UNSIGNED NOT NULL DEFAULT 0, -- sesiones que incluye (0 = no se vende por sesiones)
  sale_mode          VARCHAR(12) NOT NULL DEFAULT 'linea', -- 'linea' | 'valoracion' | 'whatsapp' | 'consultar'
  seo_title          VARCHAR(190) NULL,
  seo_title_en       VARCHAR(190) NULL,
  meta_description   VARCHAR(300) NULL,
  meta_description_en VARCHAR(300) NULL,
  created_at         DATETIME NOT NULL,
  updated_at         DATETIME NULL,
  UNIQUE KEY uq_products_slug (slug),
  UNIQUE KEY uq_products_variant (parent_id, option_no, sessions),
  KEY idx_products_category (category_id),
  KEY idx_products_active (is_active, sort_order),
  KEY idx_products_featured (is_featured),
  KEY idx_products_sale (sale_ends_at),
  CONSTRAINT fk_products_parent FOREIGN KEY (parent_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS product_images;
CREATE TABLE product_images (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  product_id  INT UNSIGNED NOT NULL,
  path        VARCHAR(255) NOT NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  KEY idx_product_images_product (product_id),
  CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Cupones de descuento
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS coupons;
CREATE TABLE coupons (
  id                INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  code              VARCHAR(50)  NOT NULL,
  description       VARCHAR(255) NULL,
  discount_type     VARCHAR(20)  NOT NULL DEFAULT 'percent', -- 'percent' | 'fixed' | 'free_shipping'
  discount_value    DECIMAL(12,2) NOT NULL DEFAULT 0,
  max_discount      DECIMAL(12,2) NULL,                      -- tope del descuento en porcentajes (NULL = sin tope)
  min_subtotal      DECIMAL(12,2) NOT NULL DEFAULT 0,
  max_uses          INT NULL,
  max_uses_per_customer INT NULL,                            -- usos por cliente (mismo correo normalizado)
  used_count        INT NOT NULL DEFAULT 0,
  applies_to        VARCHAR(20)  NOT NULL DEFAULT 'all',     -- 'all' | 'fisico' | 'servicio' | 'categories' | 'products'
  applies_ids       VARCHAR(255) NULL,                       -- ids separados por coma (categorías o productos)
  exclude_sale_items TINYINT(1) NOT NULL DEFAULT 0,          -- no descuenta productos que ya están en oferta
  first_order_only  TINYINT(1) NOT NULL DEFAULT 0,
  starts_at         DATETIME NULL,
  expires_at        DATETIME NULL,
  is_active         TINYINT(1) NOT NULL DEFAULT 1,
  created_at        DATETIME NOT NULL,
  UNIQUE KEY uq_coupons_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Favoritos de los clientes (los invitados los guardan en la sesión)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS wishlist_items;
CREATE TABLE wishlist_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  created_at  DATETIME NOT NULL,
  UNIQUE KEY uq_wishlist_user_product (user_id, product_id),
  KEY idx_wishlist_product (product_id),
  CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Reseñas de productos (moderadas: 'pendiente' | 'aprobada' | 'rechazada')
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS product_reviews;
CREATE TABLE product_reviews (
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

-- ---------------------------------------------------------------------
-- Envíos por zonas de Colombia (códigos DANE)
-- Coincidencia: municipio exacto → departamento completo → zona por defecto
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS shipping_zones;
CREATE TABLE shipping_zones (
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

DROP TABLE IF EXISTS shipping_zone_places;
CREATE TABLE shipping_zone_places (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  zone_id            INT UNSIGNED NOT NULL,
  department_code    CHAR(2) NOT NULL,
  municipality_code  CHAR(5) NULL,                      -- NULL = todo el departamento
  UNIQUE KEY uq_zone_places_place (department_code, municipality_code),
  KEY idx_zone_places_zone (zone_id),
  CONSTRAINT fk_zone_places_zone FOREIGN KEY (zone_id) REFERENCES shipping_zones (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Pedidos
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
  id                      INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_number            VARCHAR(30)  NOT NULL,
  access_token            VARCHAR(64)  NOT NULL,
  lang                    VARCHAR(5)   NOT NULL DEFAULT 'es',
  ip                      VARCHAR(45)  NULL,
  user_id                 INT UNSIGNED NULL,
  customer_name           VARCHAR(150) NOT NULL,
  customer_email          VARCHAR(190) NOT NULL,
  customer_phone          VARCHAR(40)  NOT NULL,
  customer_document       VARCHAR(40)  NULL,
  delivery_method         VARCHAR(20)  NOT NULL DEFAULT 'envio',
  address                 VARCHAR(255) NULL,
  city                    VARCHAR(100) NULL,
  department              VARCHAR(100) NULL,
  notes                   TEXT NULL,
  subtotal                DECIMAL(12,2) NOT NULL DEFAULT 0,
  discount                DECIMAL(12,2) NOT NULL DEFAULT 0,
  shipping                DECIMAL(12,2) NOT NULL DEFAULT 0,
  total                   DECIMAL(12,2) NOT NULL DEFAULT 0,
  coupon_code             VARCHAR(50)  NULL,
  shipping_zone           VARCHAR(120) NULL,
  shipping_carrier        VARCHAR(80)  NULL,
  tracking_number         VARCHAR(80)  NULL,
  tracking_url            VARCHAR(255) NULL,
  shipped_at              DATETIME     NULL,
  payment_method          VARCHAR(30)  NOT NULL,
  payment_status          VARCHAR(20)  NOT NULL DEFAULT 'pendiente',
  status                  VARCHAR(20)  NOT NULL DEFAULT 'nuevo',
  payment_reference       VARCHAR(80)  NULL,
  payment_transaction_id  VARCHAR(80)  NULL,
  payment_details         TEXT NULL,
  paid_with               VARCHAR(30)  NULL,              -- 'wompi' (confirmado por la pasarela) o 'manual' (aprobado en el panel)
  is_test_payment         TINYINT(1)   NOT NULL DEFAULT 0, -- pagado con las llaves de pruebas: no cuenta como venta
  pay_expires_at          DATETIME     NULL,              -- hasta cuándo se puede pagar en línea
  stock_restored          TINYINT(1) NOT NULL DEFAULT 0,
  admin_notes             TEXT NULL,
  paid_at                 DATETIME NULL,
  created_at              DATETIME NOT NULL,
  updated_at              DATETIME NULL,
  UNIQUE KEY uq_orders_number (order_number),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status (status),
  KEY idx_orders_payment_status (payment_status),
  UNIQUE KEY uq_orders_reference (payment_reference),
  KEY idx_orders_created (created_at),
  KEY idx_orders_ip (ip, created_at),
  KEY idx_orders_email (customer_email, payment_status),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id      INT UNSIGNED NOT NULL,
  product_id    INT UNSIGNED NULL,
  product_name  VARCHAR(190) NOT NULL,
  product_type  VARCHAR(20)  NOT NULL DEFAULT 'fisico',
  sku           VARCHAR(80)  NULL,
  unit_price    DECIMAL(12,2) NOT NULL,
  quantity      INT NOT NULL,
  line_total    DECIMAL(12,2) NOT NULL,
  KEY idx_order_items_order (order_id),
  KEY idx_order_items_product (product_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS order_history;
CREATE TABLE order_history (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id    INT UNSIGNED NOT NULL,
  message     VARCHAR(255) NOT NULL,
  created_by  VARCHAR(150) NULL,
  created_at  DATETIME NOT NULL,
  KEY idx_order_history_order (order_id),
  CONSTRAINT fk_order_history_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Intentos de pago en Wompi: un pedido puede tener varios
DROP TABLE IF EXISTS payment_transactions;
CREATE TABLE payment_transactions (
  id                   INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id             INT UNSIGNED NOT NULL,
  transaction_id       VARCHAR(80)  NOT NULL,             -- ID que asigna Wompi
  reference            VARCHAR(80)  NOT NULL,
  environment          VARCHAR(10)  NOT NULL,             -- 'test' | 'prod'
  status               VARCHAR(20)  NOT NULL,             -- PENDING, APPROVED, DECLINED, VOIDED, ERROR
  amount_in_cents      BIGINT       NOT NULL DEFAULT 0,
  currency             VARCHAR(5)   NOT NULL DEFAULT 'COP',
  payment_method_type  VARCHAR(40)  NULL,
  status_message       VARCHAR(255) NULL,
  issue                VARCHAR(20)  NULL,                 -- requiere revisión: monto, duplicado, anulado
  issue_resolved_at    DATETIME     NULL,
  issue_resolved_by    VARCHAR(150) NULL,
  source               VARCHAR(20)  NOT NULL,             -- webhook, retorno, consulta
  approved_at          DATETIME     NULL,
  checked_at           DATETIME     NULL,                 -- última consulta a Wompi
  created_at           DATETIME     NOT NULL,
  updated_at           DATETIME     NOT NULL,
  UNIQUE KEY uq_payment_tx (transaction_id),
  KEY idx_payment_tx_order (order_id, status),
  KEY idx_payment_tx_status (status, created_at),
  KEY idx_payment_tx_issue (issue, issue_resolved_at),
  CONSTRAINT fk_payment_tx_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notificaciones recibidas de Wompi (auditoría; sin datos personales ni de tarjetas)
DROP TABLE IF EXISTS payment_events;
CREATE TABLE payment_events (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  fingerprint     CHAR(64)     NOT NULL,                  -- identifica la notificación: evita procesarla dos veces
  event           VARCHAR(60)  NOT NULL,
  environment     VARCHAR(10)  NOT NULL,
  transaction_id  VARCHAR(80)  NULL,
  status          VARCHAR(20)  NULL,
  result          VARCHAR(40)  NULL,                      -- qué se hizo con ella
  attempts        INT          NOT NULL DEFAULT 1,        -- veces que Wompi la envió
  received_at     DATETIME     NOT NULL,
  processed_at    DATETIME     NULL,
  UNIQUE KEY uq_payment_events (fingerprint),
  KEY idx_payment_events_tx (transaction_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Actividad del panel: quién hizo qué (ingresos, ajustes, precios, exportaciones)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS admin_log;
CREATE TABLE admin_log (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id     INT UNSIGNED NULL,
  user_name   VARCHAR(150) NOT NULL,
  action      VARCHAR(40)  NOT NULL,
  detail      VARCHAR(500) NOT NULL,
  ip          VARCHAR(45)  NULL,
  created_at  DATETIME     NOT NULL,
  KEY idx_admin_log_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Mensajes del formulario "Realiza tu consulta"
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS contact_messages;
CREATE TABLE contact_messages (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL,
  phone       VARCHAR(40)  NULL,
  email       VARCHAR(190) NULL,
  message     TEXT NOT NULL,
  source      VARCHAR(190) NULL,
  ip          VARCHAR(45)  NULL,
  is_read     TINYINT(1) NOT NULL DEFAULT 0,
  created_at  DATETIME NOT NULL,
  KEY idx_contact_messages_read (is_read, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
