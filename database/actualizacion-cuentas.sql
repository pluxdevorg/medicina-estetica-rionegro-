-- Ejecutar SOLO si ya habías importado schema.sql antes de los nuevos métodos de ingreso
-- (código por correo y Google) y del consentimiento de ofertas. Ejecutar UNA sola vez.
--
-- users.google_sub        → identificador de la cuenta de Google vinculada
-- users.email_verified_at → cuándo se comprobó que el cliente controla ese correo (código o Google)
-- users.marketing_opt_in  → acepta recibir ofertas por correo (Ley 1581: siempre desmarcado por defecto)
-- login_codes             → códigos de un solo uso para "Entrar con código" (solo se guarda su hash)
ALTER TABLE users
  ADD COLUMN google_sub VARCHAR(40) NULL AFTER password_hash,
  ADD COLUMN email_verified_at DATETIME NULL AFTER google_sub,
  ADD COLUMN marketing_opt_in TINYINT(1) NOT NULL DEFAULT 0 AFTER email_verified_at,
  ADD COLUMN marketing_opt_in_at DATETIME NULL AFTER marketing_opt_in,
  ADD UNIQUE KEY uq_users_google_sub (google_sub);

CREATE TABLE IF NOT EXISTS login_codes (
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
