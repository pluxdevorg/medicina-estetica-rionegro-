-- =====================================================================
--  MAPA CORPORAL INTERACTIVO (/mapa-corporal/)
--  Añade a "treatments" la columna body_zones (ids de zona separados por
--  comas) y asigna las zonas iniciales de cada tratamiento.
--  Úsalo SOLO si ya habías importado schema.sql / seed.sql antes de esta
--  función (en una instalación nueva no hace falta: ya los incluyen).
--  El ALTER TABLE se ejecuta UNA sola vez (MySQL 8 no admite
--  ADD COLUMN IF NOT EXISTS); si la columna ya existe dará error 1060
--  y basta con ignorarlo.
--  ATENCIÓN: volver a ejecutar los UPDATE SOBRESCRIBE las zonas (body_zones)
--  y el campo for_men que hayas asignado desde Admin > Tratamientos.
--  Ejecútalo una sola vez; no lo repitas si ya editaste esos datos.
--  Las zonas se pueden cambiar luego desde Admin > Tratamientos.
-- =====================================================================
SET NAMES utf8mb4;

ALTER TABLE treatments
  ADD COLUMN body_zones VARCHAR(64) NOT NULL DEFAULT '' AFTER for_men;

UPDATE treatments SET body_zones = '';
UPDATE treatments SET body_zones = '1' WHERE slug IN ('tratamietos-de-papada', 'tratamientos-para-cuello', 'liftera-2-hifu');
UPDATE treatments SET body_zones = '1,5,6,7' WHERE slug = 'tratamiento-de-enzimas-recombinandes';
UPDATE treatments SET body_zones = '1,2,3,4,5,6,7,8,9,10,11,13' WHERE slug = 'tratamientos-de-reduccion-y-moldeamiento-corporal';
UPDATE treatments SET body_zones = '1,2,3,4,5,6,7,8,9,10,12,13' WHERE slug IN ('lipo-ai-laserlipolisis', 'laser-lipolisis-rionegro');
UPDATE treatments SET body_zones = '2,3,6,7,10,11,12,13' WHERE slug = 'tratamientos-para-flacidez';
UPDATE treatments SET body_zones = '4,6,7,8,12,13' WHERE slug = 'tratamiento-de-tonificacion-muscular';
UPDATE treatments SET body_zones = '5,6,7' WHERE slug = 'tratamientos-para-fibrosis';
UPDATE treatments SET body_zones = '5,6,7,12' WHERE slug = 'postquirurgicos';
UPDATE treatments SET body_zones = '12,13' WHERE slug = 'tratamiento-para-celulitis';
UPDATE treatments SET body_zones = '10,11,13' WHERE slug = 'tratamiento-de-aranitas-corporales';
UPDATE treatments SET body_zones = '9,12' WHERE slug = 'tratamientos-para-gluteos';
UPDATE treatments SET body_zones = '2,10,11' WHERE slug = 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima';

-- Estos tratamientos corporales también están disponibles para hombres (for_men = 1).
UPDATE treatments SET for_men = 1 WHERE slug IN ('tratamietos-de-papada', 'tratamientos-para-cuello', 'tratamiento-de-enzimas-recombinandes', 'tratamientos-de-reduccion-y-moldeamiento-corporal', 'tratamientos-para-flacidez', 'tratamientos-para-fibrosis', 'tratamientos-para-gluteos', 'tratamiento-para-celulitis', 'despigmentacion-de-zonas-delicadas-codos-rodillas-entrepiernas-axilas-y-zona-intima');
