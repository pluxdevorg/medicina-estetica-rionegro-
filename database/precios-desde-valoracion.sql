-- =====================================================================
--  PRECIOS "DESDE" Y VALORACIÓN
--
--  Úsalo SOLO si ya habías importado tienda-valores-2026.sql antes de esta versión.
--  Sube primero los archivos nuevos y luego importa este. No cambia ningún precio y se
--  puede repetir. Para vender uno en línea: nombra sus opciones en el panel.
-- =====================================================================
SET NAMES utf8mb4;

-- Servicios con varios valores sin decir a qué corresponde cada uno: "Desde" el más bajo y se agenda valoración.
-- La tienda calcula sola el valor más bajo; los demás quedan guardados en el panel.
UPDATE products p JOIN (
    SELECT DISTINCT s.id FROM products s JOIN products v ON v.parent_id = s.id AND v.is_active = 1 AND v.sessions = 1
    WHERE s.parent_id IS NULL AND (COALESCE(v.option_name, '') = '' OR COALESCE(s.option_name, '') = '')
) x ON x.id = p.id
SET p.sale_mode = 'valoracion'
WHERE p.sale_mode IN ('whatsapp', 'consultar');
