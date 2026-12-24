-- =====================================================================
--  TARJETA VIP EDITABLE DESDE EL PANEL (Panel → Tarjeta VIP)
--  Pasa el precio y el saldo escritos en los textos a {precio} y {saldo}, y agrega el resumen del documento.
--
--  Úsalo DESPUÉS de subir los archivos y de tarjeta-vip-2027.sql. No publica ni oculta la tarjeta.
--  Se puede repetir sin daño.
-- =====================================================================
SET NAMES utf8mb4;

INSERT INTO settings (setting_key, setting_value) SELECT 'vip_balance', '5980000' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM settings s WHERE s.setting_key = 'vip_balance');

UPDATE products SET
  short_description = REPLACE(REPLACE(short_description, '$2.990.000', '{precio}'), '$5.980.000', '{saldo}'),
  description_html = REPLACE(REPLACE(description_html, '$2.990.000', '{precio}'), '$5.980.000', '{saldo}'),
  short_description_en = REPLACE(REPLACE(short_description_en, '$2,990,000', '{precio}'), '$5,980,000', '{saldo}'),
  description_html_en = REPLACE(REPLACE(description_html_en, '$2,990,000', '{precio}'), '$5,980,000', '{saldo}')
WHERE sku = 'TARJETA-VIP' AND price = 2990000;

UPDATE pages SET content_html = REPLACE(REPLACE(content_html, '$2.990.000', '{precio}'), '$5.980.000', '{saldo}')
WHERE slug = 'terminos-tarjeta-vip';
UPDATE pages SET content_html = REPLACE(content_html, 'Adquisición y uso</strong></p>', 'Adquisición y uso</strong></p>
<blockquote><p><strong>{precio} de inversión · {saldo} de saldo VIP</strong></p><p>Agenda ordinaria: 5 de enero al 1 de diciembre de 2027. Valoración médica obligatoria incluida. Consulta el plazo aplicable de redención del saldo.</p></blockquote>')
WHERE slug = 'terminos-tarjeta-vip' AND content_html NOT LIKE '%de inversión · %';
