-- =====================================================================
--  TARIFAS DE ENVÍO: PROMEDIO DE TRANSPORTADORAS (diciembre de 2026)
--
--  Paquete de 1 kg, sin pago contra entrega. Promedio con el mismo peso para cada transportadora,
--  redondeado hacia arriba al siguiente mil (alcanza para el seguro mínimo). Fuentes:
--    · Cotizaciones de noviembre de 2026 desde el área de Medellín: Interrapidísimo, Coordinadora y Envía
--      https://www.probabilityecommerce.com/blog/cuanto-cuesta-envio-interrapidisimo-colombia
--    · Tarifas publicadas de Coordinadora: https://coordinadora.com/envios/tarifas-e-informacion-general/
--    · Tarifas de Interrapidísimo desde el 30 de junio de 2026, según
--      https://www.envios.com.co/blog/cuanto-cuesta-un-envio-en-una-agencia-de-envios-en-colombia
--
--  Úsalo SOLO si ya habías importado las zonas de envío. Se puede repetir y no toca las zonas
--  cuyo costo ya cambiaste en el panel (Envíos).
-- =====================================================================
SET NAMES utf8mb4;

UPDATE shipping_zones SET base_cost = 9000, extra_per_kg = 3000 WHERE name = 'Rionegro y Oriente cercano' AND base_cost = 8000 AND extra_per_kg = 0;
UPDATE shipping_zones SET base_cost = 11000, extra_per_kg = 5000 WHERE name = 'Medellín y Valle de Aburrá' AND base_cost = 12000 AND extra_per_kg = 0;
UPDATE shipping_zones SET base_cost = 15000, extra_per_kg = 5000 WHERE name = 'Resto de Antioquia' AND base_cost = 15000 AND extra_per_kg = 0;
UPDATE shipping_zones SET base_cost = 17000, extra_per_kg = 5000 WHERE name = 'Ciudades principales' AND base_cost = 16000 AND extra_per_kg = 0;
UPDATE shipping_zones SET base_cost = 24000, extra_per_kg = 6000 WHERE name = 'Resto del país' AND base_cost = 20000 AND extra_per_kg = 0;
UPDATE shipping_zones SET base_cost = 37000, extra_per_kg = 12000 WHERE name = 'Zonas de difícil acceso' AND base_cost = 38000 AND extra_per_kg = 0;
