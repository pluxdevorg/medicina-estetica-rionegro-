-- Ejecutar SOLO si ya habías importado schema.sql antes de este cambio.
-- Guarda la IP desde la que se hizo cada pedido (límite de pedidos por IP en el checkout)
-- e índices para consultar pedidos por IP y por correo.
ALTER TABLE orders ADD COLUMN ip VARCHAR(45) NULL AFTER lang;
ALTER TABLE orders ADD KEY idx_orders_ip (ip, created_at);
ALTER TABLE orders ADD KEY idx_orders_email (customer_email, payment_status);
