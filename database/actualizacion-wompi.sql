-- =====================================================================
--  ACTUALIZACIÓN DE PAGOS CON WOMPI: historial de transacciones, registro
--  de notificaciones y enlace de pago con vencimiento.
--
--  Úsalo SOLO si ya habías importado schema.sql antes de esta versión, y
--  hazlo ANTES de subir los archivos nuevos. No borra datos y es seguro
--  ejecutarlo más de una vez.
--  phpMyAdmin: selecciona la base de datos → Importar → este archivo.
-- =====================================================================
SET NAMES utf8mb4;

SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN paid_with VARCHAR(30) NULL AFTER payment_details', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'paid_with');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN is_test_payment TINYINT(1) NOT NULL DEFAULT 0 AFTER paid_with', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'is_test_payment');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
SET @s = (SELECT IF(COUNT(*) = 0, 'ALTER TABLE orders ADD COLUMN pay_expires_at DATETIME NULL AFTER is_test_payment', 'DO 0') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'pay_expires_at');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

CREATE TABLE IF NOT EXISTS payment_transactions (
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

CREATE TABLE IF NOT EXISTS payment_events (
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
